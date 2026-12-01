# Dokumentasi CI dan Integrasi Test (GitHub Actions)

**Proyek:** KampusLMS / EduSpace (Kelompok B4)

**Komponen:** Continuous Integration (CI) & Automated Testing

- **Verifikasi lokal:** 1 Desember 2026
- **Run GitHub Actions terakhir yang diperiksa:** [#185 — 1 Desember 2026 (`main`, `9b8c65f`)](https://github.com/Zweilior/kampuslms-kelompok-B4/actions/runs/46648346200)
- **Status run tersebut:** ![CI](https://github.com/Zweilior/kampuslms-kelompok-B4/actions/workflows/ci.yml/badge.svg) **SUCCESS**

---

## 1. Ringkasan & Konfigurasi Workflow CI

Pipeline CI dikonfigurasi melalui berkas `.github/workflows/ci.yml` dan berjalan otomatis di runner **Ubuntu Latest** setiap kali terjadi event **`push`** maupun **`pull_request`** ke branch `main`.

### Berkas Konfigurasi: `.github/workflows/ci.yml`

```yaml
name: CI

on:
  push:
    branches: [main]
  pull_request:
    branches: [main]

jobs:
  tests:
    runs-on: ubuntu-latest

    steps:
      - name: Checkout kode
        uses: actions/checkout@v4

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.4'
          extensions: mbstring, pdo_sqlite, sqlite3, fileinfo, intl
          coverage: none

      - name: Setup Node
        uses: actions/setup-node@v4
        with:
          node-version: '20'
          cache: npm

      - name: Install dependency PHP
        run: composer install --no-interaction --prefer-dist --no-progress

      - name: Siapkan environment & database
        run: |
          cp .env.example .env
          php artisan key:generate --force
          touch database/database.sqlite

      - name: Install dan build frontend (Vite)
        run: |
          npm ci
          npm run build

      - name: Jalankan migrasi database
        run: php artisan migrate --force
        env:
          DB_CONNECTION: sqlite
          DB_DATABASE: database/database.sqlite

      - name: Jalankan tes
        run: php artisan test
```

### Tahapan Kunci pada Pipeline:
1. **Setup Runtime:** Memasang PHP 8.4 dengan ekstensi wajib (`pdo_sqlite`, `sqlite3`, `mbstring`, `fileinfo`, `intl`) serta Node.js 20.
2. **Dependency Resolution:** Memasang pustaka backend via `composer install` dan frontend via `npm ci`.
3. **Environment Setup:** Menyiapkan file `.env` dari `.env.example`, menghasilkan `APP_KEY`, dan membuat database file SQLite fisik.
4. **Asset Compilation:** Menjalankan `npm run build` agar Vite manifest tersedia (mencegah error *Vite manifest not found* saat rendering view Blade).
5. **Migration Verification:** Memverifikasi integritas seluruh skema migrasi database menggunakan `php artisan migrate --force` pada koneksi SQLite.
6. **Test Suite Execution:** Menjalankan seluruh pengujian unit dan feature via `php artisan test`.

---

## 2. Otomatisasi Database Testing & Independensi Data

### A. Otomatisasi Database Testing
Pengujian otomatis tidak membutuhkan setup database MySQL server eksternal di runner CI. Hal ini dikonfigurasi langsung pada berkas `phpunit.xml`:

```xml
<php>
    <env name="APP_ENV" value="testing"/>
    <env name="DB_CONNECTION" value="sqlite"/>
    <env name="DB_DATABASE" value=":memory:"/>
    <env name="BCRYPT_ROUNDS" value="4"/>
    <env name="CACHE_STORE" value="array"/>
    <env name="MAIL_MAILER" value="array"/>
    <env name="QUEUE_CONNECTION" value="sync"/>
    <env name="SESSION_DRIVER" value="array"/>
</php>
```

Setiap test case menggunakan trait `Illuminate\Foundation\Testing\RefreshDatabase`. Saat pengujian dijalankan, Laravel secara otomatis:
- Membuat database SQLite sementara di dalam memori (`:memory:`).
- Menjalankan migrasi skema tabel secara otomatis dari awal.
- Mengisolasi transaksi data untuk setiap unit pengujian (reset otomatis setelah pengujian selesai).

### B. Independensi dari Seeder Lokal
Konfigurasi CI **sama sekali tidak bergantung pada data seeder lokal (`db:seed`)**:
- Seluruh kebutuhan data uji dibuat secara mandiri dan deterministik menggunakan **Model Factories** (`User::factory()`, `Course::factory()`, `Assignment::factory()`, `Submission::factory()`, dll).
- Tidak ada test yang mengasumsikan keberadaan data statis di database, sehingga pipeline CI bersifat *hermetic* (terisolasi dan reproducible di lingkungan mana pun).

---

## 3. Hasil Pengujian dan Cakupan

Run `main` terakhir yang diverifikasi adalah workflow `CI` run **[#185](https://github.com/Zweilior/kampuslms-kelompok-B4/actions/runs/46648346200)** pada 1 Desember 2026 (commit `9b8c65fe68746438f2356f583dd3320caf4380ce`, pasca-integrasi Minggu 15 dari seluruh anggota). Job `tests` dan seluruh tahapan pipeline berstatus **success**. Eksekusi `php artisan test` lokal pada revisi terkini juga lulus seluruhnya dengan **175 passed (978 assertions)** dan `0` kegagalan.

| Area Cakupan Test Suite (28 Berkas Test) | Berkas Test Utama | Contoh Skenario yang Diuji |
| :--- | :--- | :--- |
| Autentikasi, Akses Peran & Error UX | `LoginTest`, `PolicyAccessTest`, `DashboardRoutingTest`, `AuthorizationErrorPagesTest` | Login/logout, *rate limit* login, redirect dashboard per peran, Policy akses lintas peran, serta halaman error 403/404/419 kustom. |
| Mata Kuliah & Enrollment | `AdminCourseManagementTest`, `AdminCourseEnrollmentTest`, `DosenCourseEditTest`, `DosenCourseEnrollmentTest`, `MahasiswaAccessTest` | CRUD course admin, penolakan hapus course berelasi akademik, *bulk enrollment* (maks. 50), paginasi, proteksi hapus mahasiswa ber-riwayat, dan blokir akses non-peserta (`403`). |
| Materi, Tugas, Pengumpulan & Nilai | `DosenMaterialsTest`, `MaterialDownloadTest`, `MaterialFileCleanupTest`, `DosenAssignmentsTest`, `MahasiswaSubmissionRouteTest`, `SubmissionDownloadTest`, `MahasiswaGradesTest`, `DosenGradeComponentsTest` | Validasi tipe/ukuran berkas privat, penghapusan fisik berkas, aturan tenggat & status *draft*, transaksi pengumpulan & *resubmission*, komponen nilai berbobot, serta ekspor CSV. |
| REST API v1 & Pencegahan N+1 | `ApiSubmissionTest`, `ApiLazyLoadingTest` | Pengiriman & pengiriman ulang *submission* via API Sanctum, penolakan *resubmit* pasca-dinilai, penolakan payload update kosong (`422`), penolakan hapus tugas ber-submission (`409`), serta jaminan bebas *lazy loading*. |
| Notifikasi & Utilitas | `AssignmentPublishedTest`, `GradeNotificationFlowTest`, `NotificationWebTest`, `AboutPageTest`, `FileSizeTest` | Dispatch event notifikasi hanya saat transisi *published* / nilai keluar, kepemilikan & penandaan baca notifikasi bebas N+1, halaman Tentang, serta pemformatan ukuran berkas. |

Rincian kontribusi pengujian dan modul per anggota dijelaskan pada [Laporan Akhir Proyek](laporan-akhir.md).

---

### Hasil Eksekusi Lokal Terkini — 1 Desember 2026

Pengujian ulang dijalankan setelah penggabungan seluruh PR integrasi Minggu 15 dari anggota kelompok:

```text
Tests:    175 passed (978 assertions)
Duration: 9.58s
```

**Status:** Seluruh test suite lokal dan pipeline GitHub Actions `main` berhasil lulus tanpa kegagalan.

Perubahan integrasi Minggu 15 yang ikut terkunci oleh pengujian meliputi:
- Pembatasan laju permintaan (*rate limiting*) pada login web dan API (`throttle:5,1`).
- Penolakan payload pembaruan kosong (`HTTP 422`) pada endpoint tugas dan komponen nilai API.
- Pengamanan penghapusan mata kuliah dan tugas yang sudah memiliki relasi akademik/pengumpulan (`HTTP 409` / pesan validasi).
- Transaksi database atomik (`DB::transaction`) dan pengelolaan berkas privat pada pengiriman/pengiriman ulang *submission* API serta penolakan *resubmit* setelah dinilai.
- Perbaikan halaman error kustom (`403`, `404`, `419`, `500`) dan regresi pada pengujian *enrollment*, *submission*, serta notifikasi.

---

### Hasil Verifikasi Lokal Minggu 15 — 1 Desember 2026

Pengujian ulang dilakukan setelah perubahan integrasi backend Minggu 15.

```text
Tests: 173 passed (972 assertions)
Failures: 0
```

**Status:** Seluruh test suite lokal berhasil.

Perubahan yang ikut diverifikasi meliputi:
- Pengamanan penghapusan course dengan relasi akademik.
- Pengamanan penghapusan assignment yang memiliki submission melalui API.
- Alur pengiriman dan pengiriman ulang submission melalui API.
- Penolakan pengiriman ulang setelah submission dinilai.
- Regresi pada pengujian enrollment, submission, dan notifikasi.

**Batasan verifikasi:** Hasil di atas merupakan hasil pengujian lokal pada branch `feat/week15-integration-arif`, bukan hasil GitHub Actions terbaru. Status CI harus diperiksa kembali setelah branch didorong dan Pull Request dibuat atau diperbarui.

---

## 4. Penanganan Masalah Khusus CI (*Troubleshooting CI-Only Failures*)

Dalam lingkungan CI (Linux/Ubuntu Runner), terdapat beberapa perbedaan kritis dibandingkan lingkungan lokal (Windows/Laragon) yang telah diantisipasi:

1. **Sensitivitas Huruf Besar/Kecil (*Case Sensitivity*):**
   - *Masalah:* Windows bersifat *case-insensitive*, sedangkan Ubuntu *case-sensitive*. Nama file view atau class yang salah kapitalisasi dapat lulus di lokal namun gagal di CI (*Class Not Found* / *View Not Found*).
   - *Mitigasi:* Seluruh namespace PSR-4 dan penamaan file Blade telah diselaraskan dengan path direktori secara presisi.
2. **Ketiadaan Berkas Manifest Vite:**
   - *Masalah:* Pengujian halaman web yang merender layout induk Blade akan gagal dengan pesan `Vite manifest not found at ...` jika aset frontend belum di-build.
   - *Mitigasi:* Workflow CI menyertakan langkah `npm ci` dan `npm run build` sebelum langkah `php artisan test`.
3. **Migrasi Fisik vs In-Memory:**
   - *Masalah:* Perintah `php artisan migrate --force` di luar PHPUnit memerlukan file database nyata.
   - *Mitigasi:* Workflow CI menyertakan perintah `touch database/database.sqlite` sebelum migrasi dijalankan.

---

## 5. Panduan Cara Menjalankan Test

### A. Menjalankan di Komputer Lokal

```bash
# Menjalankan seluruh test suite (175 tests, 978 assertions)
php artisan test

# Menjalankan pengujian grup tertentu (Unit / Feature)
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# Menjalankan pengujian modul spesifik (contoh: Notifikasi atau Enrollment)
php artisan test --filter=NotificationWebTest
php artisan test --filter=DosenCourseEnrollmentTest

# Menjalankan pengujian dengan rincian waktu eksekusi
php artisan test --profile
```

### B. Menjalankan & Memeriksa di CI (GitHub Actions)

1. **Otomatis Melalui Pull Request:**
   - Setiap kali membuat Pull Request baru ke branch `main`, GitHub Actions akan otomatis memicu workflow `CI`.
   - Scroll ke bagian bawah halaman PR di GitHub pada kotak **Checks**:
     - Ikon **kuning berputar**: Pipeline CI sedang berjalan.
     - Ikon **centang hijau**: seluruh test pada revisi tersebut lulus (*All checks have passed*).
     - Ikon **silang merah**: Ada pengujian yang gagal (klik **Details** untuk melihat error log).
2. **Memeriksa Riwayat Pipeline di Tab Actions:**
   - Buka repositori di browser: `https://github.com/Zweilior/kampuslms-kelompok-B4/actions`
   - Klik workflow run terbaru untuk melihat durasi, log tiap tahapan, dan hasil akhir eksekusi test.
