@extends('layouts.app', [
    'title' => 'Modifier un éditeur',
    'breadcrumbs' => [
        ['label' => 'Gestion des éditeurs', 'url' => route('gestion.editeurs.index')],
        ['label' => 'Modifier un éditeur'],
    ],
])

@section('content')
<div class="container">
    <h1 class="fw-bold mb-4">Modifier un éditeur</h1>
    @include('gestion.editeurs._form', [
        'action' => route('gestion.editeurs.update', $editeur),
        'method' => 'PUT',
        'editeur' => $editeur,
    ])
</div>
@endsection
