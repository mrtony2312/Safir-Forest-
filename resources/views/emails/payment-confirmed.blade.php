@extends('emails.soft')

@section('preheader')
{{ __('Il pagamento della comanda #:reference è stato verificato sul conto.', ['reference' => $order->reference]) }}
@endsection

@section('content')
	<p style="margin:0 0 8px;font-size:13px;letter-spacing:0.08em;text-transform:uppercase;color:#8a847b;">{{ __('Conferma di pagamento') }}</p>
	<h1 style="margin:0 0 16px;font-family:Georgia,'Iowan Old Style',Palatino,serif;font-size:28px;line-height:1.25;font-weight:normal;color:#243128;">{{ __('Ciao :name,', ['name' => $order->first_name ?: $order->name]) }}</h1>
	<p style="margin:0 0 16px;">{{ __('Il pagamento della comanda #:reference è stato verificato sul conto.', ['reference' => $order->reference]) }}</p>
	<p style="margin:0 0 24px;">{{ __('Importo ricevuto') }}: {{ number_format((float) ($order->amount_received ?? $order->total), 2, ',', '.') }} RON</p>
	<p style="margin:0 0 24px;">{{ __('Preparazione: 1–3 giorni lavorativi dopo la conferma del pagamento. Trasporto: 2–3 giorni lavorativi. Tempo totale indicativo: 3–6 giorni lavorativi dopo la conferma del pagamento.') }}</p>
	<p style="margin:0;">{{ __('La conferma in PDF è allegata. Non è una fattura fiscale.') }}</p>
@endsection
