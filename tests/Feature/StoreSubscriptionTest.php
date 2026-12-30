<?php

namespace Tests\Feature;

use App\Models\Store;
use App\Models\StoreSubscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StoreSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_display_activation_and_monthly_subscription_fees(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Rp100.000')
            ->assertSee('Rp150.000/bulan');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Biaya Aktivasi Toko')
            ->assertSee('Rp100.000')
            ->assertSee('Rp150.000');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Rp100.000')
            ->assertSee('Rp150.000');
    }

    public function test_store_owner_must_pay_activation_before_submitting_monthly_only_subscription(): void
    {
        $owner = User::factory()->storeOwner()->create();
        Store::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)
            ->post(route('owner.subscriptions.store'), [
                'type' => StoreSubscription::TYPE_MONTHLY,
                'duration_months' => 1,
                'payment_method' => 'Transfer Bank',
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseCount('store_subscriptions', 0);
    }

    public function test_store_owner_can_submit_activation_and_monthly_payment_and_admin_can_verify_it(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $owner = User::factory()->storeOwner()->create();
        $store = Store::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)
            ->get(route('owner.subscriptions.index'))
            ->assertOk()
            ->assertSee('Belum Aktivasi')
            ->assertSee('Rp100.000')
            ->assertSee('Rp150.000');

        $this->actingAs($owner)
            ->post(route('owner.subscriptions.store'), [
                'type' => StoreSubscription::TYPE_ACTIVATION_AND_MONTHLY,
                'duration_months' => 1,
                'payment_method' => 'Transfer Bank',
                'payment_proof' => UploadedFile::fake()->image('bukti-transfer.jpg', 500, 500),
                'notes' => 'Transfer atas nama pemilik toko',
            ])
            ->assertRedirect(route('owner.subscriptions.index'))
            ->assertSessionHas('success');

        $subscription = StoreSubscription::firstOrFail();
        $this->assertEquals(250000, $subscription->amount);
        $this->assertEquals(1, $subscription->duration_months);
        $this->assertEquals(StoreSubscription::STATUS_PENDING, $subscription->status);
        $this->assertNotNull($subscription->payment_proof_path);
        Storage::disk('public')->assertExists($subscription->payment_proof_path);

        // Admin approves the submission
        $this->actingAs($admin)
            ->get(route('admin.subscriptions.index'))
            ->assertOk()
            ->assertSee($store->name)
            ->assertSee('Rp 250.000');

        $this->actingAs($admin)
            ->patch(route('admin.subscriptions.approve', $subscription))
            ->assertRedirect()
            ->assertSessionHas('success');

        $subscription->refresh();
        $store->refresh();

        $this->assertEquals(StoreSubscription::STATUS_ACTIVE, $subscription->status);
        $this->assertEquals($admin->id, $subscription->verified_by);
        $this->assertNotNull($store->activation_paid_at);
        $this->assertTrue($store->hasPaidActivation());
        $this->assertTrue($store->hasActiveSubscription());
        $this->assertEquals(today()->addMonth()->toDateString(), $store->subscription_ends_at?->toDateString());

        // Owner submits 2-month renewal and admin approves; active term extends cleanly
        $this->actingAs($owner->refresh())
            ->post(route('owner.subscriptions.store'), [
                'type' => StoreSubscription::TYPE_MONTHLY,
                'duration_months' => 2,
                'payment_method' => 'QRIS',
            ])
            ->assertRedirect(route('owner.subscriptions.index'));

        $renewal = StoreSubscription::latest('id')->firstOrFail();
        $this->assertEquals(300000, $renewal->amount);

        $this->actingAs($admin)
            ->patch(route('admin.subscriptions.approve', $renewal))
            ->assertRedirect();

        $store->refresh();
        $this->assertEquals(today()->addMonths(3)->toDateString(), $store->subscription_ends_at?->toDateString());
    }

    public function test_admin_can_reject_and_record_manual_subscription_and_roles_are_enforced(): void
    {
        $admin = User::factory()->admin()->create();
        $owner = User::factory()->storeOwner()->create();
        $store = Store::factory()->create(['user_id' => $owner->id]);

        // Role enforcement
        $this->actingAs($owner)
            ->get(route('admin.subscriptions.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('owner.subscriptions.index'))
            ->assertForbidden();

        // Owner submits activation-only Rp100.000
        $this->actingAs($owner)
            ->post(route('owner.subscriptions.store'), [
                'type' => StoreSubscription::TYPE_ACTIVATION,
                'payment_method' => 'E-Wallet',
            ])
            ->assertRedirect(route('owner.subscriptions.index'));

        $pending = StoreSubscription::firstOrFail();
        $this->assertEquals(100000, $pending->amount);
        $this->assertEquals(0, $pending->duration_months);

        // Admin rejects without providing optional notes (matches UI button click)
        $this->actingAs($admin)
            ->patch(route('admin.subscriptions.reject', $pending))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertEquals(StoreSubscription::STATUS_REJECTED, $pending->fresh()->status);
        $this->assertFalse($store->fresh()->hasPaidActivation());

        // Admin can also reject with notes
        $this->actingAs($admin)
            ->patch(route('admin.subscriptions.reject', $pending), [
                'notes' => 'Bukti transfer belum sesuai.',
            ])
            ->assertRedirect();

        $this->assertEquals('Bukti transfer belum sesuai.', $pending->fresh()->notes);

        // Admin manually records activation + 1 month
        $this->actingAs($admin)
            ->post(route('admin.subscriptions.store'), [
                'store_id' => $store->id,
                'type' => StoreSubscription::TYPE_ACTIVATION_AND_MONTHLY,
                'duration_months' => 1,
                'payment_method' => 'Konfirmasi WhatsApp Admin',
                'notes' => 'Pembayaran diterima via WA admin.',
            ])
            ->assertRedirect(route('admin.subscriptions.index'));

        $store->refresh();
        $this->assertTrue($store->hasPaidActivation());
        $this->assertTrue($store->hasActiveSubscription());
    }
}
