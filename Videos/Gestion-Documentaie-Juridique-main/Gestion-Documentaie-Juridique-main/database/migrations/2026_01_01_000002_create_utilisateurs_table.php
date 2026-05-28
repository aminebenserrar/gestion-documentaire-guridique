<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Classe abstraite Utilisateur du diagramme - table parent pour l'héritage
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->id();                       // id : Long
            $table->string('nom');              // nom : String
            $table->string('email')->unique();  // email : String
            $table->string('motDePasse');       // motDePasse : String
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};
