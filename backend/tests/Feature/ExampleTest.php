<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_backend_entry_redirects_to_administration(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/admin');
    }
}
