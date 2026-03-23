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
    public function it_returns_an_error_if_iban_is_duplicate()
    {
        // Ajouter un bénéficiaire initial
        $this->postJson('/beneficiaries', [
            'name' => 'Anna Smith',
            'iban' => 'FR7630006000011234567890189',
        ]);

        // Tenter d'ajouter un autre bénéficiaire avec le même IBAN
        $response = $this->postJson('/beneficiaries', [
            'name' => 'John Doe',
            'iban' => 'FR7630006000011234567890189',
        ]);

        $response->assertStatus(422)
                ->assertJson([
                    'error' => 'Validation failed',
                    'messages' => [
                        'iban' => ['Cet IBAN est déjà utilisé.'],
                    ]
                ]);
    }

}
