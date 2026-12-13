@extends('layouts.admin')

@section('title', 'Commande '.$order->reference)

@section('content')
<div class="admin-card">
	<div class="admin-toolbar">
		<div>
			<p class="admin-kicker">Commande #{{ $order->reference }}</p>
			<h1>{{ $order->adminStatusLabel() }}</h1>
			<p class="admin-lead">{{ $order->name }} · {{ $order->email }} · {{ $order->phone ?: 'sans téléphone' }}</p>
		</div>
		<div class="admin-toolbar__actions">
			<a class="admin-button admin-button--quiet" href="{{ route('admin.orders.index') }}">Retour</a>
		</div>
	</div>

	@if (session('success'))
		<div class="admin-alert admin-alert--success"><p>{{ session('success') }}</p></div>
	@endif
	@if ($errors->any())
		<div class="admin-alert admin-alert--error">
			@foreach ($errors->all() as $error)
				<p>{{ $error }}</p>
			@endforeach
		</div>
	@endif

	<p>{{ $order->address }}@if($order->address_2), {{ $order->address_2 }}@endif, {{ $order->postal_code }} {{ $order->city }}</p>
	<p><strong>{{ number_format((float) $order->total, 2, ',', '.') }} RON</strong> · référence de virement <strong>{{ $order->reference }}</strong></p>

	<ul>
		@foreach ($order->items as $item)
			<li>{{ $item->product_name }} × {{ $item->quantity }} — {{ number_format((float) $item->unit_price, 2, ',', '.') }} RON</li>
		@endforeach
	</ul>

	<h2>Justificatifs</h2>
	<p>Le fichier ne prouve pas que l’argent est arrivé. Confirmez le paiement seulement après l’avoir vu sur le compte.</p>
	@forelse ($order->proofs as $proof)
		<p>
			<a href="{{ route('admin.orders.proofs.download', ['order' => $order->id, 'proof' => $proof->id]) }}">{{ $proof->original_name }}</a>
			· {{ $proof->created_at?->timezone('Europe/Bucharest')->format('d.m.Y H:i') }}
			· {{ number_format($proof->size / 1024, 0) }} Ko
		</p>
	@empty
		<p>Aucune preuve transmise.</p>
	@endforelse

	@if ($order->payment_confirmed_at === null && in_array($order->normalizedStatus(), ['pending_payment', 'payment_proof_submitted', 'payment_verification', 'cancelled'], true))
		<h2>Confirmer le paiement</h2>
		<form method="POST" action="{{ route('admin.orders.payment.confirm', ['order' => $order->id]) }}">
			@csrf
			<label class="admin-field">
				<span>Montant reçu (RON)</span>
				<input type="number" name="amount_received" step="0.01" min="0" value="{{ old('amount_received', $order->total) }}" required>
			</label>
			<label class="admin-field">
				<span>Référence bancaire vérifiée</span>
				<input type="text" name="bank_reference" value="{{ old('bank_reference') }}" maxlength="120">
			</label>
			<label class="admin-field admin-field--check">
				<input type="checkbox" name="funds_seen" value="1" required>
				<span>J’ai vu ce virement sur le compte bancaire.</span>
			</label>
			<button class="admin-button" type="submit">Confirmer le paiement</button>
		</form>
	@elseif ($order->payment_confirmed_at)
		<p>Confirmé le {{ $order->payment_confirmed_at->timezone('Europe/Bucharest')->format('d.m.Y H:i') }}
			@if($order->paymentConfirmedBy) par {{ $order->paymentConfirmedBy->email }} @endif
			· {{ number_format((float) $order->amount_received, 2, ',', '.') }} RON
			@if($order->bank_reference) · {{ $order->bank_reference }} @endif
		</p>
	@endif

	<div class="admin-actions">
		@if (in_array($order->normalizedStatus(), ['pending_payment', 'payment_proof_submitted'], true))
			<form method="POST" action="{{ route('admin.orders.verify', ['order' => $order->id]) }}">
				@csrf
				<button class="admin-button admin-button--quiet" type="submit">Passer en vérification</button>
			</form>
		@endif
		@if (in_array($order->normalizedStatus(), ['payment_proof_submitted', 'payment_verification'], true))
			<form method="POST" action="{{ route('admin.orders.proofs.reject', ['order' => $order->id]) }}">
				@csrf
				<input type="text" name="reason" placeholder="Motif du refus" required maxlength="500">
				<button class="admin-button admin-button--danger" type="submit">Refuser la preuve</button>
			</form>
		@endif
		@if ($order->normalizedStatus() === 'paid')
			<form method="POST" action="{{ route('admin.orders.advance', ['order' => $order->id]) }}">@csrf<input type="hidden" name="status" value="processing"><button class="admin-button" type="submit">Préparation</button></form>
		@endif
		@if ($order->normalizedStatus() === 'processing')
			<form method="POST" action="{{ route('admin.orders.advance', ['order' => $order->id]) }}">@csrf<input type="hidden" name="status" value="shipped"><button class="admin-button" type="submit">Expédier</button></form>
		@endif
		@if ($order->normalizedStatus() === 'shipped')
			<form method="POST" action="{{ route('admin.orders.advance', ['order' => $order->id]) }}">@csrf<input type="hidden" name="status" value="delivered"><button class="admin-button" type="submit">Livrée</button></form>
		@endif
	</div>

	@if (! in_array($order->normalizedStatus(), ['cancelled', 'delivered'], true))
		<h2>Annuler</h2>
		<form method="POST" action="{{ route('admin.orders.cancel', ['order' => $order->id]) }}">
			@csrf
			<label class="admin-field">
				<span>Motif</span>
				<input type="text" name="reason" required maxlength="500">
			</label>
			<button class="admin-button admin-button--danger" type="submit">Annuler la commande</button>
		</form>
	@endif

	<h2>Note interne</h2>
	<form method="POST" action="{{ route('admin.orders.note', ['order' => $order->id]) }}">
		@csrf
		<label class="admin-field">
			<span>Visible seulement ici</span>
			<textarea name="internal_note" rows="4">{{ old('internal_note', $order->internal_note) }}</textarea>
		</label>
		<button class="admin-button admin-button--quiet" type="submit">Enregistrer la note</button>
	</form>

	<h2>Historique</h2>
	<ul>
		@forelse ($order->statusHistories as $entry)
			<li>
				{{ $entry->created_at?->timezone('Europe/Bucharest')->format('d.m.Y H:i') }}
				· {{ $entry->from_status ?: '—' }} → {{ $entry->to_status }}
				· {{ $entry->user?->email ?: 'système' }}
				· {{ $entry->reason }}
			</li>
		@empty
			<li>Aucun changement enregistré.</li>
		@endforelse
	</ul>
</div>
@endsection
