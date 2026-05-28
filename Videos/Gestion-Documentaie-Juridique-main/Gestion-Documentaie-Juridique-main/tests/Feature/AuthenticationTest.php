<?php

namespace Tests\Feature;

use Database\Seeders\RoleAndAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_user_can_log_in_and_log_out(): void
    {
        $this->seed(RoleAndAdminSeeder::class);

        $this->post('/login', [
            'email' => 'gestionnaire@ged-juridique.com',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/');

        $this->assertGuest();
    }
}
