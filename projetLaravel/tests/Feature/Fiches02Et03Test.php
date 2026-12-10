<?php

namespace Tests\Feature;

use App\Http\Requests\AuteurRequest;
use App\Models\Auteur;
use App\Models\Editeur;
use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('fiches-02-03')]
class Fiches02Et03Test extends TestCase
{
    use RefreshDatabase;

    public function test_un_auteur_est_listé_par_ordre_alphabetique_et_par_pages_de_20(): void
    {
        foreach (range(21, 1) as $numero) {
            Auteur::factory()->create(['nom' => sprintf('Auteur %02d', $numero)]);
        }

        $this->actingAs($this->utilisateurAvecRole('admin'))
            ->get(route('gestion.auteurs.index'))
            ->assertOk()
            ->assertViewHas('auteurs', fn ($auteurs) => $auteurs instanceof LengthAwarePaginator
                && $auteurs->perPage() === 20
                && $auteurs->total() === 21
                && $auteurs->first()->nom === 'Auteur 01')
            ->assertSee('Auteur 01')
            ->assertDontSee('Auteur 21');
    }

    public function test_un_auteur_est_ajoute_avec_validation_et_message_de_confirmation(): void
    {
        $this->actingAs($this->utilisateurAvecRole('admin'))
            ->from(route('gestion.auteurs.create'))
            ->post(route('gestion.auteurs.store'), [
                'nom' => 'Nothomb',
                'prenom' => 'Amélie',
                'nationalite' => 'belge',
                'date_naissance' => '1966-07-09',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('auteurs', ['nom' => 'Nothomb', 'prenom' => 'Amélie']);

        $this->actingAs($this->utilisateurAvecRole('admin'))
            ->from(route('gestion.auteurs.create'))
            ->post(route('gestion.auteurs.store'), [
                'nom' => '',
                'nationalite' => str_repeat('x', 101),
                'date_naissance' => now()->addDay()->toDateString(),
            ])
            ->assertRedirect(route('gestion.auteurs.create'))
            ->assertSessionHasErrors(['nom', 'nationalite', 'date_naissance'])
            ->assertSessionHas('_old_input.nom', '');
    }

    public function test_la_fiche_et_le_tableau_de_bord_des_auteurs_affichent_livres_et_auteurs_sans_livre(): void
    {
        $auteurAvecLivre = Auteur::factory()->create(['nom' => 'Zola', 'prenom' => 'Émile']);
        $auteurSansLivre = Auteur::factory()->create(['nom' => 'Auteur isolé', 'prenom' => null]);
        Livre::factory()->create(['titre' => 'Germinal', 'auteur_id' => $auteurAvecLivre->id]);

        $this->actingAs($this->utilisateurAvecRole('admin'))
            ->get(route('gestion.auteurs.show', $auteurAvecLivre))
            ->assertOk()
            ->assertSee('Émile Zola')
            ->assertSee('Germinal');

        $this->actingAs($this->utilisateurAvecRole('admin'))
            ->get(route('gestion.auteurs.tableau-de-bord'))
            ->assertOk()
            ->assertSee('Auteur isolé')
            ->assertViewHas('auteursSansLivre', fn ($auteurs) => $auteurs->contains('id', $auteurSansLivre->id));
    }

    public function test_un_bibliothecaire_ne_peut_pas_acceder_a_la_gestion_des_auteurs(): void
    {
        $this->actingAs($this->bibliothecaire())
            ->get(route('gestion.auteurs.index'))
            ->assertForbidden();

        $this->actingAs($this->bibliothecaire())
            ->get(route('home'))
            ->assertDontSee('Gestion auteurs');
    }

    public function test_editeur_est_relie_aux_livres_et_sa_suppression_conserve_les_livres(): void
    {
        $this->assertTrue(Schema::hasColumns('editeurs', ['id', 'nom', 'ville', 'site_web']));
        $this->assertTrue(Schema::hasColumn('livres', 'editeur_id'));

        $editeur = Editeur::create([
            'nom' => 'Gallimard',
            'ville' => 'Paris',
            'site_web' => 'https://www.gallimard.fr',
        ]);
        $livre = Livre::factory()->create(['titre' => 'La Peste', 'editeur_id' => $editeur->id]);

        $this->get(route('editeurs.show', $editeur))
            ->assertOk()
            ->assertSee('Paris')
            ->assertSee('https://www.gallimard.fr')
            ->assertSee('La Peste');

        $this->actingAs($this->bibliothecaire())
            ->delete(route('gestion.editeurs.destroy', $editeur))
            ->assertRedirect(route('gestion.editeurs.index'));

        $this->assertDatabaseHas('livres', ['id' => $livre->id, 'titre' => 'La Peste', 'editeur_id' => null]);
    }

    public function test_un_editeur_peut_etre_cree_et_modifie_dans_l_espace_de_gestion(): void
    {
        $this->actingAs($this->bibliothecaire())
            ->get(route('gestion.editeurs.create'))
            ->assertOk()
            ->assertSee('name="site_web"', false);

        $this->actingAs($this->bibliothecaire())
            ->post(route('gestion.editeurs.store'), [
                'nom' => 'Actes Sud',
                'ville' => 'Arles',
                'site_web' => 'https://www.actes-sud.fr',
            ])
            ->assertRedirect(route('gestion.editeurs.index'))
            ->assertSessionHas('success');

        $editeur = Editeur::where('nom', 'Actes Sud')->firstOrFail();

        $this->actingAs($this->bibliothecaire())
            ->put(route('gestion.editeurs.update', $editeur), [
                'nom' => 'Actes Sud',
                'ville' => 'Paris',
                'site_web' => 'https://www.actes-sud.fr',
            ])
            ->assertRedirect(route('gestion.editeurs.index'));

        $this->assertDatabaseHas('editeurs', ['id' => $editeur->id, 'ville' => 'Paris']);
    }

    public function test_la_migration_reprend_et_dedoublonne_les_editeurs_textuels(): void
    {
        $migration = require database_path('migrations/2026_12_03_000003_create_editeurs_table_and_link_livres.php');
        $migration->down();

        $livres = Livre::factory()->count(2)->create();
        DB::table('livres')->where('id', $livres[0]->id)->update(['editeur' => 'Gallimard']);
        DB::table('livres')->where('id', $livres[1]->id)->update(['editeur' => 'Ed. Gallimard']);

        $migration->up();

        $this->assertDatabaseCount('editeurs', 1);
        $this->assertFalse(Schema::hasColumn('livres', 'editeur'));
        $this->assertSame(
            1,
            DB::table('livres')->whereIn('id', $livres->modelKeys())->distinct()->count('editeur_id')
        );
        $this->assertDatabaseHas('editeurs', ['nom' => 'Gallimard']);
    }

    public function test_la_recherche_du_catalogue_tient_compte_du_nom_de_l_editeur(): void
    {
        $editeur = Editeur::create(['nom' => 'Éditions du Minuit']);
        $livre = Livre::factory()->create(['titre' => 'Livre recherché', 'editeur_id' => $editeur->id]);
        Livre::factory()->create(['titre' => 'Autre livre']);

        $this->get(route('livres.search', ['q' => 'Minuit']))
            ->assertOk()
            ->assertSee($livre->titre)
            ->assertDontSee('Autre livre');
    }

    public function test_le_tableau_de_bord_editeurs_met_en_evidence_les_cinq_premiers(): void
    {
        foreach (range(1, 6) as $rang) {
            $editeur = Editeur::create(['nom' => sprintf('Éditeur %02d', $rang)]);
            Livre::factory()->count(7 - $rang)->create(['editeur_id' => $editeur->id]);
        }

        $response = $this->get(route('editeurs.tableau-de-bord'))
            ->assertOk()
            ->assertSeeInOrder(['Éditeur 01', 'Éditeur 02', 'Éditeur 03', 'Éditeur 04', 'Éditeur 05', 'Éditeur 06']);

        $this->assertSame(5, substr_count($response->getContent(), 'Top 5'));
    }

    public function test_les_regles_auteur_sont_reutilisables_dans_une_form_request(): void
    {
        $regles = (new AuteurRequest)->rules();

        $this->assertSame('required', $regles['nom'][0]);
        $this->assertContains('max:100', $regles['nationalite']);
        $this->assertContains('before_or_equal:today', $regles['date_naissance']);
    }
}
