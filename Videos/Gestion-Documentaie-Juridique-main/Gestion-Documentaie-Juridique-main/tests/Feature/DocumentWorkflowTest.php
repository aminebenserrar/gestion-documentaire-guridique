<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Utilisateur;
use Database\Seeders\RoleAndAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_document_can_be_created_validated_and_archived(): void
    {
        Storage::fake('local');
        $this->seed(RoleAndAdminSeeder::class);

        $manager = Utilisateur::where('email', 'gestionnaire@ged-juridique.com')->firstOrFail();
        $responsable = Utilisateur::where('email', 'responsable@ged-juridique.com')->firstOrFail();
        $archiviste = Utilisateur::where('email', 'archiviste@ged-juridique.com')->firstOrFail();
        $auditeur = Utilisateur::where('email', 'auditeur@ged-juridique.com')->firstOrFail();
        $client = Utilisateur::where('email', 'client@ged-juridique.com')->firstOrFail();

        $this->actingAs($manager)
            ->post(route('documents.store'), [
                'titre' => 'Contrat test',
                'description' => 'Description de test',
                'type' => 'Contrat',
                'client_id' => $client->id,
                'auditeur_id' => $auditeur->id,
                'fichier' => UploadedFile::fake()->create('contrat.pdf', 200),
            ])
            ->assertRedirect();

        $document = Document::where('titre', 'Contrat test')->firstOrFail();

        $this->assertEquals(Document::STATUS_SAISI, $document->statut);

        $this->actingAs($responsable)
            ->post(route('reviews.approve', $document), [
                'commentaire' => 'Conforme.',
            ])
            ->assertSessionHas('success');

        $document->refresh();
        $this->assertEquals(Document::STATUS_VALIDE, $document->statut);

        $this->actingAs($archiviste)
            ->post(route('archives.store', $document))
            ->assertSessionHas('success');

        $document->refresh();
        $this->assertEquals(Document::STATUS_ARCHIVE, $document->statut);

        $this->assertDatabaseHas('log_evenements', [
            'document_id' => $document->id,
            'action' => 'Archivage Definitif',
        ]);
    }

    public function test_document_can_be_created_without_file(): void
    {
        Storage::fake('local');
        $this->seed(RoleAndAdminSeeder::class);

        $manager = Utilisateur::where('email', 'gestionnaire@ged-juridique.com')->firstOrFail();

        $this->actingAs($manager)
            ->post(route('documents.store'), [
                'titre' => 'Document sans fichier',
                'description' => 'Creation sans piece jointe',
                'type' => 'Note',
            ])
            ->assertRedirect();

        $document = Document::where('titre', 'Document sans fichier')->firstOrFail();

        $this->assertNull($document->cheminFichier);
        $this->assertEquals(Document::STATUS_SAISI, $document->statut);
    }

    public function test_manager_can_preview_owned_documents_and_edit_only_editable_ones(): void
    {
        Storage::fake('local');
        $this->seed(RoleAndAdminSeeder::class);

        $manager = Utilisateur::where('email', 'gestionnaire@ged-juridique.com')->firstOrFail();
        $draft = Document::where('titre', 'Contrat de prestation - Brouillon')->firstOrFail();
        $validated = Document::where('titre', 'Convention de service - Validee')->firstOrFail();

        $this->actingAs($manager)
            ->get(route('documents.show', $draft))
            ->assertOk();

        $this->actingAs($manager)
            ->get(route('documents.show', $validated))
            ->assertOk();

        $this->actingAs($manager)
            ->get(route('documents.edit', $draft))
            ->assertOk();

        $this->actingAs($manager)
            ->get(route('documents.edit', $validated))
            ->assertForbidden();
    }

    public function test_manager_can_filter_documents_by_status_from_index(): void
    {
        Storage::fake('local');
        $this->seed(RoleAndAdminSeeder::class);

        $manager = Utilisateur::where('email', 'gestionnaire@ged-juridique.com')->firstOrFail();

        $response = $this->actingAs($manager)
            ->get(route('documents.index', ['status' => Document::STATUS_VALIDE]));

        $response->assertOk()
            ->assertSee('Mes documents - 3 affiche(s)')
            ->assertSee('Valides');

        $documents = $response->viewData('documents');

        $this->assertCount(3, $documents);
        $this->assertSame([
            'Convention de service - Validee',
            'Contrat cadre IT - Valide',
            'Convention fournisseur - Validee',
        ], $documents->pluck('titre')->all());
    }
}
