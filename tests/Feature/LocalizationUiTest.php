<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_key_pages_render_in_french_without_arabic_fragments(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($user)
            ->from('/dashboard')
            ->post('/locale/fr')
            ->assertRedirect('/dashboard');

        $routes = [
            '/dashboard',
            '/policies',
            '/clients',
            '/claims',
            '/company-payments',
            '/production-logs',
            '/settings',
            '/certificate-inventory',
            '/setup/initial-data',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($user)->get($route);
            $response->assertOk();

            $content = (string) $response->getContent();
            $this->assertDoesNotMatchRegularExpression('/[\x{0600}-\x{06FF}]/u', $content, "Arabic text is still visible in {$route}");
        }
    }
}
