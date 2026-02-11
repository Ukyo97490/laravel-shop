@extends('layouts.app')

@section('title', 'Commande confirmée')

@section('content')
<section class="success-section">
    <div class="container">
        <div class="success-card">
            <div class="success-icon">
                <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>

            <h1>Merci pour votre commande !</h1>
            <p class="success-message">Votre paiement a été traité avec succès</p>

            <div class="order-details">
                <h2>Détails de la commande</h2>
                <div class="detail-row">
                    <span>Numéro de commande :</span>
                    <strong>{{ $order->order_number }}</strong>
                </div>
                <div class="detail-row">
                    <span>Total :</span>
                    <strong>{{ number_format($order->total, 2) }} €</strong>
                </div>
                <div class="detail-row">
                    <span>Email :</span>
                    <span>{{ $order->customer_email }}</span>
                </div>
            </div>

            <p class="info-text">Un email de confirmation a été envoyé à {{ $order->customer_email }}</p>

            <div class="success-actions">
                <a href="{{ route('shop.index') }}" class="btn btn-primary">Retour à la boutique</a>
            </div>
        </div>
    </div>
</section>
@endsection

<style>
.success-section {
    padding: 4rem 0;
    min-height: 70vh;
    display: flex;
    align-items: center;
}

.success-card {
    background: white;
    border-radius: 12px;
    padding: 3rem;
    max-width: 600px;
    margin: 0 auto;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.success-icon {
    width: 100px;
    height: 100px;
    background: #d1fae5;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
}

.success-icon svg {
    color: var(--success);
}

.success-card h1 {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.success-message {
    color: var(--secondary);
    font-size: 1.125rem;
    margin-bottom: 2rem;
}

.order-details {
    background: var(--light);
    border-radius: 8px;
    padding: 1.5rem;
    margin: 2rem 0;
    text-align: left;
}

.order-details h2 {
    margin-bottom: 1rem;
    font-size: 1.25rem;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--border);
}

.detail-row:last-child {
    border-bottom: none;
}

.info-text {
    color: var(--secondary);
    margin-bottom: 2rem;
}

.success-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
}
</style>
