@extends('layouts.app', ['title' => 'Gestion des catégories'])

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Gestion des catégories</h1>
        <a href="{{ route('gestion.categories.create') }}" class="btn btn-primary">Ajouter une catégorie</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead><tr><th>Nom</th><th>Slug</th><th>Livres</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($categories as $categorie)
                    <tr>
                        <td>{{ $categorie->nom }}</td><td>{{ $categorie->slug }}</td><td>{{ $categorie->livres_count }}</td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('gestion.categories.edit', $categorie) }}">Modifier</a>
                            <form method="POST" action="{{ route('gestion.categories.destroy', $categorie) }}" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted text-center">Aucune catégorie.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
