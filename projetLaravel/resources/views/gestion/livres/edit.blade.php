@extends('layouts.app', [
    'title' => 'Modifier un livre',
    'breadcrumbs' => [
        ['label' => 'Gestion des livres', 'url' => route('gestion.livres.index')],
        ['label' => 'Modifier', 'url' => null],
    ],
])

@section('content')
<div class="container">
    <h1 class="fw-bold mb-4">Modifier un livre</h1>
    <form method="POST" action="{{ route('gestion.livres.update', $livre) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label" for="titre">Titre</label>
            <input class="form-control @error('titre') is-invalid @enderror" id="titre" name="titre"
                   value="{{ old('titre', $livre->titre) }}" required>
            @error('titre') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="auteur_id">Auteur</label>
            <select class="form-select" id="auteur_id" name="auteur_id" required>
                @foreach ($auteurs as $auteur)
                    <option value="{{ $auteur->id }}" @selected(old('auteur_id', $livre->auteur_id) == $auteur->id)>
                        {{ $auteur->nom_complet }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label" for="editeur_id">Éditeur</label>
            <select class="form-select @error('editeur_id') is-invalid @enderror" id="editeur_id" name="editeur_id">
                <option value="">— Non renseigné —</option>
                @foreach ($editeurs as $editeur)
                    <option value="{{ $editeur->id }}" @selected(old('editeur_id', $livre->editeur_id) == $editeur->id)>
                        {{ $editeur->nom }}
                    </option>
                @endforeach
            </select>
            @error('editeur_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <a href="{{ route('gestion.editeurs.create') }}" class="small">Ajouter un éditeur</a>
        </div>
        <div class="mb-3">
            <label class="form-label" for="categorie_id">Catégorie</label>
            <select class="form-select" id="categorie_id" name="categorie_id" required>
                @foreach ($categories as $categorie)
                    <option value="{{ $categorie->id }}" @selected(old('categorie_id', $livre->categorie_id) == $categorie->id)>
                        {{ $categorie->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label" for="annee">Année</label>
                <input class="form-control" id="annee" name="annee" value="{{ old('annee', $livre->annee) }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="nb_pages">Nombre de pages</label>
                <input class="form-control" id="nb_pages" name="nb_pages" value="{{ old('nb_pages', $livre->nb_pages) }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="isbn">ISBN</label>
                <input class="form-control @error('isbn') is-invalid @enderror" id="isbn" name="isbn"
                       value="{{ old('isbn', $livre->isbn) }}">
                @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="resume">Résumé</label>
            <textarea class="form-control" id="resume" name="resume" rows="4">{{ old('resume', $livre->resume) }}</textarea>
        </div>
        <div class="form-check mb-4">
            <input type="checkbox" class="form-check-input" id="disponible" name="disponible" value="1"
                   @checked(old('disponible', $livre->disponible))>
            <label class="form-check-label" for="disponible">Disponible</label>
        </div>
        <button class="btn btn-primary" type="submit">Enregistrer</button>
        <a class="btn btn-outline-secondary" href="{{ route('gestion.livres.index') }}">Annuler</a>
    </form>
</div>
@endsection
