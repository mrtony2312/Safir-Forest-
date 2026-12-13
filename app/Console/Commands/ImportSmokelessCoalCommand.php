<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

#[Signature('catalog:import-smokeless-coal {--rate= : GBP to RON rate (defaults to merchant.smokeless_coal_import.gbp_to_ron_rate)}')]
#[Description('Create or update the "Cărbune fără fum" category and its products from database/data/smokeless-coal.json')]
class ImportSmokelessCoalCommand extends Command
{
    public function handle(): int
    {
        $path = database_path('data/'.config('merchant.smokeless_coal_import.data_file'));
        $rate = (float) ($this->option('rate') ?: config('merchant.smokeless_coal_import.gbp_to_ron_rate'));

        if (! File::exists($path) || $rate <= 0) {
            $this->error('Missing data file or invalid GBP to RON rate.');

            return self::FAILURE;
        }

        /** @var array{category: array{name: string, slug: string, description: string, image: string}, products: list<array{slug: string, name: string, brand: ?string, price_gbp: float, unit_pricing_measure: ?string, in_stock: bool, short_description: string, description: string, images: list<string>}>} $data */
        $data = json_decode(File::get($path), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($data, $rate) {
            $category = Category::query()->updateOrCreate(
                ['slug' => $data['category']['slug']],
                [
                    'name' => $data['category']['name'],
                    'description' => $data['category']['description'],
                    'image' => $data['category']['image'],
                ],
            );

            foreach ($data['products'] as $item) {
                $price = round($item['price_gbp'] * $rate, 2);

                $product = Product::query()->updateOrCreate(
                    ['slug' => $item['slug']],
                    [
                        'category_id' => $category->id,
                        'name' => $item['name'],
                        'brand' => $item['brand'],
                        'price' => $price,
                        'regular_price' => $price,
                        'short_description' => $item['short_description'],
                        'description' => $item['description'],
                        'attributes' => $item['unit_pricing_measure'] ? ['unit_pricing_measure' => $item['unit_pricing_measure']] : [],
                        'image' => $item['images'][0] ?? null,
                        'in_stock' => $item['in_stock'],
                    ],
                );

                $product->images()->delete();

                foreach ($item['images'] as $sortOrder => $image) {
                    ProductImage::query()->create([
                        'product_id' => $product->id,
                        'path' => $image,
                        'sort_order' => $sortOrder,
                    ]);
                }

                $this->line(sprintf('%-60s %8.2f RON', $item['name'], $price));
            }
        });

        $this->info(count($data['products']).' products imported into "'.$data['category']['name'].'".');

        return self::SUCCESS;
    }
}
