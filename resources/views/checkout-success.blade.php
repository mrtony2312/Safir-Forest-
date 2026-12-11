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
				<h2 class="ph-order-received__section-title">{{ __('Come effettuare il bonifico') }}</h2>
				<p>{{ __('L’ordine è registrato. La spedizione parte solo dopo l’accredito.') }}</p>
				<ol class="ph-bank-steps">
					<li>{{ __('Trasferisci l’importo esatto, in lei (RON), sul conto qui sotto.') }}</li>
					<li>{{ __('Indica il numero dell’ordine nella causale del bonifico.') }}</li>
					<li>{{ __('Conserva la ricevuta. L’ordine viene spedito dopo la ricezione del pagamento.') }}</li>
				</ol>
				<dl class="ph-bank-details">
					<div>
						<dt>{{ __('Importo da trasferire') }}</dt>
						<dd class="ph-bank-details__value">lei {{ number_format($order->total, 2) }}</dd>
					</div>
					<div>
						<dt>{{ __('Causale') }}</dt>
						<dd class="ph-bank-details__value">{{ $order->reference }}</dd>
					</div>
				</dl>
				@include('partials.bank-transfer-instructions', ['showAccount' => true])

				<form method="POST" action="{{ route('checkout.proof', $order) }}" enctype="multipart/form-data" class="ph-proof">
					@csrf
					<h2 class="ph-order-received__section-title">{{ __('Carica la prova del bonifico') }}</h2>
					<p>{{ __('Allega la ricevuta del trasferimento. Viene inviata subito via e-mail.') }}</p>
					@if (session('proof_sent'))
						<p class="ph-proof__success">{{ __('La prova è stata inviata.') }}</p>
					@endif
					@error('proof')
						<p class="ph-proof__error">{{ $message }}</p>
					@enderror
					<label class="ph-field">
						<span class="ph-field__label">{{ __('Ricevuta (JPG, PNG o PDF, massimo 5 MB)') }}</span>
						<input type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf,.webp,image/jpeg,image/png,application/pdf" required>
					</label>
					<button type="submit" class="ph-checkout__submit">{{ __('Invia la prova') }}</button>
				</form>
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