<?php

namespace Tests\Feature;

use App\Models\Utilisateur;
use Database\Seeders\RoleAndAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkspaceFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_open_notifications_center(): void
    {
        $this->seed(RoleAndAdminSeeder::class);

        $manager = Utilisateur::where('email', 'gestionnaire@ged-juridique.com')->firstOrFail();

        $this->actingAs($manager)
            ->get(route('workspace.notifications'))
            ->assertOk()
            ->assertSee('Centre de notifications')
            ->assertSee('Documents valides', false)
            ->assertSee('Validation', false);
    }

    public function test_workspace_search_returns_only_accessible_documents(): void
    {
        $this->seed(RoleAndAdminSeeder::class);

        $manager = Utilisateur::where('email', 'gestionnaire@ged-juridique.com')->firstOrFail();

        $this->actingAs($manager)
            ->get(route('workspace.search', ['q' => 'Convention']))
            ->assertOk()
            ->assertSee('Convention de service - Validee')
            ->assertDontSee('Aucun document accessible');
    }

    public function test_admin_can_export_explorer_csv(): void
    {
        $this->seed(RoleAndAdminSeeder::class);

        $admin = Utilisateur::where('email', 'admin@ged-juridique.com')->firstOrFail();

        $response = $this->actingAs($admin)
            ->get(route('admin.explorer.export', ['statut' => 'ARCHIVE']));

        $response->assertOk();
        $response->assertStreamed();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $response->assertHeader('content-disposition');
        $this->assertStringContainsString('Accord cadre - Archive', $response->streamedContent());
    }
}
