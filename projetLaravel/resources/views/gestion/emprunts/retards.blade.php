@extends('layouts.app', ['title' => 'Emprunts en retard'])

@section('content')
<div class="container">
    <h1 class="fw-bold mb-4">Emprunts en retard</h1>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead><tr><th>Livre</th><th>Adhérent</th><th>Retour prévu</th><th></th></tr></thead>
            <tbody>
                @forelse ($emprunts as $emprunt)
                    <tr>
                        <td>{{ $emprunt->livre->titre }}</td>
                        <td>{{ $emprunt->user->name }}</td>
                        <td>{{ $emprunt->retour_prevu_le->format('d/m/Y') }}</td>
                        <td>
                            <form method="POST" action="{{ route('gestion.emprunts.retour', $emprunt) }}">
                                @csrf
                                <button class="btn btn-sm btn-primary">Enregistrer le retour</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Aucun emprunt en retard.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
