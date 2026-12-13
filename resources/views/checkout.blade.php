@extends('layouts.app')

@section('title', __('Checkout') . ' - Safir Forest')
@section('body_class', 'page-template-default page theme-motta woocommerce woocommerce-checkout no-sidebar elementor-default elementor-kit-8')

@section('content')
@php
	$provinces = config('billing.provinces');
	$discount = 0;
	foreach ($cart as $productId => $qty) {
		if (! isset($products[$productId])) {
			continue;
		}
		$line = $products[$productId];
		if ($line->isOnSale()) {
			$discount += ($line->regular_price - $line->price) * $qty;
		}
	}
@endphp

<div class="sf-checkout">
	<div class="container">
		<div class="sf-checkout__head">
			<ul class="sf-checkout__crumb">
				<li><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
				<li aria-hidden="true">/</li>
				<li><a href="{{ route('cart') }}">{{ __('Carrello') }}</a></li>
				<li aria-hidden="true">/</li>
				<li>{{ __('Checkout') }}</li>
			</ul>
			<h1>{{ __('Checkout') }}</h1>
		</div>

		@if (session('error'))
			<div class="sf-checkout__alert" role="alert">{{ session('error') }}</div>
		@endif

		@if ($errors->any())
			<div class="sf-checkout__alert" role="alert">
				<ul>
					@foreach ($errors->all() as $error)
						<li>{{ $error }}</li>
					@endforeach
				</ul>
			</div>
		@endif

		<form method="POST" action="{{ route('checkout.store') }}" id="checkout-form">
			@csrf
			<input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">
			<div class="sf-checkout__grid">
				<div class="sf-checkout__main">
					<div class="sf-checkout__block">
						<h2>{{ __('Checkout') }}</h2>
						<div class="sf-fields">
							<div class="sf-fields__row sf-fields__row--2">
								<label class="sf-field">
									<input class="sf-field__input" id="first_name" type="text" name="first_name" placeholder=" " value="{{ old('first_name') }}" required autocomplete="given-name">
									<span class="sf-field__label">{{ __('Nome *') }}</span>
								</label>
								<label class="sf-field">
									<input class="sf-field__input" id="last_name" type="text" name="last_name" placeholder=" " value="{{ old('last_name') }}" required autocomplete="family-name">
									<span class="sf-field__label">{{ __('Cognome *') }}</span>
								</label>
							</div>

							<label class="sf-field">
								<input class="sf-field__input" id="company" type="text" name="company" placeholder=" " value="{{ old('company') }}" autocomplete="organization">
								<span class="sf-field__label">{{ __('Azienda (opzionale)') }}</span>
							</label>

							<label class="sf-field sf-field--select">
								<select id="country" name="country" required autocomplete="country">
									@foreach (config('billing.countries') as $code => $label)
										<option value="{{ $code }}" {{ old('country', 'RO') === $code ? 'selected' : '' }}>{{ $label }}</option>
									@endforeach
								</select>
								<span class="sf-field__label">{{ __('Paese *') }}</span>
							</label>

							<label class="sf-field">
								<input class="sf-field__input" id="address" type="text" name="address" placeholder=" " value="{{ old('address') }}" required autocomplete="address-line1">
								<span class="sf-field__label">{{ __('Indirizzo *') }}</span>
							</label>

							<label class="sf-field">
								<input class="sf-field__input" id="address_2" type="text" name="address_2" placeholder=" " value="{{ old('address_2') }}" autocomplete="address-line2">
								<span class="sf-field__label">{{ __('Appartamento, interno, ecc. (opzionale)') }}</span>
							</label>

							<div class="sf-fields__row sf-fields__row--3">
								<label class="sf-field">
									<input class="sf-field__input" id="city" type="text" name="city" placeholder=" " value="{{ old('city') }}" required autocomplete="address-level2">
									<span class="sf-field__label">{{ __('Città *') }}</span>
								</label>
								<label class="sf-field sf-field--select">
									<select id="state" name="state" autocomplete="address-level1">
										<option value="">—</option>
										@foreach($provinces as $code => $label)
											<option value="{{ $code }}" {{ old('state') === $code ? 'selected' : '' }}>{{ $label }}</option>
										@endforeach
									</select>
									<span class="sf-field__label">{{ __('Provincia (opzionale)') }}</span>
								</label>
								<label class="sf-field">
									<input class="sf-field__input" id="postal_code" type="text" name="postal_code" placeholder=" " value="{{ old('postal_code') }}" required autocomplete="postal-code" inputmode="numeric">
									<span class="sf-field__label">{{ __('CAP *') }}</span>
								</label>
							</div>

							<label class="sf-field">
								<input class="sf-field__input" id="phone" type="tel" name="phone" placeholder=" " value="{{ old('phone') }}" autocomplete="tel" inputmode="tel">
								<span class="sf-field__label">{{ __('Telefono') }}</span>
							</label>
						</div>
					</div>

					<div class="sf-checkout__block">
						<div class="sf-checkout__block-head">
							<h2>{{ __('Informazioni di contatto') }}</h2>
							@guest
								<a href="{{ route('login') }}">{{ __('Accedi') }}</a>
							@endguest
						</div>
						<label class="sf-field">
							<input class="sf-field__input" id="email" type="email" name="email" placeholder=" " value="{{ old('email', auth()->user()->email ?? '') }}" required autocomplete="email" inputmode="email">
							<span class="sf-field__label">{{ __('Indirizzo e-mail *') }}</span>
						</label>
						@guest
							<p class="sf-checkout__hint">{{ __('Stai effettuando l’ordine come ospite.') }}</p>
						@endguest
					</div>

					<div class="sf-checkout__block">
						<h2>{{ __('Metodo di spedizione') }}</h2>
						<label class="sf-choice">
							<input type="radio" name="shipping_method" value="free" checked>
							<span class="sf-choice__text">
								<span>
									{{ __('Spedizione gratuita in Romania') }}
									<span class="sf-choice__meta">{{ __('Preparazione: 1–3 giorni lavorativi dopo la conferma del pagamento. Trasporto: 2–3 giorni lavorativi. Tempo totale indicativo: 3–6 giorni lavorativi dopo la conferma del pagamento.') }}</span>
								</span>
								<span class="sf-choice__price">{{ __('Gratuita') }}</span>
							</span>
						</label>
					</div>

					<div class="sf-checkout__block">
						<div class="sf-checkout__block-head">
							<h2>{{ __('Pagamento') }}</h2>
						</div>
						<p class="sf-checkout__hint">{{ __('Tutte le transazioni sono sicure e criptate.') }}</p>
						<label class="sf-choice">
							<input type="radio" name="payment_method" value="bonifico" checked>
							<span class="sf-choice__text">
								<span>{{ __('Bonifico anticipato') }}</span>
							</span>
						</label>
						<p class="sf-checkout__note">{{ __('Paga direttamente sul nostro conto bancario con bonifico istantaneo. L’ordine verrà spedito solo dopo la ricezione del pagamento. Le coordinate bancarie vengono mostrate subito dopo l’ordine.') }}</p>

						<label class="sf-note-toggle">
							<input type="checkbox" name="add_note" value="1" {{ old('add_note', old('notes') ? '1' : '') ? 'checked' : '' }} data-toggle-notes>
							<span>{{ __('Aggiungi una nota al tuo ordine') }}</span>
						</label>
						<div class="sf-checkout__notes" data-notes-wrap @if(! old('notes') && ! old('add_note')) hidden @endif>
							<label class="sf-field sf-field--area">
								<textarea class="sf-field__input" name="notes" rows="4" placeholder=" ">{{ old('notes') }}</textarea>
								<span class="sf-field__label">{{ __('Note sul tuo ordine') }}</span>
							</label>
						</div>

						<p class="sf-checkout__legal">
							{{ __('Continuando, accetti i nostri') }}
							<a href="{{ url('/termeni-si-conditii') }}">{{ __('Termini e condizioni') }}</a>
							{{ __('e l’') }}
							<a href="{{ url('/confidentialitate') }}">{{ __('Informativa sulla privacy') }}</a>.
						</p>
					</div>
				</div>

				<aside class="sf-checkout__side">
					<div class="sf-order">
						<h2>{{ __('Nel tuo carrello') }}</h2>
						<ul class="sf-order__items">
							@foreach ($cart as $productId => $qty)
								@continue(! isset($products[$productId]))
								@php($product = $products[$productId])
								@php($lineTotal = $product->price * $qty)
								<li class="sf-order__item">
									<figure class="sf-order__photo">
										<img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" width="72" height="72" loading="lazy">
										<span>{{ $qty }}</span>
									</figure>
									<div class="sf-order__info">
										<p>{{ $product->name }}</p>
										@if($product->isOnSale())
											<small><del>lei {{ number_format($product->regular_price, 2) }}</del> lei {{ number_format($product->price, 2) }}</small>
										@endif
									</div>
									<strong>lei {{ number_format($lineTotal, 2) }}</strong>
								</li>
							@endforeach
						</ul>
						<ul class="sf-order__totals">
							<li>
								<span>{{ __('Subtotale') }}</span>
								<span>lei {{ number_format($total + $discount, 2) }}</span>
							</li>
							@if($discount > 0)
								<li>
									<span>{{ __('Sconto') }}</span>
									<span>-lei {{ number_format($discount, 2) }}</span>
								</li>
							@endif
							<li>
								<span>{{ __('Spedizione') }}</span>
								<span>{{ __('Gratuita') }}</span>
							</li>
						</ul>
						<div class="sf-order__grand">
							<span>{{ __('Totale IVA inclusa') }}</span>
							<strong>lei {{ number_format($total, 2) }}</strong>
						</div>
						<button type="submit" class="sf-order__btn" data-checkout-submit data-busy="{{ __('Invio in corso…') }}">
							{{ __('Ordina con obbligo di pagamento') }}
						</button>
						@include('partials.purchase-terms')
					</div>
				</aside>
			</div>
		</form>
	</div>
</div>
@endsection

@push('styles')
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap">
@endpush
