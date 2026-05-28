<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Classe Document du diagramme de classes
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();                                                               // id : Long
            $table->string('titre');                                                    // titre : String
            $table->string('description');                                              // description : String
            $table->string('cheminFichier');                                            // cheminFichier : String
            $table->timestamp('dateCreation')->useCurrent();                            // dateCreation : DateTime
            $table->enum('statut', ['SAISI', 'VALIDE', 'ARCHIVE', 'REJETE'])
                  ->default('SAISI');                                                   // statut : StatutDocument
            $table->string('type');                                                     // type : String

            $isSqlSrv = Schema::getConnection()->getDriverName() === 'sqlsrv';

            // Association : GestionnaireDeSaisie "1" -- "0..*" Document : gerer >
            $table->foreignId('gestionnaire_id')
                  ->constrained('utilisateurs')
                  ->onDelete($isSqlSrv ? 'no action' : 'cascade');

            // Association : ResponsableJuridique "1" -- "0..*" Document : valider >
            $table->foreignId('responsable_id')
                  ->nullable()
                  ->constrained('utilisateurs')
                  ->onDelete($isSqlSrv ? 'no action' : 'set null');

            // Association : Archiviste "1" -- "0..*" Document : archive >
            $table->foreignId('archiviste_id')
                  ->nullable()
                  ->constrained('utilisateurs')
                  ->onDelete($isSqlSrv ? 'no action' : 'set null');

            // Association : Auditeur "1" -- "0..*" Document : audite >
            $table->foreignId('auditeur_id')
                  ->nullable()
                  ->constrained('utilisateurs')
                  ->onDelete($isSqlSrv ? 'no action' : 'set null');

            // Association : ConsultantClient "1" -- "0..*" Document : consulte >
            $table->foreignId('client_id')
                  ->nullable()
                  ->constrained('utilisateurs')
                  ->onDelete($isSqlSrv ? 'no action' : 'set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
