<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Classe LogEvenement du diagramme de classes
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_evenements', function (Blueprint $table) {
            $table->id();                                                    // id : Long
            $table->string('action');                                        // action : String
            $table->timestamp('dateHeure')->useCurrent();                   // dateHeure : DateTime
            $table->string('details');                                       // details : String
            $table->string('adresseIP');                                     // adresseIP : String

            $isSqlSrv = Schema::getConnection()->getDriverName() === 'sqlsrv';

            // Association : Utilisateur "1" -- "0..*" LogEvenement
            $table->foreignId('utilisateur_id')
                  ->constrained('utilisateurs')
                  ->onDelete($isSqlSrv ? 'no action' : 'cascade');

            // Association : Document "1" *-- "0..*" LogEvenement
            $table->foreignId('document_id')
                  ->constrained('documents')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_evenements');
    }
};
