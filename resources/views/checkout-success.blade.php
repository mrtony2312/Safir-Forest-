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
				<p>{{ __('Effettua il bonifico usando il numero dell’ordine come riferimento di pagamento. L’ordine viene elaborato solo dopo la conferma dell’accredito sul nostro conto.') }}</p>
				<p>{{ __('Il bonifico deve arrivare entro 7 giorni di calendario dalla conferma dell’ordine. Ti avvisiamo prima di un eventuale annullamento. La mancanza della prova non annulla l’ordine prima di questa scadenza. Se la prova è in verifica, l’ordine non viene annullato automaticamente.') }}</p>
				<p>{{ __('Se entro 5 minuti non invii la ricevuta, ricevi un’e-mail con il link di questa pagina e il numero di conto.') }}</p>
				<p>{{ __('Preparazione: 1–3 giorni lavorativi dopo la conferma del pagamento. Trasporto: 2–3 giorni lavorativi. Tempo totale indicativo: 3–6 giorni lavorativi dopo la conferma del pagamento.') }}</p>
				<p>{{ __('Spedizione gratuita in Romania') }}</p>
				<ol class="ph-bank-steps">
					<li>{{ __('Trasferisci l’importo esatto, in lei (RON), sul conto qui sotto.') }}</li>
					<li>{{ __('Indica il numero dell’ordine nella causale del bonifico.') }}</li>
					<li>{{ __('Conserva la ricevuta. L’ordine viene spedito dopo la ricezione del pagamento.') }}</li>
				</ol>
				<dl class="ph-bank-details">
					<div>
						<dt>{{ __('Nome del cliente') }}</dt>
						<dd>{{ $order->name }}</dd>
					</div>
					<div>
						<dt>{{ __('Importo da trasferire') }}</dt>
						<dd class="ph-bank-details__value">{{ number_format($order->total, 2, ',', '.') }} RON</dd>
					</div>
					<div>
						<dt>{{ __('Causale') }}</dt>
						<dd class="ph-bank-details__value">{{ $order->reference }}</dd>
					</div>
				</dl>
				@include('partials.bank-transfer-instructions', ['showAccount' => true])

				@if($order->acceptsPaymentProof())
				<form method="POST" action="{{ route('checkout.proof', $order) }}" enctype="multipart/form-data" class="ph-proof">
					@csrf
					<h2 class="ph-order-received__section-title">{{ __('Carica la prova del bonifico') }}</h2>
					<p>{{ __('Allega una foto della ricevuta o un documento PDF. Il file conferma solo l’invio del documento, non l’accredito del denaro.') }}</p>
					@if (session('proof_sent'))
						<p class="ph-proof__success">{{ __('La prova è stata inviata. Il pagamento non è ancora confermato: controlliamo l’accredito sul conto.') }}</p>
					@endif
					@error('proof')
						<p class="ph-proof__error">{{ $message }}</p>
					@enderror
					<label class="ph-field">
						<span class="ph-field__label">{{ __('Foto (JPG, PNG, WEBP, HEIC) o PDF, massimo 5 MB') }}</span>
						<input type="file" name="proof" accept=".jpg,.jpeg,.png,.webp,.heic,.pdf,image/jpeg,image/png,image/webp,image/heic,application/pdf" required>
					</label>
					<button type="submit" class="ph-checkout__submit">{{ __('Invia la prova') }}</button>
				</form>
				@else
					<p>{{ __('Questa comanda non accetta più una prova di pagamento.') }}</p>
				@endif

				<a class="ph-checkout__submit ph-checkout__next" href="{{ route('checkout.thanks', $order) }}">{{ __('Vedi la conferma') }}</a>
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