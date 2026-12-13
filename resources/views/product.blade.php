@extends('layouts.app')

@section('title', $product->name.' - Safir Forest')
@section('body_class', 'single single-product postid-'.$product->id.' woocommerce woocommerce-page theme-motta no-sidebar elementor-default elementor-kit-8')

@section('content')
@include('partials.product-schema')

@php
    $brand = (new \App\Support\MerchantListing($product))->brand();
    $energyClass = (new \App\Support\MerchantListing($product))->energyEfficiencyClass();
    $discount = ($product->isOnSale() && (float) $product->regular_price > 0)
        ? (int) round(((float) $product->regular_price - (float) $product->price) / (float) $product->regular_price * 100)
        : 0;
    $gallery = $product->images;
    $imageUrls = $gallery
        ->map(function ($image) use ($product) {
            $path = ltrim(str_replace('\\', '/', (string) ($image->path ?? '')), '/');
            if ($path !== '' && is_file(public_path($path)) && filesize(public_path($path)) > 0) {
                return asset($path);
            }

            return null;
        })
        ->filter()
        ->values();
    if ($imageUrls->isEmpty()) {
        $imageUrls = collect([$product->imageUrl()]);
    }
@endphp

<div id="site-content" class="site-content">
    <div class="sf-pdp">
        <div class="sf-pdp__crumb">
            <div class="sf-container">
                <ul class="sf-pdp__breadcrumb">
                    <li><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
                    <li><span class="sf-pdp__dot"></span></li>
                    @if ($product->category)
                        <li><a href="{{ route('category', $product->category->slug) }}">{{ $product->category->name }}</a></li>
                        <li><span class="sf-pdp__dot"></span></li>
                    @endif
                    <li class="is-current">{{ $product->name }}</li>
                </ul>
            </div>
        </div>

        <section class="sf-pdp__main">
            <div class="sf-container">
                <div class="sf-pdp__grid">
                    <div class="sf-pdp__media">
                        <div class="sf-pdp__gallery">
                            <div class="sf-pdp-main">
                                <img id="sf-pdp-photo" src="{{ $imageUrls->first() }}" width="538" height="670" alt="{{ $product->name }}" fetchpriority="high">
                            </div>
                            @if ($imageUrls->count() > 1)
                                <div class="sf-pdp-thumbs">
                                    @foreach ($imageUrls as $url)
                                        <button type="button" class="sf-pdp__thumb {{ $loop->first ? 'is-active' : '' }}" data-full="{{ $url }}">
                                            <img src="{{ $url }}" width="105" height="130" alt="{{ $product->name }}" loading="lazy">
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="sf-pdp__info">
                        @if ($brand)
                            <p class="sf-pdp__badge">{{ $brand }}</p>
                        @endif
                        <h1 class="sf-pdp__name">{{ $product->name }}</h1>
                        <div class="sf-pdp__price">
                            <span class="sf-pdp__price-now">lei {{ number_format((float) $product->price, 2) }}</span>
                            @if ($product->isOnSale())
                                <span class="sf-pdp__price-old">lei {{ number_format((float) $product->regular_price, 2) }}</span>
                                @if ($discount > 0)
                                    <span class="sf-pdp__sale">-{{ $discount }}%</span>
                                @endif
                            @endif
                            <span class="sf-pdp__stock {{ $product->in_stock ? 'is-in' : 'is-out' }}">{{ $product->in_stock ? __('Disponibile') : __('Esaurito') }}</span>
                        </div>
                        @if ($energyClass)
                            <p class="sf-pdp__meta">{{ __('Classe di efficienza energetica:') }} {{ $energyClass }}</p>
                        @endif
                        <p class="sf-pdp__shipping">
                            <a href="{{ url('/expediere-si-livrare') }}">{{ __('Spedizione e consegna') }}</a>
                            {{ __('gratuita in Romania.') }}
                        </p>
                        @if ($product->short_description)
                            <div class="sf-pdp__excerpt">{{ strip_tags($product->short_description) }}</div>
                        @endif

                        @if ($product->in_stock)
                            <form id="sf-pdp-cart" class="sf-pdp__buy" action="{{ route('cart.add', $product) }}" method="post">
                                @csrf
                                <div class="sf-pdp__actions">
                                    <div class="sf-pdp__qty">
                                        <button type="button" class="qty-btn qty-btn--minus" aria-label="{{ __('Diminuisci quantità') }}">−</button>
                                        <input id="sf-pdp-qty" class="sf-pdp__qty-input" type="number" name="quantity" value="1" min="1" inputmode="numeric">
                                        <button type="button" class="qty-btn qty-btn--plus" aria-label="{{ __('Aumenta quantità') }}">+</button>
                                    </div>
                                    <button type="submit" name="add-to-cart" value="{{ $product->id }}" class="sf-pdp__atc">{{ __('Aggiungi al carrello') }}</button>
                                </div>
                                <button type="submit" formaction="{{ route('cart.add', $product) }}" name="buy-now" value="1" class="sf-pdp__buy-now">{{ __('Acquista ora') }}</button>
                            </form>
                        @else
                            <p class="sf-pdp__unavailable">{{ __('Questo articolo non è attualmente disponibile all’acquisto.') }}</p>
                        @endif

                        <div class="sf-pdp__delivery">
                            <div class="sf-pdp__delivery-item">
                                <svg class="sf-pdp__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6.5h11v9H3z" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M14 9h4.2L21 12.2V15.5h-7z" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="7" cy="17.5" r="1.6" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="17" cy="17.5" r="1.6" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
                                <p>{{ __('Tempo di consegna stimato:') }} <strong>{{ __('3–6 giorni lavorativi dopo la conferma del pagamento') }}</strong></p>
                            </div>
                            <span class="sf-pdp__delivery-line"></span>
                            <div class="sf-pdp__delivery-item">
                                <svg class="sf-pdp__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8.5 12 4.5l8 4v9l-8 4-8-4z" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M12 12.5v9M4.2 8.7 12 12.5l7.8-3.8" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
                                <p><strong>{{ __('Spedizione gratuita') }}</strong> {{ __('su tutti gli ordini in Romania.') }}</p>
                            </div>
                        </div>

                        <div class="sf-pdp__terms">@include('partials.purchase-terms')</div>

                        <a href="{{ route('wishlist.toggle', $product) }}" class="sf-pdp__wish wishlist-toggle {{ auth()->check() && auth()->user()->favorites()->where('product_id', $product->id)->exists() ? 'is-active' : '' }}" data-url="{{ route('wishlist.toggle', $product) }}" data-product_id="{{ $product->id }}">{{ __('Lista desideri') }}</a>

                        <div class="sf-pdp__accordion">
                            <details>
                                <summary>{{ __('Descrizione') }}</summary>
                                <div class="sf-pdp__acc-body">@include('partials.product-description')</div>
                            </details>
                            <details>
                                <summary>{{ __('Politica di reso') }}</summary>
                                <div class="sf-pdp__acc-body">
                                    <p>{{ __('Puoi recedere entro 14 giorni dalla consegna. Il costo del reso è a carico del cliente, salvo prodotto difettoso o danneggiato.') }}</p>
                                    <p><a href="{{ url('/returnari-si-rambursari') }}">{{ __('Reso entro 14 giorni') }}</a></p>
                                </div>
                            </details>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if ($product->in_stock)
            <div class="sf-pdp-sticky" data-sf-sticky>
                <div class="sf-container">
                    <div class="sf-pdp-sticky__row">
                        <div class="sf-pdp-sticky__product">
                            <img src="{{ $imageUrls->first() }}" width="72" height="72" alt="{{ $product->name }}">
                            <p>{{ $product->name }}</p>
                        </div>
                        <div class="sf-pdp-sticky__actions">
                            <div class="sf-pdp__qty">
                                <button type="button" data-sf-qty="minus" aria-label="{{ __('Diminuisci quantità') }}">−</button>
                                <span class="sf-pdp-sticky__qty-value">1</span>
                                <button type="button" data-sf-qty="plus" aria-label="{{ __('Aumenta quantità') }}">+</button>
                            </div>
                            <button type="submit" form="sf-pdp-cart" name="add-to-cart" value="{{ $product->id }}" class="sf-pdp__atc">{{ __('Aggiungi al carrello') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($related->isNotEmpty())
            <section class="sf-pdp__related">
                <div class="sf-container">
                    <h2 class="sf-pdp__related-title">{{ __('Prodotti simili') }}</h2>
                    <ul class="products product-card-layout-4 columns-4 mobile-col-2 mobile-featured-icons--load mobile-show-atc">
                        @foreach ($related as $relatedProduct)
                            <x-product-card-wc :product="$relatedProduct" />
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif
    </div>
</div>
@endsection

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="{{ asset('css/product-omniva.css') }}?ver=8">
@endpush

@push('scripts')
    <script>
        (function () {
            var photo = document.getElementById('sf-pdp-photo');
            document.querySelectorAll('.sf-pdp__thumb').forEach(function (button) {
                button.addEventListener('click', function () {
                    if (!photo) {
                        return;
                    }
                    photo.src = button.dataset.full;
                    document.querySelectorAll('.sf-pdp__thumb').forEach(function (item) {
                        item.classList.toggle('is-active', item === button);
                    });
                });
            });

            var qty = document.getElementById('sf-pdp-qty');
            var qtyLabel = document.querySelector('.sf-pdp-sticky__qty-value');
            var sticky = document.querySelector('[data-sf-sticky]');
            var anchor = document.querySelector('.sf-pdp__buy');

            if (qty && qtyLabel) {
                var paintQty = function () {
                    qtyLabel.textContent = qty.value;
                };
                qty.addEventListener('change', paintQty);
                document.querySelectorAll('[data-sf-qty]').forEach(function (button) {
                    button.addEventListener('click', function () {
                        var min = parseInt(qty.min, 10) || 1;
                        var value = parseInt(qty.value, 10) || min;
                        qty.value = button.dataset.sfQty === 'plus' ? value + 1 : Math.max(min, value - 1);
                        paintQty();
                    });
                });
            }

            if (sticky && anchor && 'IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        sticky.classList.toggle('is-show', !entry.isIntersecting && entry.boundingClientRect.top < 0);
                    });
                });
                observer.observe(anchor);
            }
        })();
    </script>
@endpush
