@extends('layouts.admin')

@section('title', 'Modifier le produit')
@section('page-title', 'Modifier le produit')

@section('content')
<div class="page-header">
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
        ← Retour
    </a>
</div>

<div class="dashboard-card">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label for="name">Nom du produit *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                @error('name')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="category_id">Catégorie *</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Sélectionner une catégorie</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
                @error('category_id')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="description">Description *</label>
            <textarea id="description" name="description" rows="6" required>{{ old('description', $product->description) }}</textarea>
            @error('description')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="price">Prix (€) *</label>
                <input type="number" id="price" name="price" step="0.01" min="0" value="{{ old('price', $product->price) }}" required>
                @error('price')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="stock">Stock *</label>
                <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', $product->stock) }}" required>
                @error('stock')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        @if($product->image)
        <div class="form-group">
            <label>Image actuelle</label>
            <img src="/storage/{{ $product->image }}" alt="{{ $product->name }}" class="preview-image">
        </div>
        @endif

        <div class="form-group">
            <label for="image">Nouvelle image (laisser vide pour conserver l'actuelle)</label>
            <input type="file" id="image" name="image" accept="image/*">
            @error('image')
                <span class="error">{{ $message }}</span>
            @enderror
            <small>Format accepté : JPG, PNG, GIF (max 2MB)</small>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                    <span>Produit actif</span>
                </label>
            </div>

            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                    <span>Produit en vedette</span>
                </label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
