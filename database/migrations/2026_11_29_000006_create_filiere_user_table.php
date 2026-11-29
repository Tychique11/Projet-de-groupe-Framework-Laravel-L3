<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('filiere_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('filiere_id')->constrained('filieres');
            $table->timestamps();
            $table->unique(['user_id', 'filiere_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('filiere_user');
    }
};
