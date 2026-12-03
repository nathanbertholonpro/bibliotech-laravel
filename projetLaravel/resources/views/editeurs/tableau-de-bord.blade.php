@extends('layouts.app', [
    'title' => 'Tableau de bord des éditeurs',
    'breadcrumbs' => [['label' => 'Tableau de bord des éditeurs']],
])

@section('content')
<div class="container">
    <h1 class="fw-bold mb-2">Livres par éditeur</h1>
    <p class="text-muted mb-4">Les cinq éditeurs les plus représentés sont mis en évidence.</p>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Éditeur</th><th>Ville</th><th class="text-center">Nombre de livres</th></tr></thead>
                <tbody>
                    @forelse ($editeurs as $editeur)
                        <tr class="{{ $loop->index < 5 ? 'table-warning' : '' }}">
                            <td>
                                <a class="fw-semibold" href="{{ route('editeurs.show', $editeur) }}">{{ $editeur->nom }}</a>
                                @if ($loop->index < 5) <span class="badge bg-warning text-dark ms-2">Top 5</span> @endif
                            </td>
                            <td>{{ $editeur->ville ?? '—' }}</td>
                            <td class="text-center"><span class="badge bg-primary rounded-pill">{{ $editeur->livres_count }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Aucun éditeur enregistré.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
