<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class MerchantCatalog
{
    /**
     * Main feed listings, without the categories that have their own feed.
     *
     * @return Collection<int, MerchantListing>
     */
    public function feedListings(): Collection
    {
        $separateCategorySlugs = array_keys(config('merchant.category_feeds', []));

        $products = Product::query()
            ->with(['category', 'images'])
            ->where(function (Builder $query) use ($separateCategorySlugs) {
                $query->whereNull('category_id')
                    ->orWhereDoesntHave('category', fn (Builder $category) => $category->whereIn('slug', $separateCategorySlugs));
            })
            ->orderBy('id')
            ->get();

        return $this->toListings($products);
    }

    /**
     * @return Collection<int, MerchantListing>
     */
    public function categoryFeedListings(string $categorySlug): Collection
    {
        $products = Product::query()
            ->with(['category', 'images'])
            ->whereHas('category', fn (Builder $category) => $category->where('slug', $categorySlug))
            ->orderBy('id')
            ->get();

        return $this->toListings($products);
    }

    /**
     * @param  Collection<int, Product>  $products
     * @return Collection<int, MerchantListing>
     */
    private function toListings(Collection $products): Collection
    {

        return $products
            ->map(fn (Product $product) => new MerchantListing($product))
            ->filter(function (MerchantListing $listing) {
                if ($listing->imageUrl() !== null) {
                    return true;
                }

                Log::channel('stack')->info('merchant.feed.excluded', [
                    'product_id' => $listing->product->id,
                    'sku' => $listing->product->sku,
                    'name' => $listing->product->name,
                    'reason' => 'missing_usable_image',
                ]);

                return false;
            })
            ->values();
    }

    /**
     * @return array{handling_min: int, handling_max: int, transit_min: int, transit_max: int, total_min: int, total_max: int, free: bool, country: string, price: string, currency: string, service: string}
     */
    public function shipping(): array
    {
        $shipping = config('merchant.shipping');

        return [
            'handling_min' => (int) $shipping['min_handling_time'],
            'handling_max' => (int) $shipping['max_handling_time'],
            'transit_min' => (int) $shipping['min_transit_time'],
            'transit_max' => (int) $shipping['max_transit_time'],
            'total_min' => (int) $shipping['min_total_days'],
            'total_max' => (int) $shipping['max_total_days'],
            'free' => (bool) $shipping['free'],
            'country' => (string) $shipping['country'],
            'price' => (string) $shipping['price'],
            'currency' => (string) config('merchant.market.currency'),
            'service' => (string) $shipping['service'],
        ];
    }

    /**
     * @return array{days: int|null, refunds_only_defective: bool, exchanges: bool, customer_pays_return_shipping: bool, applicable_country: string, return_policy_category: string, return_method: string, return_fees: string}
     */
    public function returns(): array
    {
        return config('merchant.returns');
    }

    public function purchaseTermsHtml(): string
    {
        $shipping = $this->shipping();
        $returns = $this->returns();
        $currencyNote = 'Preț cu TVA inclus.';

        $shippingLine = $shipping['free']
            ? 'Livrare gratuită în toată România.'
            : 'Livrare în '.$shipping['country'].'.';

        $handling = $shipping['handling_min'].'–'.$shipping['handling_max'].' zile lucrătoare';
        $transit = $shipping['transit_min'].'–'.$shipping['transit_max'].' zile lucrătoare';
        $total = $shipping['total_min'].'–'.$shipping['total_max'].' zile lucrătoare';

        $returnFees = $returns['refunds_only_defective']
            ? 'Rambursarea se face numai pentru produsele defecte sau deteriorate. Schimburile nu sunt acceptate.'
            : 'Retragere în '.$returns['days'].' zile de la livrare. Costul returului este în sarcina clientului, cu excepția produsului defect sau deteriorat. Fără taxă de restocare. Schimburile nu sunt acceptate.';

        return trim(implode(' ', [
            $currencyNote,
            $shippingLine,
            'Pregătirea comenzii, după confirmarea plății: '.$handling.'.',
            'Transport: '.$transit.'.',
            'Timp total orientativ, după confirmarea plății: '.$total.'.',
            $returnFees,
        ]));
    }
}
