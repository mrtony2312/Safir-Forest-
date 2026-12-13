@extends('layouts.app')

@section('title', __('Ordine confermato') . ' - Safir Forest')
@section('body_class', 'page-template-default page theme-motta woocommerce woocommerce-order-received no-sidebar elementor-default elementor-kit-8')

@section('content')
<div id="page-header" class="page-header page-header--checkout">
	<div class="container clearfix">
		<div class="page-header__content">
			<h1 class="page-header__title">{{ __('Ordine confermato') }}</h1>
		</div>
	</div>
</div>

<div id="site-content" class="site-content">
	<div class="container clearfix ph-order-received">
		<p class="ph-order-received__thanks">{{ __('Grazie. Il tuo ordine è stato ricevuto.') }}</p>
		<p>{{ __('La comanda #:reference è registrata. Il pagamento è in attesa.', ['reference' => $order->reference]) }}</p>
		<p>{{ __('Preparazione: 1–3 giorni lavorativi dopo la conferma del pagamento. Trasporto: 2–3 giorni lavorativi. Tempo totale indicativo: 3–6 giorni lavorativi dopo la conferma del pagamento.') }}</p>
		<a class="ph-checkout__submit ph-checkout__next" href="{{ route('home') }}">{{ __('Continua gli acquisti') }}</a>
	</div>
</div>
@endsection
