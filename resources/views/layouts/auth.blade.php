<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>@yield('title', 'Safir Forest')</title>
	<link rel="stylesheet" href="{{ asset('css/pages.css') }}?ver=6">
</head>
<body class="auth-layout">
	<div class="auth-page">
		<a href="{{ route('home') }}" class="auth-logo" aria-label="Safir Forest">
			<img src="{{ asset('images/logo-safir.png') }}" alt="Safir Forest">
		</a>
		@yield('content')
	</div>
	@include('partials.omniva-footer')
</body>
</html>
