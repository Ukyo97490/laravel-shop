@extends('layouts.admin')

@section('title', 'Modifier la catégorie')
@section('page-title', 'Modifier la catégorie')

@section('content')
<div class="page-header">
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        ← Retour
    </a>
</div>

<div class="dashboard-card">
    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Nom de la catégorie *</label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required>
            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4">{{ old('description', $category->description) }}</textarea>
            @error('description')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        @if($category->image)
        <div class="form-group">
            <label>Image actuelle</label>
            <img src="/storage/{{ $category->image }}" alt="{{ $category->name }}" class="preview-image">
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

        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                <span>Catégorie active</span>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
