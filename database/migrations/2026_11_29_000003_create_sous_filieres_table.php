<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sous_filieres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('filiere_id')->constrained('filieres');
            $table->string('code', 20);
            $table->string('nom');
            $table->boolean('actif')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['filiere_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sous_filieres');
    }
};
