@extends('emails.soft')

@section('preheader')
{{ __('Avviso di pagamento – comanda #:reference', ['reference' => $order->reference]) }}
@endsection

@section('content')
	<h1 style="margin:0 0 16px;font-family:Georgia,'Iowan Old Style',Palatino,serif;font-size:28px;line-height:1.25;font-weight:normal;color:#243128;">{{ __('Ciao :name,', ['name' => $order->first_name ?: $order->name]) }}</h1>
	<p style="margin:0 0 24px;">{{ __('Il termine di pagamento della comanda #:reference scade tra poco. Se il bonifico non è confermato entro 7 giorni dalla comanda, la comanda in attesa di pagamento viene annullata.', ['reference' => $order->reference]) }}</p>
	@include('emails.partials.bank-box')
	<a href="{{ route('checkout.success', $order) }}" style="display:inline-block;padding:14px 22px;background:#243128;color:#ffffff;text-decoration:none;border-radius:999px;font-size:15px;">{{ __('Apri la pagina di pagamento') }}</a>
@endsection
