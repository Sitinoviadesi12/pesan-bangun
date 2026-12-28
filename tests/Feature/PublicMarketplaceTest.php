<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicMarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_populates_tb_sinar_brayan_snd_without_yogyakarta_demo_stores(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertEquals(1, User::where('role', User::ROLE_ADMIN)->count());
        $this->assertEquals(1, User::where('role', User::ROLE_STORE_OWNER)->count());
        $this->assertEquals(1, Store::approved()->count());
        $this->assertEquals(7, Category::count());
        $this->assertEquals(17, Product::count());

        $store = Store::approved()->firstOrFail();
        $this->assertEquals('TB Sinar Brayan SND', $store->name);
        $this->assertStringContainsString('Kepunduhan', $store->address);
        $this->assertStringContainsString('52181', $store->address);
        $this->assertEquals('https://maps.app.goo.gl/Cdru74TYMiLSJsN39', $store->google_maps_url);
        $this->assertEquals('6285933275307', $store->whatsapp_number);
        $this->assertEquals('images/stores/tb-sinar-brayan-snd-front.png', $store->photo_path);
        $this->assertFileExists(public_path($store->photo_path));
        $this->assertEquals('images/stores/tb-sinar-brayan-snd-logo.jpg', $store->logo_path);
        $this->assertFileExists(public_path($store->logo_path));

        $this->assertDatabaseMissing('stores', ['slug' => 'tb-sumber-jaya-demo']);
        $this->assertDatabaseMissing('stores', ['slug' => 'tb-karya-mandiri-demo']);
        $this->assertDatabaseMissing('stores', ['slug' => 'tb-bangun-sejahtera-demo']);

        foreach (Category::all() as $category) {
            $this->assertNotNull($category->image_path);
            $this->assertStringEndsWith('.jpg', $category->image_path);
            $this->assertFileExists(public_path($category->image_path));
            $this->assertGreaterThanOrEqual(2, $category->products()->count());
        }

        foreach (Product::all() as $product) {
            $this->assertNotNull($product->price);
            $this->assertTrue($product->is_simulation_price);
            $this->assertContains($product->stock_status, [Product::STOCK_AVAILABLE, Product::STOCK_LIMITED]);
            $this->assertGreaterThan(1, $product->stock_quantity);
            $this->assertTrue($product->is_reference_image);
        }

        $this->assertDatabaseHas('products', ['name' => 'Semen Conch 50 kg', 'price' => 64000, 'unit' => 'sak', 'is_simulation_price' => true]);
        $this->assertDatabaseHas('products', ['name' => 'Pasir pasang', 'price' => 300000, 'unit' => 'm³', 'is_simulation_price' => true]);
        $this->assertDatabaseHas('products', ['name' => 'Besi beton polos 8 mm panjang 12 meter', 'price' => 55000, 'unit' => 'batang', 'is_simulation_price' => true]);
        $this->assertDatabaseHas('products', ['name' => 'Pipa PVC AW 1/2 inci panjang 4 meter', 'price' => 35000, 'unit' => 'batang', 'is_simulation_price' => true]);
        $this->assertDatabaseHas('products', ['name' => 'Keramik lantai 40 × 40 cm', 'price' => 75000, 'unit' => 'dus', 'is_simulation_price' => true]);
        $this->assertDatabaseHas('products', ['name' => 'Cat tembok interior 5 kg', 'price' => 195000, 'unit' => 'kaleng', 'is_simulation_price' => true]);
        $this->assertDatabaseHas('products', ['name' => 'Palu bangunan ukuran standar', 'price' => 35000, 'unit' => 'buah', 'is_simulation_price' => true]);
    }

    public function test_public_pages_render_without_authentication_and_show_honest_missing_info(): void
    {
        $this->seed(DatabaseSeeder::class);

        $store = Store::approved()->firstOrFail();
        $product = Product::fromApprovedStore()->firstOrFail();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Solusi Mudah Cari Material Bangunan')
            ->assertSee('TB Sinar Brayan SND')
            ->assertSee('images/stores/tb-sinar-brayan-snd-front.png');

        $this->get(route('stores.index'))
            ->assertOk()
            ->assertSee($store->name)
            ->assertSee('Kabupaten Tegal, Jawa Tengah 52181');

        $this->get(route('stores.show', $store->slug))
            ->assertOk()
            ->assertSee($store->name)
            ->assertSee('TB Sinar Brayan SND merupakan toko bahan bangunan lokal di Desa Kepunduhan')
            ->assertSee('images/stores/tb-sinar-brayan-snd-front.png')
            ->assertSee('images/stores/tb-sinar-brayan-snd-logo.jpg')
            ->assertSee('https://maps.app.goo.gl/Cdru74TYMiLSJsN39')
            ->assertSee('Buka di Google Maps')
            ->assertSee('6285933275307')
            ->assertSee('Chat WhatsApp Toko')
            ->assertSee('https://wa.me/6285933275307?text=', false)
            ->assertDontSee('Kontak WhatsApp belum tersedia');

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee($product->formatted_price)
            ->assertSee('Harga simulasi — perlu konfirmasi toko');

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee($product->formatted_price)
            ->assertSee('Harga simulasi — perlu konfirmasi toko')
            ->assertSee($product->formatted_stock)
            ->assertSee('Pesan via WhatsApp')
            ->assertSee('https://wa.me/6285933275307?text=', false)
            ->assertDontSee('Kontak WhatsApp belum tersedia');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Tentang Pesan Bangun');
    }

    public function test_only_approved_stores_and_their_products_are_visible_publicly(): void
    {
        $category = Category::factory()->create(['name' => 'Semen', 'slug' => 'semen']);
        $approvedStore = Store::factory()->create(['name' => 'TB Aktif Uji', 'status' => Store::STATUS_APPROVED]);
        $pendingStore = Store::factory()->pending()->create(['name' => 'TB Pending Uji']);
        $inactiveStore = Store::factory()->inactive()->create(['name' => 'TB Nonaktif Uji']);

        $activeProduct = Product::factory()->create([
            'store_id' => $approvedStore->id,
            'category_id' => $category->id,
            'name' => 'Semen Aktif',
        ]);
        $pendingProduct = Product::factory()->create([
            'store_id' => $pendingStore->id,
            'category_id' => $category->id,
            'name' => 'Semen Pending',
        ]);

        $this->get(route('stores.index'))
            ->assertOk()
            ->assertSee('TB Aktif Uji')
            ->assertDontSee('TB Pending Uji')
            ->assertDontSee('TB Nonaktif Uji');

        $this->get(route('stores.show', $pendingStore->slug))->assertNotFound();
        $this->get(route('stores.show', $inactiveStore->slug))->assertNotFound();

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Semen Aktif')
            ->assertDontSee('Semen Pending');

        $this->get(route('products.show', $pendingProduct->slug))->assertNotFound();
        $this->get(route('products.show', $activeProduct->slug))->assertOk();
    }

    public function test_product_detail_and_store_detail_whatsapp_links_target_owning_store_with_international_format(): void
    {
        $category = Category::factory()->create(['name' => 'Cat', 'slug' => 'cat']);
        $storeA = Store::factory()->create([
            'name' => 'TB Toko Satu',
            'whatsapp_number' => '0811-1111-111',
            'status' => Store::STATUS_APPROVED,
        ]);
        $storeB = Store::factory()->create([
            'name' => 'TB Toko Dua',
            'whatsapp_number' => '628222222222',
            'status' => Store::STATUS_APPROVED,
        ]);

        $productA = Product::factory()->create([
            'store_id' => $storeA->id,
            'category_id' => $category->id,
            'name' => 'Cat Tembok Toko Satu',
            'price' => 125000,
            'unit' => 'kaleng',
        ]);

        Product::factory()->create([
            'store_id' => $storeB->id,
            'category_id' => $category->id,
            'name' => 'Cat Tembok Toko Dua',
        ]);

        $this->get(route('stores.show', $storeA->slug))
            ->assertOk()
            ->assertSee('https://wa.me/628111111111?text=', false);

        $response = $this->get(route('products.show', $productA->slug));

        $response->assertOk()
            ->assertSee('https://wa.me/628111111111?text=', false)
            ->assertDontSee('628222222222');

        $waUrl = $productA->buildWhatsappOrderUrl(3);
        $this->assertNotNull($waUrl);
        $this->assertStringStartsWith('https://wa.me/628111111111?text=', $waUrl);
        $decoded = urldecode(str_replace('https://wa.me/628111111111?text=', '', $waUrl));
        $this->assertStringContainsString('Cat Tembok Toko Satu', $decoded);
        $this->assertStringContainsString('3 kaleng', $decoded);
        $this->assertStringContainsString('Rp 125.000', $decoded);
        $this->assertStringContainsString('ketersediaan stok', $decoded);
    }

    public function test_catalog_filters_by_category_store_and_search(): void
    {
        $catSemen = Category::factory()->create(['name' => 'Semen', 'slug' => 'semen']);
        $catCat = Category::factory()->create(['name' => 'Cat', 'slug' => 'cat']);

        $storeA = Store::factory()->create(['name' => 'TB Alpha', 'slug' => 'tb-alpha']);
        $storeB = Store::factory()->create(['name' => 'TB Beta', 'slug' => 'tb-beta']);

        Product::factory()->create(['store_id' => $storeA->id, 'category_id' => $catSemen->id, 'name' => 'Semen Alpha', 'price' => 60000]);
        Product::factory()->create(['store_id' => $storeB->id, 'category_id' => $catCat->id, 'name' => 'Cat Beta', 'price' => null]);

        $this->get(route('products.index', ['kategori' => 'semen']))
            ->assertOk()
            ->assertSee('Semen Alpha')
            ->assertDontSee('Cat Beta');

        $this->get(route('products.index', ['toko' => 'tb-beta']))
            ->assertOk()
            ->assertSee('Cat Beta')
            ->assertDontSee('Semen Alpha');

        $this->get(route('products.index', ['q' => 'Alpha']))
            ->assertOk()
            ->assertSee('Semen Alpha')
            ->assertDontSee('Cat Beta');

        $this->get(route('products.index', ['urutkan' => 'termurah']))
            ->assertOk()
            ->assertSeeInOrder(['Semen Alpha', 'Cat Beta']);
    }
}
