<?php

namespace Tests\Feature;

use Tests\TestCase;

class WelcomePageTest extends TestCase
{
    public function test_welcome_page_shows_simple_description_and_login_button(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Gestion documentaire juridique')
            ->assertSee('Connectez-vous pour acceder a votre espace de travail.')
            ->assertSee('Se connecter');
    }
}
