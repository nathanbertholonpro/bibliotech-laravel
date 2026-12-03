<?php

namespace Tests\Feature;

use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Fiche01Test extends TestCase
{
    use RefreshDatabase;

    public function test_vitrine_nouveautes_affiche_les_6_derniers_livres_disponibles(): void
    {
        $categorie = Categorie::factory()->create(['nom' => 'Roman']);
        $auteur = Auteur::factory()->create(['nom' => 'Victor Hugo']);

        Livre::factory()->create([
            'titre' => 'Livre Indisponible',
            'disponible' => false,
            'categorie_id' => $categorie->id,
            'auteur_id' => $auteur->id,
            'created_at' => now()->addMinute(),
        ]);

        $ancien = Livre::factory()->create([
            'titre' => 'Livre Trop Ancien',
            'disponible' => true,
            'categorie_id' => $categorie->id,
            'auteur_id' => $auteur->id,
            'created_at' => now()->subDays(10),
        ]);

        $recents = Livre::factory()->count(6)->create([
            'disponible' => true,
            'categorie_id' => $categorie->id,
            'auteur_id' => $auteur->id,
            'created_at' => now(),
        ]);

        $this->get(route('livres.nouveautes'))
            ->assertOk()
            ->assertSee($recents->first()->titre)
            ->assertSee('Victor Hugo')
            ->assertSee('Roman')
            ->assertDontSee('Livre Indisponible')
            ->assertDontSee($ancien->titre);
    }

    public function test_page_mediatheque_n_interroge_pas_la_base_de_donnees(): void
    {
        DB::enableQueryLog();

        $this->get(route('mediatheque'))
            ->assertOk()
            ->assertSee('Horaires');

        $this->assertCount(0, DB::getQueryLog());
    }

    public function test_tableau_de_bord_affiche_categories_actives_triees_par_fonds(): void
    {
        $petite = Categorie::factory()->create(['nom' => 'Poésie', 'active' => true]);
        $grande = Categorie::factory()->create(['nom' => 'Science-fiction', 'active' => true]);
        Categorie::factory()->inactive()->create(['nom' => 'Archives']);

        Livre::factory()->create(['categorie_id' => $petite->id, 'disponible' => true]);
        Livre::factory()->count(2)->create(['categorie_id' => $grande->id, 'disponible' => true]);
        Livre::factory()->create(['categorie_id' => $grande->id, 'disponible' => false]);

        $this->get(route('categories.tableau-de-bord'))
            ->assertOk()
            ->assertSeeInOrder(['Science-fiction', 'Poésie'])
            ->assertDontSee('Archives');
    }
}
