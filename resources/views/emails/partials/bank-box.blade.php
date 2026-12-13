@php
	$holder = trim(\App\Support\SiteTexts::text('bank.holder'));
	$iban = trim(\App\Support\SiteTexts::text('bank.iban'));
	$bic = trim(\App\Support\SiteTexts::text('bank.bic'));
	$bank = trim(\App\Support\SiteTexts::text('bank.bank'));
@endphp
<p style="margin:0 0 8px;font-size:13px;color:#8a847b;">{{ __('Istruzioni di pagamento') }}</p>
<p style="margin:0 0 16px;">{{ __('Effettua il bonifico usando il numero dell’ordine come riferimento di pagamento. L’ordine viene elaborato solo dopo la conferma dell’accredito sul nostro conto.') }}</p>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 24px;background:#f7f4ef;border-radius:14px;">
	<tr>
		<td style="padding:16px 18px;font-size:14px;line-height:1.6;color:#2c2a26;">
			<strong>{{ __('Riferimento obbligatorio del bonifico') }}</strong><br>{{ $order->reference }}<br>
			<strong>{{ __('Importo da trasferire') }}</strong><br>{{ number_format((float) $order->total, 2, ',', '.') }} RON<br>
			@if($holder !== '')
				<strong>{{ __('Beneficiario') }}</strong><br>{{ $holder }}<br>
			@endif
			@if($iban !== '')
				<strong>IBAN</strong><br><span style="font-family:Consolas,'Courier New',monospace;">{{ $iban }}</span><br>
			@endif
			@if($bank !== '')
				<strong>{{ __('Banca') }}</strong><br>{{ $bank }}<br>
			@endif
			@if($bic !== '')
				<strong>SWIFT</strong><br>{{ $bic }}
			@endif
		</td>
	</tr>
</table>
