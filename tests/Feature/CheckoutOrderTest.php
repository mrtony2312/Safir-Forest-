<?php

namespace Tests\Feature;

use App\Mail\PaymentProofReceived;
use App\Mail\PaymentProofSubmitted;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CheckoutOrderTest extends TestCase
{
    use RefreshDatabase;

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
            ]);

        $order = Order::query()->first();
        $this->assertNotNull($order);
        $this->assertSame(161.0, (float) $order->total);
        $this->assertSame('cliente@example.com', $order->email);
        $this->assertSame('pending', $order->status);
        $this->assertCount(1, $order->items);
        $this->assertSame(2, (int) $order->items->first()->quantity);

        $response->assertRedirect(route('checkout.success', $order));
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
            ->assertSee('ph-checkout__mobile-bar', false)
            ->assertSee('data-checkout-submit', false)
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
        ]);

        $this->post(route('checkout.proof', $order), [
            'proof' => UploadedFile::fake()->create('dovada.pdf', 120, 'application/pdf'),
        ])->assertRedirect(route('checkout.success', $order))
            ->assertSessionHas('proof_sent');

        Mail::assertSent(PaymentProofSubmitted::class, function (PaymentProofSubmitted $mail): bool {
            return $mail->hasTo('shop@example.com')
                && $mail->proofName === 'dovada.pdf'
                && count($mail->attachments()) === 1;
        });
        Mail::assertSent(PaymentProofReceived::class, function (PaymentProofReceived $mail): bool {
            return $mail->hasTo('cliente@example.com');
        });
        $this->assertNotEmpty(Storage::disk('local')->allFiles('payment-proofs'));
    }
}
