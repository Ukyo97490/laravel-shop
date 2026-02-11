@extends('layouts.app')

@section('title', 'Paiement annulé')

@section('content')
<section class="cancel-section">
    <div class="container">
        <div class="cancel-card">
            <div class="cancel-icon">
                <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
            </div>

            <h1>Paiement annulé</h1>
            <p class="cancel-message">Votre commande a été annulée et aucun paiement n'a été effectué.</p>

            <div class="cancel-info">
                <p>Votre panier a été conservé. Vous pouvez continuer vos achats ou réessayer de passer votre commande.</p>
            </div>

            <div class="cancel-actions">
                <a href="{{ route('cart') }}" class="btn btn-primary">Retour au panier</a>
                <a href="{{ route('shop.index') }}" class="btn btn-secondary">Continuer mes achats</a>
            </div>
        </div>
    </div>
</section>
@endsection

<style>
.cancel-section {
    padding: 4rem 0;
    min-height: 70vh;
    display: flex;
    align-items: center;
}

.cancel-card {
    background: white;
    border-radius: 12px;
    padding: 3rem;
    max-width: 600px;
    margin: 0 auto;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.cancel-icon {
    width: 100px;
    height: 100px;
    background: #fee2e2;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
}

.cancel-icon svg {
    color: var(--danger);
}

.cancel-card h1 {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.cancel-message {
    color: var(--secondary);
    font-size: 1.125rem;
    margin-bottom: 2rem;
}

.cancel-info {
    background: var(--light);
    border-radius: 8px;
    padding: 1.5rem;
    margin: 2rem 0;
}

.cancel-info p {
    color: var(--secondary);
}

.cancel-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}
</style>
