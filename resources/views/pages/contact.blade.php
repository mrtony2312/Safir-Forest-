@extends('layouts.app')

@section('title', __('Contattaci') . ' - Safir Forest')
@section('body_class', 'page-template-default page theme-motta no-sidebar elementor-default elementor-kit-8')

@section('content')
<div class="pages-shell">
	<div class="container clearfix">
		<section class="contact-page">
			<h1 class="contact-page__title">{{ __('Contattaci') }}</h1>

			@if (session('success'))
				<div class="pages-alert pages-alert--success" role="status">{{ session('success') }}</div>
			@endif

			@if ($errors->any())
				<div class="pages-alert pages-alert--error" role="alert">
					@foreach ($errors->all() as $error)
						<p>{{ $error }}</p>
					@endforeach
				</div>
			@endif

			<div class="contact-intro">
				<p><strong>{{ __('Siamo qui per te') }}</strong></p>
				<p>{{ __('Hai domande sui nostri prodotti, sul tuo ordine, sulle condizioni di consegna oppure hai bisogno di una consulenza personalizzata?') }}</p>
				<p>{{ __('Il team di Safir Forest è a tua disposizione. Supportiamo clienti privati e aziende nella scelta di legna da ardere, pellet di legno, bricchetti di legno e altri combustibili di legno.') }}</p>
				<p>{{ __('Compila il modulo qui sotto oppure chiamaci. Il negozio è gestito da SAFIR FOREST TRANS SRL.') }}</p>
			</div>

			<div class="contact-info">
				<div class="contact-info__item">
					<span class="contact-info__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="28" height="28"><path fill="currentColor" d="M12 2.5A6.5 6.5 0 0 0 5.5 9c0 4.6 6.5 12 6.5 12s6.5-7.4 6.5-12A6.5 6.5 0 0 0 12 2.5zm0 8.8A2.3 2.3 0 1 1 12 7a2.3 2.3 0 0 1 0 4.3z"/></svg>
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
					<span class="contact-info__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="28" height="28"><path fill="currentColor" d="M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm8 8 8-5.2V7l-8 5L4 7v.8L12 13z"/></svg>
					</span>
					<span>SAFIR FOREST TRANS SRL · CUI 35873873 · RO35873873 · J23/1303/2016</span>
				</div>
			</div>

			<div class="contact-form-wrap" id="contact-form">
				<h2 class="contact-form-wrap__title">{{ __('Modulo di contatto') }}</h2>

				<form method="POST" action="{{ route('contact.store') }}" class="contact-form" novalidate>
					@csrf
					<div class="contact-field">
						<label for="contact-name">{{ __('Il tuo nome') }}</label>
						<input id="contact-name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name">
					</div>
					<div class="contact-field">
						<label for="contact-email">{{ __('La tua e-mail') }}</label>
						<input id="contact-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" inputmode="email">
					</div>
					<div class="contact-field">
						<label for="contact-subject">{{ __('Oggetto') }}</label>
						<input id="contact-subject" type="text" name="subject" value="{{ old('subject') }}" autocomplete="off">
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
