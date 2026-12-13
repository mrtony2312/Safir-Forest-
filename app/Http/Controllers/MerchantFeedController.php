<?php

namespace App\Http\Controllers;

use App\Support\MerchantCatalog;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class MerchantFeedController extends Controller
{
    public function google(MerchantCatalog $catalog): Response
    {
        return $this->renderFeed($catalog, $catalog->feedListings(), (string) config('merchant.feed.title'));
    }

    public function category(MerchantCatalog $catalog, string $slug): Response
    {
        $feed = config('merchant.category_feeds.'.$slug);

        abort_if(! is_array($feed), 404);

        return $this->renderFeed($catalog, $catalog->categoryFeedListings($slug), (string) $feed['title']);
    }

    private function renderFeed(MerchantCatalog $catalog, Collection $items, string $feedTitle): Response
    {
        $xml = view('feeds.google-merchant', [
            'items' => $items,
            'shipping' => $catalog->shipping(),
            'updated' => now()->toAtomString(),
            'feedTitle' => $feedTitle,
            'feedDescription' => $catalog->purchaseTermsHtml(),
        ])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
