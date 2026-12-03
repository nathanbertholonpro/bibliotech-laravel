<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\View\View;

class CategorieController extends Controller
{
    /**
     * Liste des catégories actives, avec le nombre de livres de chacune.
     */
    public function index(): View
    {
        $categories = Categorie::actives()
            ->withCount('livres')
            ->orderBy('nom')
            ->get();

        return view('categories.index', ['categories' => $categories]);
    }

    /**
     * Tableau de bord public : catégories actives classées du fonds le plus fourni au moins fourni.
     */
    public function tableauDeBord(): View
    {
        $categories = Categorie::actives()
            ->withCount([
                'livres',
                'livres as livres_disponibles_count' => fn ($query) => $query->disponible(),
            ])
            ->orderByDesc('livres_count')
            ->orderBy('nom')
            ->get();

        return view('categories.tableau-de-bord', [
            'categories' => $categories,
        ]);
    }

    public function show(string $slug): View
    {
        $categorie = Categorie::with(['livres.auteur', 'livres.editeur', 'livres.categorie'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('categories.show', [
            'categorie' => $categorie,
            'livres' => $categorie->livres,
        ]);
    }
}
