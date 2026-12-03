<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST') @method($method) @endif
    <div class="mb-3">
        <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
        <input id="nom" name="nom" value="{{ old('nom', $editeur->nom) }}" required
               class="form-control @error('nom') is-invalid @enderror">
        @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="ville" class="form-label">Ville</label>
        <input id="ville" name="ville" value="{{ old('ville', $editeur->ville) }}"
               class="form-control @error('ville') is-invalid @enderror">
        @error('ville') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-4">
        <label for="site_web" class="form-label">Site web</label>
        <input type="url" id="site_web" name="site_web" value="{{ old('site_web', $editeur->site_web) }}"
               placeholder="https://…" class="form-control @error('site_web') is-invalid @enderror">
        @error('site_web') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('gestion.editeurs.index') }}" class="btn btn-outline-secondary">Annuler</a>
</form>
