# Cemamut POS — SkinPOS (Esthetic Rosereve Japan)

Aplikasi **Point of Sale (POS)** berbasis web yang dirancang khusus untuk operasional klinik dan salon kecantikan **Esthetic Rosereve Japan**. Aplikasi ini mengintegrasikan transaksi kasir, manajemen shift per staf, inventaris dan audit stok, pengawasan manajerial, serta kampanye promosi & CRM WhatsApp dalam satu sistem terpadu berbasis peran (*role-based access control*).

---

## Identitas Kelompok

- **Nama Kelompok:** Kelompok 3 (POS)
- **Mata Kuliah:** Pemrograman Web
- **Program Studi:** S1 Teknologi Informasi
- **Institusi:** Telkom University
- **Tahun:** 2026

### Anggota Kelompok

| No | Nama Lengkap | NIM | Akun Sistem | Peran di Demo |
| :-: | :--- | :--- | :--- | :--- |
| 1 | **Sahwa Fidya Azzahrah** | `103032400019` | `sahwa` | Cashier |
| 2 | **Elberth Natan Pratama Limbong** | `103032400020` | `elberth` | Marketing |
| 3 | **Elfin Ridha Kresno** | `103032400071` | `elfin` | Manager |
| 4 | **Naura Zulfa Azizah** | `103032400103` | `naura` | Manager |
| 5 | **Henny Silvia Simbolon** | `103032400147` | `henny` | Cashier |
| 6 | **Kayla Azhwa Athalla** | `103032430028` | `kayla` | Marketing |

---

## Tautan Proyek

- **Live Demo (Vercel):** https://skin-pos.vercel.app
- **Repository GitHub:** https://github.com/elfinrk/SkinPos
- **Dokumen Integrasi:** [Integrasi Framework_Kelompok3POS.pdf](./Integrasi%20Framework_Kelompok3POS.pdf)

> **Catatan Deployment Vercel:** Demo production di Vercel berjalan menggunakan SQLite ephemeral (`/tmp/database.sqlite`) tanpa database eksternal sehingga siap langsung dipakai untuk QA/QC; data demo akan ter-reset ke data awal seeder saat container serverless mengalami *cold start*.

---

## Akun Login Demo (QA / QC)

Login menggunakan **Username** dan **Kata Sandi** pada halaman `/login`:

| Peran | Username | Kata Sandi | Portal Tujuan |
| :--- | :--- | :--- | :--- |
| **Manager** | `elfin`, `naura` | `manager123` | `/manager` |
| **Cashier** | `sahwa`, `henny` | `cashier123` | `/cashier` |
| **Marketing** | `elberth`, `kayla` | `marketing123` | `/marketing` |

---

## Fitur Utama per Modul

### 1. Modul Kasir (`/cashier`)
- **Terminal POS Real-Time:** Pencarian produk/layanan cepat dan filter kategori (`Semua`, `Produk`, `Layanan`), dukungan varian harga (misal *Travel Size*), serta proteksi otomatis untuk produk kedaluwarsa (*expired*) dan stok habis.
- **Diskon & Keanggotaan VIP:** Verifikasi anggota VIP melalui nomor HP dengan diskon otomatis, dukungan diskon manual berbasis persentase (`%`), serta validasi voucher promo.
- **Pembayaran Fleksibel & Open Bill:** Mendukung pembayaran *Cash*, *QRIS*, *Debit*, *Lainnya*, maupun kombinasi *Split Payment*, penugasan terapis, perhitungan pajak & *service charge*, serta tahan transaksi (*Open Bill*) selama pelanggan menjalani perawatan.
- **Manajemen Shift & Kas Laci:** Shift terisolasi per akun kasir yang sedang login, pencatatan Modal Awal serta Kas Masuk / Kas Keluar (*petty cash*), hingga rekonsiliasi saat Tutup Shift.
- **Kontrol SOP:** Kasir hanya memiliki akses *Cek Stok* (*read-only*), pengajuan permintaan *void* ke Manager, serta cetak struk transaksi.

### 2. Modul Manager (`/manager`)
- **Analisis Bisnis & Laba Kotor:** Ringkasan Penjualan Bersih, Laba Kotor (berbasis HPP), Rata-rata Transaksi (*AOV*), Total Komisi Terapis, kontribusi Layanan vs Produk, serta **Segmentasi Demografi Pelanggan** (*VIP Member* vs *Pelanggan Umum*).
- **Master Produk & Audit Stok:** Pengelolaan katalog produk/layanan (harga jual, HPP, varian, tanggal kedaluwarsa) serta mutasi stok masuk, keluar, dan stok opname yang eksklusif hanya untuk Manager.
- **Live Antrean & Persetujuan Void:** Pantau *Open Bill* aktif, setujui atau tolak permintaan *void* kasir, serta lakukan *Force Void* sepihak dengan pengembalian stok otomatis.
- **Laporan & Ekspor Data:** Riwayat transaksi lengkap dengan ekspor PDF (cetak laporan) dan Excel/CSV, plus rekap Laporan Shift Kasir per periode.
- **Manajemen Staf & Pengaturan Klinik:** Kelola akun karyawan (`Cashier` dan `Marketing`), daftar terapis beserta tarif komisi, nama/alamat klinik, pajak PPN, dan *service charge*.

### 3. Modul Marketing (`/marketing`)
- **Analisis Produk & Kampanye:** Rekomendasi *Best Seller* untuk materi *bundling*, deteksi *Stok Mati / Tidak Laku* untuk diberi promo diskon, serta peringkat performa voucher berdasarkan jumlah klaim di kasir.
- **Promo & Bundling:** Pembuatan, filter status (`Semua`, `Aktif`, `Nonaktif`), aktivasi, dan penghapusan kampanye promo maupun kuota voucher.
- **Hubungan Pelanggan (CRM WhatsApp):** Segmentasi anggota (`Semua VIP`, `Loyal`, `Pasif / Baru`, `Ultah Bulan Ini`), komposer pesan WA dengan template (`Promo`, `Ultah`, `Sapa`), lampiran promo otomatis, pratinjau pesan personal per anggota, salin pesan, serta pelacakan status pengiriman.

---

## Teknologi yang Digunakan

- **Backend:** PHP `^8.2`, Laravel `^12.0`, Laravel Breeze `^2.4`, Laravel Sanctum `^4.0`
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js, Axios, Vite `^7.0`
- **Database:** MySQL / MariaDB (pengembangan lokal) & SQLite (testing & demo serverless Vercel)
- **Pengujian & Kualitas Kode:** Pest PHP `^3.8` & Laravel Pint `^1.24`
- **Deployment:** Vercel (`vercel-php@0.7.4`)

---

## Menjalankan Proyek Secara Lokal

1. **Clone repository & masuk ke direktori proyek**
   ```bash
   git clone https://github.com/elfinrk/SkinPos.git
   cd SkinPos
   ```

2. **Install dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Siapkan file environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) pada `.env` jika menggunakan MySQL/MariaDB lokal.

4. **Jalankan migrasi & seeder**
   ```bash
   php artisan migrate --seed
   ```

5. **Build asset frontend & jalankan server**
   ```bash
   npm run build
   php artisan serve
   ```
   Atau jalankan mode development dengan Vite *hot reload*:
   ```bash
   npm run dev
   php artisan serve
   ```

6. **Menjalankan pengujian & pengecekan gaya kode**
   ```bash
   php artisan test
   php ./vendor/bin/pint --test
   ```
