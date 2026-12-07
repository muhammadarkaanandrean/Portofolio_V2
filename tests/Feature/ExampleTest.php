<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('id="skills-container"', false)
            ->assertSee('id="projects-container"', false)
            ->assertSee('id="certificates-container"', false)
            ->assertSee('id="github-stats-container"', false)
            ->assertSee('id="contact-form"', false)
            ->assertSee('name="sender_email"', false);
    }
}
