<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuteurRequest;
use App\Models\Auteur;
use Illuminate\View\View;

class AuteurController extends Controller
{
    public function index(): View
    {
        return view('gestion.auteurs.index', [
            'auteurs' => Auteur::withCount('livres')
                ->orderBy('nom')
                ->orderBy('prenom')
                ->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('gestion.auteurs.create');
    }

    public function store(AuteurRequest $request)
    {
        $auteur = Auteur::create($request->validated());

        return redirect()->route('gestion.auteurs.show', $auteur)
            ->with('success', "L’auteur {$auteur->nom_complet} a été ajouté.");
    }

    public function show(Auteur $auteur): View
    {
        return view('gestion.auteurs.show', [
            'auteur' => $auteur->load(['livres.editeur', 'livres.categorie']),
        ]);
    }

    public function tableauDeBord(): View
    {
        return view('gestion.auteurs.tableau-de-bord', [
            'auteurs' => Auteur::withCount('livres')
                ->orderByDesc('livres_count')
                ->orderBy('nom')
                ->orderBy('prenom')
                ->get(),
            'auteursSansLivre' => Auteur::doesntHave('livres')
                ->orderBy('nom')
                ->orderBy('prenom')
                ->get(),
        ]);
    }
}
