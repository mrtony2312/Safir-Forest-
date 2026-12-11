<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchAccentInsensitiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_search_matches_names_without_diacritics(): void
    {
        $category = Category::factory()->create(['slug' => 'peleti-din-lemn']);
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Ecopower Peleți – palet cu 65 saci',
            'slug' => 'ecopower-peleti-test',
        ]);
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'MCZ sobă pe peleți Comfort',
            'slug' => 'mcz-soba-test',
        ]);
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Brichete fag Nestro',
            'slug' => 'brichete-fag-test',
        ]);

        $response = $this->get(route('shop', ['s' => 'peleti']));

        $response->assertOk();
        $response->assertSee('Ecopower Peleți', false);
        $response->assertSee('MCZ sobă pe peleți', false);
        $response->assertDontSee('Brichete fag Nestro', false);
    }

    public function test_shop_search_matches_brand_without_accents(): void
    {
        $category = Category::factory()->create(['slug' => 'peleti-din-lemn']);
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Ecopower Peleți – palet',
            'slug' => 'ecopower-only',
        ]);

        $response = $this->get(route('shop', ['s' => 'ecopower']));

        $response->assertOk();
        $response->assertSee('Ecopower Peleți', false);
    }
}
