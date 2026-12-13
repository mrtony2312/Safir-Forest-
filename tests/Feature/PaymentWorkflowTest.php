<?php

namespace Tests\Feature;

use App\Mail\OrderCancelledUnpaid;
use App\Mail\OrderConfirmation;
use App\Mail\OrderPlaced;
use App\Mail\PaymentConfirmed;
use App\Mail\PaymentDeadlineWarning;
use App\Mail\PaymentProofReceived;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\OrderDocuments;
use App\Support\OrderNotifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'billing.payment_automation_starts_at' => '2000-01-01 00:00:00',
            'mail.admin_address' => 'shop@example.com',
        ]);
        Mail::fake();
        Storage::fake('local');
    }

    public function test_order_confirmation_is_not_a_payment_receipt(): void
    {
        $order = $this->placeOrder();

        Mail::assertSent(OrderPlaced::class, function (OrderPlaced $mail) use ($order): bool {
            $body = $mail->render();
            $pdf = app(OrderDocuments::class)->orderConfirmationPdf($order->fresh());
            $document = view('pdf.order-confirmation', app(OrderDocuments::class)->viewData($order->fresh()))->render();

            return str_contains($body, 'Această confirmare reprezintă confirmarea primirii comenzii')
                && $mail->attachments()[0]->as === 'Confirmare-Comanda-'.$order->reference.'.pdf'
                && str_starts_with($pdf, '%PDF')
                && str_contains($document, 'Acest document confirmă primirea comenzii')
                && str_contains($document, 'nu este o factură fiscală')
                && str_contains($document, 'SAFIR FOREST TRANS SRL');
        });
        $this->assertSame(1, Order::query()->count());
        $this->get(route('checkout.success', $order))->assertOk();
        $this->assertSame(1, Order::query()->count());
    }

    public function test_a_second_submit_with_the_same_token_does_not_create_another_order(): void
    {
        $token = str_repeat('b', 40);
        $this->placeOrder($token);
        $this->placeOrder($token);

        $this->assertSame(1, Order::query()->count());
    }

    public function test_numeric_order_id_cannot_open_the_payment_page(): void
    {
        $order = Order::factory()->create();

        $this->get('/ordine-confermato/'.$order->id)->assertNotFound();
        $this->post('/ordine-confermato/'.$order->id.'/dovada', [
            'proof' => UploadedFile::fake()->createWithContent('dovada.pdf', "%PDF-1.4\n"),
        ])->assertNotFound();
    }

    public function test_missing_order_token_rejects_the_proof(): void
    {
        $this->post('/ordine-confermato/'.str_repeat('z', 40).'/dovada', [
            'proof' => UploadedFile::fake()->createWithContent('dovada.pdf', "%PDF-1.4\n"),
        ])->assertNotFound();
    }

    public function test_oversized_and_foreign_files_are_rejected(): void
    {
        $order = Order::factory()->create(['payment_method' => 'bonifico']);

        $this->from(route('checkout.success', $order))
            ->post(route('checkout.proof', $order), [
                'proof' => UploadedFile::fake()->create('mare.pdf', 5121, 'application/pdf'),
            ])
            ->assertRedirect(route('checkout.success', $order))
            ->assertSessionHasErrors('proof');

        $this->from(route('checkout.success', $order))
            ->post(route('checkout.proof', $order), [
                'proof' => UploadedFile::fake()->create('nota.txt', 20, 'text/plain'),
            ])
            ->assertRedirect(route('checkout.success', $order))
            ->assertSessionHasErrors('proof');

        $this->assertNull($order->fresh()->proof_uploaded_at);
        Mail::assertNotSent(PaymentProofReceived::class);
    }

    public function test_a_file_does_not_mark_the_order_paid(): void
    {
        $order = Order::factory()->create([
            'payment_method' => 'bonifico',
            'email' => 'cliente@example.com',
        ]);

        $this->post(route('checkout.proof', $order), [
            'proof' => UploadedFile::fake()->createWithContent('dovada.pdf', "%PDF-1.4\nfals\n"),
        ])->assertRedirect(route('checkout.success', $order));

        $fresh = $order->fresh();
        $this->assertSame('payment_proof_submitted', $fresh->status);
        $this->assertNull($fresh->payment_confirmed_at);
        $this->assertSame(1, $fresh->proofs()->count());
        $path = $fresh->proofs()->first()->path;
        $this->assertStringStartsWith('payment-proofs/', $path);
        $this->assertFalse(str_contains($path, 'dovada.pdf'));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.orders.proofs.download', ['order' => $order->id, 'proof' => $fresh->proofs()->first()->id]))
            ->assertRedirect(route('admin.login'));
    }

    public function test_reminder_is_sent_once_and_stops_after_the_proof(): void
    {
        $order = Order::factory()->create([
            'payment_method' => 'bonifico',
            'email' => 'cliente@example.com',
            'order_mail_sent_at' => now(),
        ]);
        $order->forceFill(['created_at' => now()->subMinutes(6)])->save();

        $this->artisan('orders:send-pending-confirmations')->assertSuccessful();
        $this->artisan('orders:send-pending-confirmations')->assertSuccessful();

        Mail::assertSent(OrderConfirmation::class, 1);

        $this->post(route('checkout.proof', $order), [
            'proof' => UploadedFile::fake()->createWithContent('dovada.pdf', "%PDF-1.4\n"),
        ])->assertRedirect();

        $this->artisan('orders:send-pending-confirmations')->assertSuccessful();
        Mail::assertSent(OrderConfirmation::class, 1);
        $this->assertSame('payment_proof_submitted', $order->fresh()->status);
    }

    public function test_unpaid_orders_are_warned_before_they_are_cancelled(): void
    {
        $waiting = Order::factory()->create([
            'payment_method' => 'bonifico',
            'email' => 'fara-dovada@example.com',
            'order_mail_sent_at' => now(),
            'reminder_sent_at' => now(),
        ]);
        $waiting->forceFill(['created_at' => now()->subHours(13)])->save();

        app(OrderNotifier::class)->cancelExpired();
        $this->assertSame('pending_payment', $waiting->fresh()->status);

        app(OrderNotifier::class)->sendDeadlineWarnings();
        Mail::assertSent(PaymentDeadlineWarning::class);
        $this->assertNotNull($waiting->fresh()->cancel_warning_sent_at);
        $this->assertSame('pending_payment', $waiting->fresh()->status);

        $waiting->forceFill([
            'created_at' => now()->subHours(25),
            'cancel_warning_sent_at' => now()->subHours(13),
        ])->save();

        $withProof = Order::factory()->create([
            'payment_method' => 'bonifico',
            'email' => 'cu-dovada@example.com',
            'status' => 'payment_proof_submitted',
            'proof_uploaded_at' => now(),
            'cancel_warning_sent_at' => now()->subHours(13),
        ]);
        $withProof->forceFill(['created_at' => now()->subHours(25)])->save();

        app(OrderNotifier::class)->cancelExpired();

        $this->assertSame('cancelled', $waiting->fresh()->status);
        $this->assertSame('payment_proof_submitted', $withProof->fresh()->status);
        Mail::assertSent(OrderCancelledUnpaid::class, fn (OrderCancelledUnpaid $mail) => $mail->hasTo('fara-dovada@example.com'));
    }

    public function test_admin_can_open_the_order_list(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Order::factory()->create(['reference' => '54321']);

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('Commandes', false)
            ->assertSee('54321', false);
    }

    public function test_admin_confirms_payment_only_by_an_explicit_action(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $order = Order::factory()->create([
            'payment_method' => 'bonifico',
            'email' => 'cliente@example.com',
            'total' => 150,
            'status' => 'pending_payment',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.orders.payment.confirm', ['order' => $order->id]), [
                'amount_received' => 150,
                'bank_reference' => 'OP-7781',
            ])
            ->assertSessionHasErrors('funds_seen');
        $this->assertNull($order->fresh()->payment_confirmed_at);

        $this->actingAs($admin)
            ->post(route('admin.orders.payment.confirm', ['order' => $order->id]), [
                'amount_received' => 150,
                'bank_reference' => 'OP-7781',
                'funds_seen' => '1',
            ])
            ->assertRedirect(route('admin.orders.show', ['order' => $order->id]));

        $paid = $order->fresh();
        $this->assertSame('paid', $paid->status);
        $this->assertSame('150.00', $paid->amount_received);
        $this->assertSame('OP-7781', $paid->bank_reference);
        $this->assertSame($admin->id, $paid->payment_confirmed_by);

        Mail::assertSent(PaymentConfirmed::class, function (PaymentConfirmed $mail) use ($order): bool {
            $pdf = app(OrderDocuments::class)->paymentConfirmationPdf($order->fresh());

            return $mail->hasTo('cliente@example.com')
                && $mail->attachments()[0]->as === 'Confirmare-Plata-'.$order->reference.'.pdf'
                && str_starts_with($pdf, '%PDF');
        });

        $this->actingAs($admin)
            ->from(route('admin.orders.show', ['order' => $order->id]))
            ->post(route('admin.orders.payment.confirm', ['order' => $order->id]), [
                'amount_received' => 150,
                'funds_seen' => '1',
            ])
            ->assertSessionHasErrors('payment');
        Mail::assertSent(PaymentConfirmed::class, 1);
    }

    private function placeOrder(string $token = 'checkout-token-12345678901234567890'): Order
    {
        $product = Product::factory()->create([
            'price' => 40,
            'regular_price' => 40,
            'in_stock' => true,
        ]);

        $this->withSession(['cart' => [$product->id => 1]])->post(route('checkout.store'), [
            'email' => 'cliente@example.com',
            'first_name' => 'Ana',
            'last_name' => 'Pop',
            'country' => 'RO',
            'address' => 'Șoseaua Centurii',
            'postal_code' => '077120',
            'city' => 'Jilava',
            'state' => 'IF',
            'payment_method' => 'bonifico',
            'checkout_token' => $token,
        ])->assertRedirect();

        return Order::query()->where('checkout_token', $token)->firstOrFail();
    }
}
