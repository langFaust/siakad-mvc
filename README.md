# SIAKAD MVC

Aplikasi Sistem Informasi Akademik (SIAKAD) sederhana dengan arsitektur **MVC (Model-View-Controller)** menggunakan **PHP native** dan **MySQL**. Struktur database diadaptasi dari project `siakad-kel3` (Laravel) yang ada di `C:\xampp\htdocs\siakad-kel3`.

## Fitur

- **Autentikasi 3 role** melalui satu halaman login terpadu: admin memakai email, guru memakai 8 angka pertama NIP, dan siswa memakai NIS.
- Redirect otomatis ke dashboard sesuai role setelah login.
- Proteksi CSRF pada semua request `POST`.
- **Portal admin**: dashboard, CRUD seluruh master data, jadwal, dan manajemen akun.
- **Portal guru**: jadwal mengajar, input nilai, rekap nilai, absensi siswa, dan tugas.
- **Portal siswa**: jadwal pelajaran, daftar tugas, nilai, dan riwayat absensi.
- CRUD lengkap untuk:
  - Jurusan
  - Guru
  - Kelas
  - Siswa
  - Mata Pelajaran
  - Semester
  - Tahun Ajaran
  - Jadwal Pelajaran
  - Akun login (admin/guru/siswa)
- Pencarian data pada setiap halaman daftar.
- Validasi server-side (required, max, email, date, time, unique, exists).
- Tampilan responsif memakai Tailwind CSS 3.4 + Font Awesome.
- Identitas visual konsisten: font **Poppins**, warna utama `#393F4A`, latar putih `#FFFFFF`, tanpa gradient.

## Kebutuhan

- PHP 8.0 atau lebih baru (ekstensi `pdo_mysql`, `mbstring`).
- MySQL / MariaDB (XAMPP).
- Apache dengan `mod_rewrite` aktif (default XAMPP sudah aktif).

## Instalasi

1. Pastikan Apache dan MySQL di XAMPP sudah berjalan.

2. Sesuaikan koneksi database bila perlu di `app/config/config.php`:

   ```php
   'database' => [
       'host'     => '127.0.0.1',
       'port'     => 3306,
       'database' => 'siakad_mvc',
       'username' => 'root',
       'password' => '',
       'charset'  => 'utf8mb4',
   ],
   ```

3. Buat database dan data awal. Ada dua cara:

   **Cara A - installer bawaan (disarankan):**

   ```bash
   php database/install.php
   ```

   Atau buka `http://localhost/siakad-mvc/database/install.php` di browser.

   **Cara B - import manual lewat phpMyAdmin:**

   - Import `database/schema.sql`
   - Import `database/seed.sql`

4. Buka aplikasi:

   ```text
   http://localhost/siakad-mvc/public
   ```

   Akses `http://localhost/siakad-mvc` juga akan diarahkan otomatis ke folder `public`.

5. Build stylesheet Tailwind (hanya diperlukan jika mengubah class di view):

   ```bash
   npm install
   npm run build:css
   ```

   Hasil build tersimpan di `public/assets/css/tailwind.css` dan sudah dipakai
   langsung oleh layout.

6. Buka `/login`, lalu masukkan kredensial sesuai role:

   | Role  | Email / NIP / NIS           | Password   |
   |-------|-----------------------------|------------|
   | Admin | `admin@siakad.test` (email) | `admin123` |
    | Guru  | `19850101` (8 angka pertama NIP) | `guru123`  |
   | Siswa | `2024001` (NIS)             | `siswa123` |

    Admin masuk dengan email, guru dengan NIP, dan siswa dengan NIS. Setelah login
    berhasil, pengguna otomatis diarahkan ke dashboard role masing-masing. Email hanya wajib
    untuk admin; akun guru dan siswa dapat login tanpa email menggunakan identitas relasinya.
    Akun guru/siswa harus terhubung ke data guru/siswa; pengaturannya ada di menu
    **Manajemen Akun** pada portal admin.

## Role & Hak Akses

| Fitur | Admin | Guru | Siswa |
|---|---|---|---|
| Kelola master data & jadwal | ✅ | - | - |
| Manajemen akun login | ✅ | - | - |
| Lihat jadwal mengajar | - | ✅ | - |
| Input & rekap nilai | - | ✅ | - |
| Input absensi siswa | - | ✅ | - |
| Buat tugas | - | ✅ | - |
| Lihat jadwal pelajaran | - | - | ✅ |
| Lihat tugas | - | - | ✅ |
| Lihat nilai sendiri | - | - | ✅ |
| Lihat absensi sendiri | - | - | ✅ |

Akses dijaga di sisi server melalui `requireRole([...])` pada setiap controller.
Tamu yang membuka halaman portal akan diarahkan ke halaman login terpadu dengan
role terkait yang sudah terpilih, sedangkan user dengan role berbeda diarahkan kembali ke dashboard miliknya.

## Struktur Folder

```text
siakad-mvc/
├── app/
│   ├── config/
│   │   └── config.php          # Konfigurasi aplikasi & database
│   ├── controllers/            # Controller per modul
│   ├── core/                   # Inti framework MVC
│   │   ├── Controller.php      # Base controller (view, redirect, validasi)
│   │   ├── Database.php        # Koneksi PDO
│   │   ├── Model.php           # Base model CRUD
│   │   ├── Router.php          # Router + dispatch
│   │   └── helpers.php         # Fungsi bantu (url, e, flash, csrf, dll.)
│   ├── models/                 # Model per tabel
│   ├── routes/
│   │   └── web.php             # Daftar route aplikasi
│   └── views/
│       ├── akun/               # Manajemen akun login (admin)
│       ├── auth/               # Halaman login terpadu (email/NIP/NIS)
│       ├── dashboard/          # Dashboard admin
│       ├── guru/               # Portal guru
│       ├── siswa/              # Portal siswa
│       ├── errors/             # Halaman error
│       ├── layouts/            # Layout utama & auth
│       └── <modul>/            # index.php + form.php per modul
├── database/
│   ├── schema.sql              # Skema database (hasil adaptasi migration)
│   ├── seed.sql                # Data awal + akun demo
│   └── install.php             # Installer database
├── docs/                       # Dokumentasi ERD & LRS
│   ├── ERD-LRS.md              # Penjelasan lengkap ERD + LRS
│   ├── erd.mmd / erd.png / erd.svg
│   └── lrs.dot / lrs.png / lrs.svg
├── resources/
│   └── css/
│       └── tailwind.css        # Sumber direktif Tailwind
├── public/                     # Satu-satunya folder yang diakses browser
│   ├── assets/
│   │   ├── css/tailwind.css    # Hasil build Tailwind (dipakai layout)
│   │   └── js/app.js           # Interaksi UI (sidebar, dropdown, alert)
│   ├── .htaccess               # Rewrite ke index.php
│   └── index.php               # Front controller
├── index.php                   # Redirect ke public/
├── package.json                # Script build CSS
├── tailwind.config.js          # Tema & pemindaian class
└── README.md
```

## Dokumentasi ERD & LRS

Dokumentasi struktur database tersedia di:

- [`docs/ERD-LRS.md`](docs/ERD-LRS.md) — penjelasan ERD, LRS, relasi, dan kamus data.
- [`docs/erd.png`](docs/erd.png) — gambar ERD.
- [`docs/lrs.png`](docs/lrs.png) — gambar LRS.

Sumber diagram juga disertakan (`docs/erd.mmd` untuk Mermaid dan `docs/lrs.dot` untuk Graphviz) agar mudah diedit dan dirender ulang.

## Alur MVC

1. Semua request masuk ke `public/index.php`.
2. `Router` mencocokkan URL dengan daftar route di `app/routes/web.php`.
3. Router memanggil method pada controller, contoh `SiswaController@index`.
4. Controller meminta data ke model, contoh `Siswa::search($keyword)`.
5. Controller merender view `app/views/siswa/index.php` di dalam layout.
6. Model berkomunikasi dengan MySQL melalui PDO (`app/core/Database.php`).

Contoh route:

```php
$router->get('/siswa', 'SiswaController@index');
$router->get('/siswa/create', 'SiswaController@create');
$router->post('/siswa', 'SiswaController@store');
$router->get('/siswa/{nis}/edit', 'SiswaController@edit');
$router->post('/siswa/{nis}', 'SiswaController@update');
$router->post('/siswa/{nis}/delete', 'SiswaController@destroy');
```

## Menambah Modul Baru

Misal ingin menambah modul **Pengumuman**:

1. Buat tabel di database.
2. Buat model `app/models/Pengumuman.php` yang extends `App\Core\Model` dan isi `$table` + `$fillable`.
3. Buat controller `app/controllers/PengumumanController.php` (bisa meniru `JurusanController`).
   Tambahkan `$this->requireRole(['admin']);` di constructor agar hanya admin yang bisa akses.
4. Tambahkan route di `app/routes/web.php`.
5. Buat view `app/views/pengumuman/index.php` dan `app/views/pengumuman/form.php`.
6. Tambahkan menu di `app/views/layouts/app.php` pada bagian role yang sesuai.

Untuk fitur khusus guru/siswa, buat controller terpisah (contoh
`GuruPortalController` / `SiswaPortalController`) dan gunakan
`$this->requireRole(['guru'])` atau `$this->requireRole(['siswa'])`.

## Catatan Skema Database

Skema di `database/schema.sql` mengikuti migration `siakad-kel3`, dengan penyesuaian berikut:

### Primary key memakai kode

| Tabel | Primary Key |
|---|---|
| `jurusan` | `kode_jurusan` |
| `guru` | `kode_guru` |
| `kelas` | `kode_kelas` |
| `siswa` | `nis` |
| `mata_pelajaran` | `kode_mapel` |
| `semester` | `kode_semester` |
| `tahun_ajaran` | `kode_tahun_ajaran` |
| `jadwal` | `id` (auto increment) |
| `nilai` | `id` (auto increment) |
| `tugas` | `id` (auto increment) |
| `absensi` | `id` (auto increment) |

Foreign key ikut memakai kode tersebut:

- `kelas.kode_jurusan` → `jurusan.kode_jurusan`
- `kelas.kode_guru` → `guru.kode_guru`
- `siswa.kode_kelas` → `kelas.kode_kelas`
- `jadwal.kode_mapel` → `mata_pelajaran.kode_mapel`
- `jadwal.kode_guru` → `guru.kode_guru`
- `jadwal.kode_kelas` → `kelas.kode_kelas`
- `jadwal.kode_semester` → `semester.kode_semester`
- `jadwal.kode_tahun_ajaran` → `tahun_ajaran.kode_tahun_ajaran`
- `nilai.nis` → `siswa.nis`
- `nilai.kode_mapel` → `mata_pelajaran.kode_mapel`
- `nilai.kode_semester` → `semester.kode_semester`
- `nilai.kode_tahun_ajaran` → `tahun_ajaran.kode_tahun_ajaran`
- `tugas.kode_mapel` → `mata_pelajaran.kode_mapel`
- `tugas.kode_kelas` → `kelas.kode_kelas`
- `tugas.kode_guru` → `guru.kode_guru`
- `absensi.jadwal_id` → `jadwal.id`
- `absensi.nis` → `siswa.nis`
- `users.kode_guru` → `guru.kode_guru`
- `users.nis` → `siswa.nis`

### Tabel tambahan untuk role

- `nilai` menyimpan nilai tugas, UTS, dan UAS per siswa + mapel + semester + tahun ajaran.
- `tugas` menyimpan tugas per kelas + mapel + guru.
- `absensi` menyimpan kehadiran siswa per jadwal + tanggal.
- `users` memiliki kolom `role`, `kode_guru`, dan `nis` untuk menghubungkan akun login dengan data guru/siswa.

### Penyesuaian lain

1. Tabel `users` diberi kolom `role` (`admin`, `guru`, `siswa`), `kode_guru`, dan `nis` untuk kebutuhan autentikasi multi-role.
2. Tabel bawaan Laravel (`password_resets`, `failed_jobs`, `personal_access_tokens`, `migrations`) tidak disertakan karena tidak dipakai.
3. Kode primary key dibuat `readonly` saat edit agar relasi tidak berubah. Jika perlu mengubah kode, lakukan langsung di database (foreign key memakai `ON UPDATE CASCADE`).
4. Relasi `ON DELETE CASCADE` dan `ON UPDATE CASCADE` tetap dipertahankan seperti migration asli.
