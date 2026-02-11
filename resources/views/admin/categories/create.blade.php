@extends('layouts.admin')

@section('title', 'Nouvelle catégorie')
@section('page-title', 'Créer une catégorie')

@section('content')
<div class="page-header">
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        ← Retour
    </a>
</div>

<div class="dashboard-card">
    <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="name">Nom de la catégorie *</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
            @error('description')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Image</label>
            <input type="file" id="image" name="image" accept="image/*">
            @error('image')
                <span class="error">{{ $message }}</span>
            @enderror
            <small>Format accepté : JPG, PNG, GIF (max 2MB)</small>
        </div>

        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                <span>Catégorie active</span>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Créer la catégorie</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
