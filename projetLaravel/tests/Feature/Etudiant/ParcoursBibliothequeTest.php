<?php

namespace Tests\Feature\Etudiant;

use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParcoursBibliothequeTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_nouveau_compte_est_inscrit_comme_adherent(): void
    {
        $this->post(route('register'), [
            'name' => 'Camille Martin',
            'email' => 'camille@example.test',
            'password' => 'mot-de-passe-solide',
            'password_confirmation' => 'mot-de-passe-solide',
        ])->assertRedirect('/');

        $this->assertDatabaseHas('users', [
            'email' => 'camille@example.test',
            'role' => 'adherent',
        ]);
    }

    public function test_le_resume_d_un_livre_est_affiche_comme_texte(): void
    {
        $livre = Livre::factory()->create(['resume' => '<b>Résumé</b>']);

        $this->get(route('livres.show', $livre->id))
            ->assertOk()
            ->assertSee('&lt;b&gt;Résumé&lt;/b&gt;', false);
    }
}
