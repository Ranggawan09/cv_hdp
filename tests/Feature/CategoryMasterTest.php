<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Tests\TestCase;

class CategoryMasterTest extends TestCase
{
    protected function getAdmin(): User
    {
        return User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_can_view_professional_category_master_page(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->get(route('admin.categories.index'));

        $response->assertStatus(200);
        $response->assertSee('Master Kategori Layanan');
        $response->assertSee('Total Kategori');
        $response->assertSee('Produk Terdaftar');
        $response->assertSee('Cari Kategori');
        $response->assertSee('Daftar Master Kategori Percetakan &amp; Sablon', false);
        $response->assertSee('Rincian &amp; Produk Terkait', false);
        $response->assertSee('Rentang Tarif');
        $response->assertSee('Tambah Kategori');
    }

    public function test_admin_can_search_categories_by_keyword(): void
    {
        $admin = $this->getAdmin();
        $category = Category::first();

        $response = $this->actingAs($admin)->get(route('admin.categories.index', ['q' => $category->name]));

        $response->assertStatus(200);
        $response->assertSee($category->name);
    }

    public function test_admin_can_sort_categories_by_name_and_products(): void
    {
        $admin = $this->getAdmin();

        $responseSortName = $this->actingAs($admin)->get(route('admin.categories.index', ['sort' => 'nama']));
        $responseSortName->assertStatus(200);

        $responseSortProducts = $this->actingAs($admin)->get(route('admin.categories.index', ['sort' => 'produk_terbanyak']));
        $responseSortProducts->assertStatus(200);
    }

    public function test_admin_can_create_new_category(): void
    {
        $admin = $this->getAdmin();
        $uniqueName = 'Kategori Test ' . uniqid();

        $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => $uniqueName,
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'name' => $uniqueName,
        ]);
    }

    public function test_admin_can_update_existing_category(): void
    {
        $admin = $this->getAdmin();
        $category = Category::create(['name' => 'Kategori Update ' . uniqid()]);
        $newName  = 'Kategori Renamed ' . uniqid();

        $response = $this->actingAs($admin)->put(route('admin.categories.update', $category->id), [
            'name' => $newName,
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('success');

        $category->refresh();
        $this->assertEquals($newName, $category->name);
    }

    public function test_admin_cannot_delete_category_that_has_products(): void
    {
        $admin = $this->getAdmin();
        $category = Category::has('products')->first();

        if ($category) {
            $response = $this->actingAs($admin)->delete(route('admin.categories.destroy', $category->id));

            $response->assertRedirect(route('admin.categories.index'));
            $response->assertSessionHas('error');

            $this->assertDatabaseHas('categories', [
                'id' => $category->id,
            ]);
        }
    }

    public function test_admin_can_delete_empty_category(): void
    {
        $admin = $this->getAdmin();
        $emptyCategory = Category::create(['name' => 'Kategori Kosong ' . uniqid()]);

        $response = $this->actingAs($admin)->delete(route('admin.categories.destroy', $emptyCategory->id));

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', [
            'id' => $emptyCategory->id,
        ]);
    }
}
