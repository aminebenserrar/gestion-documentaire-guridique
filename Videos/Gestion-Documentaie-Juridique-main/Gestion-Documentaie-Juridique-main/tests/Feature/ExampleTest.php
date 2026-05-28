<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_page_is_accessible(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('DocPilot');
    }
}
