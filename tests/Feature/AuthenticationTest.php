<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test login screen can be rendered.
     */
    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Bibek72');
        $response->assertSee('Masuk');
    }

    /**
     * Test admin user is redirected to admin dashboard upon login.
     */
    public function test_admin_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard'));
    }

    /**
     * Test cashier user is redirected to cashier dashboard upon login.
     */
    public function test_kasir_is_redirected_to_kasir_dashboard(): void
    {
        $kasir = User::factory()->kasir()->create([
            'email' => 'kasir@test.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => 'kasir@test.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($kasir);
        $response->assertRedirect(route('kasir.dashboard'));
    }

    /**
     * Test kitchen staff user is redirected to kitchen dashboard upon login.
     */
    public function test_dapur_is_redirected_to_dapur_dashboard(): void
    {
        $dapur = User::factory()->dapur()->create([
            'email' => 'dapur@test.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => 'dapur@test.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($dapur);
        $response->assertRedirect(route('dapur.dashboard'));
    }

    /**
     * Test users cannot authenticate with invalid password.
     */
    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'email' => 'user@test.com',
            'password' => bcrypt('secret123'),
        ]);

        $response = $this->from(route('login'))->post(route('login.attempt'), [
            'email' => 'user@test.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
    }

    /**
     * Test authenticated users can logout.
     */
    public function test_authenticated_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }

    public function test_guest_visiting_root_is_sent_to_the_login_page(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_logged_in_admin_visiting_root_lands_on_the_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $response = $this->actingAs($admin)->get('/');

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_logged_in_kasir_visiting_root_lands_on_the_cashier_dashboard(): void
    {
        $cashier = User::factory()->create(['role' => UserRole::Kasir]);

        $response = $this->actingAs($cashier)->get('/');

        $response->assertRedirect(route('kasir.dashboard'));
    }

    public function test_logged_in_dapur_visiting_root_lands_on_the_kitchen_dashboard(): void
    {
        $chef = User::factory()->create(['role' => UserRole::Dapur]);

        $response = $this->actingAs($chef)->get('/');

        $response->assertRedirect(route('dapur.dashboard'));
    }

    public function test_logged_in_user_visiting_login_page_is_not_bounced_back_to_root(): void
    {
        $cashier = User::factory()->create(['role' => UserRole::Kasir]);

        $response = $this->actingAs($cashier)->get(route('login'));

        // Sebelum perbaikan, guest middleware melempar ke "/" yang melempar balik ke
        // /login sehingga terjadi redirect tak berujung.
        $response->assertRedirect(route('kasir.dashboard'));
    }
}
