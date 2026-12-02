@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block; text-decoration: none;">
@php
    $logoPath = public_path('images/logo-safir.png');
    $logoSrc = asset('images/logo-safir.png');

    if (is_file($logoPath) && isset($message)) {
        $logoSrc = $message->embed($logoPath);
    }
@endphp
<img src="{{ $logoSrc }}" width="220" class="logo" alt="Safir Forest" style="width:220px;height:auto;border:0;display:block;">
</a>
</td>
</tr>
