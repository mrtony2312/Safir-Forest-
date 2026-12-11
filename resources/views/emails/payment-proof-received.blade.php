<x-mail::message>
# {{ __('Prova di pagamento ricevuta') }}

{{ __('Abbiamo ricevuto la prova del bonifico per l’ordine #:reference. La spedizione parte dopo la verifica del pagamento.', ['reference' => $order->reference]) }}

{{ __('Cordiali saluti,') }}<br>
Safir Forest
</x-mail::message>
