<?php

namespace Tests\Feature;

use App\Mail\OrderConfirmation;
use App\Mail\OrderPlaced;
use App\Mail\PaymentProofReceived;
use App\Mail\PaymentProofSubmitted;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SiteText;
use App\Support\SiteTexts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CheckoutOrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['billing.payment_automation_starts_at' => '2000-01-01 00:00:00']);
    }

    public function test_guest_can_place_a_bank_transfer_order(): void
    {
        Mail::fake();

        $product = Product::factory()->create([
            'price' => 80.50,
            'regular_price' => 80.50,
            'in_stock' => true,
        ]);

        $response = $this->withSession(['cart' => [$product->id => 2]])
            ->post(route('checkout.store'), [
                'email' => 'cliente@example.com',
                'first_name' => 'Mario',
                'last_name' => 'Rossi',
                'country' => 'RO',
                'address' => 'Șoseaua Centurii',
                'postal_code' => '077120',
                'city' => 'Jilava',
                'state' => 'IF',
                'phone' => '+40722111222',
                'payment_method' => 'bonifico',
                'checkout_token' => str_repeat('a', 40),
            ]);

        $order = Order::query()->first();
        $this->assertNotNull($order);
        $this->assertSame(161.0, (float) $order->total);
        $this->assertSame('cliente@example.com', $order->email);
        $this->assertSame('pending_payment', $order->status);
        $this->assertCount(1, $order->items);
        $this->assertSame(2, (int) $order->items->first()->quantity);

        $response->assertRedirect(route('checkout.success', $order));

        Mail::assertSent(OrderPlaced::class, function (OrderPlaced $mail) use ($order): bool {
            return $mail->hasTo('cliente@example.com')
                && $mail->attachments()[0]->as === 'Confirmare-Comanda-'.$order->reference.'.pdf';
        });
        Mail::assertNotSent(OrderConfirmation::class);
        $this->assertEmpty(session('cart', []));

        $this->get(route('checkout.success', $order))
            ->assertOk()
            ->assertSee('Mulțumim. Comanda ta a fost înregistrată.', false)
            ->assertSee('Transfer bancar în avans', false)
            ->assertSee('Plata se face numai prin transfer bancar în avans, în lei (RON).', false)
            ->assertSee('Cum faci transferul bancar', false)
            ->assertSee('Suma de transferat', false)
            ->assertSee($order->reference, false)
            ->assertSee('Încarcă dovada transferului', false)
            ->assertSee('Dacă în 5 minute nu trimiți chitanța', false)
            ->assertSee('Transferul trebuie să ajungă în 7 zile calendaristice', false)
            ->assertSee('Efectuați transferul bancar folosind numărul comenzii', false)
            ->assertSee('Fotografie (JPG, PNG, WEBP, HEIC) sau PDF', false)
            ->assertSee('Pregătire: 1–3 zile lucrătoare după confirmarea plății.', false)
            ->assertSee(route('checkout.thanks', $order), false)
            ->assertSee(route('checkout.proof', $order), false)
            ->assertDontSee('Paga direttamente sul nostro conto bancario.', false)
            ->assertDontSee('ricevuta via WhatsApp', false)
            ->assertDontSee('Licari Alessia', false)
            ->assertDontSee('IT09Q3608105138217896017932', false)
            ->assertDontSee('PPAYITR1XXX', false);
    }

    public function test_checkout_page_is_compact_on_mobile_markup(): void
    {
        $product = Product::factory()->create([
            'price' => 50,
            'regular_price' => 50,
            'in_stock' => true,
        ]);

        $this->withSession(['cart' => [$product->id => 1]])
            ->get(route('checkout'))
            ->assertOk()
            ->assertDontSee('ph-checkout__mobile-bar', false)
            ->assertSee('data-checkout-submit', false)
            ->assertSee('Comandă cu obligație de plată', false)
            ->assertSee('checkout.css', false);
    }

    public function test_validation_errors_are_shown_when_required_fields_are_missing(): void
    {
        $product = Product::factory()->create(['in_stock' => true]);

        $this->withSession(['cart' => [$product->id => 1]])
            ->from(route('checkout'))
            ->post(route('checkout.store'), [
                'payment_method' => 'bonifico',
                'country' => 'RO',
            ])
            ->assertRedirect(route('checkout'))
            ->assertSessionHasErrors(['email', 'first_name', 'last_name', 'address', 'postal_code', 'city']);
    }

    public function test_customer_can_email_the_transfer_proof(): void
    {
        Mail::fake();
        Storage::fake('local');
        config(['mail.admin_address' => 'shop@example.com']);

        $order = Order::factory()->create([
            'payment_method' => 'bonifico',
            'email' => 'cliente@example.com',
            'first_name' => 'Maria',
            'total' => 94.16,
        ]);
        OrderItem::query()->create([
            'order_id' => $order->id,
            'product_name' => 'Brazier cărbune fără fum',
            'quantity' => 1,
            'unit_price' => 94.16,
        ]);

        $this->post(route('checkout.proof', $order), [
            'proof' => UploadedFile::fake()->createWithContent('dovada.pdf', "%PDF-1.4\n%test\n"),
        ])->assertRedirect(route('checkout.success', $order))
            ->assertSessionHas('proof_sent');

        Mail::assertSent(PaymentProofSubmitted::class, function (PaymentProofSubmitted $mail): bool {
            return $mail->hasTo('shop@example.com')
                && $mail->proofName === 'dovada.pdf'
                && count($mail->attachments()) === 1;
        });
        Mail::assertSent(PaymentProofReceived::class, function (PaymentProofReceived $mail) use ($order): bool {
            $body = $mail->render();

            return $mail->hasTo('cliente@example.com')
                && str_contains($body, 'Am primit documentul pentru comanda #'.$order->reference)
                && str_contains($body, 'nu încasarea banilor')
                && str_contains($body, '1–3 zile lucrătoare după confirmarea plății')
                && ! str_contains($body, 'Chitanța profesională este atașată');
        });
        $this->assertSame('payment_proof_submitted', $order->fresh()->status);
        $this->assertNotSame('paid', $order->fresh()->status);
        $this->assertNotEmpty(Storage::disk('local')->allFiles('payment-proofs'));
    }

    public function test_transfer_proof_rejects_files_that_are_not_a_photo_or_a_pdf(): void
    {
        Mail::fake();
        Storage::fake('local');
        config(['mail.admin_address' => 'shop@example.com']);

        $order = Order::factory()->create([
            'payment_method' => 'bonifico',
            'email' => 'cliente@example.com',
        ]);

        $this->from(route('checkout.success', $order))
            ->post(route('checkout.proof', $order), [
                'proof' => UploadedFile::fake()->create('nota.docx', 40, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
            ])
            ->assertRedirect(route('checkout.success', $order))
            ->assertSessionHasErrors('proof');

        Mail::assertNothingSent();
    }

    public function test_pending_confirmation_waits_five_minutes_and_includes_the_account_number(): void
    {
        Mail::fake();
        SiteText::query()->updateOrCreate(
            ['locale' => 'it', 'key' => 'bank.iban'],
            ['value' => 'RO44TEST0000000000000000'],
        );
        SiteTexts::flush('it');

        $order = Order::factory()->create([
            'payment_method' => 'bonifico',
            'email' => 'cliente@example.com',
        ]);
        $order->forceFill(['created_at' => now()->subMinutes(4)])->save();

        $this->artisan('orders:send-pending-confirmations')->assertSuccessful();
        Mail::assertNothingSent();

        $order->forceFill(['created_at' => now()->subMinutes(6)])->save();
        $this->artisan('orders:send-pending-confirmations')->assertSuccessful();

        Mail::assertSent(OrderConfirmation::class, function (OrderConfirmation $mail) use ($order): bool {
            $body = $mail->render();

            return $mail->hasTo('cliente@example.com')
                && str_contains($body, 'RO44TEST0000000000000000')
                && str_contains($body, route('checkout.success', $order))
                && str_contains($body, 'Plată în așteptare')
                && ! str_contains($body, 'Importă chitanța');
        });
        $this->assertNotNull($order->fresh()->reminder_sent_at);
    }

    public function test_uploading_the_receipt_stops_the_pending_confirmation(): void
    {
        Mail::fake();

        $order = Order::factory()->create([
            'payment_method' => 'bonifico',
            'email' => 'cliente@example.com',
            'proof_uploaded_at' => now(),
        ]);
        $order->forceFill(['created_at' => now()->subMinutes(10)])->save();

        $this->artisan('orders:send-pending-confirmations')->assertSuccessful();

        Mail::assertNotSent(OrderConfirmation::class);
    }

    public function test_confirmation_page_returns_the_customer_to_the_home_page(): void
    {
        $order = Order::factory()->create();

        $this->get(route('checkout.thanks', $order))
            ->assertOk()
            ->assertSee('Comanda #'.$order->reference.' este înregistrată. Plata este în așteptare.', false)
            ->assertSee('Continuă cumpărăturile', false)
            ->assertSee(route('home'), false);
    }
}
