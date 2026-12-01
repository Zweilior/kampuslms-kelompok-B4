# EduSpace — KampusLMS Kelompok B4

[![CI](https://github.com/Zweilior/kampuslms-kelompok-B4/actions/workflows/ci.yml/badge.svg)](https://github.com/Zweilior/kampuslms-kelompok-B4/actions/workflows/ci.yml)

**Aplikasi Live (Production):** [https://kampuslms-kelompok-b4-production-1947.up.railway.app](https://kampuslms-kelompok-b4-production-1947.up.railway.app)

EduSpace adalah aplikasi *Learning Management System* (KampusLMS) berbasis web untuk mengelola perkuliahan, materi, penugasan, pengumpulan berkas, penilaian berbobot, serta notifikasi akademik dengan pemisahan hak akses terstruktur bagi **Administrator**, **Dosen**, dan **Mahasiswa**.

## Daftar Isi

- [Anggota dan Kontribusi](#anggota-dan-kontribusi)
- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Instalasi Lokal](#instalasi-lokal)
- [Akun Demo](#akun-demo)
- [Menjalankan Test dan Status CI](#menjalankan-test-dan-status-ci)
- [Deployment](#deployment)
- [Struktur Dokumentasi](#struktur-dokumentasi)
- [Alur Kontribusi](#alur-kontribusi)

---

## Anggota dan Kontribusi

Tabel berikut merangkum area kontribusi berdasarkan perubahan kode, pengujian, dokumentasi, dan pesan commit pada `origin/main`. Jumlah dihitung dari `git shortlog -sn --no-merges origin/main` (snapshot 1 Desember 2026); commit merge tidak dihitung dan dua identitas Git milik Moh. Irsyad dengan email sama digabungkan.

| Nama Anggota | NIM | Bagian yang Dikerjakan (Kontribusi Nyata) | Commit Non-Merge |
| :--- | :---: | :--- | :---: |
| **Muhammad Arif Saputra** | 10241044 | Integrasi fitur Admin dan Dosen (enrollment, pengumpulan, penilaian, serta API terkait), skema & migrasi awal, pengukuran performa (`perf:measure`), konfigurasi Docker/Supervisor, dan deployment Railway. | 93 |
| **Marchelino Senduk Kaunang** | 10241040 | Backend alur Admin dan Dosen (mata kuliah, rekap nilai, dan pengumpulan), API, Policy/rate limit, transaksi dan penyimpanan berkas privat, event/queue notifikasi, optimasi query/index, serta seeder akun demo. | 56 |
| **Laudya Aprilia Khoirum** | 10241038 | Antarmuka Admin (pengguna, mata kuliah, dashboard) dan Dosen (mata kuliah, enrollment, materi, tugas, nilai), *bulk enrollment*, proteksi penghapusan mahasiswa, feature test, serta dokumentasi verifikasi/performa. | 42 |
| **Moh. Irsyad Fiqi Ferdiansyah Difa Nanda** | 10241042 | Antarmuka Admin (pengguna, mata kuliah, materi, tugas, nilai) dan Dosen (dashboard, mata kuliah, materi, tugas, nilai), migrasi Tailwind CSS, optimasi notifikasi, GitHub Actions CI, template PR, dan dokumentasi pengujian. | 41 |

---

## Fitur

### Fitur Wajib (F1–F10)

Seluruh fitur inti spesifikasi KampusLMS telah diimplementasikan pada antarmuka web dan kontrak REST API `/api/v1`:

- **F1 — Autentikasi & Role:** Login/logout sesi web dan token Laravel Sanctum dengan pembatasan laju (*rate limiting* `5 req/menit`) serta pemisahan 3 peran (`admin`, `dosen`, `mahasiswa`) melalui middleware `role` dan *Policy*.
- **F2 — Manajemen Pengguna:** Admin dapat melakukan CRUD pengguna, pencarian/filter, serta penetapan peran secara aman (proteksi *mass assignment* pada atribut `role`).
- **F3 — Mata Kuliah:** Admin mengelola CRUD mata kuliah, menugaskan dosen pengampu, mengatur status (`draft`, `active`, `archived`), dengan proteksi penghapusan jika mata kuliah sudah memiliki relasi akademik.
- **F4 — Enrollment:** Admin dan dosen pengampu mendaftarkan mahasiswa (mendukung pemilihan massal maks. 50 mahasiswa sekaligus, terpaginasi) serta proteksi larangan mengeluarkan mahasiswa yang telah memiliki riwayat tugas/nilai. Mahasiswa hanya melihat mata kuliah yang diikutinya.
- **F5 — Materi Perkuliahan:** Dosen/admin mengunggah materi berkas (`PDF`, `DOCX`, `PPTX` hingga 20 MB pada penyimpanan privat) atau tautan eksternal; mahasiswa terdaftar mengunduh berkas melalui endpoint terotorisasi.
- **F6 — Tugas & Pengumpulan:** Dosen membuat tugas (`draft`/`published`) dengan tenggat waktu (`due_at`) dan kebijakan keterlambatan (`allow_late`). Mahasiswa mengumpulkan/mengirim ulang berkas sebelum dinilai dalam transaksi database atomik dengan penandaan otomatis status tepat waktu/terlambat.
- **F7 — Penilaian:** Dosen pengampu memberikan nilai (`score`) dan umpan balik (`feedback`) pada pengumpulan mahasiswa beserta pencatatan waktu penilaian. Mahasiswa hanya dapat melihat nilai dan umpan balik miliknya sendiri.
- **F8 — Rekap Nilai & Ekspor:** Rekap nilai per mata kuliah untuk dosen dan admin, halaman monitoring nilai untuk mahasiswa, serta fitur ekspor rekap nilai dan daftar pengumpulan ke CSV (`lazy chunking`).
- **F9 — Notifikasi Asinkron:** Notifikasi *in-app* saat tugas baru dipublikasikan, pengumpulan masuk, dan nilai keluar/diperbarui, diproses secara asinkron melalui *database queue* dengan penghitung *unread* di navbar.
- **F10 — Dashboard Per Peran:** Ringkasan statistik sistem ter-cache untuk Admin, ringkasan kelas & pengumpulan belum dinilai untuk Dosen, serta daftar mata kuliah aktif & tenggat tugas terdekat untuk Mahasiswa.

### Fitur Diferensiasi: Komponen Penilaian Berbobot & Kalkulasi Nilai Akhir Otomatis

Kelompok B4 mengimplementasikan fitur diferensiasi **Komponen/Rubrik Penilaian Berbobot & Rekap Nilai Akhir Otomatis** (adaptasi butir diferensiasi *Rubrik/Kriteria Penilaian Berbobot*):

- Menambahkan dua tabel khusus di luar skema inti tanpa merusak struktur tabel wajib: `grade_components` (komponen penilaian berbobot per mata kuliah, mis. Tugas, Kuis, UTS, UAS, Proyek) dan `final_grades` (penyimpanan skor akhir tertimbang `total_score` dan nilai huruf `letter_grade` unik per pasangan `course_id` + `user_id`).
- Dosen pengampu menyusun komponen dan bobot persentase per mata kuliah (melalui Web maupun endpoint `/api/v1/grade-components`), lalu mengaitkan setiap tugas ke komponen penilaian terkait.
- Layanan `CourseGradeCalculator` dan `GradeScale` menghitung rata-rata tertimbang secara otomatis berdasarkan bobot komponen yang sudah dinilai dan memperbarui rekap nilai akhir mahasiswa secara *real-time* saat penilaian disimpan.

---

## Teknologi

- **Backend:** PHP 8.2+ (CI & Docker menggunakan PHP 8.4), Laravel 12, Laravel Sanctum
- **Frontend:** Blade, Tailwind CSS, Alpine.js, Vite, Node.js 20+
- **Database:** MySQL 8 / MariaDB 11 (Production & Laragon) atau SQLite (Pengembangan lokal cepat & PHPUnit in-memory)
- **Queue & Cache:** Laravel Database Queue (`jobs`), Database Cache (`cache`)
- **Deployment:** Docker (*multi-stage build*), Supervisor (`php artisan serve` + `queue:work`), Railway

---

## Instalasi Lokal

### Prasyarat

- PHP 8.2+ (disarankan PHP 8.3/8.4) dengan ekstensi `mbstring`, `pdo_mysql`, `pdo_sqlite`, `sqlite3`, `fileinfo`, `openssl`, `intl`, `bcmath`, dan `zip`
- Composer 2
- Node.js 20+ dan npm
- SQLite atau MySQL 8 / MariaDB 11 (misalnya melalui Laragon)

### Langkah Instalasi (PowerShell / Windows Laragon)

1. **Clone repositori dan pasang dependensi:**

   ```powershell
   git clone https://github.com/Zweilior/kampuslms-kelompok-B4.git
   Set-Location kampuslms-kelompok-B4
   composer install
   npm ci
   Copy-Item .env.example .env
   php artisan key:generate
   ```

2. **Sesuaikan konfigurasi `.env` untuk pengembangan lokal:**

   Karena `.env.example` dikonfigurasi dengan standar keamanan *production* (`APP_ENV=production`, `DB_CONNECTION=mysql`, serta `DB_DATABASE=` dan `DEMO_PASSWORD=` kosong), **wajib sesuaikan nilai berikut di `.env` lokal Anda**:

   **Opsi A — Menggunakan SQLite (paling praktis):**
   ```env
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000
   APP_TIMEZONE=Asia/Jakarta

   DB_CONNECTION=sqlite
   DB_DATABASE=database/database.sqlite

   DEMO_PASSWORD=password
   FILESYSTEM_DISK=local
   QUEUE_CONNECTION=database
   SESSION_SECURE_COOKIE=false
   ```

   Buat berkas fisik SQLite terlebih dahulu:
   ```powershell
   if (-not (Test-Path 'database\database.sqlite')) {
       New-Item 'database\database.sqlite' -ItemType File | Out-Null
   }
   ```

   **Opsi B — Menggunakan MySQL / MariaDB (Laragon):**
   ```env
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000
   APP_TIMEZONE=Asia/Jakarta

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kampus_db
   DB_USERNAME=root
   DB_PASSWORD=

   DEMO_PASSWORD=password
   FILESYSTEM_DISK=local
   QUEUE_CONNECTION=database
   SESSION_SECURE_COOKIE=false
   ```

   > **Penting:** Pastikan baris `DEMO_PASSWORD=password` diisi (atau hapus baris `DEMO_PASSWORD=` kosong agar fallback lokal aktif), dan pastikan `DB_DATABASE` tidak dibiarkan kosong.

3. **Jalankan migrasi skema dan *seeder* data demo:**

   ```powershell
   php artisan migrate --seed
   ```

   > Gunakan `php artisan migrate:fresh --seed` hanya jika ingin mengosongkan dan membangun ulang seluruh isi database lokal dari awal.

4. **Jalankan server aplikasi, *queue worker*, log, dan Vite secara bersamaan:**

   ```powershell
   composer run dev
   ```

   Atau jika dijalankan terpisah pada terminal berbeda:
   ```powershell
   npm run build
   php artisan serve
   php artisan queue:work --tries=3
   ```

   Buka `http://127.0.0.1:8000` di peramban.

### Konfigurasi Unggah Berkas & Queue Lokal

- Seluruh berkas materi dan *submission* disimpan di disk privat (`storage/app/private`) dan disajikan melalui *controller* terotorisasi (`Storage::download`), sehingga `php artisan storage:link` **tidak diperlukan** untuk berkas akademik.
- Untuk mengunggah berkas berukuran besar di lingkungan lokal, pastikan `php.ini` memiliki `upload_max_filesize >= 20M` dan `post_max_size >= 25M`.
- Jika job notifikasi gagal diproses saat pengembangan, jalankan `php artisan queue:retry all` untuk mengulang antrean.

---

## Akun Demo

Perintah `php artisan migrate --seed` membuat tiga akun demo utama beserta data perkuliahan, materi, tugas, komponen nilai, dan pengumpulan contoh:

| Peran | Nama | Email | Kata Sandi Lokal (`DEMO_PASSWORD=password`) |
| :--- | :--- | :--- | :--- |
| **Admin** | Administrator | `admin@kampuslms.test` | `password` |
| **Dosen** | Budi Santoso | `dosen@kampuslms.test` | `password` |
| **Mahasiswa** | Andi Pratama | `mahasiswa@kampuslms.test` | `password` |

- Pada `APP_ENV=local` atau `testing`, `config/auth.php` menyediakan *fallback* `'password'` hanya apabila variabel `DEMO_PASSWORD` tidak didefinisikan di `.env`. Jika key `DEMO_PASSWORD=` tertulis di `.env`, isi nilainya secara eksplisit (misalnya `DEMO_PASSWORD=password`).
- Pada `APP_ENV=production`, *fallback* dinonaktifkan (`null`). `DatabaseSeeder` akan menolak berjalan apabila `DEMO_PASSWORD` kosong, sehingga kata sandi produksi wajib disetel melalui *Environment Variables* server dan tidak pernah di-*commit* ke repositori.

---

## Menjalankan Test dan Status CI

Jalankan seluruh *automated test suite* (Unit & Feature) secara lokal dengan SQLite *in-memory*:

```powershell
php artisan test
npm run build
```

Untuk pengujian terfokus atau pengukuran performa:

```powershell
php artisan test --testsuite=Feature
php artisan perf:measure --md
```

Untuk pengujian API dan otorisasi *end-to-end* terhadap server menggunakan `curl`, tersedia skrip [`scripts/test-api.sh`](scripts/test-api.sh) dan [`scripts/test-authz.sh`](scripts/test-authz.sh) (memerlukan variabel environment `BASE_URL` dan token uji).

### Status GitHub Actions CI

Workflow [`.github/workflows/ci.yml`](.github/workflows/ci.yml) berjalan otomatis pada setiap `push` dan `pull_request` ke branch `main` di Ubuntu Latest (PHP 8.4 + Node.js 20, `composer install`, `npm ci && npm run build`, `php artisan migrate --force` pada SQLite, dan `php artisan test`).

- **Status CI `main` terakhir yang diverifikasi:** [Workflow Run #185](https://github.com/Zweilior/kampuslms-kelompok-B4/actions/runs/46648346200) pada 1 Desember 2026 (`9b8c65f`) berstatus **SUCCESS**.
- **Hasil pengujian lokal terkini (1 Desember 2026):** **175 passed (978 assertions)** tanpa kegagalan.

---

## Deployment

Aplikasi dideploy ke **Railway** menggunakan **Docker multi-stage build** ([`Dockerfile`](Dockerfile)) dan layanan **MySQL Railway**:

- **URL Produksi:** [https://kampuslms-kelompok-b4-production-1947.up.railway.app](https://kampuslms-kelompok-b4-production-1947.up.railway.app)
- **Tahap 1 (`node:22-slim`):** Mengompilasi aset Tailwind CSS & Vite menjadi `public/build`.
- **Tahap 2 (`php:8.4-cli` + Supervisor):** Memasang dependensi Composer produksi (`--no-dev`), menjalankan `php artisan migrate --force`, `config:cache`, `route:cache`, dan `view:cache` saat *startup*, lalu menyalakan proses web server dan `php artisan queue:work` secara paralel melalui [`docker/supervisord.conf`](docker/supervisord.conf).
- **Zona Waktu & Keamanan:** Menggunakan `APP_TIMEZONE=Asia/Jakarta`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, serta kredensial yang dikelola sepenuhnya di *Railway Variables*. Rincian arsitektur, kendala deployment, dan hasil uji otorisasi produksi terdokumentasi di [`docs/deployment.md`](docs/deployment.md).

---

## Struktur Dokumentasi

Seluruh dokumentasi teknis, laporan proyek akhir, dan catatan pembelajaran mingguan tersimpan di folder [`docs/`](docs/):

- [`docs/README.md`](docs/README.md) — Indeks lengkap seluruh dokumentasi proyek dan arsip mingguan.
- [`docs/laporan-akhir.md`](docs/laporan-akhir.md) — **Laporan Akhir Proyek Kelompok B4** (gabungan 10 bab: pendahuluan, analisis kebutuhan, perancangan, implementasi, pengujian, keamanan, deployment, refleksi kelompok, pembagian kerja, dan lampiran).
- [`docs/api.md`](docs/api.md) — Kontrak lengkap REST API v1, autentikasi Sanctum, format respons, dan matriks hak akses.
- [`docs/keamanan.md`](docs/keamanan.md) — Pemetaan 55 titik rawan IDOR, lapisan pertahanan Policy/Middleware/Scoped Binding, dan cakupan test keamanan.
- [`docs/performa.md`](docs/performa.md) — Pengukuran performa sebelum & sesudah optimisasi (`perf:measure` & Debugbar), analisis `EXPLAIN`, *caching*, dan paginasi.
- [`docs/deployment.md`](docs/deployment.md) — Arsitektur Docker & Supervisor, konfigurasi Railway, penanganan kendala deployment, dan hasil verifikasi API produksi.
- [`docs/debugging.md`](docs/debugging.md) — Dokumentasi temuan *bug*/regresi Minggu 14–15, analisis akar masalah, perbaikan transaksi/validasi, dan bukti pengujian regresi.
- [`docs/ci-testing.md`](docs/ci-testing.md) — Konfigurasi pipeline GitHub Actions CI, isolasi database testing, dan ringkasan cakupan pengujian.
- [`docs/hasil-verifikasi-pra-review.md`](docs/hasil-verifikasi-pra-review.md) — Catatan verifikasi pengujian lokal dan batasan pengujian skrip pra-review.
- [`docs/minggu-01/`](docs/minggu-01/) s.d. [`docs/minggu-05/`](docs/minggu-05/) & `docs/minggu-13-*.md` — Arsip laporan READ/BREAK/FIX/BUILD dan analisis riwayat Git masing-masing anggota.

---

## Alur Kontribusi

Panduan percabangan Git, standar *Conventional Commits*, pemeriksaan lokal sebelum PR, dan kriteria review dijelaskan di [`CONTRIBUTING.md`](CONTRIBUTING.md). Setiap Pull Request wajib mengisi daftar periksa pada template [`.github/pull_request_template.md`](.github/pull_request_template.md) dan lulus pemeriksaan otomatis GitHub Actions CI sebelum digabungkan ke `main`.
