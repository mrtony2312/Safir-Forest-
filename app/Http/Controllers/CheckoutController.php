<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Mail\PaymentProofReceived;
use App\Mail\PaymentProofSubmitted;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentProof;
use App\Models\Product;
use App\Support\OrderNotifier;
use App\Support\OrderWorkflow;
use App\Support\PaymentProofStorage;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart')->with('error', __('Il tuo carrello è vuoto.'));
        }

        $products = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        if ($products->isEmpty()) {
            session()->forget('cart');

            return redirect()->route('cart')->with('error', __('Il tuo carrello è vuoto.'));
        }

        $total = $this->cartTotal($cart, $products);
        $checkoutToken = $this->checkoutToken();

        return view('checkout', compact('cart', 'products', 'total', 'checkoutToken'));
    }

    public function store(Request $request): RedirectResponse
    {
        $checkoutToken = (string) $request->input('checkout_token', '');
        if ($checkoutToken !== '') {
            $existing = Order::query()->where('checkout_token', $checkoutToken)->first();
            if ($existing) {
                session()->forget(['cart', 'checkout_token']);

                return redirect()->route('checkout.success', $existing);
            }
        }

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart')->with('error', __('Il tuo carrello è vuoto.'));
        }

        $provinceCodes = array_keys(config('billing.provinces', []));

        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:255'],
            'country' => ['required', 'string', Rule::in(array_keys(config('billing.countries', [])))],
            'address' => ['required', 'string', 'max:255'],
            'address_2' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['nullable', 'string', Rule::in($provinceCodes)],
            'phone' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['required', Rule::in(['bonifico'])],
            'add_note' => ['nullable'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'checkout_token' => ['required', 'string', 'min:20', 'max:64'],
        ]);

        $products = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        foreach ($cart as $productId => $qty) {
            $product = $products->get((int) $productId) ?? $products->get($productId);
            if (! $product || ! $product->in_stock) {
                return back()->withInput()->with('error', __('Un articolo del carrello non è più disponibile.'));
            }
        }

        $total = $this->cartTotal($cart, $products);

        try {
            $order = DB::transaction(function () use ($data, $cart, $products, $total) {
                $fullName = trim($data['first_name'].' '.$data['last_name']);

                do {
                    $reference = (string) random_int(10000, 99999);
                } while (Order::where('reference', $reference)->exists());

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'reference' => $reference,
                    'name' => $fullName,
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'company' => $data['company'] ?? null,
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'country' => $data['country'],
                    'address' => $data['address'],
                    'address_2' => $data['address_2'] ?? null,
                    'city' => $data['city'],
                    'state' => $data['state'] ?? null,
                    'postal_code' => $data['postal_code'],
                    'notes' => ! empty($data['add_note']) ? ($data['notes'] ?? null) : null,
                    'payment_method' => $data['payment_method'],
                    'total' => $total,
                    'status' => OrderStatus::PendingPayment->value,
                    'checkout_token' => $data['checkout_token'],
                ]);

                foreach ($cart as $productId => $qty) {
                    $product = $products->get((int) $productId) ?? $products->get($productId);
                    if (! $product) {
                        continue;
                    }

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => max(1, (int) $qty),
                        'unit_price' => $product->price,
                    ]);
                }

                $order->statusHistories()->create([
                    'from_status' => null,
                    'to_status' => OrderStatus::PendingPayment->value,
                    'user_id' => Auth::id(),
                    'reason' => 'Commande créée.',
                ]);

                return $order;
            });
        } catch (UniqueConstraintViolationException) {
            $existing = Order::query()->where('checkout_token', $data['checkout_token'])->first();
            if ($existing) {
                session()->forget(['cart', 'checkout_token']);

                return redirect()->route('checkout.success', $existing);
            }

            return back()->withInput()->with('error', __('Impossibile completare l’ordine. Riprova tra poco.'));
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with('error', __('Impossibile completare l’ordine. Riprova tra poco.'));
        }

        $order->load('items');
        session()->forget(['cart', 'checkout_token']);

        $orderId = $order->id;
        dispatch(function () use ($orderId): void {
            $placed = Order::query()->with('items')->find($orderId);
            if (! $placed) {
                return;
            }

            $notifier = app(OrderNotifier::class);
            $notifier->sendOrderReceived($placed);
            $notifier->sendAdminAlert($placed);
        })->afterResponse();

        return redirect()->route('checkout.success', $order);
    }

    public function success(Order $order): View
    {
        $order->load('items');

        return view('checkout-success', compact('order'));
    }

    public function thanks(Order $order): View
    {
        $order->load('items');

        return view('checkout-thanks', compact('order'));
    }

    public function submitProof(Request $request, Order $order): RedirectResponse
    {
        if (! $order->isBankTransfer()) {
            abort(404);
        }

        if (! $order->acceptsPaymentProof()) {
            return redirect()
                ->route('checkout.success', $order)
                ->withErrors([
                    'proof' => __('La prova non può essere inviata per questa comanda.'),
                ]);
        }

        $data = $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,heic,pdf', 'max:5120'],
        ], [
            'proof.mimes' => __('La prova deve essere una foto (JPG, PNG, WEBP, HEIC) o un documento PDF.'),
            'proof.max' => __('La prova non può superare 5 MB.'),
        ]);

        $adminAddress = config('mail.admin_address');
        if (! is_string($adminAddress) || $adminAddress === '') {
            return redirect()
                ->route('checkout.success', $order)
                ->withErrors([
                    'proof' => __('L’invio della prova non è disponibile al momento. Contattaci.'),
                ]);
        }

        $stored = app(PaymentProofStorage::class)->store($data['proof']);

        try {
            DB::transaction(function () use ($order, $stored): void {
                PaymentProof::query()->create([
                    'order_id' => $order->id,
                    'path' => $stored['path'],
                    'original_name' => $stored['original_name'],
                    'mime' => $stored['mime'],
                    'size' => $stored['size'],
                ]);
                $order->forceFill(['proof_uploaded_at' => now()])->save();
                app(OrderWorkflow::class)->markProofSubmitted($order->fresh() ?? $order);
            });
        } catch (\Throwable $e) {
            app(PaymentProofStorage::class)->delete($stored['path']);
            report($e);

            return redirect()
                ->route('checkout.success', $order)
                ->withErrors([
                    'proof' => __('La prova non può essere inviata al momento. Riprova più tardi.'),
                ]);
        }

        $order->refresh()->load('items');

        try {
            Mail::to($adminAddress)->send(new PaymentProofSubmitted($order, $stored['path'], $stored['original_name']));
            Mail::to($order->email)->send(new PaymentProofReceived($order));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('checkout.success', $order)->with('proof_sent', true);
    }

    private function checkoutToken(): string
    {
        $token = session('checkout_token');
        if (! is_string($token) || strlen($token) < 20) {
            $token = Str::random(40);
            session(['checkout_token' => $token]);
        }

        return $token;
    }

    /**
     * @param  array<int|string, mixed>  $cart
     * @param  Collection<int|string, Product>  $products
     */
    private function cartTotal(array $cart, $products): float
    {
        $total = 0.0;

        foreach ($cart as $productId => $qty) {
            $product = $products->get((int) $productId) ?? $products->get($productId);
            if (! $product) {
                continue;
            }

            $total += ((float) $product->price) * max(1, (int) $qty);
        }

        return round($total, 2);
    }
}
