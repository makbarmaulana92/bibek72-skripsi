<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test admin can view categories index page.
     */
    public function test_admin_can_view_categories_index_page(): void
    {
        $admin = User::factory()->admin()->create();
        Category::factory()->count(3)->create();

        $response = $this->actingAs($admin)->get(route('admin.categories.index'));

        $response->assertStatus(200);
        $response->assertSee('Kategori Menu');
    }

    /**
     * Test non-admin cannot access category management.
     */
    public function test_non_admin_cannot_access_categories(): void
    {
        $kasir = User::factory()->kasir()->create();

        $response = $this->actingAs($kasir)->get(route('admin.categories.index'));

        $response->assertStatus(403);
    }

    /**
     * Test admin can create a new category.
     */
    public function test_admin_can_create_category(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Minuman Hangat',
            'description' => 'Aneka minuman kopi dan teh hangat',
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', [
            'name' => 'Minuman Hangat',
            'slug' => 'minuman-hangat',
        ]);
    }

    /**
     * Test category creation requires name.
     */
    public function test_category_creation_requires_name(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => '',
        ]);

        $response->assertSessionHasErrors('name');
    }

    /**
     * Test admin can update category.
     */
    public function test_admin_can_update_category(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Kategori Lama']);

        $response = $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => 'Kategori Baru',
            'description' => 'Deskripsi baru',
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Kategori Baru',
            'slug' => 'kategori-baru',
        ]);
    }

    /**
     * Test admin can delete category.
     */
    public function test_admin_can_delete_category(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.categories.destroy', $category));

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }
}
