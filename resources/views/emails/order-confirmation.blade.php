@extends('emails.soft')

@section('preheader')
{{ __('Pagamento in attesa – comanda #:reference', ['reference' => $order->reference]) }}
@endsection

@section('content')
	<p style="margin:0 0 8px;font-size:13px;letter-spacing:0.08em;text-transform:uppercase;color:#8a847b;">{{ __('Pagamento in attesa') }}</p>
	<h1 style="margin:0 0 16px;font-family:Georgia,'Iowan Old Style',Palatino,serif;font-size:28px;line-height:1.25;font-weight:normal;color:#243128;">{{ __('Ciao :name,', ['name' => $order->first_name ?: $order->name]) }}</h1>
	<p style="margin:0 0 24px;">{{ __('Non abbiamo ancora ricevuto la prova di pagamento della comanda #:reference.', ['reference' => $order->reference]) }}</p>
	@include('emails.partials.bank-box')
	<p style="margin:0 0 16px;">{{ __('Invia la prova di pagamento da questa pagina.') }}</p>
	<a href="{{ route('checkout.success', $order) }}" style="display:inline-block;padding:14px 22px;background:#243128;color:#ffffff;text-decoration:none;border-radius:999px;font-size:15px;">{{ __('Apri la pagina di pagamento') }}</a>
@endsection
