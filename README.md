# Jeeves Laundry Management System

Aplikasi Sistem Informasi Manajemen Laundry berbasis web (Laravel) yang dirancang untuk mengelola operasional laundry secara efisien. Sistem ini mencakup fitur pengelolaan transaksi komprehensif, fitur kasir, manajemen master data, hingga pelaporan otomatis.

## 🌟 Fitur Utama

### 1. Manajemen Transaksi (Order & Pickup)
- **Point of Sales (Kasir):** Pencatatan transaksi masuk lengkap dengan kalkulasi otomatis (termasuk pajak & promo).
- **Layanan Tambahan (Add-ons):** Mendukung item tambahan seperti pewangi premium, hanger, dll yang terintegrasi pada tagihan.
- **Fleksibilitas Pembayaran:** Mendukung sistem pembayaran di awal (Bayar Sekarang) atau pelunasan di akhir saat pengambilan (Bayar Nanti/Pickup).
- **Cetak Struk & Label Barcode:** Mencetak nota (receipt) pelanggan dan label keranjang ber-barcode (menggunakan `bwip-js`) untuk mengidentifikasi pakaian pelanggan.

### 2. Multi-Role Access Control
Sistem ini memisahkan hak akses menjadi 3 kategori:
- **Administrator**: Akses penuh ke seluruh fitur (Kelola Master Data Pelanggan, Layanan/Paket, Karyawan/User, Transaksi, dan Laporan).
- **Operator (Kasir)**: Akses ke operasional harian (Membuat Pesanan, Memproses Pengambilan/Pickup, dan Mencetak Struk/Label).
- **Pimpinan (Owner)**: Memantau jalannya bisnis melalui Dashboard Interaktif dan Laporan Keuangan.

### 3. Laporan & Dashboard Analytics
- **Dashboard Statistik:** Menampilkan metrik real-time seperti total pendapatan "Net Revenue" (khusus transaksi lunas), jumlah transaksi, dan grafik tren pendapatan mingguan.
- **Laporan Transaksi:** Laporan komprehensif yang bisa difilter (berdasarkan tanggal, status, dan metode pembayaran) lalu dicetak untuk keperluan pembukuan.

---

## 💻 Teknologi yang Digunakan

- **Backend Framework**: Laravel
- **Bahasa**: PHP 8.x
- **Database**: SQLite (Bawaan) / MySQL / PostgreSQL (Agnostik)
- **Frontend**: Laravel Blade, CSS/Bootstrap (Modernize Theme), jQuery, Bwip-js (Barcode Generator)

---

## 🚀 Panduan Instalasi (Localhost)

1. **Persiapan Direktori**
   Pastikan source code berada di dalam direktori root local server Anda (misal: `C:\laragon\www` untuk Laragon, atau `htdocs` untuk XAMPP).

2. **Install Dependencies PHP**
   Buka terminal/command prompt, arahkan ke folder project, lalu jalankan:
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**
   Salin/duplikasi file `.env.example` dan ubah namanya menjadi `.env`.
   Buka file `.env` dan pastikan konfigurasi database sudah sesuai (secara default diset ke SQLite pada project ini):
   ```env
   DB_CONNECTION=sqlite
   # DB_DATABASE=...
   ```

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Migrasi Database & Seeder**
   Jalankan perintah ini untuk membangun tabel database dan mengisi data awal (akun default):
   ```bash
   php artisan migrate --seed
   ```
   *(Catatan: Jika memakai SQLite, pastikan file `database/database.sqlite` atau `laundry-danang` sudah tersedia atau terhubung dengan benar).*

6. **Jalankan Aplikasi**
   Gunakan development server bawaan Laravel:
   ```bash
   php artisan serve
   ```
   Aplikasi siap diakses melalui browser di alamat: `http://localhost:8000`

---

## 📄 Lisensi
Aplikasi ini bersifat open-source dan dilisensikan di bawah [MIT license](https://opensource.org/licenses/MIT).