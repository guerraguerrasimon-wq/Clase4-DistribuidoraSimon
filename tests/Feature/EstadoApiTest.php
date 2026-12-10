<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EstadoApiTest extends TestCase
{
    public function test_estado_endpoint_returns_ok_and_fecha(): void
    {
        $response = $this->getJson('/api/v1/estado');

        $response->assertStatus(200)
            ->assertJson([
                'ok' => true,
            ])
            ->assertJsonStructure([
                'ok',
                'fecha',
            ]);
    }
}
