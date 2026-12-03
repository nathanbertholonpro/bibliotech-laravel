@extends('layouts.app', [
    'title' => 'Gestion des éditeurs',
    'breadcrumbs' => [['label' => 'Gestion des éditeurs']],
])

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold mb-0">Gestion des éditeurs</h1>
        <a href="{{ route('gestion.editeurs.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter un éditeur
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead><tr><th>Éditeur</th><th>Ville</th><th class="text-center">Livres</th><th></th></tr></thead>
            <tbody>
                @forelse ($editeurs as $editeur)
                    <tr>
                        <td>{{ $editeur->nom }}</td>
                        <td>{{ $editeur->ville ?? '—' }}</td>
                        <td class="text-center">{{ $editeur->livres_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('gestion.editeurs.edit', $editeur) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form method="POST" action="{{ route('gestion.editeurs.destroy', $editeur) }}" class="d-inline"
                                  onsubmit="return confirm('Supprimer cet éditeur ? Les livres resteront au catalogue.');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Aucun éditeur enregistré.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $editeurs->links() }}
</div>
@endsection
