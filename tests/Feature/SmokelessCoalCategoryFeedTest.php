<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokelessCoalCategoryFeedTest extends TestCase
{
    use RefreshDatabase;

    public function test_import_creates_the_category_and_its_sixteen_products_priced_in_ron(): void
    {
        $this->artisan('catalog:import-smokeless-coal')->assertSuccessful();

        $category = Category::query()->where('slug', 'carbune-fara-fum')->firstOrFail();

        $this->assertSame(16, $category->products()->count());

        $brazier = Product::query()->where('slug', 'brazier-carbune-fara-fum-20-kg')->firstOrFail();
        $this->assertSame('94.16', $brazier->price);
        $this->assertSame('94.16', $brazier->regular_price);
        $this->assertSame(['unit_pricing_measure' => '20kg'], $brazier->getAttribute('attributes'));
    }

    public function test_import_is_idempotent(): void
    {
        $this->artisan('catalog:import-smokeless-coal')->assertSuccessful();
        $this->artisan('catalog:import-smokeless-coal')->assertSuccessful();

        $this->assertSame(16, Product::query()->count());
        $this->assertSame(4, Product::query()->where('slug', 'homefire-surcele-aprindere-superpak')->firstOrFail()->images()->count());
    }

    public function test_category_feed_lists_only_smokeless_coal_with_unit_pricing(): void
    {
        $this->artisan('catalog:import-smokeless-coal')->assertSuccessful();
        $pellets = Product::factory()->create([
            'category_id' => Category::factory()->create(['slug' => 'peleti-din-lemn'])->id,
            'slug' => 'peleti-not-in-coal-feed',
        ]);

        $response = $this->get(route('merchant.category-feed', 'carbune-fara-fum'));

        $response->assertOk();
        $xml = $response->getContent();
        $this->assertSame(16, substr_count($xml, '<item>'));
        $this->assertStringNotContainsString($pellets->slug, $xml);
        $this->assertStringContainsString('<g:price>94.16 RON</g:price>', $xml);
        $this->assertStringContainsString('<g:unit_pricing_measure>25kg</g:unit_pricing_measure>', $xml);
        $this->assertStringContainsString('<g:unit_pricing_measure>28ct</g:unit_pricing_measure>', $xml);
        $this->assertStringContainsString('<g:unit_pricing_base_measure>1ct</g:unit_pricing_base_measure>', $xml);
        $this->assertStringContainsString('<g:brand>Homefire</g:brand>', $xml);
        $this->assertStringContainsString('/wp-content/uploads/smokeless-coal/', $xml);
    }

    public function test_main_feed_excludes_the_smokeless_coal_category(): void
    {
        $this->artisan('catalog:import-smokeless-coal')->assertSuccessful();

        $xml = $this->get(route('merchant.feed'))->assertOk()->getContent();

        $this->assertStringNotContainsString('carbune-fara-fum', $xml);
        $this->assertStringNotContainsString('Brazier', $xml);
    }

    public function test_main_feed_output_is_identical_before_and_after_the_import(): void
    {
        Product::factory()->create([
            'category_id' => Category::factory()->create(['slug' => 'peleti-din-lemn'])->id,
            'slug' => 'peleti-existing-offer',
            'image' => 'wp-content/uploads/smokeless-coal/glow-briquettes-20kg-1.jpg',
        ]);
        $stripBuildDate = fn (string $xml) => preg_replace('#<lastBuildDate>.*?</lastBuildDate>#', '', $xml);

        $before = $stripBuildDate($this->get(route('merchant.feed'))->getContent());
        $this->artisan('catalog:import-smokeless-coal')->assertSuccessful();
        $after = $stripBuildDate($this->get(route('merchant.feed'))->getContent());

        $this->assertStringContainsString('peleti-existing-offer', $before);
        $this->assertSame($before, $after);
    }

    public function test_home_page_shows_the_smokeless_coal_section(): void
    {
        $this->artisan('catalog:import-smokeless-coal')->assertSuccessful();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('home-smokeless-coal', false)
            ->assertSee(route('category', 'carbune-fara-fum'), false)
            ->assertSee('cărbune fără fum – sac 20 kg')
            ->assertSeeInOrder([
                'class="elementor-element elementor-element-dc647f8 e-con e-atomic-element e-flexbox-base e-b8532f8 home-smokeless-coal"',
                'data-id="880fdb5"',
                'data-id="1c7f45d"',
                'data-id="dc647f8"',
            ], false);
    }

    public function test_unknown_category_feed_returns_not_found(): void
    {
        $this->get('/feed/peleti-din-lemn.xml')->assertNotFound();
    }
}
