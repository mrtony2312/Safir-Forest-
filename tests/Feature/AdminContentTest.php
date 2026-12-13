<?php

namespace Tests\Feature;

use App\Mail\OrderConfirmation;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_customer_cannot_open_the_editor(): void
    {
        $this->get(route('admin.edit'))
            ->assertRedirect(route('admin.login'));

        $customer = User::factory()->create(['is_admin' => false]);

        $this->actingAs($customer)
            ->get(route('admin.edit'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_sign_in_and_change_the_payment_texts(): void
    {
        $this->post(route('admin.login.submit'), [
            'email' => 'admin@rizzochristian.com',
            'password' => 'admin@23',
        ])->assertRedirect(route('admin.edit'));

        $this->get(route('admin.edit'))
            ->assertOk()
            ->assertSee('Compte bancaire', false)
            ->assertSee('Message de paiement', false)
            ->assertSee('IBAN / numéro de compte', false)
            ->assertDontSee('Langue affichée', false)
            ->assertDontSee('Titre du récapitulatif', false)
            ->assertDontSee('Colonne produit', false);

        $this->post(route('admin.update'), [
            'locale' => 'it',
            'values' => [
                ['key' => 'bank.message_html', 'value' => '<script>alert(1)</script><p>Pagamento personalizzato.</p>'],
                ['key' => 'bank.holder', 'value' => 'Nuovo Titolare'],
                ['key' => 'bank.iban', 'value' => 'RO49AAAA1B31007593840000'],
                ['key' => 'bank.bic', 'value' => 'UGBIROBU'],
                ['key' => 'bank.bank', 'value' => 'Garanti BBVA'],
                ['key' => 'bank.currency', 'value' => 'RON'],
            ],
        ])->assertRedirect(route('admin.edit', ['locale' => 'it']));

        $order = Order::factory()->create();

        $this->get(route('checkout.success', $order))
            ->assertOk()
            ->assertSee('Mulțumim. Comanda ta a fost înregistrată.', false)
            ->assertSee('Rezumatul comenzii', false)
            ->assertSee('Pagamento personalizzato.', false)
            ->assertDontSee('alert(1)', false)
            ->assertSee('Nuovo Titolare', false)
            ->assertSee('RO49AAAA1B31007593840000', false)
            ->assertSee('Cod SWIFT', false)
            ->assertSee('UGBIROBU', false)
            ->assertSee('Bancă', false)
            ->assertSee('Garanti BBVA', false)
            ->assertSee('Monedă', false)
            ->assertSee('RON', false)
            ->assertSee('Cum faci transferul bancar', false)
            ->assertDontSee('IT09Q3608105138217896017932', false);

        $this->post(route('admin.update'), [
            'locale' => 'it',
            'values' => [
                ['key' => 'bank.show_on_confirmation', 'value' => '1'],
            ],
        ])->assertRedirect(route('admin.edit', ['locale' => 'it']));

        $this->get(route('checkout.success', $order))
            ->assertOk()
            ->assertSee('Nuovo Titolare', false)
            ->assertSee('RO49AAAA1B31007593840000', false);

        $this->get('/metode-de-plata')
            ->assertOk()
            ->assertSee('Pagamento personalizzato.', false)
            ->assertSee('Nuovo Titolare', false);

        $mail = (new OrderConfirmation($order->fresh()))->render();
        $this->assertStringContainsString('RO49AAAA1B31007593840000', $mail);
        $this->assertStringContainsString(route('checkout.success', $order), $mail);
        $this->assertStringNotContainsString('Nuovo Titolare', $mail);
    }

    public function test_admin_can_remove_the_bank_details_from_every_page(): void
    {
        $admin = User::query()->where('email', 'admin@rizzochristian.com')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('admin.bank.destroy'))
            ->assertRedirect(route('admin.edit'));

        $this->get('/metode-de-plata')
            ->assertOk()
            ->assertDontSee('IT09Q3608105138217896017932', false)
            ->assertDontSee('Licari Alessia', false);

        $order = Order::factory()->create();

        $this->get(route('checkout.success', $order))
            ->assertOk()
            ->assertSee('Transfer bancar în avans', false)
            ->assertDontSee('IT09Q3608105138217896017932', false);

        $mail = (new OrderConfirmation($order))->render();
        $this->assertStringNotContainsString('IT09Q3608105138217896017932', $mail);
    }

    public function test_unknown_locale_is_rejected(): void
    {
        $admin = User::query()->where('email', 'admin@rizzochristian.com')->firstOrFail();

        $this->actingAs($admin)
            ->from(route('admin.edit'))
            ->post(route('admin.update'), [
                'locale' => 'fr',
                'values' => [
                    ['key' => 'bank.holder', 'value' => 'Altro nome'],
                ],
            ])
            ->assertRedirect(route('admin.edit'))
            ->assertSessionHasErrors('locale');
    }
}
