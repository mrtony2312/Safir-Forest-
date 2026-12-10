@php
	$catalog = app(\App\Support\MerchantCatalog::class);
	$returns = $catalog->returns();
@endphp
<p class="ph-purchase-terms">
	{{ $catalog->purchaseTermsHtml() }}
	<a href="{{ url('/expediere-si-livrare') }}">{{ __('Spedizione e consegna') }}</a>
	·
	<a href="{{ url('/returnari-si-rambursari') }}">{{ __('Reso entro :days giorni', ['days' => $returns['days']]) }}</a>
	·
	<a href="{{ url('/metode-de-plata') }}">{{ __('Pagamento tramite bonifico anticipato') }}</a>
</p>