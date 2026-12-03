@extends('layouts.app', [
    'title' => 'Gestion des auteurs',
    'breadcrumbs' => [['label' => 'Gestion des auteurs']],
])

@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="fw-bold mb-0">Gestion des auteurs</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('gestion.auteurs.tableau-de-bord') }}" class="btn btn-outline-primary">Tableau de bord</a>
            <a href="{{ route('gestion.auteurs.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Ajouter un auteur
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th scope="col">Auteur</th>
                    <th scope="col">Nationalité</th>
                    <th scope="col" class="text-center">Livres</th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($auteurs as $auteur)
                    <tr>
                        <td>{{ $auteur->nom_complet }}</td>
                        <td>{{ $auteur->nationalite ?? '—' }}</td>
                        <td class="text-center">{{ $auteur->livres_count }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('gestion.auteurs.show', $auteur) }}">
                                Voir la fiche
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Aucun auteur enregistré.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $auteurs->links() }}
</div>
@endsection
