@extends('layouts.admin')

@section('title', 'Catégories')
@section('page-title', 'Gestion des catégories')

@section('content')
<div class="page-header">
    <h1>Catégories</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Nouvelle catégorie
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
                    <th>Slug</th>
                    <th>Produits</th>
                    <th>Statut</th>
                    <th>Date de création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>
                        @if($category->image)
                        <img src="/storage/{{ $category->image }}" alt="{{ $category->name }}" class="table-image">
                        @else
                        <div class="table-placeholder">{{ substr($category->name, 0, 1) }}</div>
                        @endif
                    </td>
                    <td><strong>{{ $category->name }}</strong></td>
                    <td><code>{{ $category->slug }}</code></td>
                    <td>{{ $category->products_count }}</td>
                    <td>
                        @if($category->is_active)
                        <span class="badge badge-success">Actif</span>
                        @else
                        <span class="badge badge-secondary">Inactif</span>
                        @endif
                    </td>
                    <td>{{ $category->created_at->format('d/m/Y') }}</td>
                    <td class="actions">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-secondary">Modifier</a>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="empty-state">
                        <p>Aucune catégorie pour le moment</p>
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Créer une catégorie</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $categories->links() }}
    </div>
</div>
@endsection
