<x-mail::message>
# {{ __('Prova di pagamento per l’ordine #:reference', ['reference' => $order->reference]) }}

{{ __('Il cliente ha caricato la prova del bonifico. Il file è allegato a questa e-mail.') }}

<x-mail::panel>
**{{ __('Cliente:') }}** {{ $order->name }} ([{{ $order->email }}](mailto:{{ $order->email }}))  
**{{ __('Telefono:') }}** {{ $order->phone ?: '—' }}  
**{{ __('Numero ordine:') }}** {{ $order->reference }}  
**{{ __('Riferimento obbligatorio del bonifico') }}:** {{ $order->reference }}  
**{{ __('Importo da trasferire') }}:** {{ number_format((float) $order->total, 2, ',', '.') }} RON  
**{{ __('Data invio:') }}** {{ now()->timezone('Europe/Bucharest')->format('d.m.Y H:i') }}
</x-mail::panel>

{{ __('Cordiali saluti,') }}<br>
{{ __('Sistema Safir Forest') }}
</x-mail::message>
