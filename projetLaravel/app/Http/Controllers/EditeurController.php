<?php

namespace App\Http\Controllers;

use App\Models\Editeur;
use Illuminate\View\View;

class EditeurController extends Controller
{
    public function show(Editeur $editeur): View
    {
        return view('editeurs.show', [
            'editeur' => $editeur->load(['livres.auteur', 'livres.categorie', 'livres.editeur']),
        ]);
    }

    public function tableauDeBord(): View
    {
        return view('editeurs.tableau-de-bord', [
            'editeurs' => Editeur::withCount('livres')
                ->orderByDesc('livres_count')
                ->orderBy('nom')
                ->get(),
        ]);
    }
}
