@extends('layouts.app', [
    'title' => 'Ajouter un éditeur',
    'breadcrumbs' => [
        ['label' => 'Gestion des éditeurs', 'url' => route('gestion.editeurs.index')],
        ['label' => 'Ajouter un éditeur'],
    ],
])

@section('content')
<div class="container">
    <h1 class="fw-bold mb-4">Ajouter un éditeur</h1>
    @include('gestion.editeurs._form', [
        'action' => route('gestion.editeurs.store'),
        'method' => 'POST',
        'editeur' => $editeur,
    ])
</div>
@endsection
