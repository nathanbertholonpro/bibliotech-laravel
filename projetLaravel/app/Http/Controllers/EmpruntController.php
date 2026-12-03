<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\Livre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EmpruntController extends Controller
{
    public function emprunter(Livre $livre): RedirectResponse
    {
        $emprunt = DB::transaction(function () use ($livre) {
            $livre = Livre::query()->lockForUpdate()->findOrFail($livre->id);
            $user = auth()->user();

            if (! $livre->disponible) {
                return false;
            }

            if ($user->emprunts()->enCours()->count() >= 3) {
                return false;
            }

            Emprunt::create([
                'user_id' => $user->id,
                'livre_id' => $livre->id,
                'emprunte_le' => today(),
                'retour_prevu_le' => today()->addDays(21),
            ]);
            $livre->update(['disponible' => false]);

            return true;
        });

        if (! $emprunt) {
            return back()->with('error', 'Ce livre ne peut pas être emprunté.');
        }

        return back()->with('success', 'Le livre a été emprunté pour 21 jours.');
    }

    public function mes(): View
    {
        return view('emprunts.mes', [
            'emprunts' => auth()->user()->emprunts()->with('livre')->latest()->get(),
        ]);
    }

    public function retour(Emprunt $emprunt): RedirectResponse
    {
        DB::transaction(function () use ($emprunt): void {
            $emprunt->update(['rendu_le' => today()]);
            $emprunt->livre()->update(['disponible' => true]);
        });

        return back()->with('success', 'Le retour du livre a été enregistré.');
    }

    public function retards(): View
    {
        return view('gestion.emprunts.retards', [
            'emprunts' => Emprunt::with(['user', 'livre'])
                ->enCours()
                ->whereDate('retour_prevu_le', '<', today())
                ->orderBy('retour_prevu_le')
                ->get(),
        ]);
    }
}
