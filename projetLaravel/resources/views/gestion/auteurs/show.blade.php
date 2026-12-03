@extends('layouts.app', [
    'title' => $auteur->nom_complet,
    'breadcrumbs' => [
        ['label' => 'Gestion des auteurs', 'url' => route('gestion.auteurs.index')],
        ['label' => $auteur->nom_complet],
    ],
])

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ $auteur->nom_complet }}</h1>
            <p class="text-muted mb-0">
                {{ $auteur->nationalite ?? 'Nationalité non renseignée' }}
                @if ($auteur->date_naissance) · Né(e) le {{ $auteur->date_naissance->format('d/m/Y') }} @endif
            </p>
        </div>
        <a href="{{ route('gestion.auteurs.index') }}" class="btn btn-outline-secondary">Retour à la liste</a>
    </div>

    @if ($auteur->biographie)
        <p class="mb-4">{{ $auteur->biographie }}</p>
    @endif

    <h2 class="h4 mb-3">Livres au catalogue</h2>
    <div class="row">
        @forelse ($auteur->livres as $livre)
            <div class="col-md-6 col-lg-4 mb-4">
                <x-livre-card :livre="$livre" />
            </div>
        @empty
            <div class="col-12"><div class="alert alert-info">Aucun livre pour cet auteur.</div></div>
        @endforelse
    </div>
</div>
@endsection
