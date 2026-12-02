<?php

namespace Tests\Feature;

use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        Profile::create([
            'history' => 'Sejarah',
            'vision' => 'Visi',
            'mission' => 'Misi',
            'camat_name' => 'Camat',
            'camat_nip' => '123',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
