@php($edition = $categorie->exists)
@extends('layouts.app', ['title' => $edition ? 'Modifier une catégorie' : 'Ajouter une catégorie'])

@section('content')
<div class="container" style="max-width: 640px">
    <h1 class="fw-bold mb-4">{{ $edition ? 'Modifier une catégorie' : 'Ajouter une catégorie' }}</h1>
    <form method="POST" action="{{ $edition ? route('gestion.categories.update', $categorie) : route('gestion.categories.store') }}">
        @csrf
        @if ($edition) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label" for="nom">Nom</label>
            <input class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom"
                   value="{{ old('nom', $categorie->nom) }}" required>
            @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="couleur">Couleur</label>
            <input class="form-control form-control-color" id="couleur" name="couleur" type="color"
                   value="{{ old('couleur', $categorie->couleur ?? '#6B7280') }}">
        </div>
        <button class="btn btn-primary" type="submit">Enregistrer</button>
        <a class="btn btn-outline-secondary" href="{{ route('gestion.categories.index') }}">Annuler</a>
    </form>
</div>
@endsection
