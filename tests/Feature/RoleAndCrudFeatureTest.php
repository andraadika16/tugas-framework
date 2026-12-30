<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAndCrudFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_access_dashboard(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);

        $registerResponse = $this->post('/register', [
            'name' => 'Andra Baru',
            'email' => 'andra.baru@smartstock.local',
            'phone' => '081234567899',
            'role' => 'staff',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $registerResponse->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'andra.baru@smartstock.local',
            'role' => 'staff',
        ]);
    }

    public function test_admin_can_update_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Umum', 'slug' => 'umum']);
        $product = Product::create([
            'category_id' => $category->id,
            'sku' => 'SKU-TEST-01',
            'name' => 'Produk Lama',
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'stock' => 20,
            'unit' => 'Pcs',
            'safety_stock' => 5,
            'lead_time_days' => 2,
        ]);

        $response = $this->actingAs($admin)->put(route('products.update', $product), [
            'category_id' => $category->id,
            'sku' => 'SKU-TEST-01',
            'name' => 'Produk Baru Diedit',
            'purchase_price' => 12000,
            'selling_price' => 18000,
            'stock' => 25,
            'unit' => 'Box',
            'safety_stock' => 8,
            'lead_time_days' => 3,
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Produk Baru Diedit',
            'unit' => 'Box',
            'stock' => 25,
        ]);
    }

    public function test_role_middleware_enforces_permissions(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $owner = User::factory()->create(['role' => 'owner']);
        $category = Category::create(['name' => 'Umum', 'slug' => 'umum']);

        // Staff tidak boleh mengakses prediksi AI atau membuat produk
        $this->actingAs($staff)->get('/predictions')->assertStatus(403);
        $this->actingAs($staff)->post('/products', [
            'category_id' => $category->id,
            'sku' => 'SKU-NO-ACCESS',
            'name' => 'Ditolak',
            'purchase_price' => 1000,
            'selling_price' => 2000,
            'stock' => 5,
            'unit' => 'Pcs',
            'safety_stock' => 2,
            'lead_time_days' => 1,
        ])->assertStatus(403);

        // Staff boleh membuka halaman transaksi
        $this->actingAs($staff)->get('/transactions')->assertStatus(200);

        // Owner boleh membuka halaman prediksi AI, tapi tidak boleh membuka transaksi atau membuat produk
        $this->actingAs($owner)->get('/predictions')->assertStatus(200);
        $this->actingAs($owner)->get('/transactions')->assertStatus(403);
    }

    public function test_ai_summary_table_dashboard_chart_ledger_and_csv_exports(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Umum', 'slug' => 'umum']);
        $product = Product::create([
            'category_id' => $category->id,
            'sku' => 'SKU-EXP-01',
            'name' => 'Produk Uji Ekspor',
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'stock' => 12,
            'unit' => 'Pcs',
            'safety_stock' => 10,
            'lead_time_days' => 2,
        ]);

        // Dashboard memiliki grafik 7 hari terakhir
        $this->actingAs($admin)->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('dashboardMovementChart')
            ->assertSee('Tren Pergerakan Stok 7 Hari Terakhir');

        // Halaman prediksi menampilkan ringkasan seluruh produk
        $this->actingAs($admin)->get('/predictions')
            ->assertStatus(200)
            ->assertSee('Ringkasan Proyeksi AI Seluruh Produk')
            ->assertSee('Produk Uji Ekspor');

        // Halaman kartu stok
        $this->actingAs($admin)->get('/ledger')
            ->assertStatus(200)
            ->assertSee('Kartu Stok');

        // Ekspor CSV Produk, Kartu Stok, dan Prediksi AI
        $this->actingAs($admin)->get('/products/export')
            ->assertStatus(200)
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->actingAs($admin)->get('/transactions/export')
            ->assertStatus(200)
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->actingAs($admin)->get('/predictions/export')
            ->assertStatus(200)
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}

