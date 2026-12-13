@extends('emails.soft')

@section('preheader')
{{ __('La comanda #:reference è stata annullata perché il bonifico non risulta confermato entro 7 giorni. Se hai già pagato, contattaci.', ['reference' => $order->reference]) }}
@endsection

@section('content')
	<h1 style="margin:0 0 16px;font-family:Georgia,'Iowan Old Style',Palatino,serif;font-size:28px;line-height:1.25;font-weight:normal;color:#243128;">{{ __('Ciao :name,', ['name' => $order->first_name ?: $order->name]) }}</h1>
	<p style="margin:0 0 16px;">{{ __('La comanda #:reference è stata annullata perché il bonifico non risulta confermato entro 7 giorni. Se hai già pagato, contattaci.', ['reference' => $order->reference]) }}</p>
	<p style="margin:0;"><a href="{{ route('contact') }}">{{ __('Contattaci') }}</a></p>
@endsection
