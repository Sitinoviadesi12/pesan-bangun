<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StoreOwnerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_partner_registration_creates_store_owner_and_pending_store(): void
    {
        $response = $this->post(route('register.submit'), [
            'name' => 'Pemilik Baru',
            'email' => 'baru@toko.test',
            'phone' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'store_name' => 'TB Baru Sejahtera',
            'city' => 'Yogyakarta',
            'address' => 'Jl. Solo KM 5',
            'whatsapp_number' => '081234567890',
            'description' => 'Toko bangunan lokal',
        ]);

        $response->assertRedirect(route('owner.dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'baru@toko.test')->firstOrFail();
        $this->assertEquals(User::ROLE_STORE_OWNER, $user->role);
        $this->assertNotNull($user->store);
        $this->assertEquals(Store::STATUS_PENDING, $user->store->status);
        $this->assertEquals('6281234567890', $user->store->whatsapp_number);
    }

    public function test_store_owner_can_manage_own_store_profile_and_products(): void
    {
        Storage::fake('public');

        $owner = User::factory()->storeOwner()->create();
        $store = Store::factory()->create(['user_id' => $owner->id]);
        $category = Category::factory()->create();

        $this->actingAs($owner)
            ->get(route('owner.dashboard'))
            ->assertOk()
            ->assertSee($store->name);

        $this->actingAs($owner)
            ->put(route('owner.store.update'), [
                'name' => 'TB Diperbarui',
                'city' => 'Sleman',
                'address' => 'Jl. Baru No. 9',
                'google_maps_url' => 'https://maps.app.goo.gl/Cdru74TYMiLSJsN39',
                'whatsapp_number' => '081999888777',
                'description' => 'Deskripsi baru',
                'logo' => UploadedFile::fake()->image('logo.png', 200, 200),
            ])
            ->assertRedirect(route('owner.store.edit'));

        $store->refresh();
        $this->assertEquals('TB Diperbarui', $store->name);
        $this->assertEquals('6281999888777', $store->whatsapp_number);
        $this->assertNotNull($store->logo_path);
        Storage::disk('public')->assertExists($store->logo_path);

        $this->actingAs($owner)
            ->post(route('owner.products.store'), [
                'category_id' => $category->id,
                'name' => 'Semen Gresik 50kg',
                'price' => 68000,
                'unit' => 'sak',
                'stock_status' => Product::STOCK_AVAILABLE,
                'stock_quantity' => 75,
                'description' => 'Semen berkualitas',
                'image' => UploadedFile::fake()->image('semen.jpg', 400, 400),
            ])
            ->assertRedirect(route('owner.products.index'));

        $product = Product::where('name', 'Semen Gresik 50kg')->firstOrFail();
        $this->assertEquals($store->id, $product->store_id);
        $this->assertEquals(75, $product->stock_quantity);
        $this->assertFalse($product->is_reference_image);
        Storage::disk('public')->assertExists($product->image_path);

        $this->actingAs($owner)
            ->put(route('owner.products.update', $product), [
                'category_id' => $category->id,
                'name' => 'Semen Gresik 50kg Updated',
                'price' => 70000,
                'is_simulation_price' => '1',
                'unit' => 'sak',
                'stock_status' => Product::STOCK_LIMITED,
                'stock_quantity' => 12,
                'description' => 'Stok terbatas',
            ])
            ->assertRedirect(route('owner.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Semen Gresik 50kg Updated',
            'price' => 70000,
            'is_simulation_price' => true,
            'stock_status' => Product::STOCK_LIMITED,
            'stock_quantity' => 12,
        ]);

        // Pemilik toko juga dapat menghapus nomor WA (kembali ke belum tersedia)
        $this->actingAs($owner)
            ->put(route('owner.store.update'), [
                'name' => 'TB Diperbarui',
                'city' => 'Sleman',
                'address' => 'Jl. Baru No. 9',
                'whatsapp_number' => '',
                'description' => '',
            ])
            ->assertRedirect(route('owner.store.edit'));

        $this->assertNull($store->fresh()->whatsapp_number);
        $this->assertFalse($store->fresh()->hasWhatsapp());

        $this->actingAs($owner)
            ->delete(route('owner.products.destroy', $product))
            ->assertRedirect(route('owner.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_store_owner_cannot_view_edit_or_delete_other_stores_products(): void
    {
        $ownerA = User::factory()->storeOwner()->create();
        Store::factory()->create(['user_id' => $ownerA->id]);

        $ownerB = User::factory()->storeOwner()->create();
        $storeB = Store::factory()->create(['user_id' => $ownerB->id]);
        $category = Category::factory()->create();
        $productB = Product::factory()->create([
            'store_id' => $storeB->id,
            'category_id' => $category->id,
        ]);

        $this->actingAs($ownerA)->get(route('owner.products.edit', $productB))->assertForbidden();
        $this->actingAs($ownerA)->put(route('owner.products.update', $productB), [
            'category_id' => $category->id,
            'name' => 'Hacked Name',
            'price' => 1000,
            'unit' => 'pcs',
            'stock_status' => Product::STOCK_AVAILABLE,
        ])->assertForbidden();
        $this->actingAs($ownerA)->delete(route('owner.products.destroy', $productB))->assertForbidden();

        $this->assertDatabaseHas('products', ['id' => $productB->id, 'name' => $productB->name]);
    }

    public function test_store_owner_cannot_access_admin_routes(): void
    {
        $owner = User::factory()->storeOwner()->create();
        Store::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($owner)->get(route('admin.stores.index'))->assertForbidden();
        $this->actingAs($owner)->get(route('admin.categories.index'))->assertForbidden();
    }

    public function test_store_owner_product_search_is_scoped_to_own_store(): void
    {
        $ownerA = User::factory()->storeOwner()->create();
        $storeA = Store::factory()->create(['user_id' => $ownerA->id]);

        $ownerB = User::factory()->storeOwner()->create();
        $storeB = Store::factory()->create(['user_id' => $ownerB->id]);

        $category = Category::factory()->create();

        Product::factory()->create([
            'store_id' => $storeA->id,
            'category_id' => $category->id,
            'name' => 'Semen Milik Toko A',
            'unit' => 'sak',
        ]);

        Product::factory()->create([
            'store_id' => $storeB->id,
            'category_id' => $category->id,
            'name' => 'Semen Rahasia Toko B',
            'unit' => 'sak',
        ]);

        $this->actingAs($ownerA)
            ->get(route('owner.products.index', ['q' => 'sak']))
            ->assertOk()
            ->assertSee('Semen Milik Toko A')
            ->assertDontSee('Semen Rahasia Toko B');
    }

    public function test_inactive_store_owner_cannot_login_or_access_dashboard(): void
    {
        $inactiveOwner = User::factory()->storeOwner()->inactive()->create();
        Store::factory()->create(['user_id' => $inactiveOwner->id]);

        $this->post(route('login.submit'), [
            'email' => $inactiveOwner->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->actingAs($inactiveOwner)
            ->get(route('owner.dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
