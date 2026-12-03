@extends('layouts.app', [
    'title' => 'La médiathèque',
    'breadcrumbs' => [
        ['label' => 'La médiathèque'],
    ],
])

@section('content')
<div class="container">
    <h1 class="h2 mb-4"><i class="fas fa-landmark text-primary me-2"></i>Présentation de la médiathèque BiblioTech</h1>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 card-title mb-3"><i class="fas fa-map-marker-alt text-danger me-2"></i>Adresse & Accès</h2>
                    <p class="mb-2"><strong>Médiathèque associative BiblioTech</strong></p>
                    <p class="mb-2">12 Rue de la Culture<br>42000 Saint-Étienne</p>
                    <p class="text-muted mb-0">
                        Accès tramway T1 / T2 — Arrêt « Médiathèque ».<br>
                        Consultation sur place libre et gratuite pour tous les publics.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 card-title mb-3"><i class="fas fa-clock text-primary me-2"></i>Horaires d'ouverture</h2>
                    <table class="table table-sm mb-0">
                        <tbody>
                            <tr>
                                <th scope="row">Lundi</th>
                                <td class="text-muted">Fermé</td>
                            </tr>
                            <tr>
                                <th scope="row">Mardi</th>
                                <td>10h00 – 12h30 / 14h00 – 18h30</td>
                            </tr>
                            <tr>
                                <th scope="row">Mercredi</th>
                                <td>09h30 – 18h30 (journée continue)</td>
                            </tr>
                            <tr>
                                <th scope="row">Jeudi</th>
                                <td>14h00 – 18h30</td>
                            </tr>
                            <tr>
                                <th scope="row">Vendredi</th>
                                <td>10h00 – 12h30 / 14h00 – 19h00</td>
                            </tr>
                            <tr>
                                <th scope="row">Samedi</th>
                                <td>09h30 – 17h00</td>
                            </tr>
                            <tr>
                                <th scope="row">Dimanche</th>
                                <td class="text-muted">Fermé</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
