# SIAKAD MVC

Aplikasi Sistem Informasi Akademik (SIAKAD) sederhana yang dibuat dengan **PHP Native** dan **MySQL/MariaDB** menggunakan konsep **MVC (Model-View-Controller)** secara manual, tanpa framework.

## Fitur

- Autentikasi 3 role: admin (email), guru (8 angka pertama NIP), siswa (NIS).
- Portal admin: dashboard, CRUD master data (jurusan, guru, kelas, siswa, mata pelajaran, semester, tahun ajaran), jadwal, manajemen akun, dan pengaturan bobot nilai.
- Portal guru: jadwal mengajar, input nilai, rekap nilai, absensi, dan tugas.
- Portal siswa: jadwal pelajaran, daftar tugas, nilai, dan riwayat absensi.
- Pencarian data dan pagination pada halaman daftar.
- Proteksi CSRF pada semua request `POST`.
- Tampilan memakai Tailwind CSS dan ikon SVG lokal.

## Kebutuhan

- PHP 8.0 atau lebih baru (ekstensi `pdo_mysql`, `mbstring`).
- MySQL / MariaDB (XAMPP).
- Apache dengan `mod_rewrite` aktif.

## Instalasi

1. Jalankan Apache dan MySQL di XAMPP.
2. Sesuaikan koneksi database di `config/database.php` jika diperlukan.
3. Buat database dan data awal:

   **Cara A - installer bawaan:**

   ```bash
   php database/install.php
   ```

   Atau buka `http://localhost/siakad-mvc/database/install.php` di browser.

   **Cara B - import manual lewat phpMyAdmin:**

   - Import `database/schema.sql`
   - Import `database/seed.sql`

4. Buka aplikasi di `http://localhost/siakad-mvc/`.
5. (Opsional) Build ulang CSS Tailwind hanya jika mengubah class di view:

   ```bash
   npm install
   npm run build:css
   ```

6. Login dengan akun berikut:

   | Role  | Email / NIP / NIS                | Password  |
   |-------|----------------------------------|-----------|
   | Admin | `admin@siakad.test` (email)      | `admin123` |
   | Guru  | `19850101` (8 angka pertama NIP) | `guru123`  |
   | Siswa | `2024001` (NIS)                  | `siswa123` |

## Struktur Folder

```text
siakad-mvc/
├── assets/                  # File publik (CSS, JS, ikon SVG)
│   ├── css/
│   ├── icons/
│   └── js/
├── config/                  # Konfigurasi aplikasi & database
│   ├── app.php
│   └── database.php
├── controllers/             # Logika halaman / pengendali
├── core/                    # Kelas inti sederhana
│   ├── Controller.php       # Render view, redirect, validasi, cek role
│   ├── Database.php         # Koneksi PDO & query dasar
│   ├── Model.php            # CRUD dasar untuk model
│   ├── Paginator.php        # Pagination data
│   ├── Router.php           # Pencocokan URL ke controller
│   └── helpers.php          # Fungsi bantu (config, url, asset, csrf, dll.)
├── database/                # Skema, data awal, installer
│   ├── schema.sql
│   ├── seed.sql
│   ├── install.php
│   └── backfill_accounts.php
├── models/                  # Akses data ke database
├── views/                   # Tampilan (HTML + PHP)
│   ├── layouts/
│   ├── partials/
│   └── <modul>/
├── .htaccess                # Rewrite URL ke index.php
├── index.php                # File utama: load konfigurasi, model, controller, route
├── package.json             # Script build Tailwind (opsional)
├── tailwind.config.js
└── README.md
```

## Alur MVC

1. Semua request masuk ke `index.php` (dibantu rewrite `.htaccess`).
2. `index.php` memuat konfigurasi, kelas inti, seluruh model, dan seluruh controller.
3. Daftar route ada di `index.php` dan dicocokkan oleh `core/Router.php`.
4. Router memanggil method pada controller terkait.
5. Controller meminta data ke model (`models/`) lalu merender view (`views/`) dengan layout.
6. Model berkomunikasi dengan database melalui `core/Database.php` (PDO) memakai pengaturan di `config/database.php`.

## Menambah Modul Baru

Contoh menambah modul **Pengumuman**:

1. Buat tabel di database.
2. Buat model `models/Pengumuman.php` yang extends `Model` dan isi `$table` + `$fillable`.
3. Buat controller `controllers/PengumumanController.php` (bisa meniru `JurusanController`).
4. Tambahkan route di `index.php`.
5. Buat view `views/pengumuman/index.php` dan `views/pengumuman/form.php`.
6. Tambahkan menu di `views/layouts/app.php` pada bagian role yang sesuai.
