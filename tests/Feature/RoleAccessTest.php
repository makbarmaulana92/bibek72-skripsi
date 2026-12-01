<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test guest cannot access any protected dashboard.
     */
    public function test_guest_is_redirected_to_login_when_accessing_dashboards(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('kasir.dashboard'))->assertRedirect(route('login'));
        $this->get(route('dapur.dashboard'))->assertRedirect(route('login'));
    }

    /**
     * Test admin can access admin dashboard.
     */
    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Administrator');
    }

    /**
     * Test cashier cannot access admin dashboard.
     */
    public function test_kasir_cannot_access_admin_dashboard(): void
    {
        $kasir = User::factory()->kasir()->create();

        $response = $this->actingAs($kasir)->get(route('admin.dashboard'));

        $response->assertStatus(403);
    }

    /**
     * Test kitchen staff cannot access admin dashboard.
     */
    public function test_dapur_cannot_access_admin_dashboard(): void
    {
        $dapur = User::factory()->dapur()->create();

        $response = $this->actingAs($dapur)->get(route('admin.dashboard'));

        $response->assertStatus(403);
    }

    /**
     * Test cashier can access cashier dashboard.
     */
    public function test_kasir_can_access_kasir_dashboard(): void
    {
        $kasir = User::factory()->kasir()->create();

        $response = $this->actingAs($kasir)->get(route('kasir.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Kasir');
    }

    /**
     * Test admin cannot access cashier dashboard.
     */
    public function test_admin_cannot_access_kasir_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('kasir.dashboard'));

        $response->assertStatus(403);
    }

    /**
     * Test kitchen staff can access kitchen dashboard.
     */
    public function test_dapur_can_access_dapur_dashboard(): void
    {
        $dapur = User::factory()->dapur()->create();

        $response = $this->actingAs($dapur)->get(route('dapur.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Kitchen Display System');
    }

    /**
     * Test cashier cannot access kitchen dashboard.
     */
    public function test_kasir_cannot_access_dapur_dashboard(): void
    {
        $kasir = User::factory()->kasir()->create();

        $response = $this->actingAs($kasir)->get(route('dapur.dashboard'));

        $response->assertStatus(403);
    }
}
