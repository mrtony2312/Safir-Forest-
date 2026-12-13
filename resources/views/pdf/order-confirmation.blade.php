<!DOCTYPE html>
<html lang="ro">
<head>
	<meta charset="utf-8">
	<style>
		@page { margin: 16mm 14mm; }
		html, body { background: #ffffff; }
		body { font-family: "DejaVu Sans", sans-serif; color: #2c2a26; font-size: 11px; line-height: 1.45; }
		.band { background: #243128; color: #f7f4ef; padding: 16px 20px; }
		.brand { font-size: 18px; letter-spacing: 1px; }
		.kicker { margin: 18px 0 4px; font-size: 10px; letter-spacing: 1.4px; text-transform: uppercase; color: #8a847b; }
		h1 { margin: 0 0 6px; font-size: 22px; font-weight: normal; color: #243128; }
		.meta { color: #6f6a62; margin: 0 0 14px; }
		.cards { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin: 0 -8px 14px; }
		.card { background: #f7f4ef; padding: 12px 14px; vertical-align: top; width: 50%; }
		.card strong { display: block; margin-bottom: 4px; color: #243128; }
		table.items { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
		table.items th { text-align: left; font-size: 10px; letter-spacing: 0.6px; text-transform: uppercase; color: #8a847b; border-bottom: 1px solid #e4ddd2; padding: 6px 0; }
		table.items td { padding: 7px 0; border-bottom: 1px solid #efeae3; }
		.num { text-align: right; }
		.total { margin-top: 8px; text-align: right; font-size: 15px; color: #243128; }
		.box { background: #f7f4ef; padding: 12px 14px; margin-top: 14px; }
		.notice { margin-top: 16px; font-size: 11px; color: #243128; }
		.foot { margin-top: 18px; font-size: 9px; color: #8a847b; }
		.logo { height: 36px; background: #ffffff; }
	</style>
</head>
<body>
	<div class="band">
		@if($logo)
			<img class="logo" src="{{ $logo }}" alt="Safir Forest">
		@endif
		<div class="brand">SAFIR FOREST</div>
		<div>{{ $seller['name'] }}</div>
	</div>

	<p class="kicker">{{ __('Conferma della comanda') }}</p>
	<h1>{{ __('Comanda #:reference', ['reference' => $order->reference]) }}</h1>
	<p class="meta">{{ __('Data ordine: :date', ['date' => $orderedOn]) }}</p>

	<table class="cards">
		<tr>
			<td class="card">
				<strong>{{ __('Cliente') }}</strong>
				{{ $order->name }}<br>
				{{ $order->email }}<br>
				@if($order->phone){{ $order->phone }}<br>@endif
				{{ $order->address }}@if($order->address_2), {{ $order->address_2 }}@endif<br>
				{{ $order->postal_code }} {{ $order->city }}@if($order->provinceName()), {{ $order->provinceName() }}@endif<br>
				{{ $order->countryName() }}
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
				<th class="num">{{ __('Prezzo unitario') }}</th>
				<th class="num">{{ __('Totale') }}</th>
			</tr>
		</thead>
		<tbody>
			@foreach($order->items as $item)
				<tr>
					<td>{{ $item->product_name }}</td>
					<td class="num">{{ $item->quantity }}</td>
					<td class="num">{{ number_format((float) $item->unit_price, 2, ',', '.') }} RON</td>
					<td class="num">{{ number_format((float) $item->unit_price * $item->quantity, 2, ',', '.') }} RON</td>
				</tr>
			@endforeach
		</tbody>
	</table>
	<p class="total">{{ __('Totale IVA inclusa') }}: {{ number_format((float) $order->total, 2, ',', '.') }} RON</p>
	<p>{{ __('Spedizione gratuita in Romania') }}</p>

	<div class="box">
		<strong>{{ __('Istruzioni di pagamento') }}</strong><br>
		{{ __('Effettua il bonifico usando il numero dell’ordine come riferimento di pagamento. L’ordine viene elaborato solo dopo la conferma dell’accredito sul nostro conto.') }}<br><br>
		{{ __('Riferimento obbligatorio del bonifico') }}: {{ $order->reference }}<br>
		{{ __('Importo da trasferire') }}: {{ number_format((float) $order->total, 2, ',', '.') }} RON<br>
		@if($bank['holder'] !== ''){{ __('Beneficiario') }}: {{ $bank['holder'] }}<br>@endif
		@if($bank['iban'] !== '')IBAN: {{ $bank['iban'] }}<br>@endif
		@if($bank['bank'] !== ''){{ __('Banca') }}: {{ $bank['bank'] }}<br>@endif
		@if($bank['bic'] !== '')SWIFT: {{ $bank['bic'] }}<br>@endif
		{{ __('Termine di pagamento: 7 giorni di calendario dalla conferma dell’ordine.') }}
	</div>

	<p class="notice">{{ __('Questo documento conferma la ricezione dell’ordine e non attesta l’incasso del pagamento.') }}</p>
	<p class="notice">{{ __('Preparazione: 1–3 giorni lavorativi dopo la conferma del pagamento. Trasporto: 2–3 giorni lavorativi. Tempo totale indicativo: 3–6 giorni lavorativi dopo la conferma del pagamento.') }}</p>
	<p class="foot">{{ __('Questo documento non è una fattura fiscale e non è una chitanță fiscală.') }}<br>{{ $seller['name'] }} · {{ $seller['address'] }}</p>
</body>
</html>
