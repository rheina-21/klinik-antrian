# 🏥 Klinik Sehat - Sistem Manajemen Antrian Digital

Aplikasi manajemen antrian klinik berbasis web yang dirancang untuk menyederhanakan proses pendaftaran pasien dan pengelolaan layanan medis secara real-time. Dibangun menggunakan **Laravel** dan **Bootstrap**.

---

## 👥 Anggota Kelompok

**Tugas Kelompok Pemrograman Web Lanjut**

| No | Nama Lengkap | NIM | Peran (Jobdesk) |
| --- | --- | --- | --- |
| 1. |Anisatul Khomila | 2402510030 | Frontend & UI/UX |
| 2. | Moh. Falah Asshiddiqy | 2402510036 | Backend Developer |
| 3. | Rheina Oktavia Noer Ramadhani | 2402510040 | Project Manager & Fullstack |
| 4. | Winda Saro | 2402510046 | Database & QA |


## 🚀 Fitur Utama

### 👤 Dashboard User (Pasien)

* **Pendaftaran Antrian:** Pilih poli dan dokter tujuan secara mandiri.
* **Monitoring Riwayat:** Melihat daftar kunjungan dan status antrian pribadi.
* **Pembatalan Mandiri:** Membatalkan antrian secara otomatis selama status masih *WAITING*.
* **Real-time Status:** Mengetahui posisi antrian tanpa harus menunggu di lokasi.

### 🛡️ Dashboard Admin (Staf Klinik)

* **Manajemen Master Data (CRUD):** * Kelola data **Poliklinik** (Gigi, Umum, Anak, dll).
* Kelola data **Dokter** beserta jadwal praktik.


* **Kontrol Antrian Utama:** Memantau seluruh antrian yang masuk secara terpusat.
* **Smart Queue Controller:** Fitur tombol **"Panggil Berikutnya"** untuk mempercepat alur pelayanan.
* **Update Status:** Mengubah status antrian (Waiting, Processing, Completed, Cancelled).

---

## 🛠️ Teknologi yang Digunakan

* **Framework:** Laravel 10.x
* **Language:** PHP 8.x
* **Frontend:** Blade Templating + Bootstrap (via Laravel Breeze)
* **Database:** MySQL / MariaDB
* **Testing:** PHPUnit

---

## 💻 Panduan Instalasi (Quick Start)

Ikuti langkah-langkah berikut untuk menjalankan aplikasi di lingkungan lokal Anda:

```bash
# 1. Download Project
git clone [repository-url]
cd klinik-antrian

# 2. Install Library Pendukung
composer install
npm install

# 3. Setup Konfigurasi (.env)
cp .env.example .env
php artisan key:generate

# --- KONFIGURASI DATABASE ---
# 1. Buat database baru di phpMyAdmin/DB Client: 'klinik_db'
# 2. Update .env: DB_DATABASE=klinik_db
# ----------------------------

# 4. Migrasi Database & Seeding Data
php artisan migrate --seed

# 5. Jalankan Server
php artisan serve

```

---

## 📝 Catatan Tambahan

* Pastikan ekstensi PHP `gd` dan `bcmath` sudah aktif.
* Untuk login admin pertama kali, gunakan akun hasil *seeding* (cek file `DatabaseSeeder.php`).
