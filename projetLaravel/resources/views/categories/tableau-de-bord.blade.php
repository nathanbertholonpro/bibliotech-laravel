@extends('layouts.app', [
    'title' => 'Tableau de bord du fonds',
    'breadcrumbs' => [
        ['label' => 'Tableau de bord'],
    ],
])

@section('content')
<div class="container">
    <div class="mb-4">
        <h1 class="h2 mb-1"><i class="fas fa-chart-bar text-primary me-2"></i>Tableau de bord du fonds documentaire</h1>
        <p class="text-muted mb-0">Répartition des ouvrages par catégorie active, classée du fonds le plus fourni au moins fourni.</p>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Catégorie</th>
                        <th scope="col" class="text-center">Nombre total de livres</th>
                        <th scope="col" class="text-center">Livres disponibles</th>
                        <th scope="col" class="text-end">Catalogue</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $categorie)
                        <tr>
                            <td>
                                <a href="{{ route('categories.show', $categorie->slug) }}" class="text-decoration-none fw-semibold">
                                    {{ $categorie->nom }}
                                </a>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary rounded-pill">{{ $categorie->livres_count }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $categorie->livres_disponibles_count > 0 ? 'bg-success' : 'bg-secondary' }} rounded-pill">
                                    {{ $categorie->livres_disponibles_count }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('categories.show', $categorie->slug) }}" class="btn btn-sm btn-outline-secondary">
                                    Voir les ouvrages
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Aucune catégorie active enregistrée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
