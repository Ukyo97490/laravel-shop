@extends('layouts.admin')

@section('title', 'Détails de la commande')
@section('page-title', 'Commande ' . $order->order_number)

@section('content')
<div class="page-header">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">← Retour</a>
</div>

<div class="order-detail-grid">
    <!-- Order Info -->
    <div class="dashboard-card">
        <h2>Informations de la commande</h2>
        <div class="order-info-grid">
            <div class="info-item">
                <span class="info-label">Numéro de commande</span>
                <span class="info-value"><strong>{{ $order->order_number }}</strong></span>
            </div>
            <div class="info-item">
                <span class="info-label">Date</span>
                <span class="info-value">{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Statut</span>
                <span class="badge badge-{{ $order->status }}">
                    @switch($order->status)
                        @case('pending') En attente @break
                        @case('processing') En cours @break
                        @case('shipped') Expédiée @break
                        @case('delivered') Livrée @break
                        @case('cancelled') Annulée @break
                    @endswitch
                </span>
            </div>
            <div class="info-item">
                <span class="info-label">Paiement</span>
                <span class="badge badge-{{ $order->payment_status }}">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </div>
        </div>

        <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="status-form">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label for="status">Modifier le statut</label>
                <select name="status" id="status" onchange="this.form.submit()">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>En attente</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>En cours</option>
                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Expédiée</option>
                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Livrée</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Customer Info -->
    <div class="dashboard-card">
        <h2>Informations client</h2>
        <div class="customer-info">
            <p><strong>Nom :</strong> {{ $order->customer_name }}</p>
            <p><strong>Email :</strong> {{ $order->customer_email }}</p>
            @if($order->customer_phone)
            <p><strong>Téléphone :</strong> {{ $order->customer_phone }}</p>
            @endif
            <p><strong>Adresse :</strong><br>
                {{ $order->shipping_address }}<br>
                {{ $order->postal_code }} {{ $order->city }}<br>
                {{ $order->country }}
            </p>
        </div>
    </div>
</div>

<!-- Order Items -->
<div class="dashboard-card">
    <h2>Articles commandés</h2>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>
                        <strong>{{ $item->product_name }}</strong>
                        @if($item->product)
                        <br><small>{{ $item->product->category->name }}</small>
                        @endif
                    </td>
                    <td>{{ number_format($item->price, 2) }} €</td>
                    <td>{{ $item->quantity }}</td>
                    <td><strong>{{ number_format($item->subtotal, 2) }} €</strong></td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="3" class="text-right"><strong>Total</strong></td>
                    <td><strong class="total-amount">{{ number_format($order->total, 2) }} €</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

<style>
.order-detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.order-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.info-label {
    font-size: 0.875rem;
    color: var(--secondary);
}

.info-value {
    font-size: 1rem;
}

.status-form {
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid var(--border);
}

.customer-info p {
    margin-bottom: 0.75rem;
}

.total-row {
    border-top: 2px solid var(--border);
    font-weight: 700;
}

.text-right {
    text-align: right;
}

.total-amount {
    font-size: 1.25rem;
    color: var(--primary);
}

@media (max-width: 768px) {
    .order-detail-grid {
        grid-template-columns: 1fr;
    }
    
    .order-info-grid {
        grid-template-columns: 1fr;
    }
}
</style>
