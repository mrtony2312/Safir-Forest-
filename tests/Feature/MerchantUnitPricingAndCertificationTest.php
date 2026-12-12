<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Support\MerchantListing;
use App\Support\MerchantUnitPricing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MerchantUnitPricingAndCertificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_unit_pricing_is_derived_from_explicit_kilogram_totals(): void
    {
        $category = Category::factory()->create(['slug' => 'peleti-din-lemn']);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Ecopower Peleți – palet cu 65 saci de 15 kg',
            'slug' => 'ecopower-unit-test',
        ]);

        $this->assertSame([
            'measure' => '975kg',
            'base' => '1kg',
        ], MerchantUnitPricing::forProduct($product));
    }

    public function test_unit_pricing_uses_rm_as_cubic_meters_for_firewood(): void
    {
        $category = Category::factory()->create(['slug' => 'lemn-de-foc']);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Lemn de foc de fag 50 cm – 1 RM pe palet | uscat în cameră',
            'slug' => 'fag-rm-unit-test',
        ]);

        $this->assertSame([
            'measure' => '1cbm',
            'base' => '1cbm',
        ], MerchantUnitPricing::forProduct($product));
    }

    public function test_feed_emits_unit_pricing_and_eprel_certification_for_romania(): void
    {
        $image = 'wp-content/uploads/2026/08/s-l1600-1.webp';
        if (! is_file(public_path($image))) {
            $this->markTestSkipped('Product image fixture is not present.');
        }

        $fuelCategory = Category::factory()->create(['slug' => 'peleti-din-lemn', 'name' => 'Peleți']);
        $stoveCategory = Category::factory()->create(['slug' => 'sobe-pe-peleti', 'name' => 'Sobe']);

        Product::factory()->create([
            'category_id' => $fuelCategory->id,
            'name' => 'Ecopower Peleți – palet cu 65 saci de 15 kg',
            'slug' => 'ecopower-feed-unit',
            'brand' => 'Ecopower',
            'price' => 1400,
            'regular_price' => 1400,
            'image' => $image,
            'in_stock' => true,
        ]);

        Product::factory()->create([
            'category_id' => $stoveCategory->id,
            'name' => 'MCZ Stream Comfort Air 12 UP! sobă pe peleți',
            'slug' => 'mcz-stream-comfort-air-12-up-soba-pe-peleti-otel-sau-piatra-naturala',
            'brand' => 'MCZ',
            'price' => 1200,
            'regular_price' => 1200,
            'image' => $image,
            'description' => 'Classe di efficienza energetica: A+',
            'energy_efficiency_class' => 'A+',
            'in_stock' => true,
        ]);

        config([
            'merchant.confirmed_eprel.mcz-stream-comfort-air-12-up-soba-pe-peleti-otel-sau-piatra-naturala' => '1613144',
            'merchant.confirmed_eprel.mcz-ego-comfort-air-10-m3-soba-pe-peleti-otel-canalizabila' => '1613113',
        ]);

        Product::factory()->create([
            'category_id' => $stoveCategory->id,
            'name' => 'MCZ Ego Comfort Air 10 M3 sobă pe peleți',
            'slug' => 'mcz-ego-comfort-air-10-m3-soba-pe-peleti-otel-canalizabila',
            'brand' => 'MCZ',
            'price' => 1100,
            'regular_price' => 1100,
            'image' => $image,
            'energy_efficiency_class' => 'A+',
            'in_stock' => true,
        ]);

        $response = $this->get(route('merchant.feed'));

        $response->assertOk();
        $response->assertSee('<g:unit_pricing_measure>975kg</g:unit_pricing_measure>', false);
        $response->assertSee('<g:unit_pricing_base_measure>1kg</g:unit_pricing_base_measure>', false);
        $response->assertSee('<g:certification_authority>EC</g:certification_authority>', false);
        $response->assertSee('<g:certification_name>EPREL</g:certification_name>', false);
        $response->assertSee('<g:certification_code>1613144</g:certification_code>', false);
        $response->assertSee('<g:certification_code>1613113</g:certification_code>', false);
        $response->assertDontSee('<g:energy_efficiency_class>', false);
    }

    public function test_listing_prefers_image_without_shipping_overlay_token(): void
    {
        $clean = 'wp-content/uploads/2026/08/s-l1600-1.webp';
        $overlay = 'wp-content/uploads/2026/05/demo-kombo-mit-versand.webp';
        if (! is_file(public_path($clean))) {
            $this->markTestSkipped('Product image fixture is not present.');
        }

        @mkdir(dirname(public_path($overlay)), 0777, true);
        if (! is_file(public_path($overlay))) {
            copy(public_path($clean), public_path($overlay));
        }

        $product = Product::factory()->create([
            'name' => 'Biber peleti test overlay',
            'slug' => 'biber-overlay-test',
            'image' => $overlay,
        ]);
        $product->images()->create(['path' => $clean, 'sort_order' => 1]);
        $product->load('images');

        $listing = new MerchantListing($product);

        $this->assertStringContainsString('s-l1600-1.webp', (string) $listing->imageUrl());
        $this->assertStringNotContainsString('mit-versand', (string) $listing->imageUrl());
    }
}
