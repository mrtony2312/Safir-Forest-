@extends('layouts.admin')

@section('title', 'Compte bancaire')

@section('content')
<form method="POST" action="{{ route('admin.update') }}" class="admin-card">
	@csrf
	<div class="admin-toolbar">
		<div>
			<p class="admin-kicker">Safir Forest · Accès administrateur</p>
			<h1>Compte bancaire</h1>
			<p class="admin-lead">Modifiez ou remplacez le compte affiché après la commande. Seul l’administrateur peut ouvrir cette page.</p>
		</div>
		<div class="admin-toolbar__actions">
			<a class="admin-button admin-button--quiet" href="{{ route('admin.orders.index') }}">Commandes</a>
			<button type="submit" class="admin-button">Enregistrer</button>
			<button type="submit" class="admin-button admin-button--quiet" form="admin-logout">Quitter</button>
		</div>
	</div>

	@if (session('success'))
		<div class="admin-alert admin-alert--success">
			<p>{{ session('success') }}</p>
		</div>
	@endif

	@if ($errors->any())
		<div class="admin-alert admin-alert--error">
			@foreach ($errors->all() as $error)
				<p>{{ $error }}</p>
			@endforeach
		</div>
	@endif

	<input type="hidden" name="locale" value="{{ $locale }}">

	@php($oldValues = old('values', []))
	@php($index = 0)
	@foreach ($groups as $group)
		<section class="admin-group">
			<h2>{{ $group['label'] }}</h2>
			@if (! empty($group['hint']))
				<p class="admin-hint">{{ $group['hint'] }}</p>
			@endif

			@foreach ($group['keys'] as $key)
				@php($field = $fields[$key])
				@php($current = $values[$key] ?? '')
				@foreach ($oldValues as $oldRow)
					@if (($oldRow['key'] ?? '') === $key)
						@php($current = $oldRow['value'] ?? $current)
					@endif
				@endforeach
				<label class="admin-field {{ ($field['type'] ?? '') === 'checkbox' ? 'admin-field--check' : '' }}">
					<input type="hidden" name="values[{{ $index }}][key]" value="{{ $key }}">
					@if (($field['type'] ?? 'text') === 'checkbox')
						<input type="hidden" name="values[{{ $index }}][value]" value="0">
						<input type="checkbox" name="values[{{ $index }}][value]" value="1" @checked((string) $current === '1')>
						<span>{{ $field['label'] }}</span>
					@elseif (in_array($field['type'] ?? 'text', ['textarea', 'html'], true))
						<span>{{ $field['label'] }}</span>
						<textarea name="values[{{ $index }}][value]" rows="{{ ($field['type'] ?? '') === 'html' ? 12 : 4 }}">{{ $current }}</textarea>
					@else
						<span>{{ $field['label'] }}</span>
						<input
							type="{{ ($field['type'] ?? 'text') === 'email' ? 'email' : 'text' }}"
							name="values[{{ $index }}][value]"
							value="{{ $current }}"
							@if (($field['type'] ?? '') === 'email') required @endif
						>
					@endif
					@if (! empty($field['hint']))
						<small>{{ $field['hint'] }}</small>
					@endif
				</label>
				@php($index++)
			@endforeach
		</section>
	@endforeach

	<div class="admin-actions">
		<button type="submit" class="admin-button">Enregistrer les modifications</button>
		<button type="submit" class="admin-button admin-button--danger" form="admin-delete-rib">Supprimer le compte</button>
	</div>
</form>

<form id="admin-logout" method="POST" action="{{ route('admin.logout') }}">
	@csrf
</form>

<form id="admin-delete-rib" method="POST" action="{{ route('admin.bank.destroy') }}" onsubmit="return confirm('Supprimer le compte bancaire de toutes les pages du site ?');">
	@csrf
	@method('DELETE')
</form>
@endsection
