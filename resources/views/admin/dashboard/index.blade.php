@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon revenue">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"></line>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
            </svg>
        </div>
        <div class="stat-info">
            <h3>{{ number_format($totalRevenue, 2) }} €</h3>
            <p>Chiffre d'affaires total</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orders">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                <line x1="3" y1="6" x2="21" y2="6"></line>
            </svg>
        </div>
        <div class="stat-info">
            <h3>{{ $totalOrders }}</h3>
            <p>Commandes totales</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon pending">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
        </div>
        <div class="stat-info">
            <h3>{{ $pendingOrders }}</h3>
            <p>Commandes en attente</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon products">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
            </svg>
        </div>
        <div class="stat-info">
            <h3>{{ $totalProducts }}</h3>
            <p>Produits actifs</p>
        </div>
    </div>
</div>

<!-- Alerts -->
<div class="alerts-grid">
    @if($lowStock > 0)
    <div class="alert alert-warning">
        <strong>Attention :</strong> {{ $lowStock }} produit(s) avec un stock faible (≤10)
    </div>
    @endif

    @if($outOfStock > 0)
    <div class="alert alert-error">
        <strong>Alerte :</strong> {{ $outOfStock }} produit(s) en rupture de stock
    </div>
    @endif
</div>

<!-- Charts and Tables -->
<div class="dashboard-grid">
    <!-- Sales Chart -->
    <div class="dashboard-card">
        <h2>Ventes des 6 derniers mois</h2>
        <div class="chart-container">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <!-- Top Products -->
    <div class="dashboard-card">
        <h2>Produits les plus vendus</h2>
        <div class="top-products">
            @forelse($topProducts as $product)
            <div class="top-product-item">
                <div class="product-info">
                    <h4>{{ $product->name }}</h4>
                    <p>{{ $product->category->name }}</p>
                </div>
                <div class="product-sales">
                    <span class="sales-count">{{ $product->total_sold ?? 0 }} vendus</span>
                </div>
            </div>
            @empty
            <p class="empty-state">Aucune vente pour le moment</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="dashboard-card">
    <h2>Commandes récentes</h2>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>N° Commande</th>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Paiement</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td><strong>{{ $order->order_number }}</strong></td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ number_format($order->total, 2) }} €</td>
                    <td>
                        <span class="badge badge-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-{{ $order->payment_status }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-secondary">Voir</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-state">Aucune commande</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('salesChart');
const salesData = {!! json_encode($monthlySales) !!};

new Chart(ctx, {
    type: 'line',
    data: {
        labels: salesData.map(item => item.month),
        datasets: [{
            label: 'Ventes (€)',
            data: salesData.map(item => item.total),
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99, 102, 241, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value + ' €';
                    }
                }
            }
        }
    }
});
</script>
@endpush
