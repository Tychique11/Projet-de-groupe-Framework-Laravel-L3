<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pvs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('annee_academique_id')->constrained('annees_academiques');
            $table->foreignId('filiere_id')->constrained('filieres');
            $table->foreignId('sous_filiere_id')->nullable()->constrained('sous_filieres');
            $table->foreignId('niveau_id')->constrained('niveaux');
            $table->string('groupe', 10)->nullable();
            $table->date('date_deliberation');
            $table->string('fichier_path');
            $table->string('fichier_nom_original');
            $table->string('fichier_mime', 100);
            $table->unsignedBigInteger('fichier_taille');
            $table->char('fichier_hash', 64);
            $table->text('observations')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('deleted_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['filiere_id', 'annee_academique_id', 'niveau_id']);
            $table->index('fichier_hash');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pvs');
    }
};
