<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Http\Requests\EditeurRequest;
use App\Models\Editeur;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EditeurController extends Controller
{
    public function index(): View
    {
        return view('gestion.editeurs.index', [
            'editeurs' => Editeur::withCount('livres')->orderBy('nom')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('gestion.editeurs.create', ['editeur' => new Editeur]);
    }

    public function store(EditeurRequest $request): RedirectResponse
    {
        $editeur = Editeur::create($request->validated());

        return redirect()->route('gestion.editeurs.index')
            ->with('success', "L’éditeur {$editeur->nom} a été ajouté.");
    }

    public function edit(Editeur $editeur): View
    {
        return view('gestion.editeurs.edit', compact('editeur'));
    }

    public function update(EditeurRequest $request, Editeur $editeur): RedirectResponse
    {
        $editeur->update($request->validated());

        return redirect()->route('gestion.editeurs.index')
            ->with('success', "L’éditeur {$editeur->nom} a été modifié.");
    }

    public function destroy(Editeur $editeur): RedirectResponse
    {
        $nom = $editeur->nom;
        $editeur->delete();

        return redirect()->route('gestion.editeurs.index')
            ->with('success', "L’éditeur {$nom} a été supprimé. Ses livres sont conservés.");
    }
}
