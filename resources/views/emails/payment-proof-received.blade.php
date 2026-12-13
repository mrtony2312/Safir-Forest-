@extends('emails.soft')

@section('preheader')
{{ __('Abbiamo ricevuto il documento per la comanda #:reference. Questo messaggio conferma solo la ricezione del file, non l’accredito del denaro.', ['reference' => $order->reference]) }}
@endsection

@section('content')
	<p style="margin:0 0 8px;font-size:13px;letter-spacing:0.08em;text-transform:uppercase;color:#8a847b;">{{ __('Documento ricevuto') }}</p>
	<h1 style="margin:0 0 16px;font-family:Georgia,'Iowan Old Style',Palatino,serif;font-size:28px;line-height:1.25;font-weight:normal;color:#243128;">{{ __('Ciao :name,', ['name' => $order->first_name ?: $order->name]) }}</h1>
	<p style="margin:0 0 24px;">{{ __('Abbiamo ricevuto il documento per la comanda #:reference. Questo messaggio conferma solo la ricezione del file, non l’accredito del denaro.', ['reference' => $order->reference]) }}</p>
	<p style="margin:0 0 24px;">{{ __('Preparazione: 1–3 giorni lavorativi dopo la conferma del pagamento. Trasporto: 2–3 giorni lavorativi. Tempo totale indicativo: 3–6 giorni lavorativi dopo la conferma del pagamento.') }}</p>
	<p style="margin:0;font-size:18px;color:#243128;">{{ number_format((float) $order->total, 2, ',', '.') }} RON</p>
@endsection
