@extends('layouts.app')

@section('title', $product->name)

@section('content')
<section class="product-detail-section">
    <div class="container">
        <nav class="breadcrumb">
            <a href="{{ route('shop.index') }}">Accueil</a>
            <span>/</span>
            <a href="{{ route('shop.category', $product->category->slug) }}">{{ $product->category->name }}</a>
            <span>/</span>
            <span>{{ $product->name }}</span>
        </nav>

        <div class="product-detail-content">
            <div class="product-detail-image">
                @if($product->image)
                <img src="/storage/{{ $product->image }}" alt="{{ $product->name }}">
                @else
                <div class="product-placeholder-large">{{ substr($product->name, 0, 1) }}</div>
                @endif
            </div>

            <div class="product-detail-info">
                <span class="product-category">{{ $product->category->name }}</span>
                <h1>{{ $product->name }}</h1>
                <p class="product-price-large">{{ number_format($product->price, 2) }} €</p>

                <div class="product-description">
                    <h3>Description</h3>
                    <p>{{ $product->description }}</p>
                </div>

                <div class="product-stock-info">
                    @if($product->inStock())
                    <span class="in-stock">✓ En stock ({{ $product->stock }} disponibles)</span>
                    @else
                    <span class="out-of-stock">✗ Rupture de stock</span>
                    @endif
                </div>

                @if($product->inStock())
                <button onclick="addToCart({{ $product->id }})" class="btn btn-primary btn-large">
                    Ajouter au panier
                </button>
                @endif
            </div>
        </div>

        @if($relatedProducts->count() > 0)
        <div class="related-products">
            <h2>Produits similaires</h2>
            <div class="products-grid">
                @foreach($relatedProducts as $related)
                <div class="product-card">
                    <a href="{{ route('shop.product', $related->slug) }}" class="product-image">
                        @if($related->image)
                        <img src="/storage/{{ $related->image }}" alt="{{ $related->name }}">
                        @else
                        <div class="product-placeholder">{{ substr($related->name, 0, 1) }}</div>
                        @endif
                    </a>
                    
                    <div class="product-info">
                        <h3 class="product-title">
                            <a href="{{ route('shop.product', $related->slug) }}">{{ $related->name }}</a>
                        </h3>
                        <p class="product-price">{{ number_format($related->price, 2) }} €</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
function addToCart(productId) {
    fetch(`/panier/ajouter/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('cartCount').textContent = data.cartCount;
            alert(data.message);
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
@endpush

<style>
.product-detail-section {
    padding: 2rem 0 4rem;
}

.breadcrumb {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 2rem;
    color: var(--secondary);
}

.breadcrumb a {
    color: var(--primary);
    text-decoration: none;
}

.product-detail-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    background: white;
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 3rem;
}

.product-detail-image img {
    width: 100%;
    border-radius: 12px;
}

.product-placeholder-large {
    width: 100%;
    height: 500px;
    background: var(--primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 8rem;
    font-weight: 700;
    border-radius: 12px;
}

.product-detail-info {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.product-detail-info h1 {
    font-size: 2rem;
}

.product-price-large {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--primary);
}

.product-description h3 {
    margin-bottom: 0.5rem;
}

.product-stock-info {
    padding: 1rem;
    background: var(--light);
    border-radius: 8px;
}

.in-stock {
    color: var(--success);
    font-weight: 600;
}

.out-of-stock {
    color: var(--danger);
    font-weight: 600;
}

.btn-large {
    padding: 1rem 2rem;
    font-size: 1.125rem;
}

.related-products {
    margin-top: 3rem;
}

.related-products h2 {
    margin-bottom: 2rem;
}

@media (max-width: 768px) {
    .product-detail-content {
        grid-template-columns: 1fr;
    }
}
</style>
