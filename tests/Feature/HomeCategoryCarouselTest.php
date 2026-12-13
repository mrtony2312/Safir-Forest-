<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeCategoryCarouselTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_the_scrolling_band_below_the_hero(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder([
                'data-id="e380e9f"',
                'class="sf-marquee"',
                'Livrare gratuită în România',
                'Cărbune fără fum',
            ], false);
    }

    public function test_category_carousel_lists_categories_in_home_order_with_product_counts(): void
    {
        $firewood = Category::factory()->create(['name' => 'Lemn de foc', 'slug' => 'lemn-de-foc']);
        $pellets = Category::factory()->create(['name' => 'Peleti din lemn', 'slug' => 'peleti-din-lemn']);
        $coal = Category::factory()->create(['name' => 'Cărbune fără fum', 'slug' => 'carbune-fara-fum']);
        Category::factory()->create(['name' => 'Categorie goală', 'slug' => 'categorie-goala']);

        Product::factory()->count(3)->for($firewood)->create();
        Product::factory()->count(12)->for($pellets)->create();
        Product::factory()->count(16)->for($coal)->create();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('CATEGORIILE NOASTRE')
            ->assertSee(route('shop'), false)
            ->assertDontSee('Categorie goală')
            ->assertSeeInOrder([
                'class="sf-marquee"',
                'class="sf-cats"',
                route('category', 'carbune-fara-fum'),
                '<span class="sf-cate__count">16</span>',
                route('category', 'peleti-din-lemn'),
                '<span class="sf-cate__count">12</span>',
                route('category', 'lemn-de-foc'),
                '<span class="sf-cate__count">03</span>',
            ], false);
    }
}
