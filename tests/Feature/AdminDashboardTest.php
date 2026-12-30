<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_dashboard_and_approve_or_deactivate_stores(): void
    {
        $admin = User::factory()->admin()->create();
        $pendingStore = Store::factory()->pending()->create(['name' => 'TB Pending Uji']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('TB Pending Uji');

        $this->actingAs($admin)
            ->patch(route('admin.stores.approve', $pendingStore))
            ->assertRedirect();

        $pendingStore->refresh();
        $this->assertEquals(Store::STATUS_APPROVED, $pendingStore->status);
        $this->assertNotNull($pendingStore->approved_at);

        $this->actingAs($admin)
            ->patch(route('admin.stores.toggle', $pendingStore))
            ->assertRedirect();

        $this->assertEquals(Store::STATUS_INACTIVE, $pendingStore->fresh()->status);

        $this->actingAs($admin)
            ->delete(route('admin.stores.destroy', $pendingStore))
            ->assertRedirect(route('admin.stores.index'));

        $this->assertDatabaseMissing('stores', ['id' => $pendingStore->id]);
    }

    public function test_admin_can_manage_categories_and_cannot_delete_category_with_products(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Atap Rumah',
                'icon' => 'home',
                'description' => 'Genteng dan atap baja ringan',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::where('name', 'Atap Rumah')->firstOrFail();

        $store = Store::factory()->create();
        Product::factory()->create([
            'store_id' => $store->id,
            'category_id' => $category->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_view_products_and_toggle_user_status(): void
    {
        $admin = User::factory()->admin()->create();
        $owner = User::factory()->storeOwner()->create(['is_active' => true]);
        $store = Store::factory()->create(['user_id' => $owner->id]);
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'store_id' => $store->id,
            'category_id' => $category->id,
            'name' => 'Pipa PVC Uji',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Pipa PVC Uji');

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle', $owner))
            ->assertRedirect();

        $this->assertFalse($owner->fresh()->is_active);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $owner))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $owner->id]);
        $this->assertDatabaseMissing('stores', ['id' => $store->id]);
    }

    public function test_admin_cannot_access_store_owner_routes(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('owner.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('owner.products.index'))->assertForbidden();
    }

    public function test_admin_can_edit_and_reject_store(): void
    {
        $admin = User::factory()->admin()->create();
        $store = Store::factory()->pending()->create(['name' => 'TB Awal Uji']);

        $this->actingAs($admin)
            ->put(route('admin.stores.update', $store), [
                'name' => 'TB Revisi Uji',
                'city' => 'Bantul',
                'address' => 'Jl. Bantul KM 4',
                'whatsapp_number' => '081333444555',
                'description' => 'Diperbarui oleh admin',
                'status' => Store::STATUS_APPROVED,
            ])
            ->assertRedirect(route('admin.stores.index'));

        $this->assertDatabaseHas('stores', [
            'id' => $store->id,
            'name' => 'TB Revisi Uji',
            'whatsapp_number' => '6281333444555',
            'status' => Store::STATUS_APPROVED,
        ]);

        $pendingStore = Store::factory()->pending()->create(['name' => 'TB Ditolak Uji']);

        $this->actingAs($admin)
            ->patch(route('admin.stores.reject', $pendingStore))
            ->assertRedirect();

        $this->assertEquals(Store::STATUS_REJECTED, $pendingStore->fresh()->status);
    }
}
