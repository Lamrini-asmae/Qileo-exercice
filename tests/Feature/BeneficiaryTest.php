<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class BeneficiaryTest extends TestCase
{
    use RefreshDatabase;

    public function it_can_store_a_beneficiary()
    {
        $response = $this->postJson('/beneficiaries', [
            'name' => 'Anna Smith',
            'iban' => 'FR7630006000011234567890189',
        ]);

        $response->assertStatus(201)
                 ->assertJson([
                     'success' => true,
                 ]);

        $this->assertDatabaseHas('beneficiaries', [
            'name' => 'Anna Smith',
            'iban' => 'FR7630006000011234567890189',
        ]);
    }

}
