@extends('layouts.app')

@section('title', __('Ordine confermato') . ' - Safir Forest')
@section('body_class', 'page-template-default page theme-motta woocommerce woocommerce-order-received no-sidebar elementor-default elementor-kit-8')

@section('content')


@php
	$paymentLabel = $order->paymentLabel();
@endphp

<div id="page-header" class="page-header page-header--checkout">
	<div class="container clearfix">
		<div class="page-header__content">
			<h1 class="page-header__title">{{ __('Cassa') }}</h1>
		</div>
	</div>
</div>

<div id="site-content" class="site-content">
	<div class="container clearfix ph-order-received">
		<p class="ph-order-received__thanks">{{ __('Grazie. Il tuo ordine è stato ricevuto.') }}</p>

		@if($order->isBankTransfer())
			<div class="ph-order-received__instructions">
				@include('partials.bank-transfer-instructions', [
					'showAccount' => \App\Support\SiteTexts::text('bank.show_on_confirmation') === '1',
				])
			</div>
		@endif

		<section class="ph-order-received__details">
			<h2>{{ __('Riepilogo ordine') }}</h2>
			<table class="shop_table order_details">
				<thead>
					<tr>
						<th class="product-name">{{ __('Prodotto') }}</th>
						<th class="product-total">{{ __('Totale') }}</th>
					</tr>
				</thead>
				<tbody>
					@foreach ($order->items as $item)
						<tr>
							<td class="product-name">{{ $item->product_name }} <strong class="product-quantity">×&nbsp;{{ $item->quantity }}</strong></td>
							<td class="product-total">lei {{ number_format($item->unit_price * $item->quantity, 2) }}</td>
						</tr>
					@endforeach
				</tbody>
				<tfoot>
					<tr>
						<th>{{ __('Subtotale:') }}</th>
						<td>lei {{ number_format($order->total, 2) }}</td>
					</tr>
					<tr>
						<th>{{ __('Totale:') }}</th>
						<td><strong>lei {{ number_format($order->total, 2) }}</strong></td>
					</tr>
					<tr>
						<th>{{ __('Metodo di pagamento:') }}</th>
						<td>{{ $paymentLabel }}</td>
					</tr>
					<tr>
						<th>{{ __('Numero ordine:') }}</th>
						<td>{{ $order->reference }}</td>
					</tr>
					<tr>
						<th>{{ __('Data:') }}</th>
						<td>{{ $order->created_at->translatedFormat('j F Y') }}</td>
					</tr>
				</tfoot>
			</table>
		</section>
	</div>
</div>
@endsection