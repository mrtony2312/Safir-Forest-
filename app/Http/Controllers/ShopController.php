<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function home(): View
    {
        $categories = Category::orderBy('name')->get();
        $featured = Product::with('category')->latest()->take(8)->get();

        $byCategory = fn (string $slug) => Product::with('category')
            ->whereHas('category', fn ($q) => $q->where('slug', $slug))
            ->latest()->take(8)->get();

        $pelletofenProducts = $byCategory('sobe-pe-peleti');
        $holzpelletsProducts = $byCategory('peleti-din-lemn');
        $brennholzProducts = $byCategory('lemn-de-foc');
        $smokelessCoalProducts = $byCategory('carbune-fara-fum');

        $homeCategoryOrder = ['carbune-fara-fum', 'peleti-din-lemn', 'sobe-pe-peleti', 'lemn-de-foc', 'brichete-din-lemn'];
        $homeCategories = Category::query()
            ->withCount('products')
            ->with(['products' => fn ($query) => $query->latest()->limit(1)])
            ->get()
            ->filter(fn (Category $category) => $category->products_count > 0)
            ->sortBy(function (Category $category) use ($homeCategoryOrder): int {
                $position = array_search($category->slug, $homeCategoryOrder, true);

                return $position === false ? PHP_INT_MAX : $position;
            })
            ->values();

        return view('home', compact(
            'categories', 'featured',
            'pelletofenProducts', 'holzpelletsProducts', 'brennholzProducts', 'smokelessCoalProducts',
            'homeCategories'
        ));
    }

    public function shop(Request $request): View|JsonResponse
    {
        $query = Product::with('category');

        $search = trim((string) ($request->input('s') ?: $request->input('search') ?: ''));
        if ($search !== '') {
            $this->applyAccentInsensitiveNameSearch($query, $search);
        }

        $rawCats = $request->input('product_cat', []);
        if (! is_array($rawCats)) {
            $rawCats = [$rawCats];
        }
        $selectedCategories = array_values(array_filter(
            array_map('strval', $rawCats),
            fn (string $slug) => $slug !== '' && $slug !== '0'
        ));
        if ($selectedCategories) {
            $query->whereHas('category', fn ($q) => $q->whereIn('slug', $selectedCategories));
        }

        $this->applyPriceAndSort($query, $request);

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('products')->orderBy('name')->get();

        if ($request->ajax() || $request->wantsJson()) {
            return $this->catalogAjaxResponse($products, null);
        }

        return view('shop', compact('products', 'categories', 'selectedCategories'));
    }

    public function category(Request $request, string $slug): View|JsonResponse
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $query = Product::with('category')->where('category_id', $category->id);
        $this->applyPriceAndSort($query, $request);

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('products')->orderBy('name')->get();

        if ($request->ajax() || $request->wantsJson()) {
            return $this->catalogAjaxResponse($products, $category);
        }

        return view('category', compact('category', 'products', 'categories'));
    }

    protected function catalogAjaxResponse($products, ?Category $category): JsonResponse
    {
        $total = $products->total();

        return response()->json([
            'success' => true,
            'count_html' => $total > 0
                ? $total.' '.__('risultati')
                : '0 '.__('risultati'),
            'products_html' => view('partials.catalog-products', compact('products'))->render(),
            'activated_html' => view('partials.catalog-activated-filters', [
                'category' => $category,
                'categories' => Category::withCount('products')->orderBy('name')->get(),
                'selectedCategories' => $category ? [] : array_values(array_filter(
                    array_map('strval', (array) request('product_cat', [])),
                    fn (string $slug) => $slug !== '' && $slug !== '0'
                )),
            ])->render(),
            'total' => $total,
        ]);
    }

    /**
     * Match product names ignoring Romanian/Italian diacritics (e.g. peleti → Peleți).
     */
    protected function applyAccentInsensitiveNameSearch($query, string $search): void
    {
        $normalized = $this->normalizeSearchText($search);
        if ($normalized === '') {
            return;
        }

        $foldedName = $this->accentFoldSqlExpression('name');
        $query->whereRaw('LOWER('.$foldedName.') LIKE ?', ['%'.$normalized.'%']);
    }

    protected function normalizeSearchText(string $value): string
    {
        return mb_strtolower(strtr($value, $this->diacriticMap()), 'UTF-8');
    }

    /**
     * @return array<string, string>
     */
    protected function diacriticMap(): array
    {
        return [
            'ă' => 'a', 'â' => 'a', 'á' => 'a', 'à' => 'a', 'ã' => 'a',
            'Ă' => 'a', 'Â' => 'a', 'Á' => 'a', 'À' => 'a', 'Ã' => 'a',
            'î' => 'i', 'í' => 'i', 'ì' => 'i', 'ï' => 'i',
            'Î' => 'i', 'Í' => 'i', 'Ì' => 'i', 'Ï' => 'i',
            'ș' => 's', 'ş' => 's', 'Ș' => 's', 'Ş' => 's',
            'ț' => 't', 'ţ' => 't', 'Ț' => 't', 'Ţ' => 't',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'É' => 'e', 'È' => 'e', 'Ê' => 'e', 'Ë' => 'e',
            'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'ö' => 'o',
            'Ó' => 'o', 'Ò' => 'o', 'Ô' => 'o', 'Ö' => 'o',
            'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'Ú' => 'u', 'Ù' => 'u', 'Û' => 'u', 'Ü' => 'u',
            'ç' => 'c', 'Ç' => 'c',
            'ñ' => 'n', 'Ñ' => 'n',
        ];
    }

    protected function accentFoldSqlExpression(string $column): string
    {
        $expression = $column;

        foreach ($this->diacriticMap() as $from => $to) {
            $expression = 'REPLACE('.$expression.', '.$this->quoteSqlLiteral($from).', '.$this->quoteSqlLiteral($to).')';
        }

        return $expression;
    }

    protected function quoteSqlLiteral(string $value): string
    {
        return "'".str_replace("'", "''", $value)."'";
    }

    protected function applyPriceAndSort($query, Request $request): void
    {
        $ranges = array_values(array_filter((array) $request->input('price_range', [])));

        if ($ranges) {
            $query->where(function ($q) use ($ranges) {
                foreach ($ranges as $range) {
                    [$min, $max] = array_pad(explode('-', (string) $range), 2, null);
                    $q->orWhere(function ($sub) use ($min, $max) {
                        if ($min !== null && $min !== '') {
                            $sub->where('price', '>=', (float) $min);
                        }
                        if ($max !== null && $max !== '') {
                            $sub->where('price', '<=', (float) $max);
                        }
                    });
                }
            });
        } else {
            if ($request->filled('min_price')) {
                $query->where('price', '>=', (float) $request->input('min_price'));
            }

            if ($request->filled('max_price')) {
                $query->where('price', '<=', (float) $request->input('max_price'));
            }
        }

        match ($request->input('orderby')) {
            'price' => $query->orderBy('price'),
            'price-desc' => $query->orderByDesc('price'),
            'date' => $query->latest(),
            default => $query->orderBy('name'),
        };
    }

    public function product(string $slug): View|RedirectResponse
    {
        if ($redirect = $this->redirectLegacyProductSlug($slug, 'product')) {
            return $redirect;
        }

        $product = Product::with(['category', 'images'])->where('slug', $slug)->firstOrFail();
        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)->take(4)->get();

        return view('product', compact('product', 'related'));
    }

    public function quickview(string $slug): View|RedirectResponse
    {
        if ($redirect = $this->redirectLegacyProductSlug($slug, 'product.quickview')) {
            return $redirect;
        }

        $product = Product::with('category')->where('slug', $slug)->firstOrFail();

        return view('partials.quick-view', compact('product'));
    }

    private function redirectLegacyProductSlug(string $slug, string $route): ?RedirectResponse
    {
        $target = [
            'pellet-di-qualita-primex-premium-990-kg' => 'pellet-di-qualita-primex-premium-975-kg',
        ][$slug] ?? null;

        if ($target === null) {
            return null;
        }

        return redirect()->route($route, $target, 301);
    }
}
