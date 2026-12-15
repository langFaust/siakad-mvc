# ERD & LRS SIAKAD MVC

Dokumen ini berisi **Entity Relationship Diagram (ERD)** dan **Logical Record Structure (LRS)** dari skema database yang dipakai aplikasi SIAKAD MVC.

Sumber acuan: [`database/schema.sql`](../database/schema.sql).

| Dokumen | File gambar | Sumber diagram |
|---|---|---|
| ERD | [erd.png](erd.png) · [erd.svg](erd.svg) | [erd.mmd](erd.mmd) |
| LRS | [lrs.png](lrs.png) · [lrs.svg](lrs.svg) | [lrs.dot](lrs.dot) |
| DBML | — | [erd.dbml](erd.dbml) (buka di https://dbdiagram.io/d) |

> ERD menekankan **hubungan antar-entitas dan kardinalitas**, sedangkan LRS menekankan **struktur record/field setiap tabel** beserta primary key dan foreign key.

---

## 1. Entity Relationship Diagram (ERD)

![ERD SIAKAD MVC](erd.png)

### Keterangan notasi

| Notasi | Arti |
|---|---|
| `PK` | Primary Key |
| `FK` | Foreign Key |
| `UK` | Unique Key |
| `1 : N` | Satu baris induk berhubungan dengan banyak baris anak |
| `0..1 : 0..1` | Relasi opsional satu-ke-satu |

### Daftar relasi

| No | Entitas Induk | Entitas Anak | Kardinalitas | Foreign Key | Keterangan |
|---|---|---|---|---|---|
| 1 | `jurusan` | `kelas` | 1 : N | `kelas.kode_jurusan` | Satu jurusan memiliki banyak kelas. |
| 2 | `guru` | `kelas` | 1 : N | `kelas.kode_guru` | Guru menjadi wali kelas pada banyak kelas. |
| 3 | `guru` | `jadwal` | 1 : N | `jadwal.kode_guru` | Guru mengajar pada banyak jadwal. |
| 4 | `guru` | `tugas` | 1 : N | `tugas.kode_guru` | Guru memberi banyak tugas. |
| 5 | `mata_pelajaran` | `jadwal` | 1 : N | `jadwal.kode_mapel` | Satu mapel dapat dijadwalkan berkali-kali. |
| 6 | `mata_pelajaran` | `nilai` | 1 : N | `nilai.kode_mapel` | Satu mapel memiliki banyak nilai siswa. |
| 7 | `mata_pelajaran` | `tugas` | 1 : N | `tugas.kode_mapel` | Satu mapel memiliki banyak tugas. |
| 8 | `kelas` | `siswa` | 1 : N | `siswa.kode_kelas` | Satu kelas berisi banyak siswa. |
| 9 | `kelas` | `jadwal` | 1 : N | `jadwal.kode_kelas` | Satu kelas memiliki banyak jadwal. |
| 10 | `kelas` | `tugas` | 1 : N | `tugas.kode_kelas` | Satu kelas menerima banyak tugas. |
| 11 | `siswa` | `nilai` | 1 : N | `nilai.nis` | Satu siswa memiliki banyak nilai. |
| 12 | `siswa` | `absensi` | 1 : N | `absensi.nis` | Satu siswa memiliki banyak catatan absensi. |
| 13 | `semester` | `jadwal` | 0..1 : N | `jadwal.kode_semester` | Relasi legacy; jadwal operasional berlaku satu tahun ajaran dan tidak dibedakan berdasarkan semester. |
| 14 | `semester` | `nilai` | 1 : N | `nilai.kode_semester` | Satu semester memiliki banyak nilai. |
| 15 | `tahun_ajaran` | `jadwal` | 1 : N | `jadwal.kode_tahun_ajaran` | Satu tahun ajaran memiliki banyak jadwal. |
| 16 | `tahun_ajaran` | `nilai` | 1 : N | `nilai.kode_tahun_ajaran` | Satu tahun ajaran memiliki banyak nilai. |
| 17 | `jadwal` | `absensi` | 1 : N | `absensi.jadwal_id` | Satu jadwal memiliki banyak absensi. |
| 18 | `guru` | `users` | 0..1 : 0..1 | `users.kode_guru` | Akun guru opsional, satu akun untuk satu guru; email tidak wajib. |
| 19 | `siswa` | `users` | 0..1 : 0..1 | `users.nis` | Akun siswa opsional, satu akun untuk satu siswa; email tidak wajib. |

---

## 2. Logical Record Structure (LRS)

Versi LRS mandiri tersedia di [`LRS.md`](LRS.md).

![LRS SIAKAD MVC](lrs.png)

### Keterangan

- Field dengan garis bawah adalah **Primary Key**.
- Baris berlatar krem dengan kode `FK` adalah **Foreign Key**.
- Kode `UK` adalah **Unique Key**.
- Field waktu hanya tersedia pada tabel transaksi dan autentikasi sesuai kebutuhan aplikasi.

### 2.1 Master Data

#### Tabel `jurusan`

| No | Field | Tipe | Key | Keterangan |
|---|---|---|---|---|
| 1 | `kode_jurusan` | `VARCHAR(20)` | PK | Kode unik jurusan. |
| 2 | `nama_jurusan` | `VARCHAR(255)` | - | Nama jurusan. |

#### Tabel `guru`

| No | Field | Tipe | Key | Keterangan |
|---|---|---|---|---|
| 1 | `kode_guru` | `VARCHAR(20)` | PK | Kode unik guru. |
| 2 | `nama_guru` | `VARCHAR(255)` | - | Nama lengkap guru. |
| 3 | `nip` | `VARCHAR(255)` | UK | Nomor Induk Pegawai, harus unik. |
| 4 | `jenis_kelamin` | `ENUM('Laki-laki', 'Perempuan')` | - | Jenis kelamin guru. |
| 5 | `tanggal_lahir` | `DATE` | - | Tanggal lahir guru. |

#### Tabel `kelas`

| No | Field | Tipe | Key | Keterangan |
|---|---|---|---|---|
| 1 | `kode_kelas` | `VARCHAR(20)` | PK | Kode unik kelas. |
| 2 | `nama_kelas` | `VARCHAR(255)` | - | Nama kelas, contoh `XII RPL 1`. |
| 3 | `tingkat` | `VARCHAR(255)` | - | Tingkat kelas, contoh `XII`. |
| 4 | `kode_jurusan` | `VARCHAR(20)` | FK | Mengacu ke `jurusan.kode_jurusan`. |
| 5 | `kode_guru` | `VARCHAR(20)` | FK | Wali kelas, mengacu ke `guru.kode_guru`. |

#### Tabel `siswa`

| No | Field | Tipe | Key | Keterangan |
|---|---|---|---|---|
| 1 | `nis` | `VARCHAR(17)` | PK | Nomor Induk Siswa, unik. |
| 2 | `nama` | `VARCHAR(255)` | - | Nama lengkap siswa. |
| 3 | `nisn` | `VARCHAR(10)` | UK | NISN, harus unik. |
| 4 | `jenis_kelamin` | `ENUM('Laki-laki', 'Perempuan')` | - | Jenis kelamin siswa. |
| 5 | `tanggal_lahir` | `DATE` | - | Tanggal lahir siswa. |
| 6 | `alamat` | `TEXT` | - | Alamat siswa. |
| 7 | `kode_kelas` | `VARCHAR(20)` | FK | Mengacu ke `kelas.kode_kelas`. |

#### Tabel `mata_pelajaran`

| No | Field | Tipe | Key | Keterangan |
|---|---|---|---|---|
| 1 | `kode_mapel` | `VARCHAR(20)` | PK | Kode unik mata pelajaran. |
| 2 | `nama_mapel` | `VARCHAR(255)` | - | Nama mata pelajaran. |

#### Tabel `semester`

| No | Field | Tipe | Key | Keterangan |
|---|---|---|---|---|
| 1 | `kode_semester` | `VARCHAR(20)` | PK | Kode unik semester. |
| 2 | `nama_semester` | `VARCHAR(255)` | - | Nama semester, contoh `Ganjil`. |

#### Tabel `tahun_ajaran`

| No | Field | Tipe | Key | Keterangan |
|---|---|---|---|---|
| 1 | `kode_tahun_ajaran` | `VARCHAR(20)` | PK | Kode unik tahun ajaran. |
| 2 | `tahun_mulai` | `VARCHAR(255)` | - | Tahun mulai, contoh `2026`. |
| 3 | `tahun_selesai` | `VARCHAR(255)` | - | Tahun selesai, contoh `2027`. |

### 2.2 Transaksi Akademik

#### Tabel `jadwal`

| No | Field | Tipe | Key | Keterangan |
|---|---|---|---|---|
| 1 | `id` | `BIGINT UNSIGNED` | PK | Auto increment. |
| 2 | `kode_mapel` | `VARCHAR(20)` | FK | Mengacu ke `mata_pelajaran.kode_mapel`. |
| 3 | `kode_guru` | `VARCHAR(20)` | FK | Guru pengampu, mengacu ke `guru.kode_guru`. |
| 4 | `kode_kelas` | `VARCHAR(20)` | FK | Kelas yang dijadwalkan. |
| 5 | `kode_semester` | `VARCHAR(20)` | FK, NULL | Kolom legacy untuk kompatibilitas data lama; bukan pembeda jadwal operasional. |
| 6 | `kode_tahun_ajaran` | `VARCHAR(20)` | FK | Tahun ajaran jadwal. |
| 7 | `hari` | `ENUM('Senin','Selasa','Rabu','Kamis','Jumat')` | - | Hari pelaksanaan pelajaran. |
| 8 | `jam_masuk` | `TIME` | - | Jam mulai pelajaran. |
| 9 | `jam_keluar` | `TIME` | - | Jam selesai pelajaran. |

#### Tabel `nilai`

| No | Field | Tipe | Key | Keterangan |
|---|---|---|---|---|
| 1 | `id` | `BIGINT UNSIGNED` | PK | Auto increment. |
| 2 | `nis` | `VARCHAR(17)` | FK | Mengacu ke `siswa.nis`. |
| 3 | `kode_mapel` | `VARCHAR(20)` | FK | Mengacu ke `mata_pelajaran.kode_mapel`. |
| 4 | `kode_semester` | `VARCHAR(20)` | FK | Mengacu ke `semester.kode_semester`. |
| 5 | `kode_tahun_ajaran` | `VARCHAR(20)` | FK | Mengacu ke `tahun_ajaran.kode_tahun_ajaran`. |
| 6 | `nilai_tugas` | `DECIMAL(5,2)` | - | Nilai tugas, boleh kosong. |
| 7 | `nilai_uts` | `DECIMAL(5,2)` | - | Nilai UTS, boleh kosong. |
| 8 | `nilai_uas` | `DECIMAL(5,2)` | - | Nilai UAS, boleh kosong. |

**Unique key:** `(nis, kode_mapel, kode_semester, kode_tahun_ajaran)` — mencegah duplikasi nilai untuk siswa, mapel, semester, dan tahun ajaran yang sama.

**Nilai akhir** tidak disimpan di tabel. Aplikasi menghitungnya dengan rumus:

```text
nilai_akhir = (30% × nilai_tugas) + (30% × nilai_uts) + (40% × nilai_uas)
```

#### Tabel `tugas`

| No | Field | Tipe | Key | Keterangan |
|---|---|---|---|---|
| 1 | `id` | `BIGINT UNSIGNED` | PK | Auto increment. |
| 2 | `kode_mapel` | `VARCHAR(20)` | FK | Mengacu ke `mata_pelajaran.kode_mapel`. |
| 3 | `kode_kelas` | `VARCHAR(20)` | FK | Mengacu ke `kelas.kode_kelas`. |
| 4 | `kode_guru` | `VARCHAR(20)` | FK | Guru pembuat tugas. |
| 5 | `judul` | `VARCHAR(255)` | - | Judul tugas. |
| 6 | `deskripsi` | `TEXT` | - | Instruksi tugas, boleh kosong. |
| 7 | `tanggal_diberikan` | `DATE` | - | Tanggal tugas diberikan. |
| 8 | `tenggat` | `DATE` | - | Batas pengumpulan tugas. |

#### Tabel `absensi`

| No | Field | Tipe | Key | Keterangan |
|---|---|---|---|---|
| 1 | `id` | `BIGINT UNSIGNED` | PK | Auto increment. |
| 2 | `jadwal_id` | `BIGINT UNSIGNED` | FK | Mengacu ke `jadwal.id`. |
| 3 | `nis` | `VARCHAR(17)` | FK | Mengacu ke `siswa.nis`. |
| 4 | `tanggal` | `DATE` | - | Tanggal absensi. |
| 5 | `status` | `ENUM('Hadir', 'Izin', 'Sakit', 'Alpa')` | - | Status kehadiran. |
| 6 | `keterangan` | `VARCHAR(255)` | - | Keterangan tambahan, boleh kosong. |

**Unique key:** `(jadwal_id, nis, tanggal)` — satu siswa hanya punya satu absensi per jadwal dan tanggal.

### 2.3 Autentikasi

#### Tabel `users`

| No | Field | Tipe | Key | Keterangan |
|---|---|---|---|---|
| 1 | `id` | `BIGINT UNSIGNED` | PK | Auto increment. |
| 2 | `name` | `VARCHAR(255)` | - | Nama pengguna. |
| 3 | `email` | `VARCHAR(255)` | UK, NULL | Email login admin; harus unik jika diisi. |
| 4 | `email_verified_at` | `TIMESTAMP` | - | Waktu verifikasi email. |
| 5 | `password` | `VARCHAR(255)` | - | Hash password. |
| 6 | `role` | `ENUM('admin', 'guru', 'siswa')` | - | Role pengguna. |
| 7 | `kode_guru` | `VARCHAR(20)` | FK, UK | Relasi opsional ke `guru.kode_guru`; satu guru hanya boleh punya satu akun. |
| 8 | `nis` | `VARCHAR(17)` | FK, UK | Relasi opsional ke `siswa.nis`; satu siswa hanya boleh punya satu akun. |
| 9 | `remember_token` | `VARCHAR(100)` | - | Token remember me. |

**Aturan relasi akun:**

- Role `admin` tidak terhubung ke `guru` maupun `siswa`.
- Role `guru` wajib memiliki `kode_guru` yang valid.
- Role `siswa` wajib memiliki `nis` yang valid.
- Email wajib diisi untuk role `admin`, sedangkan role `guru` dan `siswa` boleh memiliki email `NULL`.
- Guru login menggunakan 8 angka pertama NIP, sedangkan siswa login menggunakan NIS.
- `kode_guru` dan `nis` boleh `NULL` karena akun admin tidak memerlukannya.
- `kode_guru` dan `nis` bersifat **UNIQUE**: satu guru/siswa hanya boleh memiliki satu akun. Beberapa nilai `NULL` tetap diperbolehkan, sehingga banyak akun admin tidak saling bentrok.

---

## 3. Catatan Implementasi

1. **Primary key bisnis** dipakai pada tabel master (`kode_*`, `nis`), sedangkan tabel transaksi (`jadwal`, `nilai`, `tugas`, `absensi`, `users`) memakai `id` auto increment.
2. Semua foreign key memakai `ON DELETE CASCADE` dan `ON UPDATE CASCADE`, sehingga perubahan atau penghapusan data induk ikut memperbarui/menghapus data anak.
3. `kelas` menyimpan `kode_guru` sebagai wali kelas; guru pengampu mata pelajaran disimpan di `jadwal.kode_guru`.
4. `nilai` tidak menyimpan `kode_kelas` karena kelas siswa sudah dapat ditelusuri melalui `nilai.nis → siswa.kode_kelas`.
5. `absensi` terhubung ke `jadwal`, sehingga status kehadiran selalu terikat pada mata pelajaran, guru, kelas, semester, dan tahun ajaran yang sesuai.
6. Tabel `users` tidak memakai foreign key gabungan; validasi role dan relasi `kode_guru`/`nis` dilakukan di aplikasi (`AkunController`), sedangkan keunikan relasi ditegakkan oleh `UNIQUE KEY` pada kedua kolom.
7. Tabel `jadwal` memiliki kolom `hari` (Senin–Jumat) beserta `jam_masuk` dan `jam_keluar` untuk menentukan slot waktu pelajaran.

---

## 4. Cara Regenerasi Gambar

Gambar dibuat dari sumber diagram menggunakan [Kroki](https://kroki.io).

```bash
# ERD (Mermaid)
curl -X POST -H "Content-Type: text/plain" \
  --data-binary @docs/erd.mmd \
  https://kroki.io/mermaid/svg -o docs/erd.svg

# LRS (Graphviz)
curl -X POST -H "Content-Type: text/plain" \
  --data-binary @docs/lrs.dot \
  https://kroki.io/graphviz/svg -o docs/lrs.svg
```

Untuk mengubah diagram, edit `docs/erd.mmd` atau `docs/lrs.dot`, lalu jalankan perintah di atas. Versi PNG dapat dibuat dengan mengganti `/svg` menjadi `/png`.

Diagram DBML juga dapat dibuka langsung di [dbdiagram.io](https://dbdiagram.io/d) dengan menyalin isi `docs/erd.dbml`.
