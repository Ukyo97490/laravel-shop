@extends('layouts.app')

@section('title', 'Boutique Goodies - Accueil')

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Découvrez nos Goodies</h1>
            <p>Des produits uniques et de qualité pour tous les goûts</p>
            <a href="#products" class="btn btn-primary">Découvrir</a>
        </div>
    </div>
</section>

<!-- Categories -->
@if($categories->count() > 0)
<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Catégories</h2>
        <div class="categories-grid">
            @foreach($categories as $category)
            <a href="{{ route('shop.category', $category->slug) }}" class="category-card">
                @if($category->image)
                <img src="/storage/{{ $category->image }}" alt="{{ $category->name }}">
                @else
                <div class="category-placeholder">{{ substr($category->name, 0, 1) }}</div>
                @endif
                <h3>{{ $category->name }}</h3>
                <p>{{ $category->active_products_count }} produits</p>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Products -->
@if($featuredProducts->count() > 0)
<section class="products-section">
    <div class="container">
        <h2 class="section-title">Produits en vedette</h2>
        <div class="products-grid">
            @foreach($featuredProducts as $product)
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
                    <span class="product-category">{{ $product->category->name }}</span>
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
    </div>
</section>
@endif

<!-- All Products -->
<section class="products-section" id="products">
    <div class="container">
        <h2 class="section-title">Tous nos produits</h2>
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
                    <span class="product-category">{{ $product->category->name }}</span>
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
