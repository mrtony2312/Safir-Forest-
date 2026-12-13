<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string}>
     */
    public static function legalPageSlugs(): array
    {
        return [
            'terms' => ['termeni-si-conditii'],
            'returns' => ['returnari-si-rambursari'],
            'shipping' => ['expediere-si-livrare'],
            'privacy' => ['confidentialitate'],
            'legal notice' => ['note-legale'],
            'payment' => ['metode-de-plata'],
        ];
    }

    #[DataProvider('legalPageSlugs')]
    public function test_legal_page_uses_the_legal_layout_with_company_details_and_help(string $slug): void
    {
        $this->get(route('page', $slug))
            ->assertOk()
            ->assertSee('legal-hero', false)
            ->assertSee('Ultima actualizare: 12 decembrie 2026')
            ->assertSee('Documente legale')
            ->assertSee('href="tel:+40758277399"', false)
            ->assertSee('https://anpc.ro/ce-este-sal/', false)
            ->assertDontSee('data-elementor-type="wp-page"', false);
    }

    public function test_table_of_contents_links_to_each_section(): void
    {
        $this->get(route('page', 'termeni-si-conditii'))
            ->assertOk()
            ->assertSee('Cuprins')
            ->assertSee('href="#garantie"', false)
            ->assertSee('<h2 id="garantie">8. Garanția de conformitate</h2>', false);
    }

    public function test_returns_page_includes_the_statutory_withdrawal_form(): void
    {
        $this->get(route('page', 'returnari-si-rambursari'))
            ->assertOk()
            ->assertSee('Formular-tip de retragere')
            ->assertSee('Anexa nr. 1 la OUG nr. 34/2014');
    }

    public function test_privacy_page_lists_only_the_cookies_actually_set(): void
    {
        $this->get(route('page', 'confidentialitate'))
            ->assertOk()
            ->assertSee((string) config('session.cookie'))
            ->assertSee('XSRF-TOKEN')
            ->assertSee('ANSPDCP')
            ->assertDontSee('Nu publicăm avize inventate');
    }

    public function test_non_legal_page_keeps_the_standard_layout(): void
    {
        $this->get(route('page', 'despre-noi'))
            ->assertOk()
            ->assertDontSee('legal-hero', false);
    }
}
