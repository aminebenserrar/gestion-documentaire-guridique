<?php

namespace Tests\Feature;

use App\Models\Utilisateur;
use Database\Seeders\RoleAndAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_user_with_role(): void
    {
        $this->seed(RoleAndAdminSeeder::class);

        $admin = Utilisateur::where('email', 'admin@ged-juridique.com')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'nom' => 'Client Secondaire',
                'email' => 'client2@ged-juridique.com',
                'password' => 'password',
                'password_confirmation' => 'password',
                'role' => 'Client',
            ])
            ->assertRedirect(route('admin.users.index'));

        $createdUser = Utilisateur::where('email', 'client2@ged-juridique.com')->first();

        $this->assertNotNull($createdUser);
        $this->assertTrue($createdUser->hasRole('Client'));
    }
}
