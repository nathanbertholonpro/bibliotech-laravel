@extends('layouts.app', ['title' => 'Mes emprunts'])

@section('content')
<div class="container">
    <h1 class="fw-bold mb-4">Mes emprunts</h1>
    <ul class="list-group">
        @forelse ($emprunts as $emprunt)
            <li class="list-group-item d-flex justify-content-between">
                <span>{{ $emprunt->livre->titre }}</span>
                <span>{{ $emprunt->rendu_le ? 'Rendu' : 'À rendre le '.$emprunt->retour_prevu_le->format('d/m/Y') }}</span>
            </li>
        @empty
            <li class="list-group-item text-muted">Vous n’avez aucun emprunt.</li>
        @endforelse
    </ul>
</div>
@endsection
