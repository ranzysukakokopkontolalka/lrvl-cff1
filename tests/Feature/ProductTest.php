<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get('/products')->assertRedirect(route('login'));
    }

    public function test_admin_dapat_membuat_produk(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Minuman', 'slug' => 'minuman-xyz']);

        $this->actingAs($admin)->post('/products', [
            'category_id' => $category->id,
            'name' => 'Kopi Susu Botol',
            'price' => 12000,
            'stock' => 25,
            'status' => 'aktif',
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', ['name' => 'Kopi Susu Botol', 'stock' => 25]);
    }

    public function test_kasir_tidak_dapat_menyimpan_produk(): void
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $category = Category::create(['name' => 'Snack', 'slug' => 'snack-xyz']);

        $this->actingAs($kasir)->post('/products', [
            'category_id' => $category->id,
            'name' => 'Produk Dilarang',
            'price' => 5000,
            'stock' => 5,
            'status' => 'aktif',
        ])->assertForbidden();
    }

    public function test_validasi_produk_wajib_isi_nama_dan_harga(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post('/products', [
            'category_id' => 999,
            'name' => '',
            'price' => -1,
            'stock' => -3,
            'status' => 'nonaktif',
        ])->assertSessionHasErrors(['category_id', 'name', 'price', 'stock']);
    }
}
