<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApiTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_status_api()
    {
        $response = $this->get('/api/status');

        $response->assertStatus(200);
    }

    public function test_post_api()
    {
        $response = $this->postJson('/api/data', [
            'name' => 'Test'
        ]);

        $response->assertStatus(200);
    }
}
