@extends('emails.soft')

@section('preheader')
{{ __('Conferma ordine #:reference – SAFIR FOREST', ['reference' => $order->reference]) }}
@endsection

@section('content')
	<p style="margin:0 0 8px;font-size:13px;letter-spacing:0.08em;text-transform:uppercase;color:#8a847b;">{{ __('Conferma della comanda') }}</p>
	<h1 style="margin:0 0 16px;font-family:Georgia,'Iowan Old Style',Palatino,serif;font-size:28px;line-height:1.25;font-weight:normal;color:#243128;">{{ __('Ciao :name,', ['name' => $order->first_name ?: $order->name]) }}</h1>
	<p style="margin:0 0 16px;">{{ __('La comanda #:reference è stata ricevuta.', ['reference' => $order->reference]) }}</p>
	<p style="margin:0 0 24px;">{{ __('Questa conferma attesta la ricezione dell’ordine, non l’avvenuto pagamento. L’ordine sarà elaborato dopo la verifica dell’accredito del bonifico.') }}</p>
	<p style="margin:0 0 8px;font-size:13px;color:#8a847b;">{{ __('Ordine') }}</p>
	@foreach($order->items as $item)
		<p style="margin:0 0 6px;">{{ $item->product_name }} × {{ $item->quantity }} — {{ number_format((float) $item->unit_price * $item->quantity, 2, ',', '.') }} RON</p>
	@endforeach
	<p style="margin:12px 0 24px;font-size:18px;color:#243128;">{{ __('Totale') }} {{ number_format((float) $order->total, 2, ',', '.') }} RON</p>
	<p style="margin:0 0 24px;">{{ __('Preparazione: 1–3 giorni lavorativi dopo la conferma del pagamento. Trasporto: 2–3 giorni lavorativi. Tempo totale indicativo: 3–6 giorni lavorativi dopo la conferma del pagamento.') }}</p>
	<p style="margin:0 0 24px;">{{ __('Spedizione gratuita in Romania') }}</p>
	@include('emails.partials.bank-box')
	<p style="margin:0 0 16px;">{{ __('Termine di pagamento: 7 giorni di calendario dalla conferma dell’ordine.') }}</p>
	<a href="{{ route('checkout.success', $order) }}" style="display:inline-block;padding:14px 22px;background:#243128;color:#ffffff;text-decoration:none;border-radius:999px;font-size:15px;">{{ __('Apri la pagina di pagamento') }}</a>
@endsection
