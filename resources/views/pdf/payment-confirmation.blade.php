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
		.cards { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin: 0 -8px 14px; }
		.card { background: #f7f4ef; padding: 12px 14px; vertical-align: top; width: 50%; }
		.card strong { display: block; margin-bottom: 4px; color: #243128; }
		.box { background: #f7f4ef; padding: 12px 14px; margin-top: 8px; }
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

	<p class="kicker">{{ __('Conferma di pagamento') }}</p>
	<h1>{{ __('Comanda #:reference', ['reference' => $order->reference]) }}</h1>

	<table class="cards">
		<tr>
			<td class="card">
				<strong>{{ __('Cliente') }}</strong>
				{{ $order->name }}<br>
				{{ $order->email }}<br>
				{{ $order->address }}@if($order->address_2), {{ $order->address_2 }}@endif<br>
				{{ $order->postal_code }} {{ $order->city }}
			</td>
			<td class="card">
				<strong>{{ __('Venditore') }}</strong>
				{{ $seller['name'] }}<br>
				{{ $seller['address'] }}<br>
				CUI {{ $seller['cui'] }} · {{ $seller['vat'] }}<br>
				{{ $seller['reg'] }}
			</td>
		</tr>
	</table>

	<div class="box">
		{{ __('Modalità di pagamento: bonifico') }}<br>
		{{ __('Importo ricevuto') }}: {{ number_format((float) ($order->amount_received ?? $order->total), 2, ',', '.') }} RON<br>
		{{ __('Data di ricezione confermata') }}: {{ $paidOn }}<br>
		@if($order->bank_reference)
			{{ __('Riferimento bancario verificato') }}: {{ $order->bank_reference }}<br>
		@endif
		{{ __('Numero ordine:') }} {{ $order->reference }}
	</div>

	<p class="notice">{{ __('Questo documento conferma la verifica dell’incasso. Non è una fattura fiscale.') }}</p>
	<p class="notice">{{ __('Preparazione: 1–3 giorni lavorativi dopo la conferma del pagamento. Trasporto: 2–3 giorni lavorativi. Tempo totale indicativo: 3–6 giorni lavorativi dopo la conferma del pagamento.') }}</p>
	<p class="foot">{{ __('Questo documento non è una fattura fiscale e non è una chitanță fiscală.') }}<br>{{ $seller['name'] }} · {{ $seller['address'] }}</p>
</body>
</html>
