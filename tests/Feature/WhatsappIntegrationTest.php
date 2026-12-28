<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsappIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_end_to_end_whatsapp_flow_from_owner_profile_to_public_store_and_product(): void
    {
        $owner = User::factory()->storeOwner()->create();
        $store = Store::factory()->create([
            'user_id' => $owner->id,
            'name' => 'TB Sinar Brayan SND',
            'slug' => 'tb-sinar-brayan-snd',
            'city' => 'Kabupaten Tegal, Jawa Tengah',
            'address' => 'Desa Kepunduhan, RT 01/RW 02, Kecamatan Kramat, Kabupaten Tegal, Jawa Tengah',
            'whatsapp_number' => null,
            'status' => Store::STATUS_APPROVED,
        ]);

        $category = Category::factory()->create(['name' => 'Semen', 'slug' => 'semen']);
        $product = Product::factory()->create([
            'store_id' => $store->id,
            'category_id' => $category->id,
            'name' => 'Semen Tiga Roda 50 Kg',
            'price' => 65000,
            'unit' => 'sak',
            'stock_status' => Product::STOCK_AVAILABLE,
        ]);

        // 1. Sebelum nomor WhatsApp diisi, tombol nonaktif dan keterangan tampil
        $this->get(route('stores.show', $store->slug))
            ->assertOk()
            ->assertSee('Kontak WhatsApp belum tersedia')
            ->assertSee('disabled', false)
            ->assertDontSee('https://wa.me/');

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('Kontak WhatsApp belum tersedia')
            ->assertSee('disabled', false)
            ->assertDontSee('https://wa.me/');

        // 2. Pemilik toko membuka menu Profil Toko dan mengisi nomor format 08...
        $this->actingAs($owner)
            ->get(route('owner.store.edit'))
            ->assertOk()
            ->assertSee('name="whatsapp_number"', false);

        $this->actingAs($owner)
            ->put(route('owner.store.update'), [
                'name' => $store->name,
                'city' => $store->city,
                'address' => $store->address,
                'whatsapp_number' => '0852-1234-5678',
                'description' => 'Toko bangunan terpercaya.',
            ])
            ->assertRedirect(route('owner.store.edit'))
            ->assertSessionHasNoErrors();

        $store->refresh();
        $this->assertEquals('6285212345678', $store->whatsapp_number);

        // 3. Halaman detail toko publik menampilkan nomor & tombol Chat WhatsApp Toko aktif
        $storeResponse = $this->get(route('stores.show', $store->slug))->assertOk();
        $storeResponse
            ->assertSee('6285212345678')
            ->assertSee('Chat WhatsApp Toko')
            ->assertSee('https://wa.me/6285212345678?text=', false)
            ->assertDontSee('Kontak WhatsApp belum tersedia');

        // 4. Halaman detail produk menampilkan tombol Pesan via WhatsApp dengan nama produk, harga, & pertanyaan stok
        $productResponse = $this->get(route('products.show', $product->slug))->assertOk();
        $productResponse
            ->assertSee('Pesan via WhatsApp')
            ->assertSee('https://wa.me/6285212345678?text=', false)
            ->assertDontSee('Kontak WhatsApp belum tersedia');

        $waUrl = $product->fresh()->buildWhatsappOrderUrl(2);
        $this->assertNotNull($waUrl);
        $decoded = urldecode(str_replace('https://wa.me/6285212345678?text=', '', $waUrl));
        $this->assertStringContainsString('Semen Tiga Roda 50 Kg', $decoded);
        $this->assertStringContainsString('Rp 65.000', $decoded);
        $this->assertStringContainsString('ketersediaan stok', $decoded);
    }

    public function test_whatsapp_numbers_must_be_unique_per_store_and_cannot_use_admin_number(): void
    {
        User::factory()->admin()->create([
            'phone' => '081100009999',
        ]);

        $ownerA = User::factory()->storeOwner()->create();
        $storeA = Store::factory()->create([
            'user_id' => $ownerA->id,
            'whatsapp_number' => '6285212345678',
        ]);

        $ownerB = User::factory()->storeOwner()->create();
        $storeB = Store::factory()->create([
            'user_id' => $ownerB->id,
            'whatsapp_number' => '6287798765432',
        ]);

        // Pemilik toko B tidak boleh memakai nomor admin
        $this->actingAs($ownerB)
            ->put(route('owner.store.update'), [
                'name' => $storeB->name,
                'city' => $storeB->city,
                'address' => $storeB->address,
                'whatsapp_number' => '0811-0000-9999',
            ])
            ->assertSessionHasErrors('whatsapp_number');

        // Pemilik toko B tidak boleh memakai nomor yang sama dengan toko A
        $this->actingAs($ownerB)
            ->put(route('owner.store.update'), [
                'name' => $storeB->name,
                'city' => $storeB->city,
                'address' => $storeB->address,
                'whatsapp_number' => '085212345678',
            ])
            ->assertSessionHasErrors('whatsapp_number');

        $this->assertEquals('6287798765432', $storeB->fresh()->whatsapp_number);

        // Produk masing-masing toko mengarah ke nomor WhatsApp tokonya sendiri
        $category = Category::factory()->create();
        $productA = Product::factory()->create(['store_id' => $storeA->id, 'category_id' => $category->id]);
        $productB = Product::factory()->create(['store_id' => $storeB->id, 'category_id' => $category->id]);

        $this->get(route('products.show', $productA->slug))
            ->assertOk()
            ->assertSee('https://wa.me/6285212345678?text=', false)
            ->assertDontSee('6287798765432')
            ->assertDontSee('6281100009999');

        $this->get(route('products.show', $productB->slug))
            ->assertOk()
            ->assertSee('https://wa.me/6287798765432?text=', false)
            ->assertDontSee('6285212345678')
            ->assertDontSee('6281100009999');
    }

    public function test_whatsapp_normalization_supports_various_indonesian_formats(): void
    {
        $this->assertEquals('6281234567890', Store::normalizeWhatsappNumber('0812-3456-7890'));
        $this->assertEquals('6281234567890', Store::normalizeWhatsappNumber('+62 812 3456 7890'));
        $this->assertEquals('6281234567890', Store::normalizeWhatsappNumber('006281234567890'));
        $this->assertEquals('6281234567890', Store::normalizeWhatsappNumber('81234567890'));
        $this->assertNull(Store::normalizeWhatsappNumber(''));
        $this->assertNull(Store::normalizeWhatsappNumber(null));
        $this->assertNull(Store::normalizeWhatsappNumber('1234567890'));
    }
}
