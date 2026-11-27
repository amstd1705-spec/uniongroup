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
            ->assertSee('International Conference on')
            ->assertSee('Language')
            ->assertSee('provisional');
    }

    public function test_participation_and_information_pages_are_available(): void
    {
        foreach (['presenter', 'attendee', 'co-host', 'sponsor', 'partner'] as $role) {
            $this->get('/participate/' . $role)->assertOk();
        }

        $this->get('/abstract-submission')->assertOk()->assertSee('Submission preview');
        $this->get('/registration')->assertOk()->assertSee('Registration is not open.');
    }

    public function test_unknown_participation_roles_return_not_found(): void
    {
        $this->get('/participate/unknown')->assertNotFound();
    }
}
