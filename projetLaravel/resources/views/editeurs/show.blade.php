@extends('layouts.app', [
    'title' => $editeur->nom,
    'breadcrumbs' => [
        ['label' => 'Éditeurs', 'url' => route('editeurs.tableau-de-bord')],
        ['label' => $editeur->nom],
    ],
])

@section('content')
<div class="container">
    <h1 class="fw-bold mb-3">{{ $editeur->nom }}</h1>
    <dl class="row mb-5">
        @if ($editeur->ville)
            <dt class="col-sm-2">Ville</dt><dd class="col-sm-10">{{ $editeur->ville }}</dd>
        @endif
        @if ($editeur->site_web)
            <dt class="col-sm-2">Site web</dt>
            <dd class="col-sm-10"><a href="{{ $editeur->site_web }}" target="_blank" rel="noopener noreferrer">{{ $editeur->site_web }}</a></dd>
        @endif
    </dl>

    <h2 class="h4 mb-3">Livres publiés</h2>
    <div class="row">
        @forelse ($editeur->livres as $livre)
            <div class="col-md-6 col-lg-4 mb-4"><x-livre-card :livre="$livre" /></div>
        @empty
            <div class="col-12"><div class="alert alert-info">Aucun livre n’est encore associé à cet éditeur.</div></div>
        @endforelse
    </div>
</div>
@endsection
