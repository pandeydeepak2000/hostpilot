<?php

namespace Tests\Feature;

use Tests\TestCase;

class DomainAvailabilityTest extends TestCase
{
    public function test_domain_availability_requires_a_valid_domain(): void
    {
        $this->postJson('/api/v1/domains/availability', ['domain' => 'not a domain'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('domain');
    }

    public function test_domain_availability_does_not_claim_success_without_a_registrar(): void
    {
        config(['hostpilot.domains.registrar' => null]);

        $this->postJson('/api/v1/domains/availability', ['domain' => 'example.com'])
            ->assertStatus(503)
            ->assertJsonPath('code', 'REGISTRAR_NOT_CONFIGURED');
    }
}
