<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreSubscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with real partner data and category references.
     */
    public function run(): void
    {
        // Hapus data toko demo Yogyakarta lama jika masih tersisa di database
        $legacyDemoSlugs = [
            'tb-sumber-jaya-demo',
            'tb-karya-mandiri-demo',
            'tb-bangun-sejahtera-demo',
        ];
        Store::whereIn('slug', $legacyDemoSlugs)->delete();

        User::whereIn('email', [
            'mitra1@pesanbangun.test',
            'mitra2@pesanbangun.test',
            'mitra3@pesanbangun.test',
        ])->delete();

        // 1. Akun Admin Platform
        $admin = User::updateOrCreate(
            ['email' => 'admin@pesanbangun.test'],
            [
                'name' => 'Admin Pesan Bangun',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'phone' => null,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. 7 Kategori Material Bangunan dengan foto referensi realistis
        $categoriesData = [
            [
                'name' => 'Semen',
                'slug' => 'semen',
                'icon' => 'package',
                'image_path' => 'images/materials/semen.jpg',
                'description' => 'Berbagai jenis semen portland, mortar instan, dan perekat bangunan.',
            ],
            [
                'name' => 'Pasir',
                'slug' => 'pasir',
                'icon' => 'mountain',
                'image_path' => 'images/materials/pasir.jpg',
                'description' => 'Pasir pasang, pasir beton, batu split, dan material agregat.',
            ],
            [
                'name' => 'Besi',
                'slug' => 'besi',
                'icon' => 'anvil',
                'image_path' => 'images/materials/besi.jpg',
                'description' => 'Besi beton polos, ulir, besi hollow, dan material rangka baja.',
            ],
            [
                'name' => 'Cat',
                'slug' => 'cat',
                'icon' => 'paint-bucket',
                'image_path' => 'images/materials/cat.jpg',
                'description' => 'Cat tembok interior, eksterior, cat kayu/besi, dan pelapis anti bocor.',
            ],
            [
                'name' => 'Keramik',
                'slug' => 'keramik',
                'icon' => 'grid-2x2',
                'image_path' => 'images/materials/keramik.jpg',
                'description' => 'Keramik lantai, keramik dinding, granit tile, dan nat keramik.',
            ],
            [
                'name' => 'Pipa',
                'slug' => 'pipa',
                'icon' => 'cylinder',
                'image_path' => 'images/materials/pipa.jpg',
                'description' => 'Pipa PVC, sambungan pipa, kran air, dan perlengkapan sanitasi.',
            ],
            [
                'name' => 'Peralatan Bangunan',
                'slug' => 'peralatan-bangunan',
                'icon' => 'hammer',
                'image_path' => 'images/materials/peralatan.jpg',
                'description' => 'Perkakas tukang, cetok, palu, sekop, meteran, dan alat kerja lapangan.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        // 3. Satu-satunya Mitra Toko Aktif: TB Sinar Brayan SND
        $owner = User::updateOrCreate(
            ['email' => 'mitra@sinarbrayansnd.test'],
            [
                'name' => 'Pemilik TB Sinar Brayan SND',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STORE_OWNER,
                'phone' => null,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $store = Store::updateOrCreate(
            ['slug' => 'tb-sinar-brayan-snd'],
            [
                'user_id' => $owner->id,
                'name' => 'TB Sinar Brayan SND',
                'city' => 'Kabupaten Tegal, Jawa Tengah',
                'address' => 'RT.01/RW.02, Kepunduhan, Kec. Kramat, Kabupaten Tegal, Jawa Tengah 52181',
                'google_maps_url' => 'https://maps.app.goo.gl/Cdru74TYMiLSJsN39',
                'whatsapp_number' => '6285933275307',
                'description' => 'TB Sinar Brayan SND merupakan toko bahan bangunan lokal di Desa Kepunduhan, Kec. Kramat, Kabupaten Tegal. Menyediakan berbagai kebutuhan material konstruksi seperti bata ringan (hebel), besi beton, genteng Sokka, genteng Jatiwangi, kayu Kalimantan, baja ringan, serta plafon Sunda dan gypsum. Buka mulai pukul 07.25 WIB — silakan hubungi toko untuk informasi stok dan pemesanan.',
                'logo_path' => 'images/stores/tb-sinar-brayan-snd-logo.jpg',
                'photo_path' => 'images/stores/tb-sinar-brayan-snd-front.png',
                'status' => Store::STATUS_APPROVED,
                'approved_at' => now(),
            ]
        );

        if ($store->subscriptions()->doesntExist()) {
            $initialSubscription = StoreSubscription::create([
                'store_id' => $store->id,
                'type' => StoreSubscription::TYPE_ACTIVATION_AND_MONTHLY,
                'amount' => StoreSubscription::calculateAmount(StoreSubscription::TYPE_ACTIVATION_AND_MONTHLY, 1),
                'duration_months' => 1,
                'status' => StoreSubscription::STATUS_PENDING,
                'payment_method' => 'Simulasi Demo Kemitraan',
                'notes' => 'Data simulasi demo kemitraan — aktivasi Rp100.000 + langganan bulan pertama Rp150.000.',
            ]);
            $initialSubscription->activate($admin, 'Data simulasi demo kemitraan — aktivasi Rp100.000 + langganan bulan pertama Rp150.000.');
        }

        // 4. Katalog Awal Material per Kategori (Data Simulasi Demo — bukan harga & stok resmi toko)
        $starterProducts = [
            [
                'category' => 'semen',
                'name' => 'Semen Conch 50 kg',
                'slug' => 'semen-bangunan-tb-sinar-brayan-snd',
                'price' => 64000,
                'unit' => 'sak',
                'stock_status' => Product::STOCK_AVAILABLE,
                'stock_quantity' => 120,
                'image_path' => 'images/materials/semen.jpg',
                'is_featured' => true,
                'description' => 'Semen Conch kemasan 50 kg untuk pasangan bata, plesteran, dan pengecoran. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
            [
                'category' => 'semen',
                'name' => 'Semen Tiga Roda 50 kg',
                'slug' => 'semen-tiga-roda-50kg-tb-sinar-brayan-snd',
                'price' => 68000,
                'unit' => 'sak',
                'stock_status' => Product::STOCK_AVAILABLE,
                'stock_quantity' => 85,
                'image_path' => 'images/materials/semen.jpg',
                'is_featured' => false,
                'description' => 'Semen Portland Tiga Roda kemasan 50 kg untuk pekerjaan struktur, pasangan bata, dan acian dinding. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
            [
                'category' => 'semen',
                'name' => 'Semen Mortar Perekat Bata Ringan (Hebel) 40 kg',
                'slug' => 'mortar-perekat-hebel-40kg-tb-sinar-brayan-snd',
                'price' => 82000,
                'unit' => 'sak',
                'stock_status' => Product::STOCK_AVAILABLE,
                'stock_quantity' => 60,
                'image_path' => 'images/materials/semen.jpg',
                'is_featured' => false,
                'description' => 'Semen instan mortar perekat bata ringan (hebel) kemasan 40 kg dengan daya rekat tinggi dan praktis digunakan. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
            [
                'category' => 'pasir',
                'name' => 'Pasir pasang',
                'slug' => 'pasir-bangunan-tb-sinar-brayan-snd',
                'price' => 300000,
                'unit' => 'm³',
                'stock_status' => Product::STOCK_AVAILABLE,
                'stock_quantity' => 18,
                'image_path' => 'images/materials/pasir.jpg',
                'is_featured' => true,
                'description' => 'Pasir pasang untuk pekerjaan adukan pasangan bata dan plesteran dinding. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
            [
                'category' => 'pasir',
                'name' => 'Pasir cor bangunan',
                'slug' => 'pasir-cor-tb-sinar-brayan-snd',
                'price' => 325000,
                'unit' => 'm³',
                'stock_status' => Product::STOCK_AVAILABLE,
                'stock_quantity' => 15,
                'image_path' => 'images/materials/pasir.jpg',
                'is_featured' => false,
                'description' => 'Pasir cor bertekstur kasar dan bersih untuk campuran beton cor dak, kolom, dan sloof. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
            [
                'category' => 'pasir',
                'name' => 'Batu split / koral cor',
                'slug' => 'batu-split-cor-tb-sinar-brayan-snd',
                'price' => 340000,
                'unit' => 'm³',
                'stock_status' => Product::STOCK_LIMITED,
                'stock_quantity' => 8,
                'image_path' => 'images/materials/pasir.jpg',
                'is_featured' => false,
                'description' => 'Batu pecah split untuk campuran beton bertulang dan pengecoran pondasi bangunan. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
            [
                'category' => 'besi',
                'name' => 'Besi beton polos 8 mm panjang 12 meter',
                'slug' => 'besi-beton-hollow-tb-sinar-brayan-snd',
                'price' => 55000,
                'unit' => 'batang',
                'stock_status' => Product::STOCK_AVAILABLE,
                'stock_quantity' => 95,
                'image_path' => 'images/materials/besi.jpg',
                'is_featured' => true,
                'description' => 'Besi beton polos diameter 8 mm dengan panjang 12 meter untuk rangka tulangan bangunan. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
            [
                'category' => 'besi',
                'name' => 'Besi beton polos 10 mm panjang 12 meter',
                'slug' => 'besi-beton-10mm-tb-sinar-brayan-snd',
                'price' => 78000,
                'unit' => 'batang',
                'stock_status' => Product::STOCK_AVAILABLE,
                'stock_quantity' => 70,
                'image_path' => 'images/materials/besi.jpg',
                'is_featured' => false,
                'description' => 'Besi beton polos diameter 10 mm dengan panjang 12 meter untuk tulangan struktur utama bangunan. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
            [
                'category' => 'besi',
                'name' => 'Kanal C baja ringan 0,75 mm panjang 6 meter',
                'slug' => 'kanal-c-baja-ringan-tb-sinar-brayan-snd',
                'price' => 92000,
                'unit' => 'batang',
                'stock_status' => Product::STOCK_LIMITED,
                'stock_quantity' => 25,
                'image_path' => 'images/materials/besi.jpg',
                'is_featured' => false,
                'description' => 'Profil kanal C baja ringan tebal 0,75 mm panjang 6 meter untuk konstruksi rangka atap dan kanopi. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
            [
                'category' => 'pipa',
                'name' => 'Pipa PVC AW 1/2 inci panjang 4 meter',
                'slug' => 'pipa-pvc-tb-sinar-brayan-snd',
                'price' => 35000,
                'unit' => 'batang',
                'stock_status' => Product::STOCK_AVAILABLE,
                'stock_quantity' => 65,
                'image_path' => 'images/materials/pipa.jpg',
                'is_featured' => true,
                'description' => 'Pipa PVC tipe AW ukuran 1/2 inci panjang 4 meter untuk instalasi saluran air bersih. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
            [
                'category' => 'pipa',
                'name' => 'Pipa PVC D 3 inci panjang 4 meter',
                'slug' => 'pipa-pvc-d-3-inci-tb-sinar-brayan-snd',
                'price' => 95000,
                'unit' => 'batang',
                'stock_status' => Product::STOCK_AVAILABLE,
                'stock_quantity' => 40,
                'image_path' => 'images/materials/pipa.jpg',
                'is_featured' => false,
                'description' => 'Pipa PVC tipe D ukuran 3 inci panjang 4 meter untuk saluran pembuangan air rumah tangga. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
            [
                'category' => 'keramik',
                'name' => 'Keramik lantai 40 × 40 cm',
                'slug' => 'keramik-lantai-tb-sinar-brayan-snd',
                'price' => 75000,
                'unit' => 'dus',
                'stock_status' => Product::STOCK_AVAILABLE,
                'stock_quantity' => 55,
                'image_path' => 'images/materials/keramik.jpg',
                'is_featured' => false,
                'description' => 'Keramik lantai ukuran 40 × 40 cm per dus untuk pelapis lantai ruangan. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
            [
                'category' => 'keramik',
                'name' => 'Granit lantai 60 × 60 cm',
                'slug' => 'granit-lantai-60x60-tb-sinar-brayan-snd',
                'price' => 145000,
                'unit' => 'dus',
                'stock_status' => Product::STOCK_LIMITED,
                'stock_quantity' => 20,
                'image_path' => 'images/materials/keramik.jpg',
                'is_featured' => false,
                'description' => 'Ubin granit lantai ukuran 60 × 60 cm per dus dengan permukaan mengkilap untuk ruang tamu dan teras. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
            [
                'category' => 'cat',
                'name' => 'Cat tembok interior 5 kg',
                'slug' => 'cat-tembok-tb-sinar-brayan-snd',
                'price' => 195000,
                'unit' => 'kaleng',
                'stock_status' => Product::STOCK_AVAILABLE,
                'stock_quantity' => 35,
                'image_path' => 'images/materials/cat.jpg',
                'is_featured' => false,
                'description' => 'Cat tembok interior kemasan 5 kg untuk pengecatan dinding dalam ruangan. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
            [
                'category' => 'cat',
                'name' => 'Cat pelapis anti bocor 4 kg',
                'slug' => 'cat-pelapis-anti-bocor-4kg-tb-sinar-brayan-snd',
                'price' => 215000,
                'unit' => 'kaleng',
                'stock_status' => Product::STOCK_LIMITED,
                'stock_quantity' => 16,
                'image_path' => 'images/materials/cat.jpg',
                'is_featured' => false,
                'description' => 'Cat pelapis anti bocor (waterproofing) kemasan 4 kg untuk dinding luar, dak beton, dan talang air. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
            [
                'category' => 'peralatan-bangunan',
                'name' => 'Palu bangunan ukuran standar',
                'slug' => 'peralatan-bangunan-tb-sinar-brayan-snd',
                'price' => 35000,
                'unit' => 'buah',
                'stock_status' => Product::STOCK_AVAILABLE,
                'stock_quantity' => 28,
                'image_path' => 'images/materials/peralatan.jpg',
                'is_featured' => false,
                'description' => 'Palu bangunan ukuran standar untuk pekerjaan pertukangan dan konstruksi. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
            [
                'category' => 'peralatan-bangunan',
                'name' => 'Cetok semen gagang kayu',
                'slug' => 'cetok-semen-tb-sinar-brayan-snd',
                'price' => 22000,
                'unit' => 'buah',
                'stock_status' => Product::STOCK_AVAILABLE,
                'stock_quantity' => 32,
                'image_path' => 'images/materials/peralatan.jpg',
                'is_featured' => false,
                'description' => 'Cetok adukan semen dengan bilah baja dan gagang kayu ergonomis untuk pemasangan bata dan plesteran. Data simulasi demo untuk katalog awal — harga resmi dan ketersediaan stok perlu dikonfirmasi langsung ke TB Sinar Brayan SND.',
            ],
        ];

        foreach ($starterProducts as $prod) {
            $category = $categories[$prod['category']];
            Product::updateOrCreate(
                ['slug' => $prod['slug']],
                [
                    'store_id' => $store->id,
                    'category_id' => $category->id,
                    'name' => $prod['name'],
                    'description' => $prod['description'],
                    'price' => $prod['price'],
                    'is_simulation_price' => true,
                    'unit' => $prod['unit'],
                    'stock_status' => $prod['stock_status'],
                    'stock_quantity' => $prod['stock_quantity'],
                    'image_path' => $prod['image_path'],
                    'is_reference_image' => true,
                    'is_featured' => $prod['is_featured'],
                ]
            );
        }
    }
}
