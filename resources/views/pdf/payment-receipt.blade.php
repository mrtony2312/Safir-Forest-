<!DOCTYPE html>
<html lang="ro">
<head>
	<meta charset="utf-8">
	<style>
		@page { margin: 16mm 14mm; }
		html, body { background: #ffffff; }
		body { font-family: "DejaVu Sans", sans-serif; color: #2c2a26; font-size: 11px; line-height: 1.45; }
		.band { background: #243128; color: #f7f4ef; padding: 18px 22px; }
		.brand { font-size: 18px; letter-spacing: 1px; }
		.brand-sub { font-size: 10px; color: #d9d3c8; margin-top: 4px; }
		.kicker { margin: 22px 0 4px; font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase; color: #8a847b; }
		h1 { margin: 0 0 6px; font-size: 26px; font-weight: normal; color: #243128; }
		.meta { color: #6f6a62; margin: 0 0 18px; }
		.cards { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin: 0 -8px 18px; }
		.card { background: #f7f4ef; padding: 12px 14px; vertical-align: top; width: 50%; }
		.card strong { display: block; margin-bottom: 4px; color: #243128; }
		table.items { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
		table.items th { text-align: left; font-size: 10px; letter-spacing: 0.6px; text-transform: uppercase; color: #8a847b; border-bottom: 1px solid #e4ddd2; padding: 6px 0; }
		table.items td { padding: 8px 0; border-bottom: 1px solid #efeae3; }
		.num { text-align: right; }
		.total { margin-top: 8px; text-align: right; font-size: 16px; color: #243128; }
		.times { background: #f7f4ef; padding: 12px 14px; margin-top: 16px; }
		.foot { margin-top: 22px; font-size: 9px; color: #8a847b; }
	</style>
</head>
<body>
	<div class="band">
		<div class="brand">Safir Forest</div>
		<div class="brand-sub">{{ $seller['name'] }}</div>
	</div>

	<p class="kicker">{{ __('Ricevuta di pagamento') }}</p>
	<h1>{{ __('Comanda #:reference', ['reference' => $order->reference]) }}</h1>
	<p class="meta">{{ __('Data ordine: :date', ['date' => $orderedOn]) }}</p>

	<table class="cards">
		<tr>
			<td class="card">
				<strong>{{ __('Cliente') }}</strong>
				{{ $order->name }}<br>
				{{ $order->address }}@if($order->address_2), {{ $order->address_2 }}@endif<br>
				{{ $order->postal_code }} {{ $order->city }}@if($order->provinceName()), {{ $order->provinceName() }}@endif<br>
				{{ $order->countryName() }}<br>
				{{ $order->email }}
			</td>
			<td class="card">
				<strong>{{ __('Venditore') }}</strong>
				{{ $seller['name'] }}<br>
				{{ $seller['address'] }}<br>
				CUI {{ $seller['cui'] }} · {{ $seller['vat'] }}<br>
				{{ $seller['reg'] }}<br>
				{{ $seller['phone'] }}
			</td>
		</tr>
	</table>

	<table class="items">
		<thead>
			<tr>
				<th>{{ __('Prodotto') }}</th>
				<th class="num">{{ __('Quantità') }}</th>
				<th class="num">{{ __('Prezzo') }}</th>
				<th class="num">{{ __('Totale') }}</th>
			</tr>
		</thead>
		<tbody>
			@foreach($order->items as $item)
				<tr>
					<td>{{ $item->product_name }}</td>
					<td class="num">{{ $item->quantity }}</td>
					<td class="num">{{ number_format((float) $item->unit_price, 2, ',', '.') }} lei</td>
					<td class="num">{{ number_format((float) $item->unit_price * (int) $item->quantity, 2, ',', '.') }} lei</td>
				</tr>
			@endforeach
		</tbody>
	</table>

	<p class="total">{{ __('Totale IVA inclusa') }} · {{ number_format((float) $order->total, 2, ',', '.') }} lei</p>

	<div class="times">
		<strong>{{ __('Tempi') }}</strong><br>
		{{ __('Preparazione: 1–2 giorni.') }}<br>
		{{ __('Consegna: 3–5 giorni dalla data dell’ordine, dal :from al :to.', ['from' => $deliveryFrom, 'to' => $deliveryTo]) }}
	</div>

	<p class="foot">
		{{ __('Pagamento ricevuto tramite bonifico. Questa ricevuta conferma la comanda #:reference.', ['reference' => $order->reference]) }}<br>
		{{ $seller['name'] }} · {{ $seller['address'] }}
	</p>
</body>
</html>
