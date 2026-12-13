@php
	$showAccount = $showAccount ?? true;
	$inline = $inline ?? false;
@endphp

@unless($inline)
	<h2 class="ph-order-received__section-title">{{ __('Bonifico anticipato') }}</h2>
@endunless

<div class="ph-bank-message">
	{!! \App\Support\SiteTexts::html('bank.message_html') !!}
</div>

@if($showAccount && \App\Support\SiteTexts::hasBankDetails())
	<dl class="ph-bank-details">
		@foreach ([
			['label' => __('Nome'), 'key' => 'bank.holder'],
			['label' => 'IBAN', 'key' => 'bank.iban', 'mono' => true],
			['label' => __('Codice SWIFT'), 'key' => 'bank.bic', 'mono' => true],
			['label' => __('Banca'), 'key' => 'bank.bank'],
			['label' => __('Valuta'), 'key' => 'bank.currency'],
			['label' => __('Tipo di trasferimento'), 'key' => 'bank.transfer_type'],
		] as $row)
			@php($value = trim(\App\Support\SiteTexts::text($row['key'])))
			@if($value !== '')
				<div>
					<dt>{{ $row['label'] }}</dt>
					<dd @class(['ph-bank-details__value' => ! empty($row['mono'])])>{{ $value }}</dd>
				</div>
			@endif
		@endforeach
	</dl>
@endif