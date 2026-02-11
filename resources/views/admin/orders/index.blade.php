@extends('layouts.admin')

@section('title', 'Commandes')
@section('page-title', 'Gestion des commandes')

@section('content')
<div class="page-header">
    <h1>Commandes</h1>
</div>

<div class="dashboard-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>N° Commande</th>
                    <th>Client</th>
                    <th>Email</th>
                    <th>Date</th>
                    <th>Articles</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Paiement</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td><strong>{{ $order->order_number }}</strong></td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->customer_email }}</td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $order->total_items }}</td>
                    <td><strong>{{ number_format($order->total, 2) }} €</strong></td>
                    <td>
                        <span class="badge badge-{{ $order->status }}">
                            @switch($order->status)
                                @case('pending') En attente @break
                                @case('processing') En cours @break
                                @case('shipped') Expédiée @break
                                @case('delivered') Livrée @break
                                @case('cancelled') Annulée @break
                            @endswitch
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-{{ $order->payment_status }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-secondary">Voir détails</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="empty-state">
                        <p>Aucune commande pour le moment</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $orders->links() }}
    </div>
</div>
@endsection
