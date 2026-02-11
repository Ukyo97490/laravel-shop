@extends('layouts.admin')

@section('title', 'Produits')
@section('page-title', 'Gestion des produits')

@section('content')
<div class="page-header">
    <h1>Produits</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Nouveau produit
    </a>
</div>

<div class="dashboard-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Statut</th>
                    <th>Vedette</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr class="{{ !$product->inStock() ? 'out-of-stock' : '' }}">
                    <td>{{ $product->id }}</td>
                    <td>
                        @if($product->image)
                        <img src="/storage/{{ $product->image }}" alt="{{ $product->name }}" class="table-image">
                        @else
                        <div class="table-placeholder">{{ substr($product->name, 0, 1) }}</div>
                        @endif
                    </td>
                    <td><strong>{{ $product->name }}</strong></td>
                    <td>{{ $product->category->name }}</td>
                    <td><strong>{{ number_format($product->price, 2) }} €</strong></td>
                    <td>
                        <div class="stock-control">
                            <input type="number" 
                                   value="{{ $product->stock }}" 
                                   min="0" 
                                   data-product-id="{{ $product->id }}"
                                   class="stock-input">
                            @if($product->stock <= 0)
                            <span class="badge badge-danger">Rupture</span>
                            @elseif($product->stock <= 10)
                            <span class="badge badge-warning">Faible</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        @if($product->is_active)
                        <span class="badge badge-success">Actif</span>
                        @else
                        <span class="badge badge-secondary">Inactif</span>
                        @endif
                    </td>
                    <td>
                        @if($product->is_featured)
                        <span class="badge badge-primary">⭐</span>
                        @endif
                    </td>
                    <td class="actions">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-secondary">Modifier</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="empty-state">
                        <p>Aucun produit pour le moment</p>
                        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Créer un produit</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $products->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.stock-input').forEach(input => {
    let timeout;
    input.addEventListener('input', function() {
        clearTimeout(timeout);
        const productId = this.dataset.productId;
        const stock = this.value;
        
        timeout = setTimeout(() => {
            fetch(`/admin/products/${productId}/stock`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({ stock: stock })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.style.borderColor = '#10b981';
                    setTimeout(() => {
                        this.style.borderColor = '';
                    }, 1000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                this.style.borderColor = '#ef4444';
            });
        }, 500);
    });
});
</script>
@endpush
