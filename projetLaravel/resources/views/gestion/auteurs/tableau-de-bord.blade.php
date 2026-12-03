@extends('layouts.app', [
    'title' => 'Tableau de bord des auteurs',
    'breadcrumbs' => [
        ['label' => 'Gestion des auteurs', 'url' => route('gestion.auteurs.index')],
        ['label' => 'Tableau de bord'],
    ],
])

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold mb-0">Tableau de bord des auteurs</h1>
        <a href="{{ route('gestion.auteurs.index') }}" class="btn btn-outline-secondary">Liste des auteurs</a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold">Nombre de livres par auteur</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Auteur</th><th class="text-center">Livres</th></tr>
                </thead>
                <tbody>
                    @forelse ($auteurs as $auteur)
                        <tr>
                            <td><a href="{{ route('gestion.auteurs.show', $auteur) }}">{{ $auteur->nom_complet }}</a></td>
                            <td class="text-center"><span class="badge bg-primary rounded-pill">{{ $auteur->livres_count }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="text-center text-muted">Aucun auteur enregistré.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header fw-semibold">Auteurs sans livre au catalogue</div>
        <ul class="list-group list-group-flush">
            @forelse ($auteursSansLivre as $auteur)
                <li class="list-group-item">{{ $auteur->nom_complet }}</li>
            @empty
                <li class="list-group-item text-muted">Tous les auteurs ont au moins un livre référencé.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
