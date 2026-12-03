<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('editeurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->unique();
            $table->string('ville')->nullable();
            $table->string('site_web')->nullable();
            $table->timestamps();
        });

        Schema::table('livres', function (Blueprint $table) {
            $table->foreignId('editeur_id')
                ->nullable()
                ->after('auteur_id')
                ->constrained('editeurs')
                ->nullOnDelete();
        });

        if (Schema::hasColumn('livres', 'editeur')) {
            $editeurs = [];

            DB::table('livres')
                ->select(['id', 'editeur'])
                ->whereNotNull('editeur')
                ->orderBy('id')
                ->chunkById(100, function ($livres) use (&$editeurs) {
                    foreach ($livres as $livre) {
                        $nom = trim((string) $livre->editeur);
                        if ($nom === '') {
                            continue;
                        }

                        $nomCanonique = preg_replace('/^(?:ed|éd)\.?\s+/iu', '', $nom) ?: $nom;
                        $cle = mb_strtolower(trim($nomCanonique));

                        if (! isset($editeurs[$cle])) {
                            $editeurs[$cle] = DB::table('editeurs')->insertGetId([
                                'nom' => trim($nomCanonique),
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }

                        DB::table('livres')
                            ->where('id', $livre->id)
                            ->update(['editeur_id' => $editeurs[$cle]]);
                    }
                });

            Schema::table('livres', function (Blueprint $table) {
                $table->dropColumn('editeur');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('livres', 'editeur')) {
            Schema::table('livres', function (Blueprint $table) {
                $table->string('editeur')->nullable();
            });
        }

        DB::table('livres')
            ->join('editeurs', 'livres.editeur_id', '=', 'editeurs.id')
            ->whereNotNull('livres.editeur_id')
            ->select(['livres.id', 'editeurs.nom as editeur'])
            ->chunkById(100, function ($livres) {
                foreach ($livres as $livre) {
                    DB::table('livres')
                        ->where('id', $livre->id)
                        ->update(['editeur' => $livre->editeur]);
                }
            }, 'livres.id', 'id');

        Schema::table('livres', function (Blueprint $table) {
            $table->dropConstrainedForeignId('editeur_id');
        });

        Schema::dropIfExists('editeurs');
    }
};
