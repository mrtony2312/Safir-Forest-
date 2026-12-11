<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MobileCategoryMenuLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_mobile_menu_uses_romanian_category_slugs(): void
    {
        Category::factory()->create(['slug' => 'peleti-din-lemn', 'name' => 'Peleți']);
        Category::factory()->create(['slug' => 'sobe-pe-peleti', 'name' => 'Sobe']);
        Category::factory()->create(['slug' => 'lemn-de-foc', 'name' => 'Lemn']);
        Category::factory()->create(['slug' => 'brichete-din-lemn', 'name' => 'Brichete']);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee(route('category', 'peleti-din-lemn'), false);
        $response->assertSee(route('category', 'sobe-pe-peleti'), false);
        $response->assertSee(route('category', 'lemn-de-foc'), false);
        $response->assertSee(route('category', 'brichete-din-lemn'), false);
        $response->assertDontSee('/categoria-prodotto/pellet-di-legno/', false);
        $response->assertDontSee('/categoria-prodotto/stufe-a-pellet/', false);
        $response->assertDontSee('/categoria-prodotto/legna-da-ardere/', false);
        $response->assertDontSee('/categoria-prodotto/bricchetti-di-legno/', false);
    }
}
