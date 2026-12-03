<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategorieController extends Controller
{
    public function index(): View
    {
        return view('gestion.categories.index', [
            'categories' => Categorie::withCount('livres')->orderBy('nom')->get(),
        ]);
    }

    public function create(): View
    {
        return view('gestion.categories.form', ['categorie' => new Categorie]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:categories,nom'],
            'couleur' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $validated['slug'] = $this->slugDisponible($validated['nom']);
        $validated['couleur'] = $validated['couleur'] ?? '#6B7280';
        Categorie::create($validated);

        return redirect()->route('gestion.categories.index')->with('success', 'La catégorie a été créée.');
    }

    public function edit(Categorie $categorie): View
    {
        return view('gestion.categories.form', ['categorie' => $categorie]);
    }

    public function update(Request $request, Categorie $categorie): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:categories,nom,'.$categorie->id],
            'couleur' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        if ($validated['nom'] !== $categorie->nom) {
            $validated['slug'] = $this->slugDisponible($validated['nom'], $categorie);
        }
        $categorie->update($validated);

        return redirect()->route('gestion.categories.index')->with('success', 'La catégorie a été modifiée.');
    }

    public function destroy(Categorie $categorie): RedirectResponse
    {
        if ($categorie->livres()->exists()) {
            return redirect()->route('gestion.categories.index')
                ->with('error', 'Cette catégorie contient encore des livres.');
        }

        $categorie->delete();

        return redirect()->route('gestion.categories.index')->with('success', 'La catégorie a été supprimée.');
    }

    private function slugDisponible(string $nom, ?Categorie $categorie = null): string
    {
        $base = Str::slug($nom);
        $slug = $base;
        $suffixe = 2;

        while (Categorie::where('slug', $slug)->when($categorie, fn ($query) => $query->whereKeyNot($categorie->id))->exists()) {
            $slug = $base.'-'.$suffixe++;
        }

        return $slug;
    }
}
