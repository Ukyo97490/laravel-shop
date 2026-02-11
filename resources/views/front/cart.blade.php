@extends('layouts.app')

@section('title', 'Panier')

@section('content')
<section class="cart-section">
    <div class="container">
        <h1 class="page-title">Mon Panier</h1>

        @if(empty($cart))
        <div class="empty-cart">
            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>
            <h2>Votre panier est vide</h2>
            <p>Commencez vos achats dès maintenant</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">Continuer mes achats</a>
        </div>
        @else
        <div class="cart-content">
            <div class="cart-items">
                @foreach($cart as $item)
                <div class="cart-item">
                    <div class="cart-item-image">
                        @if($item['image'])
                        <img src="/storage/{{ $item['image'] }}" alt="{{ $item['name'] }}">
                        @else
                        <div class="placeholder">{{ substr($item['name'], 0, 1) }}</div>
                        @endif
                    </div>

                    <div class="cart-item-info">
                        <h3>{{ $item['name'] }}</h3>
                        <p class="cart-item-price">{{ number_format($item['price'], 2) }} €</p>
                    </div>

                    <div class="cart-item-quantity">
                        <button onclick="updateQuantity({{ $item['id'] }}, {{ $item['quantity'] - 1 }})" class="qty-btn">-</button>
                        <input type="number" value="{{ $item['quantity'] }}" min="1" readonly>
                        <button onclick="updateQuantity({{ $item['id'] }}, {{ $item['quantity'] + 1 }})" class="qty-btn">+</button>
                    </div>

                    <div class="cart-item-total">
                        <p>{{ number_format($item['price'] * $item['quantity'], 2) }} €</p>
                    </div>

                    <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-remove">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                        </button>
                    </form>
                </div>
                @endforeach
            </div>

            <div class="cart-summary">
                <h2>Récapitulatif</h2>
                <div class="summary-line">
                    <span>Sous-total</span>
                    <span>{{ number_format($total, 2) }} €</span>
                </div>
                <div class="summary-line">
                    <span>Livraison</span>
                    <span>Gratuite</span>
                </div>
                <div class="summary-line total">
                    <span>Total</span>
                    <span>{{ number_format($total, 2) }} €</span>
                </div>
                <a href="{{ route('checkout') }}" class="btn btn-primary btn-block">Passer la commande</a>
                <a href="{{ route('shop.index') }}" class="btn btn-secondary btn-block">Continuer mes achats</a>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
function updateQuantity(productId, quantity) {
    if (quantity < 1) {
        return;
    }

    fetch('/panier/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
@endpush
