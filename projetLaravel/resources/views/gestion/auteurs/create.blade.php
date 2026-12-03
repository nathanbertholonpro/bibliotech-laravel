@extends('layouts.app', [
    'title' => 'Ajouter un auteur',
    'breadcrumbs' => [
        ['label' => 'Gestion des auteurs', 'url' => route('gestion.auteurs.index')],
        ['label' => 'Ajouter un auteur'],
    ],
])

@section('content')
<div class="container">
    <h1 class="fw-bold mb-4">Ajouter un auteur</h1>

    <form method="POST" action="{{ route('gestion.auteurs.store') }}">
        @csrf
        <div class="mb-3">
            <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
            <input id="nom" name="nom" value="{{ old('nom') }}" required
                   class="form-control @error('nom') is-invalid @enderror">
            @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input id="prenom" name="prenom" value="{{ old('prenom') }}"
                   class="form-control @error('prenom') is-invalid @enderror">
            @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nationalite" class="form-label">Nationalité</label>
                <input id="nationalite" name="nationalite" value="{{ old('nationalite') }}"
                       maxlength="100" class="form-control @error('nationalite') is-invalid @enderror">
                @error('nationalite') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="date_naissance" class="form-label">Date de naissance</label>
                <input type="date" id="date_naissance" name="date_naissance" value="{{ old('date_naissance') }}"
                       max="{{ now()->toDateString() }}" class="form-control @error('date_naissance') is-invalid @enderror">
                @error('date_naissance') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="mb-4">
            <label for="biographie" class="form-label">Biographie</label>
            <textarea id="biographie" name="biographie" rows="5"
                      class="form-control @error('biographie') is-invalid @enderror">{{ old('biographie') }}</textarea>
            @error('biographie') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('gestion.auteurs.index') }}" class="btn btn-outline-secondary">Annuler</a>
    </form>
</div>
@endsection
