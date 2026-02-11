@extends('layouts.app')

@section('title', $category->name)

@section('content')
<section class="category-section">
    <div class="container">
        <div class="category-header">
            <nav class="breadcrumb">
                <a href="{{ route('shop.index') }}">Accueil</a>
                <span>/</span>
                <span>{{ $category->name }}</span>
            </nav>

            <h1>{{ $category->name }}</h1>
            @if($category->description)
            <p class="category-description">{{ $category->description }}</p>
            @endif
        </div>

        @if($products->count() > 0)
        <div class="products-grid">
            @foreach($products as $product)
            <div class="product-card">
                <a href="{{ route('shop.product', $product->slug) }}" class="product-image">
                    @if($product->image)
                    <img src="/storage/{{ $product->image }}" alt="{{ $product->name }}">
                    @else
                    <div class="product-placeholder">{{ substr($product->name, 0, 1) }}</div>
                    @endif
                    @if(!$product->inStock())
                    <span class="badge-out-of-stock">Rupture de stock</span>
                    @endif
                </a>
                
                <div class="product-info">
                    <h3 class="product-title">
                        <a href="{{ route('shop.product', $product->slug) }}">{{ $product->name }}</a>
                    </h3>
                    <p class="product-price">{{ number_format($product->price, 2) }} €</p>
                    
                    @if($product->inStock())
                    <button onclick="addToCart({{ $product->id }})" class="btn btn-secondary btn-sm">
                        Ajouter au panier
                    </button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div class="pagination">
            {{ $products->links() }}
        </div>
        @else
        <div class="empty-category">
            <p>Aucun produit dans cette catégorie pour le moment</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">Retour à la boutique</a>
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
.category-section {
    padding: 2rem 0 4rem;
}

.category-header {
    margin-bottom: 3rem;
}

.breadcrumb {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 1.5rem;
    color: var(--secondary);
}

.breadcrumb a {
    color: var(--primary);
    text-decoration: none;
}

.category-header h1 {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
}

.category-description {
    font-size: 1.125rem;
    color: var(--secondary);
}

.empty-category {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: 12px;
}

.empty-category p {
    color: var(--secondary);
    margin-bottom: 1.5rem;
}
</style>
