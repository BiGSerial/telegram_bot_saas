<?php

namespace Tests\Feature;

use Tests\TestCase;

final class HealthEndpointTest extends TestCase
{
    public function test_liveness_endpoint_discloses_no_runtime_details(): void
    {
        $response = $this->get('/up');
        $response->assertOk();
        $response->assertDontSee('Laravel')->assertDontSee('PHP')->assertDontSee('database');
    }
}
