@extends('layouts.app', [
    'title' => 'Gestion des livres',
    'breadcrumbs' => [['label' => 'Gestion des livres', 'url' => null]],
])

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold mb-0">Gestion des livres</h1>
        <a href="{{ route('gestion.livres.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter un livre
        </a>
    </div>

    <form method="GET" action="{{ route('gestion.livres.index') }}" class="row g-2 mb-3">
        <div class="col-auto">
            <label for="categorie" class="visually-hidden">Filtrer par catégorie</label>
            <select id="categorie" name="categorie" class="form-select">
                <option value="">Toutes les catégories</option>
                @foreach ($categories as $categorie)
                    <option value="{{ $categorie->id }}" @selected((string) $categorieSelectionnee === (string) $categorie->id)>
                        {{ $categorie->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-outline-primary">Filtrer</button></div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Éditeur</th>
                    <th>Catégorie</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($livres as $livre)
                    <tr>
                        <td>
                            <a href="{{ route('gestion.livres.show', $livre) }}">{{ $livre->titre }}</a>
                        </td>
                        <td>{{ $livre->auteur?->nom_complet }}</td>
                        <td>{{ $livre->editeur?->nom ?? '—' }}</td>
                        <td>{{ $livre->categorie->nom ?? 'Non classé' }}</td>
                        <td>
                            @if ($livre->disponible)
                                <span class="badge bg-success">Disponible</span>
                            @else
                                <span class="badge bg-warning text-dark">Emprunté</span>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('gestion.livres.edit', $livre) }}">Modifier</a>
                            <form method="POST" action="{{ route('gestion.livres.destroy', $livre) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ce livre ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Aucun livre.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $livres->links() }}
</div>
@endsection
