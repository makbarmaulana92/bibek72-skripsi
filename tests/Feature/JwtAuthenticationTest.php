<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\JwtService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JwtAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test JSON login returns a valid JWT token.
     */
    public function test_login_via_json_returns_jwt_token(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->postJson(route('login.attempt'), [
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'token',
                'token_type',
                'user' => ['id', 'name', 'email', 'role'],
                'redirect',
            ])
            ->assertJson([
                'status' => 'success',
                'token_type' => 'Bearer',
                'user' => [
                    'email' => 'admin@test.com',
                    'role' => 'admin',
                ],
            ]);

        $this->assertNotNull($response->json('token'));
    }

    /**
     * Test user can access protected route using JWT Bearer token in header.
     */
    public function test_user_can_access_protected_route_using_jwt_bearer_token(): void
    {
        $admin = User::factory()->admin()->create();
        $jwtService = app(JwtService::class);
        $token = $jwtService->generateToken($admin);

        $response = $this->getJson(route('admin.dashboard'), [
            'Authorization' => "Bearer {$token}",
        ]);

        $response->assertStatus(200);
    }

    /**
     * Test cashier user with valid JWT cannot access admin dashboard.
     */
    public function test_user_cannot_access_unauthorized_role_route_using_jwt_bearer_token(): void
    {
        $kasir = User::factory()->kasir()->create();
        $jwtService = app(JwtService::class);
        $token = $jwtService->generateToken($kasir);

        $response = $this->getJson(route('admin.dashboard'), [
            'Authorization' => "Bearer {$token}",
        ]);

        $response->assertStatus(403);
    }

    /**
     * Test invalid JWT token is rejected with 401 Unauthorized.
     */
    public function test_invalid_jwt_token_is_rejected(): void
    {
        $response = $this->getJson(route('admin.dashboard'), [
            'Authorization' => 'Bearer invalid.fake.token',
        ]);

        $response->assertStatus(401);
    }

    /**
     * Test expired JWT token is rejected with 401 Unauthorized.
     */
    public function test_expired_jwt_token_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $jwtService = app(JwtService::class);
        $expiredToken = $jwtService->generateToken($admin, -30);

        $response = $this->getJson(route('admin.dashboard'), [
            'Authorization' => "Bearer {$expiredToken}",
        ]);

        $response->assertStatus(401);
    }

    /**
     * Test user can authenticate using JWT token stored in cookie.
     */
    public function test_user_can_authenticate_via_jwt_cookie(): void
    {
        $admin = User::factory()->admin()->create();
        $jwtService = app(JwtService::class);
        $token = $jwtService->generateToken($admin);

        $response = $this->withUnencryptedCookie('jwt_token', $token)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Administrator');
    }
}
