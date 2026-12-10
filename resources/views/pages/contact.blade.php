@extends('layouts.app')

@section('title', __('Contattaci') . ' - Safir Forest')
@section('body_class', 'page-template-default page theme-motta no-sidebar elementor-default elementor-kit-8')

@section('content')
<div id="site-content" class="site-content pages-shell">
	<div class="container clearfix">
		<section class="contact-page">
			<h1 class="contact-page__title">{{ __('Contattaci') }}</h1>

			<div class="contact-intro">
				<p><strong>{{ __('Siamo qui per te') }}</strong></p>
				<p>{{ __('Hai domande sui nostri prodotti, sul tuo ordine, sulle condizioni di consegna oppure hai bisogno di una consulenza personalizzata?') }}</p>
				<p>{{ __('Il team di Safir Forest è a tua disposizione. Supportiamo clienti privati e aziende nella scelta di legna da ardere, pellet di legno, bricchetti di legno e altri combustibili di legno.') }}</p>
				<p>{{ __('Scrivici via e-mail o tramite il modulo di contatto. Il negozio è gestito da SAFIR FOREST TRANS SRL. Il servizio clienti risponde alle tue richieste in modo rapido e affidabile.') }}</p>
			</div>

			<div class="contact-info">
				<div class="contact-info__item">
					<span class="contact-info__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="28" height="28"><path fill="currentColor" d="M21.5 3.5 2.5 12l8.2 2.3L13 22.5l8.5-19z"/></svg>
					</span>
					<span>Șoseaua Centurii, Jilava, Ilfov, 077120, România</span>
				</div>
				<div class="contact-info__item">
					<span class="contact-info__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="28" height="28"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .57 3.6 1 1 0 0 1-.25 1l-2.22 2.2z"/></svg>
					</span>
					<a href="tel:+40758277399">+40 758 277 399</a>
				</div>
				<div class="contact-info__item">
					<span>SAFIR FOREST TRANS SRL · CUI 35873873 · RO35873873 · J23/1303/2016</span>
				</div>
			</div>

			<div class="contact-form-wrap">
				<h2 class="contact-form-wrap__title">{{ __('Modulo di contatto') }}</h2>

				@if (session('success'))
					<div class="pages-alert pages-alert--success">{{ session('success') }}</div>
				@endif

				@if ($errors->any())
					<div class="pages-alert pages-alert--error">
						@foreach ($errors->all() as $error)
							<p>{{ $error }}</p>
						@endforeach
					</div>
				@endif

				<form method="POST" action="{{ route('contact.store') }}" class="contact-form">
					@csrf
					<div class="contact-field">
						<label for="contact-name">{{ __('Il tuo nome') }}</label>
						<input id="contact-name" type="text" name="name" value="{{ old('name') }}" required>
					</div>
					<div class="contact-field">
						<label for="contact-email">{{ __('La tua e-mail') }}</label>
						<input id="contact-email" type="email" name="email" value="{{ old('email') }}" required>
					</div>
					<div class="contact-field">
						<label for="contact-subject">{{ __('Oggetto') }}</label>
						<input id="contact-subject" type="text" name="subject" value="{{ old('subject') }}">
					</div>
					<div class="contact-field">
						<label for="contact-message">{{ __('Il tuo messaggio') }}</label>
						<textarea id="contact-message" name="message" rows="6" required>{{ old('message') }}</textarea>
					</div>
					<button type="submit" class="contact-submit">{{ __('Invia la mia richiesta') }}</button>
				</form>
			</div>
		</section>
	</div>
</div>
@endsection