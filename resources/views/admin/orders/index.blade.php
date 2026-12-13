@extends('layouts.admin')

@section('title', 'Commandes')

@section('content')
<div class="admin-card">
	<div class="admin-toolbar">
		<div>
			<p class="admin-kicker">Safir Forest</p>
			<h1>Commandes</h1>
			<p class="admin-lead">Le paiement n’est confirmé que lorsque vous l’enregistrez après avoir vu le virement.</p>
		</div>
		<div class="admin-toolbar__actions">
			<a class="admin-button admin-button--quiet" href="{{ route('admin.edit') }}">Compte bancaire</a>
		</div>
	</div>

	<p class="admin-filters">
		<a href="{{ route('admin.orders.index') }}" @class(['is-active' => $status === ''])>Toutes</a>
		@foreach ($statuses as $case)
			<a href="{{ route('admin.orders.index', ['status' => $case->value]) }}" @class(['is-active' => $status === $case->value])>{{ $case->adminLabel() }}</a>
		@endforeach
	</p>

	<table class="admin-table">
		<thead>
			<tr>
				<th>Commande</th>
				<th>Client</th>
				<th>Montant</th>
				<th>Statut</th>
				<th>Date</th>
			</tr>
		</thead>
		<tbody>
			@forelse ($orders as $order)
				<tr>
					<td><a href="{{ route('admin.orders.show', ['order' => $order->id]) }}">#{{ $order->reference }}</a></td>
					<td>{{ $order->name }}<br><small>{{ $order->email }}</small></td>
					<td>{{ number_format((float) $order->total, 2, ',', '.') }} RON</td>
					<td>{{ $order->adminStatusLabel() }}</td>
					<td>{{ $order->created_at?->timezone('Europe/Bucharest')->format('d.m.Y H:i') }}</td>
				</tr>
			@empty
				<tr><td colspan="5">Aucune commande.</td></tr>
			@endforelse
		</tbody>
	</table>

	{{ $orders->links() }}
</div>
@endsection
