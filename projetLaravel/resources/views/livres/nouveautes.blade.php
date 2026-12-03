@extends('layouts.app', [
    'title' => 'Nouveautés',
    'breadcrumbs' => [
        ['label' => 'Nouveautés'],
    ],
])

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-1"><i class="fas fa-sparkles text-primary me-2"></i>Dernières nouveautés disponibles</h1>
            <p class="text-muted mb-0">Les 6 derniers ouvrages entrés au catalogue et actuellement empruntables.</p>
        </div>
        <a href="{{ route('livres.index') }}" class="btn btn-outline-primary">
            Tout le catalogue
        </a>
    </div>

    @if($livres->isEmpty())
        <div class="alert alert-info">
            Aucune nouveauté disponible pour le moment.
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach($livres as $livre)
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="book-cover" style="--couleur: {{ $livre->categorie->couleur ?? '#6c757d' }}">
                            <span class="book-title">{{ $livre->titre }}</span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-secondary">
                                    {{ $livre->categorie->nom ?? 'Sans catégorie' }}
                                </span>
                                <span class="badge bg-success ms-1">Disponible</span>
                            </div>

                            <h2 class="h5 card-title">{{ $livre->titre }}</h2>
                            <p class="card-text text-muted mb-3">
                                <i class="fas fa-user-pen me-1"></i>
                                {{ $livre->auteur->nom ?? 'Auteur inconnu' }}
                            </p>

                            <div class="mt-auto">
                                <a href="{{ route('livres.show', $livre->id) }}" class="btn btn-sm btn-primary w-100">
                                    Voir la fiche
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
