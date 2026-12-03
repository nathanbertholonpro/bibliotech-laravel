<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Administrateur', 'email' => 'admin@bibliotech.test', 'role' => 'admin'],
            ['name' => 'Bibliothécaire', 'email' => 'bibliothecaire@bibliotech.test', 'role' => 'bibliothecaire'],
            ['name' => 'Adhérent', 'email' => 'adherent@bibliotech.test', 'role' => 'adherent'],
        ] as $compte) {
            User::updateOrCreate(
                ['email' => $compte['email']],
                [...$compte, 'password' => 'motdepasse'],
            );
        }
    }
}
