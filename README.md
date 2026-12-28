# Pesan Bangun — Platform Katalog Toko Bangunan Lokal

**Pesan Bangun** adalah website katalog online multi-toko untuk toko bangunan lokal yang menghubungkan pelanggan dengan toko bangunan di sekitar mereka melalui pemesanan langsung via **WhatsApp (`wa.me`)**.

Proyek ini dikembangkan sebagai proyek bisnis nyata untuk tugas mata kuliah **Technopreneurship**.

---

## Konsep Utama

- Pelanggan dapat mencari toko bangunan lokal, menelusuri katalog material berdasarkan kategori atau toko, melihat harga dan ketersediaan stok, serta memesan langsung ke WhatsApp pemilik toko terkait.
- Website ini **tidak menggunakan sistem pembayaran online (payment gateway)**. Transaksi, pengecekan ongkos kirim, dan konfirmasi pesanan dilakukan langsung antara pelanggan dan pemilik toko melalui WhatsApp.
- Mendukung **multi-toko**: pemilik toko baru dapat mendaftar lewat menu **Daftar Jadi Mitra Toko** dan tampil otomatis di halaman publik setelah disetujui oleh Admin.

---

## Mitra Toko Lokal Terdaftar

Saat ini terdapat 1 mitra toko bangunan lokal aktif:

- **Nama Toko**: TB Sinar Brayan SND
- **Alamat**: RT.01/RW.02, Kepunduhan, Kec. Kramat, Kabupaten Tegal, Jawa Tengah 52181
- **Google Maps**: https://maps.app.goo.gl/Cdru74TYMiLSJsN39
- **WhatsApp Toko**: `6285933275307`

> **Catatan Transparansi Data**: Identitas toko, alamat, lokasi Google Maps, foto toko, logo toko, dan nomor WhatsApp merupakan data mitra asli. Daftar harga produk, jumlah stok, dan foto referensi kategori dalam seeder awal merupakan **data simulasi demo** (diberi keterangan *"Harga simulasi — perlu konfirmasi toko"*).

---

## Fitur Utama

### 1. Halaman Publik (Tanpa Login)
- **Beranda** (`/`): Hero section, pencarian produk/toko, statistik dinamis, 7 kategori material, daftar toko aktif, produk unggulan, dan fitur **Dark Mode / Light Mode**.
- **Toko Bangunan** (`/toko` & `/toko/{slug}`): Daftar toko yang telah disetujui admin, profil toko, integrasi Google Maps, tombol **Chat WhatsApp Toko**, serta pencarian dan filter produk internal toko.
- **Katalog Produk** (`/katalog` & `/produk/{slug}`): Filter berdasarkan kategori, toko, urutan harga, informasi status & jumlah stok (`stock_quantity`), kalkulator estimasi total harga berdasarkan jumlah pembelian, dan tombol **Pesan via WhatsApp** dengan format pesan otomatis ke nomor WhatsApp pemilik toko produk tersebut.
- **Tentang Kami** (`/tentang-kami`): Penjelasan platform, tujuan pengembangan, dan manfaat bagi toko lokal serta pelanggan.

### 2. Dashboard Pemilik Toko (`/mitra/dashboard`)
- Mengelola profil toko (nama, alamat, link Google Maps, deskripsi, nomor WhatsApp dengan format otomatis `62`, logo, dan foto toko).
- CRUD produk lengkap (tambah, lihat, edit, hapus produk, unggah foto produk, atur harga, satuan, kategori, status ketersediaan, serta jumlah stok).
- Isolasi data: pemilik toko hanya dapat mengakses dan mengelola data toko serta produk miliknya sendiri.

### 3. Dashboard Admin (`/admin/dashboard`)
- Statistik ringkasan jumlah toko, produk, dan pengguna.
- Manajemen pendaftaran toko (setujui, tolak, edit, aktif/nonaktifkan, hapus toko).
- Manajemen kategori produk, daftar seluruh produk terdaftar, dan manajemen status aktif pengguna.

---

## Teknologi yang Digunakan

- **Backend**: PHP `^8.3`, Laravel `^13.17`
- **Database**: MySQL (`pesan_bangun`)
- **Frontend**: Blade Template, HTML, CSS, JavaScript, Vite `^8.0`
- **CSS & UI**: Tailwind CSS `^4.0`, Alpine.js `^3.4`, Lucide Icons, Font Poppins
- **Testing**: PHPUnit `^12.5`

---

## Cara Instalasi & Menjalankan di Lokal

1. **Clone repository**
   ```bash
   git clone https://github.com/Sitinoviadesi12/pesan-bangun.git
   cd pesan-bangun
   ```

2. **Install dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Konfigurasi file `.env`**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Pastikan Anda sudah membuat database MySQL bernama `pesan_bangun`, lalu sesuaikan kredensial `DB_USERNAME` dan `DB_PASSWORD` pada file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pesan_bangun
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Jalankan migrasi, seeder, dan storage link**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Buka di browser: `http://127.0.0.1:8000`

---

## Akun Login Demo

| Peran | Email | Kata Sandi |
| :--- | :--- | :--- |
| **Mitra Pemilik Toko (TB Sinar Brayan SND)** | `mitra@sinarbrayansnd.test` | `password` |
| **Admin Platform** | `admin@pesanbangun.test` | `password` |

---

## Pengujian Otomatis

Menjalankan seluruh feature test menggunakan PHPUnit:

```bash
php vendor/bin/phpunit
```
