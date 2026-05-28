<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Classe ResponsableJuridique herite de Utilisateur du diagramme
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('responsable_juridiques', function (Blueprint $table) {
            // Cle etrangere vers utilisateurs (heritage)
            $table->foreignId('utilisateur_id')
                  ->primary()
                  ->constrained('utilisateurs')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('responsable_juridiques');
    }
};
