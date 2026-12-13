<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\PaymentProof;
use App\Support\OrderNotifier;
use App\Support\OrderWorkflow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminOrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $known = array_map(fn (OrderStatus $status) => $status->value, OrderStatus::cases());

        $orders = Order::query()
            ->when(in_array($status, $known, true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'status' => $status,
            'statuses' => OrderStatus::cases(),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'proofs', 'statusHistories.user', 'paymentConfirmedBy']);

        return view('admin.orders.show', [
            'order' => $order,
        ]);
    }

    public function downloadProof(Order $order, PaymentProof $proof): StreamedResponse
    {
        abort_unless($proof->order_id === $order->id, 404);
        abort_unless(
            str_starts_with($proof->path, 'payment-proofs/') && ! str_contains($proof->path, '..'),
            404,
        );
        abort_unless(Storage::disk('local')->exists($proof->path), 404);

        return Storage::disk('local')->download($proof->path, $proof->original_name);
    }

    public function confirmPayment(Request $request, Order $order, OrderWorkflow $workflow, OrderNotifier $notifier): RedirectResponse
    {
        $data = $request->validate([
            'amount_received' => ['required', 'numeric', 'min:0', 'max:999999'],
            'bank_reference' => ['nullable', 'string', 'max:120'],
            'funds_seen' => ['accepted'],
        ]);

        $workflow->confirmPayment(
            $order,
            $request->user(),
            (float) $data['amount_received'],
            isset($data['bank_reference']) ? trim($data['bank_reference']) : null,
        );
        $notifier->sendPaymentConfirmed($order->fresh() ?? $order);

        return redirect()
            ->route('admin.orders.show', ['order' => $order->id])
            ->with('success', 'Paiement confirmé. Le client reçoit la confirmation.');
    }

    public function rejectProof(Request $request, Order $order, OrderWorkflow $workflow): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $workflow->rejectProof($order, $request->user(), $data['reason']);

        return redirect()
            ->route('admin.orders.show', ['order' => $order->id])
            ->with('success', 'Preuve refusée. La commande reste en attente de paiement.');
    }

    public function verify(Request $request, Order $order, OrderWorkflow $workflow): RedirectResponse
    {
        $workflow->startVerification($order, $request->user());

        return redirect()
            ->route('admin.orders.show', ['order' => $order->id])
            ->with('success', 'Commande placée en vérification bancaire.');
    }

    public function advance(Request $request, Order $order, OrderWorkflow $workflow): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([
                OrderStatus::Processing->value,
                OrderStatus::Shipped->value,
                OrderStatus::Delivered->value,
            ])],
        ]);

        $workflow->advance($order, $request->user(), OrderStatus::from($data['status']));

        return redirect()
            ->route('admin.orders.show', ['order' => $order->id])
            ->with('success', 'Statut mis à jour.');
    }

    public function cancel(Request $request, Order $order, OrderWorkflow $workflow, OrderNotifier $notifier): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $workflow->cancel($order, $request->user(), $data['reason']);
        $notifier->sendCancellation($order->fresh() ?? $order);

        return redirect()
            ->route('admin.orders.show', ['order' => $order->id])
            ->with('success', 'Commande annulée.');
    }

    public function note(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'internal_note' => ['nullable', 'string', 'max:5000'],
        ]);

        $order->forceFill([
            'internal_note' => trim((string) ($data['internal_note'] ?? '')) ?: null,
        ])->save();

        return redirect()
            ->route('admin.orders.show', ['order' => $order->id])
            ->with('success', 'Note interne enregistrée.');
    }
}
