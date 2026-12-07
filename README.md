# 🏢 SIM-Kos Modern (Sistem Informasi Manajemen Kos)

Aplikasi web berbasis CRUD (*Create, Read, Update, Delete*) yang dibangun menggunakan framework **CodeIgniter 4** dan **Bootstrap 5** untuk mengotomatiskan pengelolaan kamar kos, administrasi penyewa, tagihan bulanan, verifikasi pembayaran digital, hingga pelaporan keuangan.

---

## ✨ Fitur Utama

### 👨‍💼 Halaman Admin (Pemilik Kos)
* **Dashboard Statistik & Okupansi:** Menampilkan ringkasan total unit kamar, jumlah kamar tersedia, bukti transfer yang menunggu konfirmasi, persentase tingkat hunian, serta total pemasukan bulan berjalan.
* **Manajemen Unit Kamar (CRUD):** Mengelola nomor kamar, tipe fasilitas (VIP/Standar), tarif sewa bulanan, dan status ketersediaan (`Tersedia`, `Terisi`, `Perbaikan`).
* **Manajemen Data Penyewa:** Pendaftaran penghuni baru yang terintegrasi otomatis dengan pembuatan akun login, penguncian status kamar menjadi `Terisi`, penerbitan tagihan bulan pertama, serta fitur *Checkout* saat kontrak berakhir.
* **Tagihan Otomatis & Verifikasi Pembayaran:** Menerbitkan tagihan bulanan secara massal untuk seluruh penghuni aktif tanpa duplikasi, meninjau foto bukti transfer, dan mengonfirmasi status pelunasan.
* **Cetak Kuitansi & Laporan Keuangan:** Mengunduh kuitansi resmi berformat **PDF** untuk transaksi lunas, serta memfilter rekapitulasi pemasukan bulanan/tahunan dan mengekspornya ke **PDF** atau **Excel (`.xls`)**.

### 🏠 Halaman Penghuni (Penyewa)
* **Informasi Kamar Aktif:** Menampilkan nomor kamar yang ditempati, detail fasilitas, dan rincian biaya sewa bulanan.
* **Pembayaran Digital & Cetak Bukti:** Melihat status tagihan bulanan, mengunggah foto struk bukti transfer secara langsung, dan mencetak kuitansi PDF setelah diverifikasi admin.

---

## 🛠️ Teknologi yang Digunakan

* **Backend:** PHP 8.x & CodeIgniter 4
* **Database:** MySQL / MariaDB
* **Frontend:** HTML5, CSS3, Bootstrap 5 (Lokal / Offline Ready)
* **Pustaka Tambahan:** Dompdf (`dompdf/dompdf`) untuk pembuatan kuitansi dan laporan PDF

---

## ⚙️ Panduan Instalasi & Menjalankan Proyek

### 1. Prasyarat Sistem
* XAMPP / Laragon dengan versi **PHP >= 8.1**
* Ekstensi PHP aktif: `intl`, `mbstring`, `mysqli`, dan **`zip`** (diperlukan oleh Composer)
* Composer terinstal di sistem

### 2. Langkah Konfigurasi
1. Clone repositori ini ke dalam direktori server lokal Anda (misalnya `C:\xampp\htdocs\`):
   ```bash
   git clone https://github.com ci4-uts
   cd ci4-uts
   ```
2. Instal dependensi Composer:
   ```bash
   composer install
   ```
3. Buat database baru di phpMyAdmin dengan nama **`db_ci4-uts`**.
4. Salin file `env` menjadi `.env`, lalu sesuaikan konfigurasi URL dan database:
   ```env
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'

   database.default.hostname = localhost
   database.default.database = db_ci4-uts
   database.default.username = root
   database.default.password = 
   database.default.DBDriver = MySQLi
   ```
5. **Setup Database (Pilih Salah Satu Cara):**
   * **Cara A (Impor File `.sql`):** Impor file **`database/db_ci4-uts.sql`** langsung ke database `db_ci4-uts` melalui tab *Import* di phpMyAdmin.
   * **Cara B (Migrasi & Seeder):** Jalankan perintah berikut di terminal proyek:
     ```bash
     php spark migrate
     php spark db:seed UserSeeder
     php spark db:seed KosSeeder
     ```
6. Pastikan folder `public/uploads/bukti` tersedia untuk menyimpan file gambar bukti transfer.
7. Jalankan server pengembangan CodeIgniter 4:
   ```bash
   php spark serve
   ```
8. Buka browser dan akses alamat **`http://localhost:8080/login`**.

---

## 🔐 Akun Demo

| Peran (Role) | Email | Kata Sandi | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Admin (Pemilik Kos)** | `admin@kos.com` | `admin123` | Dashboard, Kamar, Penyewa, Verifikasi Bayar, Laporan |
| **Penghuni Kos** | `budi@kos.com` | `penghuni123` | Info Kamar, Upload Bukti Transfer, Cetak Kuitansi |

---

## 📁 Struktur Direktori Penting

```text
├── app/
│   ├── Controllers/       # Auth, Dashboard, Kamar, Penyewa, Pembayaran, Laporan, Penghuni
│   ├── Database/
│   │   ├── Migrations/    # Skema tabel users, kamar, penyewa, pembayaran
│   │   └── Seeds/         # Data awal akun dan contoh transaksi
│   ├── Filters/           # RoleFilter (Proteksi hak akses admin & penghuni)
│   ├── Models/            # Query Builder & relasi tabel
│   └── Views/             # Antarmuka Bootstrap 5 & template PDF Dompdf
├── database/
│   └── db_ci4-uts.sql     # File ekspor database MySQL siap impor
└── public/
    ├── bootstrap/         # Aset CSS & JS Bootstrap 5 lokal
    └── uploads/bukti/     # Direktori penyimpanan foto bukti transfer
```
