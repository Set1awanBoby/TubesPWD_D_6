# BoBook 🏡

**BoBook** adalah aplikasi web reservasi *homestay* atau *penginapan* yang dibangun menggunakan PHP murni tanpa *framework*. Aplikasi ini memudahkan pengguna untuk mencari, melihat detail penginapan, dan melakukan pemesanan kamar secara daring, serta dilengkapi halaman pengelolaan untuk pemilik atau admin *homestay*.

![Preview BoBook](assets/images/preview-bobook.png)
*(Catatan: Ganti path gambar di atas dengan tangkapan layar tampilan aplikasi Anda)*

## ✨ Fitur Utama

### Pengunjung / Tamu
* **Pencarian & Filter Homestay:** Mencari penginapan berdasarkan lokasi, tanggal *check-in*/*check-out*, dan jumlah tamu.
* **Detail Penginapan:** Melihat galeri foto, fasilitas, harga per malam, serta ketersediaan kamar.
* **Reservasi Online:** Form pemesanan langsung dengan kalkulasi total biaya menginap otomatis menggunakan JavaScript.
* **Riwayat & Status Pemesanan:** Memantau status reservasi (Menunggu Konfirmasi, Dikonfirmasi, Selesai).

### Admin / Pemilik Homestay
* **Dashboard Ringkasan:** Melihat total reservasi masuk, pendapatan, dan okupansi kamar.
* **Manajemen Homestay (CRUD):** Menambah, mengubah, dan menghapus data unit *homestay* beserta fotonya.
* **Konfirmasi Reservasi:** Memverifikasi pembayaran dan mengubah status pesanan tamu.

## 🛠️ Teknologi yang Digunakan

Proyek ini dikembangkan murni tanpa *framework* pihak ketiga untuk menjaga performa ringan dan struktur kode yang mudah dipelajari:
* **Backend:** PHP Native (PHP 8.x)
* **Frontend Markup:** XHTML 1.0 Strict / Transitional
* **Styling:** CSS3 murni (Custom Layout / Flexbox / Grid)
* **Interaktivitas:** Vanilla JavaScript (DOM Manipulation & Validasi Form)
* **Database:** MySQL / MariaDB
* **Web Server:** Apache (XAMPP / Laragon / LAMP)

## 📁 Struktur Direktori

```text
BoBook/
├── assets/
│   ├── css/          # File stylesheet CSS
│   ├── js/           # File JavaScript murni
│   └── images/       # Aset gambar & upload foto homestay
├── config/
│   └── database.php  # Konfigurasi koneksi database MySQL
├── admin/            # Halaman panel admin (dashboard, kelola kamar, pesanan)
├── includes/         # Komponen berulang (header.php, footer.php, navbar.php)
├── database/
│   └── bobook.sql    # File dump struktur & data awal database
├── index.php         # Halaman utama / beranda
├── detail.php        # Halaman detail homestay
├── booking.php       # Halaman proses reservasi
└── login.php         # Halaman autentikasi pengguna & admin
```

## 🚀 Cara Menjalankan Proyek (Lokal)

Ikuti langkah-langkah berikut untuk menjalankan **BoBook** di komputer lokal Anda:

### Prasyarat
* Web server lokal seperti **XAMPP**, **Laragon**, atau **WAMP** (PHP 7.4 atau 8.x & MySQL).
* Web browser modern (Chrome, Firefox, Edge).

### Langkah Instalasi

1. **Clone atau unduh repositori ini:**
   ```bash
   git clone https://github.com
   ```
   *(Atau ekstrak file ZIP ke dalam folder `htdocs/` pada XAMPP atau `www/` pada Laragon).*

2. **Buat dan impor database:**
   * Buka **phpMyAdmin** (`http://localhost/phpmyadmin`).
   * Buat database baru dengan nama `db_bobook`.
   * Pilih tab **Import**, lalu unggah file `database/bobook.sql` yang ada di dalam folder proyek.

3. **Sesuaikan konfigurasi database:**
   Buka file `config/database.php` dan pastikan kredensial sesuai dengan server lokal Anda:
   ```php
   <?php
   $host = "localhost";
   $user = "root";
   $pass = "";
   $db   = "db_bobook";

   $conn = mysqli_connect($host, $user, $pass, $db);
   ?>
   ```

4. **Jalankan di browser:**
   Nyalakan modul **Apache** dan **MySQL**, lalu buka browser dan akses:
   ```text
   http://localhost/BoBook
   ```

## 🔐 Akun Demo (Opsional)

Jika Anda menyertakan data awal pada file SQL, Anda dapat menggunakan akun berikut untuk pengujian:
* **Admin:** `admin@bobook.com` | Password: `password123`
* **Tamu:** `tamu@bobook.com` | Password: `password123`

## 📄 Lisensi

Proyek ini dibuat untuk tujuan pembelajaran dan pengembangan portofolio. Bebas digunakan dan dimodifikasi sesuai kebutuhan.
