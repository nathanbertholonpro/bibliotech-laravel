<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emprunts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('livre_id')->constrained('livres')->cascadeOnDelete();
            $table->date('emprunte_le');
            $table->date('retour_prevu_le');
            $table->date('rendu_le')->nullable();
            $table->timestamps();
            $table->index(['rendu_le', 'retour_prevu_le']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emprunts');
    }
};
