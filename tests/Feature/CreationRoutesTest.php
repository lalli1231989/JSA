<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreationRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_static_create_routes_are_not_captured_by_model_show_routes(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin)->get(route('clients.create'))->assertOk();
        $this->actingAs($admin)->get(route('claims.create'))->assertOk();
    }

    public function test_claim_create_route_renders_in_french_without_arabic_fragments(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'preferred_locale' => 'fr',
        ]);

        $response = $this->actingAs($admin)->get(route('claims.create'));

        $response->assertOk();
        $this->assertDoesNotMatchRegularExpression('/[\x{0600}-\x{06FF}]/u', (string) $response->getContent());
    }
}
