@extends('layouts.app')

@section('title', $page['title'].' - Safir Forest')
@section('body_class', 'page-template-default page theme-motta no-sidebar legal-document')

@section('content')
<div class="legal">
	<header class="legal-hero">
		<div class="legal-shell">
			<nav class="legal-breadcrumb" aria-label="Breadcrumb">
				<a href="{{ route('home') }}">Acasă</a>
				<span aria-hidden="true">/</span>
				<span>Informații legale</span>
				<span aria-hidden="true">/</span>
				<span aria-current="page">{{ $page['title'] }}</span>
			</nav>
			<h1 class="legal-hero__title">{{ $page['title'] }}</h1>
			@if (! empty($page['intro']))
				<p class="legal-hero__intro">{{ $page['intro'] }}</p>
			@endif
			<div class="legal-hero__meta">
				<span>SAFIR FOREST TRANS SRL</span>
				@if (! empty($page['updated']))
					<span>Ultima actualizare: {{ \Illuminate\Support\Carbon::parse($page['updated'])->locale('ro')->translatedFormat('j F Y') }}</span>
				@endif
			</div>
		</div>
	</header>

	<div class="legal-shell legal-layout">
		<aside class="legal-aside">
			@if (count($tableOfContents) > 1)
				<nav class="legal-panel legal-toc" aria-label="Cuprins">
					<p class="legal-panel__title">Cuprins</p>
					<ol>
						@foreach ($tableOfContents as $entry)
							<li><a href="#{{ $entry['id'] }}">{{ $entry['title'] }}</a></li>
						@endforeach
					</ol>
				</nav>
			@endif

			<nav class="legal-panel legal-documents" aria-label="Documente legale">
				<p class="legal-panel__title">Documente legale</p>
				<ul>
					@foreach ($legalPages as $legalPage)
						<li>
							<a href="{{ route('page', $legalPage['slug']) }}" @class(['is-active' => $legalPage['slug'] === $page['slug']])>{{ $legalPage['title'] }}</a>
						</li>
					@endforeach
				</ul>
			</nav>
		</aside>

		<article class="legal-content">
			{!! $page['content'] !!}

			<section class="legal-help">
				<div>
					<p class="legal-help__title">Aveți întrebări?</p>
					<p>Echipa noastră vă răspunde cu plăcere în zilele lucrătoare.</p>
				</div>
				<div class="legal-help__actions">
					<a class="legal-button" href="tel:+40758277399">+40 758 277 399</a>
					<a class="legal-button legal-button--outline" href="{{ route('contact') }}">Formular de contact</a>
				</div>
			</section>

			<section class="legal-authorities">
				<a href="https://anpc.ro" target="_blank" rel="noopener">
					<strong>ANPC</strong>
					<span>Autoritatea Națională pentru Protecția Consumatorilor</span>
				</a>
				<a href="https://anpc.ro/ce-este-sal/" target="_blank" rel="noopener">
					<strong>SAL</strong>
					<span>Soluționarea alternativă a litigiilor</span>
				</a>
			</section>
		</article>
	</div>
</div>

<style>
	.legal-document #page { overflow: clip; }
	.legal { --legal-blue: #3449ca; --legal-navy: #0e0037; --legal-text: #2b2f3a; --legal-muted: #6b7080; --legal-border: #e6e8f0; --legal-soft: #f5f6fb; color: var(--legal-text); }
	.legal-shell { width: min(1200px, 100%); margin: 0 auto; padding: 0 20px; box-sizing: border-box; }
	.legal-hero { background: linear-gradient(135deg, var(--legal-navy) 0%, #1d1670 60%, var(--legal-blue) 100%); color: #fff; padding: 44px 0 40px; margin-bottom: 40px; }
	.legal-breadcrumb { display: flex; flex-wrap: wrap; gap: 8px; font-size: 13px; opacity: .8; margin-bottom: 18px; }
	.legal-breadcrumb a { color: #fff; text-decoration: underline; text-underline-offset: 3px; }
	.legal-hero__title { color: #fff; font-size: clamp(28px, 4vw, 40px); line-height: 1.15; margin: 0 0 12px; font-weight: 700; }
	.legal-hero__intro { max-width: 760px; font-size: 17px; line-height: 1.6; margin: 0 0 20px; opacity: .92; }
	.legal-hero__meta { display: flex; flex-wrap: wrap; gap: 10px; }
	.legal-hero__meta span { background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.22); border-radius: 999px; padding: 6px 14px; font-size: 13px; }

	.legal-layout { display: grid; grid-template-columns: 290px minmax(0, 1fr); gap: 48px; align-items: start; padding-bottom: 56px; }
	.legal-aside { position: sticky; top: 24px; display: grid; gap: 16px; }
	.legal-panel { background: #fff; border: 1px solid var(--legal-border); border-radius: 12px; padding: 18px 18px 14px; }
	.legal-panel__title { font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--legal-muted); margin: 0 0 10px; }
	.legal-toc ol, .legal-documents ul { list-style: none; margin: 0; padding: 0; }
	.legal-toc li a, .legal-documents li a { display: block; padding: 7px 10px; border-radius: 8px; font-size: 14px; line-height: 1.35; color: var(--legal-text); text-decoration: none; }
	.legal-toc li a:hover, .legal-documents li a:hover { background: var(--legal-soft); color: var(--legal-blue); }
	.legal-documents li a.is-active { background: var(--legal-blue); color: #fff; font-weight: 600; }

	.legal-content { font-size: 16px; line-height: 1.75; min-width: 0; }
	.legal-content h2 { font-size: 21px; line-height: 1.3; color: var(--legal-navy); margin: 40px 0 14px; padding-top: 28px; border-top: 1px solid var(--legal-border); scroll-margin-top: 24px; }
	.legal-content > h2:first-child, .legal-content > .legal-highlights + h2 { margin-top: 0; padding-top: 0; border-top: 0; }
	.legal-content p { margin: 0 0 12px; }
	.legal-content ul { margin: 0 0 14px; padding-left: 22px; }
	.legal-content li { margin-bottom: 6px; }
	.legal-content a { color: var(--legal-blue); text-decoration: underline; text-underline-offset: 3px; }
	.legal-content strong { color: var(--legal-navy); }

	.legal-card { background: var(--legal-soft); border-left: 4px solid var(--legal-blue); border-radius: 0 10px 10px 0; padding: 16px 20px; margin: 4px 0 16px; }
	.legal-card p { margin: 0; }
	.legal-form { border: 1px dashed #b9bfd6; border-radius: 10px; padding: 20px 24px; background: #fff; font-size: 15px; }
	.legal-form p { margin: 0 0 10px; }

	.legal-table { width: 100%; border-collapse: collapse; margin: 8px 0 18px; font-size: 15px; border: 1px solid var(--legal-border); border-radius: 10px; overflow: hidden; }
	.legal-table th, .legal-table td { text-align: left; padding: 11px 14px; border-bottom: 1px solid var(--legal-border); vertical-align: top; }
	.legal-table thead th { background: var(--legal-soft); color: var(--legal-navy); font-weight: 650; }
	.legal-table tbody tr:last-child td, .legal-table tbody tr:last-child th { border-bottom: 0; }
	.legal-table--keyvalue th { width: 38%; background: var(--legal-soft); color: var(--legal-muted); font-weight: 600; }

	.legal-highlights { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 36px; }
	.legal-highlights div { border: 1px solid var(--legal-border); border-radius: 12px; padding: 18px; background: #fff; }
	.legal-highlights strong { display: block; font-size: 22px; color: var(--legal-blue); margin-bottom: 4px; }
	.legal-highlights span { font-size: 14px; color: var(--legal-muted); line-height: 1.4; display: block; }

	.legal-help { display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap; margin-top: 44px; padding: 24px 26px; border-radius: 14px; background: var(--legal-navy); color: #fff; }
	.legal-help p { margin: 0; color: rgba(255,255,255,.85); }
	.legal-help .legal-help__title { font-size: 19px; font-weight: 700; color: #fff; margin-bottom: 4px; }
	.legal-help__actions { display: flex; gap: 10px; flex-wrap: wrap; }
	.legal-content .legal-button { display: inline-block; padding: 11px 20px; border-radius: 8px; background: var(--legal-blue); color: #fff; font-weight: 600; text-decoration: none; border: 1px solid var(--legal-blue); }
	.legal-content .legal-button--outline { background: transparent; border-color: rgba(255,255,255,.6); }
	.legal-content .legal-button:hover { filter: brightness(1.1); }

	.legal-authorities { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; margin-top: 16px; }
	.legal-content .legal-authorities a { display: flex; align-items: center; gap: 12px; padding: 14px 16px; border: 1px solid var(--legal-border); border-radius: 12px; text-decoration: none; color: var(--legal-text); background: #fff; }
	.legal-authorities strong { flex: none; display: grid; place-items: center; width: 52px; height: 52px; border-radius: 10px; background: var(--legal-soft); color: var(--legal-blue); font-size: 15px; }
	.legal-authorities span { font-size: 14px; line-height: 1.35; }

	@media (max-width: 960px) {
		.legal-layout { grid-template-columns: 1fr; gap: 28px; }
		.legal-aside { position: static; order: 2; }
		.legal-toc { display: none; }
	}
	@media (max-width: 600px) {
		.legal-hero { padding: 32px 0 28px; margin-bottom: 28px; }
		.legal-highlights, .legal-authorities { grid-template-columns: 1fr; }
		.legal-table { font-size: 14px; }
		.legal-table th, .legal-table td { padding: 9px 10px; }
	}
</style>
@endsection
