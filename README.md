# Klinik Sehat

Aplikasi web administrasi berbasis **Laravel** untuk mengelola data dokter, user, pasien, dan **portal dokter** untuk memeriksa pasien dan mengisi rekam medis.

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-build-646CFF?logo=vite&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-database-4479A1?logo=mysql&logoColor=white)

## 📸 Screenshot Aplikasi

![Login](https://raw.githubusercontent.com/gsdt90/kliniksehat/refs/heads/master/docs/screenshots/login.png)
![Dashboard](https://raw.githubusercontent.com/gsdt90/kliniksehat/refs/heads/master/docs/screenshots/dashboard.png)
![Dashboard2](https://raw.githubusercontent.com/gsdt90/kliniksehat/refs/heads/master/docs/screenshots/dashboard2.png)

<!-- ![Portal Dokter](.github/screenshots/portal-dokter.png) -->

## ✨ Fitur Utama

### 🔐 Autentikasi & Hak Akses

- Login fleksibel: bisa menggunakan **email**, **username**, atau **NIP**
- Tiga role: **Admin**, **Staff**, dan **Dokter**
- Proteksi halaman dengan **middleware role** dan **Gate** (`@can`)
- Redirect setelah login sesuai role masing-masing
- Admin dapat mengakses seluruh halaman, sedangkan Staff dan Dokter hanya halaman miliknya

### 👤 Manajemen User

- Tambah, ubah, dan hapus user
- Pencarian dan filter berdasarkan role
- Toggle tampil/sembunyi password pada form

### 🩺 Manajemen Dokter

- Data dokter lengkap dengan poli dan nomor STR
- **Jadwal praktik** per hari (dapat lebih dari satu jadwal, ditambah atau dihapus langsung di form)
- Kartu dokter dengan **jadwal hari ini** dan status **Praktik / Cuti**
- Tabel jadwal praktik mingguan

### 🧑‍🤝‍🧑 Manajemen Pasien & Pendaftaran

- Pendaftaran pasien baru (NIK disamarkan saat ditampilkan)
- Pencarian pasien berdasarkan nama atau NIK
- Pendaftaran kunjungan (registrasi) ke poli dan dokter tertentu
- Informasi kunjungan terakhir pasien

### 👨‍⚕️ Portal Dokter

- Daftar **pasien hari ini** milik dokter yang sedang login
- Tombol **Periksa** untuk memulai pemeriksaan (status berubah menjadi _diperiksa_)
- Form **rekam medis**: diagnosa, resep, dan catatan
- Status kunjungan otomatis menjadi _selesai_ setelah rekam medis disimpan
- Riwayat rekam medis
- Dokter hanya bisa memproses pasien miliknya sendiri

## 🧰 Bahasa dan Framework yang digunakan

- **Backend:** Laravel, PHP, MySQL
- **Frontend:** Blade, Bootstrap 5.3, Bootstrap Icons, jQuery
- **Build tool:** Vite (SCSS)
- **Library lain:** SweetAlert2 (konfirmasi dan notifikasi)

## 🗂️ Struktur Data Utama

- `roles` → `users` (satu role memiliki banyak user)
- `users` → `dokters` (satu user dokter memiliki satu data dokter)
- `dokters` → `schedules` (satu dokter memiliki banyak jadwal)
- `patients` → `registrations` (satu pasien memiliki banyak kunjungan)
- `registrations` → `medical_records` (satu kunjungan menghasilkan satu rekam medis)

## 🚀 Instalasi

### Prasyarat

- PHP 8.3 atau lebih baru <!-- sesuaikan dengan versi yang kamu pakai -->
- Composer
- Node.js dan npm
- MySQL / MariaDB

### Langkah-langkah

1. **Clone repository**

    ```bash
    git clone https://github.com/gsdt90/kliniksehat.git
    cd kliniksehat
    ```

2. **Install dependency**

    ```bash
    composer install
    npm install
    ```

3. **Salin file environment dan generate key**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. **Atur koneksi database di `.env`**

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=kliniksehat
    DB_USERNAME=root
    DB_PASSWORD=
    ```

5. **Jalankan migration dan seeder**

    ```bash
    php artisan migrate --seed
    ```

6. **Jalankan aplikasi**

    Buka dua terminal:

    ```bash
    # Terminal 1: Vite
    npm run dev

    # Terminal 2: Laravel
    php artisan serve
    ```

    Buka `http://localhost:8000` di browser.

    > Untuk production, jalankan `npm run build` sebagai pengganti `npm run dev`.

## 🔑 Akun Demo

<!-- Sesuaikan dengan data di seeder kamu -->

- **Admin:** `admin` / `superadmin`
- **Staff:** `staff` / `password`
- **Dokter:** `dokter` / `password`

> ⚠️ Ganti semua password default sebelum aplikasi digunakan di server sebenarnya.

## 🔄 Alur Penggunaan

1. **Admin/Staff** mendaftarkan pasien dan membuat kunjungan ke poli dan dokter tertentu.
2. **Dokter** membuka menu _Pasien Hari Ini_ dan menekan tombol **Periksa**.
3. Dokter mengisi **rekam medis** (diagnosa, resep, catatan) lalu menyimpannya.
4. Status kunjungan otomatis berubah menjadi **selesai**.

## 🛣️ Rencana Pengembangan

- [ ] Notifikasi antrian real-time ke portal dokter (Laravel Reverb)
- [ ] Pengajuan dan persetujuan cuti dokter
- [x] Cetak rekam medis dan resep (PDF)
- [ ] Laporan kunjungan dan statistik

## 🤝 Kontribusi

Pull request dipersilakan. Untuk perubahan besar, silakan buka _issue_ terlebih dahulu untuk mendiskusikan apa yang ingin diubah.

## 📄 Lisensi

Proyek ini dirilis di bawah lisensi [MIT](LICENSE).

## 👨‍💻 Pengembang

Dikembangkan oleh [gsdt90](https://github.com/gsdt90).
