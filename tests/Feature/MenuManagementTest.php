<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MenuManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test admin can view menus index page.
     */
    public function test_admin_can_view_menus_index_page(): void
    {
        $admin = User::factory()->admin()->create();
        Menu::factory()->count(3)->create();

        $response = $this->actingAs($admin)->get(route('admin.menus.index'));

        $response->assertStatus(200);
        $response->assertSee('Menu Makanan');
    }

    /**
     * Test admin can create a new menu item.
     */
    public function test_admin_can_create_menu_item(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.menus.store'), [
            'category_id' => $category->id,
            'name' => 'Nasi Bakar Cumi',
            'description' => 'Nasi bakar gurih dengan isian cumi pedas',
            'price' => 30000,
            'is_available' => '1',
        ]);

        $response->assertRedirect(route('admin.menus.index'));
        $this->assertDatabaseHas('menus', [
            'name' => 'Nasi Bakar Cumi',
            'category_id' => $category->id,
            'price' => 30000,
            'is_available' => true,
        ]);
    }

    /**
     * Test admin can create menu with image upload.
     */
    public function test_admin_can_create_menu_with_image_upload(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $image = UploadedFile::fake()->image('nasi-bakar.jpg', 400, 400);

        $response = $this->actingAs($admin)->post(route('admin.menus.store'), [
            'category_id' => $category->id,
            'name' => 'Nasi Bakar Ayam',
            'price' => 25000,
            'is_available' => '1',
            'image' => $image,
        ]);

        $response->assertRedirect(route('admin.menus.index'));

        $menu = Menu::where('name', 'Nasi Bakar Ayam')->first();
        $this->assertNotNull($menu);
        $this->assertNotNull($menu->image_path);
        Storage::disk('public')->assertExists($menu->image_path);
    }

    /**
     * Test menu creation validates required fields.
     */
    public function test_menu_creation_validates_required_fields(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.menus.store'), [
            'name' => '',
            'category_id' => '',
            'price' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'category_id', 'price']);
    }

    /**
     * Test admin can update menu item.
     */
    public function test_admin_can_update_menu_item(): void
    {
        $admin = User::factory()->admin()->create();
        $menu = Menu::factory()->create(['name' => 'Menu Asli', 'price' => 20000]);

        $response = $this->actingAs($admin)->put(route('admin.menus.update', $menu), [
            'category_id' => $menu->category_id,
            'name' => 'Menu Diperbarui',
            'price' => 25000,
            'is_available' => '1',
        ]);

        $response->assertRedirect(route('admin.menus.index'));
        $this->assertDatabaseHas('menus', [
            'id' => $menu->id,
            'name' => 'Menu Diperbarui',
            'price' => 25000,
        ]);
    }

    /**
     * Test admin can toggle menu availability.
     */
    public function test_admin_can_toggle_menu_availability(): void
    {
        $admin = User::factory()->admin()->create();
        $menu = Menu::factory()->create(['is_available' => true]);

        $response = $this->actingAs($admin)->patch(route('admin.menus.toggle', $menu));

        $response->assertRedirect();
        $this->assertDatabaseHas('menus', [
            'id' => $menu->id,
            'is_available' => false,
        ]);

        // Toggle back
        $this->actingAs($admin)->patch(route('admin.menus.toggle', $menu));
        $this->assertDatabaseHas('menus', [
            'id' => $menu->id,
            'is_available' => true,
        ]);
    }

    /**
     * Test admin can delete menu.
     */
    public function test_admin_can_delete_menu(): void
    {
        $admin = User::factory()->admin()->create();
        $menu = Menu::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.menus.destroy', $menu));

        $response->assertRedirect(route('admin.menus.index'));
        $this->assertDatabaseMissing('menus', [
            'id' => $menu->id,
        ]);
    }
}
