<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Http\Requests\LivreRequest;
use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Editeur;
use App\Models\Livre;

class LivreController extends Controller
{
    public function index()
    {
        $livres = Livre::with(['auteur', 'categorie', 'editeur'])
            ->when(request()->filled('categorie'), fn ($query) => $query->where('categorie_id', request('categorie')))
            ->orderBy('titre')
            ->paginate(15)
            ->withQueryString();

        return view('gestion.livres.index', [
            'livres' => $livres,
            'categories' => Categorie::orderBy('nom')->get(),
            'categorieSelectionnee' => request('categorie'),
        ]);
    }

    public function create()
    {
        return view('gestion.livres.create', [
            'auteurs' => Auteur::orderBy('nom')->get(),
            'categories' => Categorie::orderBy('nom')->get(),
            'editeurs' => Editeur::orderBy('nom')->get(),
        ]);
    }

    public function store(LivreRequest $request)
    {
        $donnees = $request->validated();
        $donnees['disponible'] = $request->boolean('disponible');

        $livre = Livre::create($donnees);

        return redirect()->route('gestion.livres.index')
            ->with('success', "« {$livre->titre} » a été ajouté.");
    }

    public function show(Livre $livre)
    {
        $livre->load(['auteur', 'categorie', 'editeur']);

        return view('gestion.livres.show', ['livre' => $livre]);
    }

    public function edit(Livre $livre)
    {
        return view('gestion.livres.edit', [
            'livre' => $livre,
            'auteurs' => Auteur::orderBy('nom')->get(),
            'categories' => Categorie::orderBy('nom')->get(),
            'editeurs' => Editeur::orderBy('nom')->get(),
        ]);
    }

    public function update(LivreRequest $request, Livre $livre)
    {
        $livre->update([
            ...$request->validated(),
            'disponible' => $request->boolean('disponible'),
        ]);

        return redirect()->route('gestion.livres.index')
            ->with('success', "« {$livre->titre} » a été modifié.");
    }

    public function destroy(Livre $livre)
    {
        $titre = $livre->titre;
        $livre->delete();

        return redirect()->route('gestion.livres.index')
            ->with('success', "« {$titre} » a été supprimé.");
    }
}
