# Laporan Akhir Proyek Pemrograman Web: EduSpace (KampusLMS — Kelompok B4)

**Mata Kuliah:** Pemrograman Web (Semester Ganjil 2026/2027)  
**Program Studi:** Sistem Informasi — Institut Teknologi Kalimantan  
**Kelompok:** B4  
**Tanggal Finalisasi:** 1 Desember 2026  
**Repositori GitHub:** [https://github.com/Zweilior/kampuslms-kelompok-B4](https://github.com/Zweilior/kampuslms-kelompok-B4)  
**URL Aplikasi Produksi:** [https://kampuslms-kelompok-b4-production-1947.up.railway.app](https://kampuslms-kelompok-b4-production-1947.up.railway.app)

**Anggota Kelompok B4:**
1. **Laudya Aprilia Khoirum** — NIM 10241038
2. **Marchelino Senduk Kaunang** — NIM 10241040
3. **Moh. Irsyad Fiqi Ferdiansyah Difa Nanda** — NIM 10241042
4. **Muhammad Arif Saputra** — NIM 10241044

---

## Daftar Isi

- [Bab 1. Pendahuluan](#bab-1-pendahuluan)
  - [1.1 Latar Belakang](#11-latar-belakang)
  - [1.2 Tujuan Pengembangan](#12-tujuan-pengembangan)
  - [1.3 Ruang Lingkup Sistem](#13-ruang-lingkup-sistem)
- [Bab 2. Analisis Kebutuhan](#bab-2-analisis-kebutuhan)
  - [2.1 Peran Pengguna dan Hak Akses](#21-peran-pengguna-dan-hak-akses)
  - [2.2 Fitur Wajib (F1–F10)](#22-fitur-wajib-f1f10)
  - [2.3 Fitur Diferensiasi Kelompok](#23-fitur-diferensiasi-kelompok)
  - [2.4 Batasan Sistem](#24-batasan-sistem)
- [Bab 3. Perancangan Sistem](#bab-3-perancangan-sistem)
  - [3.1 Arsitektur Aplikasi](#31-arsitektur-aplikasi)
  - [3.2 Perancangan Basis Data (ERD & Integritas Relasi)](#32-perancangan-basis-data-erd--integritas-relasi)
  - [3.3 Struktur Route Web](#33-struktur-route-web)
  - [3.4 Kontrak REST API v1](#34-kontrak-rest-api-v1)
- [Bab 4. Implementasi dan Keputusan Teknis](#bab-4-implementasi-dan-keputusan-teknis)
  - [4.1 Tumpukan Teknologi](#41-tumpukan-teknologi)
  - [4.2 Keputusan Arsitektur Penting Beserta Alasannya](#42-keputusan-arsitektur-penting-beserta-alasannya)
  - [4.3 Optimasi Performa Query, Caching, dan Indexing](#43-optimasi-performa-query-caching-dan-indexing)
- [Bab 5. Pengujian dan Integrasi Berkelanjutan (CI)](#bab-5-pengujian-dan-integrasi-berkelanjutan-ci)
  - [5.1 Strategi dan Cakupan Automated Testing](#51-strategi-dan-cakupan-automated-testing)
  - [5.2 Temuan Debugging dan Pengujian Regresi](#52-temuan-debugging-dan-pengujian-regresi)
  - [5.3 Pipeline GitHub Actions CI](#53-pipeline-github-actions-ci)
- [Bab 6. Keamanan Aplikasi](#bab-6-keamanan-aplikasi)
  - [6.1 Lapisan Pertahanan Akses & Pencegahan IDOR](#61-lapisan-pertahanan-akses--pencegahan-idor)
  - [6.2 Keamanan Input, Autentikasi, dan Penyimpanan Berkas](#62-keamanan-input-autentikasi-dan-penyimpanan-berkas)
- [Bab 7. Deployment Produksi](#bab-7-deployment-produksi)
  - [7.1 Arsitektur Container Docker & Supervisor di Railway](#71-arsitektur-container-docker--supervisor-di-railway)
  - [7.2 Kendala Deployment Nyata dan Solusinya](#72-kendala-deployment-nyata-dan-solusinya)
- [Bab 8. Refleksi Kelompok](#bab-8-refleksi-kelompok)
  - [8.1 Hal yang Berjalan Baik](#81-hal-yang-berjalan-baik)
  - [8.2 Kegagalan, Kendala, dan Evaluasi Jujur](#82-kegagalan-kendala-dan-evaluasi-jujur)
  - [8.3 Apa yang Akan Dilakukan Berbeda](#83-apa-yang-akan-dilakukan-berbeda)
- [Bab 9. Pembagian Kerja Anggota](#bab-9-pembagian-kerja-anggota)
  - [9.1 Matriks Kontribusi Nyata & Statistik Riwayat Git](#91-matriks-kontribusi-nyata--statistik-riwayat-git)
  - [9.2 Rincian Peran dan Artefak per Anggota](#92-rincian-peran-dan-artefak-per-anggota)
- [Bab 10. Lampiran](#bab-10-lampiran)
  - [Lampiran A. Bukti Tangkapan Layar & Visualisasi Arsitektur](#lampiran-a-bukti-tangkapan-layar--visualisasi-arsitektur)
  - [Lampiran B. Keluaran Pengujian Otomatis & Verifikasi Produksi](#lampiran-b-keluaran-pengujian-otomatis--verifikasi-produksi)
  - [Lampiran C. Daftar Dokumen Teknis & Arsip Anggota](#lampiran-c-daftar-dokumen-teknis--arsip-anggota)

---

## Bab 1. Pendahuluan

### 1.1 Latar Belakang

Penyelenggaraan perkuliahan di perguruan tinggi menuntut pengelolaan alur akademik yang terpusat dan tertelusur: distribusi bahan ajar, pemberian tugas bertenggat waktu, pengumpulan berkas mahasiswa, pemberian umpan balik serta nilai oleh dosen, hingga rekapitulasi nilai akhir semester. Apabila proses tersebut tersebar di berbagai kanal terpisah (pesan instan, surel, dan lembar sebar manual), risiko keterlambatan informasi, kebocoran berkas antar-mahasiswa, serta ketidakkonsistenan perhitungan bobot nilai menjadi sangat tinggi.

**EduSpace** dikembangkan oleh Kelompok B4 sebagai implementasi **KampusLMS** berbasis Laravel 12 untuk menjawab kebutuhan tersebut. Sistem dirancang sejak fondasi skema basis data hingga deployment produksi agar tiga aktor utama akademik—Administrator, Dosen, dan Mahasiswa—dapat berinteraksi pada satu platform yang aman, teruji secara otomatis, dan konsisten baik melalui antarmuka web maupun REST API.

### 1.2 Tujuan Pengembangan

1. Membangun aplikasi *Learning Management System* utuh yang memenuhi kesepuluh modul wajib spesifikasi KampusLMS beserta satu fitur diferensiasi kelompok berupa **Komponen Penilaian Berbobot & Kalkulasi Nilai Akhir Otomatis**.
2. Menerapkan kontrol akses berlapis (*Role Middleware*, *Route Model Scoped Binding*, dan *Authorization Policy*) serta penyimpanan berkas privat guna mencegah celah *Insecure Direct Object Reference* (IDOR).
3. Menyediakan layanan REST API `/api/v1` berautentikasi token Laravel Sanctum yang selaras dengan aturan bisnis aplikasi web.
4. Menjaga reliabilitas dan efisiensi aplikasi melalui optimasi query Eloquent, pemrosesan antrean notifikasi asinkron (*database queue*), *automated test suite* PHPUnit, pipeline GitHub Actions CI, dan deployment terkontainerisasi di Railway.

### 1.3 Ruang Lingkup Sistem

Ruang lingkup EduSpace mencakup autentikasi sesi dan token API, manajemen pengguna dan mata kuliah, pendaftaran peserta kelas (*enrollment*), pengelolaan materi perkuliahan (berkas privat maupun tautan eksternal), pembuatan tugas dan pengumpulan berkas beserta pelacakan keterlambatan, penilaian dan umpan balik, konfigurasi komponen/bobot nilai serta perhitungan nilai akhir otomatis, ekspor CSV nilai/pengumpulan, notifikasi *in-app* berbasis antrean, serta dashboard per peran. Sesuai batasan spesifikasi mata kuliah, fitur di luar lingkup seperti konferensi video, pembayaran, percakapan waktu nyata (*realtime chat*), dan aplikasi *mobile native* sengaja tidak disertakan agar fokus kualitas tetap terjaga pada alur akademik inti.

---

## Bab 2. Analisis Kebutuhan

### 2.1 Peran Pengguna dan Hak Akses

Aplikasi membagi pengguna ke dalam tiga peran (`admin`, `dosen`, dan `mahasiswa`) dengan pemisahan wewenang yang tegas pada level route, controller, dan policy.

**Tabel 2.1 Matriks Peran dan Wewenang Pengguna**

| Aktivitas / Modul | Admin | Dosen | Mahasiswa |
| :--- | :---: | :---: | :---: |
| Mengelola CRUD akun pengguna & menetapkan role | Ya | Tidak | Tidak |
| Membuat dan menghapus mata kuliah | Ya | Tidak | Tidak |
| Mengelola detail mata kuliah, materi, & tugas | Semua MK | Hanya MK yang diampu | Baca saja (MK diikuti, tugas *published*) |
| Mengelola pendaftaran (*enrollment*) mahasiswa | Semua MK | Hanya MK yang diampu | Tidak |
| Mengunggah berkas pengumpulan tugas (*submission*) | Tidak | Tidak | Hanya MK diikuti & tugas *published* |
| Memberi nilai (`score`), umpan balik, & bobot komponen | Lihat semua nilai | Hanya MK yang diampu | Lihat nilai & rincian miliknya sendiri |
| Mengunduh berkas privat materi & *submission* | Semua berkas | Berkas pada MK yang diampu | Materi MK diikuti & *submission* miliknya |

### 2.2 Fitur Wajib (F1–F10)

**Tabel 2.2 Pemenuhan Fitur Wajib Spesifikasi KampusLMS**

| Kode | Modul Wajib | Implementasi pada EduSpace | Status |
| :---: | :--- | :--- | :---: |
| **F1** | Autentikasi & Role | Login/logout web + API Sanctum, `throttle:5,1` pada kedua titik login, middleware `role:admin/dosen/mahasiswa`, dan 6 kelas *Policy*. | Selesai |
| **F2** | Manajemen Pengguna | CRUD pengguna oleh Admin (`/admin/users`), filter pencarian/role, kolom `role` dikecualikan dari `$fillable` untuk mencegah eskalasi hak akses. | Selesai |
| **F3** | Mata Kuliah | CRUD mata kuliah oleh Admin (`/admin/courses`), penugasan dosen, status `draft`/`active`/`archived`, dan proteksi penghapusan bila sudah berelasi akademik. | Selesai |
| **F4** | Enrollment | Pendaftaran satuan & massal (maks. 50 mahasiswa per *request*), paginasi daftar, dan proteksi larangan menghapus peserta yang sudah punya *submission*/nilai akhir. | Selesai |
| **F5** | Materi | Unggah berkas privat (`PDF`, `DOCX`, `PPTX` maks. 20 MB di `storage/app/private/materials`) atau tautan URL eksternal; unduhan wajib lolos `MaterialPolicy@download`. | Selesai |
| **F6** | Tugas | Pembuatan tugas (`draft`/`published`), tenggat waktu (`due_at`), opsi `allow_late`, pengumpulan/pengiriman ulang dalam `DB::transaction`, dan penandaan otomatis `is_late`. | Selesai |
| **F7** | Penilaian | Penilaian *upsert* (`score` + `feedback`) oleh dosen pengampu disertai validasi tenggat dan pemicuan event notifikasi nilai baru/diperbarui. | Selesai |
| **F8** | Rekap Nilai | Halaman rekap nilai dosen & admin, halaman monitoring nilai mahasiswa (aktif vs arsip), serta ekspor CSV berbasis `lazy(500)`. | Selesai |
| **F9** | Notifikasi | Notifikasi *in-app* untuk tugas baru (`TugasBaru`), pengumpulan masuk (`PengumpulanBaru`), dan nilai keluar (`NilaiDiberikan`) via *database queue* + badge *unread* navbar. | Selesai |
| **F10** | Dashboard | Dashboard khusus Admin (statistik sistem ter-cache 10 menit), Dosen (ringkasan MK & pengumpulan belum dinilai ter-cache 1 menit), dan Mahasiswa (tenggat terdekat). | Selesai |

### 2.3 Fitur Diferensiasi Kelompok

Kelompok B4 mengimplementasikan **Komponen Penilaian Berbobot & Kalkulasi Nilai Akhir Otomatis** yang memperluas sistem penilaian standar tanpa mengubah satu pun kolom pada delapan tabel inti wajib:

1. **Tabel Tambahan Khusus:** Menambahkan tabel `grade_components` (`id`, `course_id`, `name`, `weight`, `timestamps`) dan tabel `final_grades` (`id`, `course_id`, `user_id`, `total_score`, `letter_grade`, `timestamps` dengan *unique constraint* `[course_id, user_id]`), serta kolom relasi opsional `grade_component_id` pada `assignments`.
2. **Manajemen Komponen Web & API:** Dosen pengampu dapat membuat, memperbarui, dan menghapus komponen bobot nilai (misalnya *Tugas Harian 25%*, *UTS 35%*, *UAS 40%*) baik melalui antarmuka web `/dosen/courses/{course}/grade-components` maupun endpoint REST API `/api/v1/grade-components`.
3. **Perhitungan Otomatis:** Kelas layanan `App\Support\CourseGradeCalculator` dan `App\Support\GradeScale` menghitung skor akhir proporsional berdasarkan rata-rata persentase tiap komponen yang sudah memiliki nilai serta mengonversinya menjadi nilai huruf (`A`, `AB`, `B`, `BC`, `C`, `D`, `E`).

### 2.4 Batasan Sistem

- Ukuran unggahan berkas dibatasi maksimal **20 MB** per berkas dengan validasi ekstensi dan MIME type ketat.
- Pengiriman ulang (*resubmission*) tugas oleh mahasiswa diizinkan selama tugas masih menerima pengumpulan dan pengumpulan sebelumnya **belum dinilai** oleh dosen (`HTTP 422` jika sudah dinilai).
- Pada antarmuka web, penilaian tugas oleh dosen hanya dibuka setelah waktu tenggat (`due_at`) terlewati guna menjaga konsistensi periode pengumpulan.

---

## Bab 3. Perancangan Sistem

### 3.1 Arsitektur Aplikasi

EduSpace dibangun di atas arsitektur berlapis (*layered MVC + Service/Policy*) Laravel 12 yang melayani dua kanal klien sekaligus: peramban web (menggunakan sesi + Blade + Tailwind CSS + Alpine.js) dan klien REST API v1 (menggunakan *Bearer Token* Laravel Sanctum + JSON *API Resources*).

**Gambar 3.1 Diagram Arsitektur Tingkat Tinggi EduSpace**

```mermaid
flowchart LR
    subgraph Klien["Kanal Pengguna"]
        W["Browser Web (Admin / Dosen / Mahasiswa)"]
        A["Klien API (Bearer Token)"]
    end

    subgraph LapisanAkses["Routing & Keamanan"]
        RW["routes/web.php (session + CSRF + throttle)"]
        RA["routes/api.php (/api/v1 + Sanctum + throttle)"]
        MW["Middleware auth, role, & scopeBindings()"]
        PL["FormRequest Validation & Authorization Policies"]
    end

    subgraph Inti["Logika Bisnis"]
        CT["Controllers (Web & Api/V1)"]
        SV["Support Services (CourseGradeCalculator, GradeScale)"]
        EV["Events & Queued Listeners"]
    end

    subgraph Infrastruktur["Penyimpanan & Pekerja Latar"]
        DB[("MySQL 8 / SQLite")]
        FS[("Private Disk storage/app/private")]
        QW["Supervisor Queue Worker (jobs & notifications)"]
    end

    W --> RW --> MW
    A --> RA --> MW
    MW --> PL --> CT
    CT --> SV --> DB
    CT --> DB
    CT --> FS
    CT --> EV --> QW --> DB
```

### 3.2 Perancangan Basis Data (ERD & Integritas Relasi)

Skema basis data terdiri atas **8 tabel inti spesifikasi** (`users`, `courses`, `course_user`, `materials`, `assignments`, `submissions`, `grades`, `notifications`), **2 tabel fitur diferensiasi** (`grade_components`, `final_grades`), serta tabel infrastruktur Laravel (`sessions`, `cache`, `jobs`, `personal_access_tokens`, `password_reset_tokens`).

**Gambar 3.2 Entity-Relationship Diagram (ERD) Basis Data EduSpace**

```mermaid
erDiagram
    users ||--o{ courses : "mengampu (lecturer_id)"
    users ||--o{ course_user : "mendaftar"
    users ||--o{ materials : "mengunggah"
    users ||--o{ assignments : "membuat"
    users ||--o{ submissions : "mengumpulkan"
    users ||--o{ grades : "menilai (graded_by)"
    users ||--o{ final_grades : "memperoleh"
    users ||--o{ notifications : "menerima"

    courses ||--o{ course_user : "memiliki peserta"
    courses ||--o{ materials : "memiliki materi"
    courses ||--o{ grade_components : "memiliki bobot"
    courses ||--o{ assignments : "memiliki tugas"
    courses ||--o{ final_grades : "merekap nilai"

    grade_components ||--o{ assignments : "mengelompokkan"
    assignments ||--o{ submissions : "menerima"
    submissions ||--o| grades : "memiliki 1 nilai (unique)"

    users {
        bigint id PK
        string name
        string email UK
        enum role "admin|dosen|mahasiswa"
        string nim_nip UK
        timestamp deleted_at
    }
    courses {
        bigint id PK
        string code UK
        string name
        tinyint sks
        bigint lecturer_id FK
        enum status "draft|active|archived"
    }
    course_user {
        bigint id PK
        bigint course_id FK
        bigint user_id FK
        timestamp enrolled_at
    }
    grade_components {
        bigint id PK
        bigint course_id FK
        string name
        decimal weight
    }
    assignments {
        bigint id PK
        bigint course_id FK
        bigint grade_component_id FK
        bigint created_by FK
        string title
        datetime due_at
        tinyint max_score
        boolean allow_late
        enum status "draft|published"
    }
    submissions {
        bigint id PK
        bigint assignment_id FK
        bigint user_id FK
        string file_path
        datetime submitted_at
        boolean is_late
    }
    grades {
        bigint id PK
        bigint submission_id FK_UK
        bigint graded_by FK
        decimal score
        text feedback
        datetime graded_at
    }
    final_grades {
        bigint id PK
        bigint course_id FK
        bigint user_id FK
        decimal total_score
        string letter_grade
    }
```

Selain diagram terstruktur di atas, sketsa awal perancangan ERD hasil diskusi kelompok pada Minggu 3 disimpan pada repositori sebagai artefak perancangan:

**Gambar 3.3 Artefak Sketsa Perancangan ERD Awal Kelompok B4 (Minggu 3)**

![Sketsa ERD Kelompok B4](minggu-03/img/erd.jpeg)

Keputusan integritas kunci asing (*foreign key*) yang diterapkan pada skema dan lapisan aplikasi:
- `courses.lecturer_id` menggunakan **RESTRICT** agar penghapusan akun dosen ditolak apabila masih tercatat mengampu mata kuliah akademik.
- `grades.submission_id` menggunakan **UNIQUE constraint** karena satu pengumpulan hanya boleh memiliki tepat satu entri nilai aktif (pembaruan nilai dilakukan secara *upsert*, bukan duplikasi baris).
- `[course_id, user_id]` pada `course_user` dan `final_grades` diberi **UNIQUE komposit** untuk mencegah pendaftaran ganda dan rekap nilai ganda.

### 3.3 Struktur Route Web

Route web pada `routes/web.php` dikelompokkan secara ketat berdasarkan konteks peran dan dilindungi `scopeBindings()` untuk memastikan parameter bertingkat selalu cocok dengan induknya:

**Tabel 3.1 Pengelompokan Struktur Route Web**

| Grup Prefix | Middleware | Cakupan Route Utama |
| :--- | :--- | :--- |
| Publik (`/`, `/login`, `/tentang`) | `guest` pada login, `throttle:5,1` pada `POST /login` | Redirect beranda ke login, form autentikasi, dan halaman profil tim pengembang. |
| Terautentikasi Umum | `auth`, `scopeBindings()` | `POST /logout`, redirect `/dashboard` sesuai role, notifikasi (`/notifications`), serta unduhan berkas privat (`/courses/{course}/materials/{material}/download` & `/submissions/{submission}/download`). |
| `/admin/*` | `auth`, `role:admin` | Dashboard admin, CRUD `/users`, CRUD `/courses` + *enrollments*, CRUD `/materials`, CRUD `/assignments`, dan rekap `/grades`. |
| `/dosen/*` | `auth`, `role:dosen`, `scopeBindings()` | Dashboard dosen, `/courses/{course}` (detail, edit, *enrollments*, *materials*, *assignments*, *submissions*, penilaian *grade*, ekspor CSV, dan *grade-components*), serta rekap `/grades`. |
| `/mahasiswa/*` | `auth`, `role:mahasiswa`, `scopeBindings()` | Dashboard mahasiswa, `/courses/{course}` (detail, materi, tugas *published*, pengumpulan tugas, komponen nilai), dan `/monitoring-nilai`. |

### 3.4 Kontrak REST API v1

Seluruh endpoint API berada di bawah prefix `/api/v1`, memaksa respons JSON melalui `ApiJsonMiddleware`, dan dibatasi `throttle:60,1` (`throttle:5,1` khusus login). Rincian payload dan contoh cURL terdokumentasi penuh di [`docs/api.md`](api.md).

**Tabel 3.2 Ringkasan Kontrak Endpoint REST API v1**

| No | Method & Endpoint | Hak Akses | Fungsi Utama |
| :---: | :--- | :--- | :--- |
| 1 | `POST /api/v1/auth/login` | Publik (`throttle:5,1`) | Autentikasi email/password dan penerbitan token Sanctum (mencabut token lama). |
| 2 | `POST /api/v1/auth/logout` | Semua peran (`auth:sanctum`) | Mencabut token aktif saat ini (`204 No Content`). |
| 3 | `GET /api/v1/me` | Semua peran | Mengambil profil pengguna yang sedang login beserta role dan `nim_nip`. |
| 4 | `GET /api/v1/courses` | Semua peran (terfilter) | Daftar mata kuliah terpaginasi sesuai cakupan peran pengguna. |
| 5 | `GET /api/v1/courses/{course}` | Admin, Dosen pemilik, Mhs terdaftar | Detail mata kuliah beserta jumlah materi dan tugas. |
| 6 | `GET /api/v1/courses/{course}/materials` | Admin, Dosen pemilik, Mhs terdaftar | Daftar materi perkuliahan pada mata kuliah terkait. |
| 7 | `GET /api/v1/courses/{course}/assignments` | Admin, Dosen pemilik, Mhs terdaftar | Daftar tugas (mendukung filter `?status=`; mahasiswa hanya melihat `published`). |
| 8 | `POST /api/v1/assignments` | Dosen pemilik MK | Membuat tugas baru pada mata kuliah yang diampu. |
| 9 | `PUT/PATCH /api/v1/assignments/{assignment}` | Dosen pemilik MK | Memperbarui tugas (menolak payload kosong dengan `422`). |
| 10 | `DELETE /api/v1/assignments/{assignment}` | Dosen pemilik MK | Menghapus tugas (menolak dengan `409 Conflict` jika sudah memiliki *submission*). |
| 11 | `GET /api/v1/assignments/{assignment}/submissions` | Dosen pemilik MK | Melihat daftar pengumpulan mahasiswa pada suatu tugas. |
| 12 | `POST /api/v1/assignments/{assignment}/submissions` | Mahasiswa terdaftar | Mengunggah atau mengirim ulang berkas tugas (`multipart/form-data`, `DB::transaction`). |
| 13 | `PUT /api/v1/submissions/{submission}/grade` | Dosen pemilik MK | Memberi atau memperbarui nilai & umpan balik (*upsert*). |
| 14 | `GET /api/v1/notifications` & `POST .../read` | Semua peran (milik sendiri) | Melihat daftar notifikasi dan menandai notifikasi telah dibaca. |
| 15 | `GET /courses/{course}/grade-components` & CRUD `/grade-components` | Baca: Anggota MK; Tulis: Dosen pemilik | Mengelola komponen dan bobot penilaian fitur diferensiasi. |

---

## Bab 4. Implementasi dan Keputusan Teknis

### 4.1 Tumpukan Teknologi

- **Framework & Bahasa:** Laravel 12 di atas PHP 8.2+ (dijalankan pada PHP 8.4 di GitHub Actions CI dan container produksi).
- **Antarmuka Pengguna:** Blade Templates, Tailwind CSS v4, Alpine.js (interaktivitas ringan seperti modal dan dropdown), serta Vite untuk bundel aset.
- **Autentikasi API:** Laravel Sanctum v4 dengan *Personal Access Tokens*.
- **Basis Data & Antrean:** MySQL 8 (produksi Railway & pengembangan Laragon) serta SQLite (*in-memory* untuk isolasi PHPUnit); *Database Driver* untuk `queue` dan `cache` guna meminimalkan ketergantungan layanan eksternal di Railway.

### 4.2 Keputusan Arsitektur Penting Beserta Alasannya

1. **Tidak Menggunakan `Gate::before` Global untuk Admin**
   - *Keputusan:* Hak akses Admin diperiksa secara eksplisit pada masing-masing metode *Policy* (melalui trait `ChecksCourseRelation`), bukan diloloskan seluruhnya lewat `Gate::before`.
   - *Alasan:* Dalam domain akademik, Admin berwenang mengelola data master tetapi **tidak boleh** mengumpulkan tugas mahasiswa maupun memberikan nilai akademik menggantikan dosen. Pemeriksaan per metode mencegah pelanggaran aturan bisnis tersebut.

2. **Penyimpanan Berkas Akademik pada Disk Privat (`storage/app/private`)**
   - *Keputusan:* Seluruh berkas materi kuliah dan pengumpulan tugas disimpan di disk `local` privat, bukan di `storage/app/public` (`storage:link`).
   - *Alasan:* Jika diletakkan di folder publik, siapa pun yang menebak URL berkas dapat mengunduh jawaban tugas mahasiswa lain. Dengan disk privat, setiap unduhan wajib melewati controller yang memverifikasi `Gate::authorize('download', ...)` sebelum memanggil `Storage::download()`.

3. **Pembungkusan Unggah Berkas dan Database dalam `DB::transaction`**
   - *Keputusan:* Penyimpanan/penggantian berkas *submission* pada Web maupun API dibungkus dalam transaksi database dengan penghapusan berkas yatim pada blok *catch* dan penghapusan berkas lama hanya setelah *commit* berhasil.
   - *Alasan:* Operasi unggah melibatkan sistem berkas dan tabel database sekaligus. Tanpa pola kompensasi transaksi, kegagalan query di tengah jalan akan meninggalkan file sampah di server atau menghapus file lama mahasiswa padahal data baru gagal tersimpan.

4. **Mengaktifkan `Model::preventLazyLoading()` di Luar Produksi**
   - *Keputusan:* Pada `AppServiceProvider`, pencegahan *lazy loading* diaktifkan untuk seluruh environment selain `production`.
   - *Alasan:* Memaksa setiap relasi yang dibutuhkan tampilan Blade maupun *API Resource* dimuat secara eksplisit (`with()`, `loadMissing()`, `withCount()`), sehingga bug N+1 query langsung tertangkap sebagai *exception* saat pengembangan dan eksekusi PHPUnit di CI.

5. **Proteksi Penghapusan Data Berelasi Akademik di Level Aplikasi**
   - *Keputusan:* Controller menolak penghapusan mata kuliah yang sudah memiliki peserta/komponen nilai/*submission*, menolak penghapusan tugas yang sudah memiliki *submission* (`409 Conflict`), dan menolak pengeluaran mahasiswa dari kelas jika ia sudah memiliki *submission* atau nilai akhir.
   - *Alasan:* Mencegah kehilangan rekam jejak akademik secara tidak sengaja dan memberikan pesan umpan balik yang ramah pengguna alih-alih melempar *SQL Integrity Constraint Error (500)*.

### 4.3 Optimasi Performa Query, Caching, dan Indexing

Pengukuran performa dilakukan secara terukur menggunakan perintah kustom `php artisan perf:measure --md --detail` (`app/Console/Commands/MeasurePerformance.php`) dan diverifikasi silang dengan Laravel Debugbar pada dataset seeder (497 baris `grades`). Rincian lengkap tersimpan di [`docs/performa.md`](performa.md).

**Tabel 4.1 Ringkasan Dampak Optimasi Performa Utama**

| Area / Halaman | Masalah Awal | Perbaikan yang Diterapkan | Dampak Terukur |
| :--- | :--- | :--- | :--- |
| Daftar tugas (Dosen) | N+1 query `courses` akibat `@can` memicu `AssignmentPolicy` per baris tugas (4x query berulang). | Hidrasi relasi induk menggunakan `$assignment->setRelation('course', $course)`. | Query turun **9 → 5**, duplikat **3 → 0**. |
| Rekap nilai (Admin) | Pemanggilan `Grade::count()` terpisah menduplikasi hitungan `paginate()`. | Memanfaatkan `$grades->total()` dari objek paginator. | Query turun **11 → 10**, duplikat **1 → 0**. |
| Dashboard Admin & Dosen | Tiga query `count(*)` terpisah per role dan kalkulasi berulang tiap kunjungan. | Penggabungan satu query `groupBy('role')` + `Cache::remember` (10 mnt Admin, 1 mnt Dosen) dengan invalidasi *model events*. | Query Admin turun **6 → 3**, Dosen **7 → 5** (cache hangat). |
| Rekap nilai (Dosen) | Beban pemrosesan koleksi di PHP saat mencocokkan *submission* per pasangan mahasiswa × tugas (425 model). | Pengelompokan satu kali `groupBy('user_id')` dan pembatasan kolom *eager loading* untuk `CourseGradeCalculator`. | Waktu terkontrol turun **43,2 ms → 25,0 ms (~42%)**, memori turun ~10%. |
| Urutan & Filter Tabel Besar | `ORDER BY graded_at DESC` memicu *full table scan + filesort* pada tabel besar. | Penambahan indeks `grades.graded_at`, `submissions.is_late`, `submissions.submitted_at`, dan `notifications.read_at`. | Pada simulasi 100.000 baris (`EXPLAIN` pasca `ANALYZE TABLE`), pembacaan turun **99.999 baris → 15 baris** (*Backward index scan*). |
| Ekspor Nilai CSV | Pemanggilan `get()` memuat seluruh koleksi ke memori sekaligus. | Diganti dengan generator `lazy(500)` dan *streamed response*. | Penggunaan memori konstan saat ekspor data besar. |

---

## Bab 5. Pengujian dan Integrasi Berkelanjutan (CI)

### 5.1 Strategi dan Cakupan Automated Testing

Seluruh pengujian otomatis dijalankan di atas SQLite *in-memory* (`RefreshDatabase`) menggunakan **Model Factories** secara mandiri tanpa bergantung pada data seeder lokal. Total terdapat **28 berkas test** (26 *Feature Test* dan 2 *Unit Test*) yang menghasilkan **175 pengujian lulus dengan 978 assertion**.

**Tabel 5.1 Ringkasan Cakupan Test Suite Proyek**

| Kelompok Pengujian | Berkas Pengujian | Fokus Verifikasi |
| :--- | :--- | :--- |
| Autentikasi, Routing & Halaman Error | `LoginTest`, `DashboardRoutingTest`, `AuthorizationErrorPagesTest`, `AboutPageTest` | Login valid/gagal, proteksi tamu, *redirect* per role, UX halaman kustom 403/404/419, dan halaman Tentang. |
| Otorisasi Policy & Anti-IDOR | `PolicyAccessTest`, `MahasiswaAccessTest`, `MaterialDownloadTest`, `SubmissionDownloadTest` | Matriks hak akses 3 role, pemblokiran akses lintas dosen & mahasiswa non-peserta (`403`), tugas *draft* (`403`/`404`), dan unduhan berkas privat. |
| Manajemen Admin & Enrollment | `AdminUserManagementTest`, `AdminCourseManagementTest`, `AdminDashboardTest`, `AdminCourseEnrollmentTest`, `DosenCourseEnrollmentTest`, `DosenCourseEditTest` | CRUD user & course, batas *bulk enrollment* maks. 50 mahasiswa, paginasi daftar peserta, dan larangan menghapus course/peserta ber-riwayat akademik. |
| Materi, Tugas, Pengumpulan & Nilai | `DosenMaterialsTest`, `MaterialFileCleanupTest`, `DosenAssignmentsTest`, `MahasiswaSubmissionRouteTest`, `MahasiswaGradesTest`, `DosenGradeComponentsTest`, `FileSizeTest` | Validasi tipe/ukuran berkas, pembersihan berkas lama, penilaian pasca-tenggat, ekspor CSV, komponen nilai berbobot, dan perhitungan nilai akhir. |
| REST API v1 & Antrean Notifikasi | `ApiSubmissionTest`, `ApiLazyLoadingTest`, `AssignmentPublishedTest`, `GradeNotificationFlowTest`, `NotificationWebTest` | Pengumpulan & pengiriman ulang via API dalam transaksi, penolakan *payload* kosong (`422`), jaminan bebas *lazy loading*, dan pengiriman event notifikasi bebas N+1. |

### 5.2 Temuan Debugging dan Pengujian Regresi

Selama audit Minggu 14 dan integrasi Minggu 15, tim menemukan, memperbaiki, dan mengunci **6 bug penting** dengan pengujian regresi (rincian di [`docs/debugging.md`](debugging.md)):

1. **Penghapusan *enrollment* mengabaikan riwayat akademik:** Diperbaiki di `CourseEnrollmentController` agar memeriksa keberadaan *submission* dan `final_grades` sebelum melepas mahasiswa; dikunci oleh `DosenCourseEnrollmentTest`.
2. **Endpoint `PUT` tugas dan komponen nilai API menerima *payload* kosong sebagai `200 OK`:** Diperbaiki pada `AssignmentController` dan `GradeComponentController` API menggunakan pemeriksaan `hasAny(...)` sehingga mengembalikan `422 Unprocessable Entity`; dibuktikan dengan simulasi BREAK/FIX pada `test_api_rejects_empty_assignment_update`.
3. **Pelanggaran *lazy loading* dan query hitungan berulang pada API Grade Component:** Diperbaiki dengan `loadMissing('course')`, `withCount('assignments')`, dan pembacaan `assignments_count` di `GradeComponentResource`; dikunci oleh `ApiLazyLoadingTest`.
4. **Penghapusan tugas ber-*submission* pada API berisiko memicu error *foreign key* (`500`):** Diperbaiki dengan pemeriksaan `submissions()->exists()` yang mengembalikan `409 Conflict`.
5. **Penghapusan mata kuliah belum memeriksa seluruh relasi turunan:** Diperbaiki di `CourseController::destroy` dengan memeriksa *submissions*, *students*, *gradeComponents*, dan *finalGrades* terlebih dahulu.
6. **Unggah *submission* API belum transaksional:** Diperbaiki di `Api\V1\SubmissionController::store` dengan `DB::transaction`, pembersihan berkas baru saat gagal, dan penghapusan berkas lama setelah *commit*; dikunci oleh `ApiSubmissionTest`.

### 5.3 Pipeline GitHub Actions CI

Pipeline CI pada [`.github/workflows/ci.yml`](../.github/workflows/ci.yml) berjalan otomatis untuk setiap `push` dan `pull_request` ke `main`. Pipeline menyiapkan Ubuntu runner dengan PHP 8.4 dan Node.js 20, memasang dependensi Composer dan npm, menjalankan `npm run build` (agar manifest Vite tersedia saat view dirender oleh feature test), memverifikasi `php artisan migrate --force` pada berkas SQLite fisik, lalu mengeksekusi `php artisan test`. Pada kondisi akhir proyek (1 Desember 2026), **Workflow Run #185** pada branch `main` lulus sepenuhnya (**SUCCESS**).

---

## Bab 6. Keamanan Aplikasi

### 6.1 Lapisan Pertahanan Akses & Pencegahan IDOR

Audit keamanan dilakukan secara menyeluruh terhadap **55 titik akses berparameter** pada aplikasi web dan REST API (terdokumentasi lengkap di [`docs/keamanan.md`](keamanan.md)). Pertahanan diterapkan dalam lima lapis berurutan:

1. **Autentikasi (`auth` & `auth:sanctum`):** Menolak pengguna tak dikenal dengan redirect login (web) atau `401 Unauthorized` (API).
2. **Pembatasan Peran (`EnsureUserHasRole`):** Menolak pengguna dengan peran yang tidak sesuai pada grup route `/admin`, `/dosen`, dan `/mahasiswa` (`403 Forbidden`).
3. **Pengikatan Relasi URL (`scopeBindings()`):** Menjamin hierarki parameter URL selalu konsisten (misalnya `{material}` atau `{assignment}` benar-benar milik `{course}` pada URL, dan `{submission}` milik `{assignment}`), sehingga manipulasi ID lintas mata kuliah langsung dijawab `404 Not Found`.
4. **Otorisasi Objek (`Policies` & `Gate::authorize`):** Memverifikasi kepemilikan dosen (`course->lecturer_id === user->id`) atau status pendaftaran mahasiswa (`course->students`) pada 6 kelas *Policy* (`CoursePolicy`, `MaterialPolicy`, `AssignmentPolicy`, `SubmissionPolicy`, `GradePolicy`, `GradeComponentPolicy`).
5. **Penyaringan Query Eksplisit:** Daftar koleksi (`courses`, `grades`, `notifications`, `submissions`) selalu disaring berdasarkan identitas pengguna yang sedang login.

### 6.2 Keamanan Input, Autentikasi, dan Penyimpanan Berkas

- **Proteksi Brute-Force Login:** Baik route `POST /login` (web) maupun `POST /api/v1/auth/login` (API) dilindungi *rate limiter* `throttle:5,1` (maksimal 5 percobaan per menit), sementara endpoint API lainnya dibatasi `throttle:60,1`.
- **Proteksi CSRF, XSS, & Mass Assignment:** Seluruh formulir perubahan data web dilindungi token `@csrf` (diverifikasi pada eksperimen BREAK Minggu 4), output Blade di-*escape* secara bawaan (`{{ ... }}`), dan atribut sensitif seperti `users.role` dikecualikan dari `$fillable`.
- **Validasi Input & Berkas:** Input divalidasi menggunakan `FormRequest` (`StoreCourseRequest`, `UpdateCourseRequest`, `StoreSubmissionRequest`) dan aturan MIME/ukuran ketat; berkas disimpan di disk privat dengan nama acak hasil hash sehingga mencegah penebakan path maupun eksekusi skrip langsung.
- **Manajemen Rahasia & Cookie Produksi:** `.env.example` menonaktifkan `APP_DEBUG` secara bawaan, mewajibkan `DEMO_PASSWORD` diisi eksplisit di produksi, dan mengaktifkan `SESSION_SECURE_COOKIE=true` pada koneksi HTTPS Railway. Halaman error kustom (`401`, `403`, `404`, `419`, `500`, `503`) memastikan tidak ada *stack trace* internal yang bocor ke pengguna akhir.

---

## Bab 7. Deployment Produksi

### 7.1 Arsitektur Container Docker & Supervisor di Railway

Aplikasi dideploy ke platform **Railway** menggunakan **multi-stage `Dockerfile`** yang terhubung ke layanan **Railway MySQL**:

- **Stage 1 (`node:22-slim`):** Menjalankan `npm ci` dan `npm run build` untuk menghasilkan aset statis Vite di `public/build` tanpa membawa `node_modules` ke image akhir.
- **Stage 2 (`php:8.4-cli`):** Memasang ekstensi PHP produksi (`pdo_mysql`, `mbstring`, `pcntl`, `gd`, `zip`, `bcmath`, `exif`), dependensi Composer tanpa paket dev (`--no-dev --optimize-autoloader`), serta **Supervisor**.
- **Orkestrasi Proses:** Saat container berjalan, perintah `CMD` mengeksekusi `php artisan migrate --force` serta pencadangan konfigurasi (`config:cache`, `route:cache`, `view:cache`), lalu menyerahkan kendali ke `supervisord` (`docker/supervisord.conf`) yang menjaga dua proses berjalan serentak:
  1. Proses HTTP server aplikasi pada `$PORT` dinamis Railway.
  2. Proses pekerja antrean latar `php artisan queue:work database --sleep=3 --tries=3 --timeout=90` untuk memproses notifikasi tanpa henti.

### 7.2 Kendala Deployment Nyata dan Solusinya

Selama proses deployment ke Railway (tercatat lengkap di [`docs/deployment.md`](deployment.md)), tim menghadapi dan menyelesaikan beberapa kendala nyata:

1. **Konflik Modul Apache MPM (`mpm_prefork` vs `mpm_event`):** Percobaan awal menggunakan image Apache memicu kegagalan *startup* berulang (*"More than one MPM loaded"*). Tim memigrasikan arsitektur runtime ke `php:8.4-cli` yang dikelola langsung oleh Supervisor sehingga lebih ringan, bebas konflik MPM, dan mudah mengikat variabel `$PORT` Railway.
2. **Data Seeder Tergandakan Setiap Redeploy:** Pada konfigurasi awal, perintah *seeding* sempat ikut dipanggil di skrip *startup*. Tim memisahkan `db:seed --force` dari `Dockerfile` sehingga migrasi tetap berjalan otomatis dan aman pada setiap rilis, sementara inisialisasi data demo hanya dijalankan manual satu kali.
3. **Penyesuaian Zona Waktu Integrasi (`Asia/Makassar` ke `Asia/Jakarta`):** Pada tahap integrasi akhir Minggu 15, seluruh konfigurasi `config/app.php`, `.env.example`, dan dokumentasi diseragamkan ke `Asia/Jakarta` (WIB) agar pencatatan waktu tenggat tugas (`due_at`) dan keterlambatan (`is_late`) konsisten sesuai standar spesifikasi.

---

## Bab 8. Refleksi Kelompok

Bagian ini disusun secara jujur berdasarkan penggabungan pengalaman pengerjaan selama 15 minggu, catatan debugging dan performa, serta evaluasi objektif riwayat Git masing-masing anggota pada catatan READ Minggu 13.

### 8.1 Hal yang Berjalan Baik

1. **Kematangan Integrasi End-to-End dan Pengujian Otomatis:** Kelompok berhasil menyatukan alur web tiga peran, REST API v1, fitur diferensiasi komponen nilai berbobot, antrean notifikasi, dan penyimpanan berkas privat menjadi satu kesatuan yang diuji oleh **175 automated tests** di CI. Setiap kali anggota memperbaiki bug di akhir semester, pipeline GitHub Actions langsung memvalidasi bahwa tidak ada fitur anggota lain yang rusak.
2. **Budaya Verifikasi Berbasis Data, Bukan Asumsi:** Pada tahap keamanan dan performa, tim tidak sekadar mengklaim sistem cepat atau aman, melainkan memetakan 55 endpoint satu per satu (`docs/keamanan.md`) dan membuat command `perf:measure` serta uji tabel 100.000 baris untuk membuktikan kapan indeks MySQL benar-benar dipakai oleh *query optimizer* (`docs/performa.md`).
3. **Pembagian Peran Backend–Frontend yang Saling Melengkapi:** Koordinasi antara pengembang yang berfokus pada fondasi backend/API/infrastruktur (Arif dan Marchelino) dengan pengembang yang berfokus pada antarmuka pengguna, alur *enrollment*/notifikasi web, CI, dan pengujian fitur (Laudya dan Irsyad) membuat pengembangan fitur berjalan paralel tanpa banyak tumpang tindih file yang sama.

### 8.2 Kegagalan, Kendala, dan Evaluasi Jujur

1. **Commit Beruntun ("Trial-and-Error di Main/Branch") saat Debugging Deployment & Tugas Awal:**
   Berdasarkan audit Git Minggu 13, terdapat delapan commit beruntun (`fix: remove conflicting Apache MPM configuration part 2` s.d. `part 8`) pada satu hari (10 November) karena percobaan konfigurasi Docker harus didorong ke GitHub untuk memicu build Railway. Di awal semester (Minggu 1–3), beberapa anggota juga sempat mengunggah laporan langsung lewat web GitHub dengan pesan generik seperti `Update Week-01`, `update css lagi`, `.`, atau `A`.
2. **Ukuran Commit yang Terlalu Besar (*Monolithic Commits*) pada Fase Refactoring:**
   Beberapa perubahan besar digabung dalam satu commit tunggal, misalnya migrasi CSS dosen dan mahasiswa ke Tailwind sekaligus penghapusan CSS lama (`fc70d25`, 5.356 baris oleh Irsyad), restrukturisasi folder admin sekaligus penghapusan route umum dan penambahan test (`e4a1e11`, 4.367 baris oleh Laudya), serta penggabungan migrasi, model, factory, seeder, dan view 404 dalam satu commit awal (`fbafd6d`, 1.378 baris oleh Arif). Commit sebesar ini menyulitkan *peer review* baris demi baris dan tidak bisa di-*revert* sebagian bila muncul regresi.
3. **Ketidakselarasan Awal Antara Validasi Web dan REST API:**
   Karena controller Web dan controller `Api\V1` ditulis pada minggu yang berbeda dan sempat menggunakan pengecekan *inline* terpisah dari *Policy*, muncul celah perilaku yang baru terdeteksi saat audit Minggu 14–15: API sempat meloloskan *request* `PUT` kosong sebagai `200 OK`, belum menolak penghapusan tugas ber-*submission* dengan `409`, dan unggah *submission* API awalnya belum dibungkus `DB::transaction` seperti versi web.
4. **Perbedaan Konfigurasi `.env.example` Produksi vs Lokal:**
   Pengetatan `.env.example` untuk standar produksi (`DB_DATABASE=` dan `DEMO_PASSWORD=` kosong) sempat menimbulkan kendala ketika diuji mengikuti panduan instalasi lokal karena nilai string kosong menimpa *fallback* default Laravel. Masalah ini mengajarkan pentingnya menguji ulang panduan `README.md` dari posisi *fresh clone*.
5. **Kekosongan Aktivitas Git Serempak pada Minggu UTS (12–18 Oktober 2026):**
   Keempat anggota sama-sama mencatat `0 commit` pada rentang 12–18 Oktober 2026 akibat fokus penuh pada pekan UTS, yang menyebabkan penumpukan beban *commit* pada minggu-minggu sesudahnya.

### 8.3 Apa yang Akan Dilakukan Berbeda

Jika memulai proyek serupa dari awal, Kelompok B4 akan menerapkan empat perubahan konkret:
1. **Menyatukan Logika Bisnis & Otorisasi di Satu Sumber Sejak Hari Pertama:** Memanggil *Policy* dan kelas *Action/Service* yang sama dari controller Web maupun controller REST API sehingga tidak pernah terjadi perbedaan aturan validasi atau transaksi antar-kanal.
2. **Menerapkan Aturan Commit Atomik & Uji Docker Lokal Sebelum Push:** Menguji *build* dan *runtime* container Docker secara lokal (`docker build` & `docker run`) terlebih dahulu agar riwayat Git bersih dari commit percobaan `part 2..8`, serta memecah *refactoring* UI, perubahan skema, dan penambahan *test* ke dalam commit terpisah berformat *Conventional Commits* sejak minggu pertama.
3. **Menyeragamkan Identitas Git Lokal Sejak Setup Awal:** Memastikan `git config user.name` dan `user.email` setiap anggota sama persis di semua perangkat agar `git shortlog` tidak terpecah ke akun alias.
4. **Menjadikan CI dan Pencegahan Lazy Loading sebagai Gerbang Sejak Minggu 2:** Memasang workflow GitHub Actions dan `Model::preventLazyLoading()` sejak awal proyek—bukan menunggu paruh kedua semester—sehingga masalah N+1 dan kegagalan lintas sistem operasi (Windows vs Linux *case-sensitivity*) tertangkap seketika saat fitur dibuat.

---

## Bab 9. Pembagian Kerja Anggota

### 9.1 Matriks Kontribusi Nyata & Statistik Riwayat Git

Data pada Tabel 9.1 ditarik langsung dari riwayat `git shortlog -sne --no-merges` dan analisis perubahan berkas (`git log --numstat`) pada repositori per **1 Desember 2026** (total **233 commit non-merge**). Seluruh anggota berkontribusi aktif dari awal hingga integrasi akhir.

**Tabel 9.1 Rekapitulasi Kontribusi Nyata Anggota Kelompok B4**

| Nama Anggota | NIM | Peran Utama | Commit Non-Merge | Kepatuhan Conventional Commits (Audit M13) | Fokus Modul & Artefak Utama |
| :--- | :---: | :--- | :---: | :---: | :--- |
| **Muhammad Arif Saputra** | 10241044 | Koordinator & Full-Stack / DevOps | **93** (39,9%) | 77,3% | Skema & model awal, integrasi modul Web & API, batas *enrollment*, command `perf:measure`, Docker + Supervisor, deployment Railway, `docs/deployment.md`, `docs/debugging.md`. |
| **Marchelino Senduk Kaunang** | 10241040 | Backend, Keamanan & Optimasi | **56** (24,0%) | 66,0% (96,9% pasca-M3) | *Authorization Policies*, *rate limiting* login Web/API, penyimpanan & unduhan berkas privat, transaksi *submission*, event/queue notifikasi, perbaikan N+1 & indeks DB, konfigurasi `DEMO_PASSWORD`, `docs/keamanan.md`. |
| **Laudya Aprilia Khoirum** | 10241038 | Frontend, Alur Akademik & QA Testing | **42** (18,0%) | 70,3% | Antarmuka dashboard 3 role, pengelolaan MK dosen & monitoring nilai mahasiswa, *bulk enrollment* & proteksi hapus peserta, UX halaman error kustom (`403`/`404`/`419`), *feature tests* akses/autentikasi, `docs/hasil-verifikasi-pra-review.md`, pembaruan `docs/performa.md`. |
| **Moh. Irsyad Fiqi Ferdiansyah Difa Nanda** | 10241042 | Frontend, Notifikasi, CI & Dokumentasi Akhir | **42** (18,0%) | 55,3% | Antarmuka manajemen user/MK admin, tampilan materi/tugas/nilai & halaman Tentang, migrasi besar Tailwind CSS, optimasi polling notifikasi bebas N+1, workflow `.github/workflows/ci.yml`, PR template, `CONTRIBUTING.md`, `README.md`, `docs/ci-testing.md`, dan `docs/laporan-akhir.md`. |

> *Catatan identitas Git:* Commit milik Muhammad Arif Saputra tercatat pada identitas lokal `Zweilior <izenzhk@gmail.com>`; commit milik Moh. Irsyad tercatat pada `ferdiansyaafqgh` (41) dan `anothersyachoo` (1) dengan alamat surel yang sama (`ferdiansyaafq36@gmail.com`). Angka commit non-merge mencerminkan frekuensi pembagian unit commit, sedangkan bobot pekerjaan aktual juga tercermin dari ukuran perubahan antarmuka, pengujian, dan dokumentasi masing-masing anggota.

### 9.2 Rincian Peran dan Artefak per Anggota

1. **Muhammad Arif Saputra (10241044)**
   - Memimpin integrasi lintas cabang serta membangun fondasi migrasi database, model Eloquent, factory, dan seeder awal.
   - Mengembangkan endpoint REST API, validasi batas pendaftaran massal (`max:50`), proteksi penghapusan mata kuliah dan tugas berelasi akademik, serta transaksi pengumpulan API (`ApiSubmissionTest`, `ApiLazyLoadingTest`).
   - Merancang perkakas pengukuran performa `MeasurePerformance.php` (`php artisan perf:measure`) dan menyusun arsitektur kontainerisasi `Dockerfile`, `docker/supervisord.conf`, serta deployment produksi di Railway.

2. **Marchelino Senduk Kaunang (10241040)**
   - Merancang sistem kontrol akses berbasis *Policy*, `scopeBindings`, pembatasan laju login (`throttle:5,1`), serta pengamanan berkas materi dan *submission* pada disk privat (`MaterialDownloadTest`, `SubmissionDownloadTest`, `AdminCourseManagementTest`).
   - Mengimplementasikan arsitektur *Event–Listener* terantre untuk notifikasi akademik serta menghilangkan kueri N+1 dan menambahkan indeks performa database.
   - Merancang mekanisme keamanan kata sandi akun demo (`DEMO_PASSWORD`), skrip pengujian otorisasi `scripts/test-authz.sh`, serta memetakan 55 titik akses pada `docs/keamanan.md`.

3. **Laudya Aprilia Khoirum (10241038)**
   - Membangun dan menyelaraskan antarmuka pengguna lintas peran (dashboard, manajemen perkuliahan dosen, pemisahan kelas aktif/arsip dan monitoring nilai mahasiswa, badge notifikasi database, serta halaman error kustom `403`/`404`/`419`/`500`).
   - Mengimplementasikan fitur pemilihan *enrollment* massal terpaginasi beserta proteksi larangan menghapus mahasiswa yang telah memiliki riwayat tugas/nilai (`DosenCourseEnrollmentTest`).
   - Menulis berbagai *feature test* autentikasi, akses peran, dan halaman error (`AuthorizationErrorPagesTest`), serta menyusun laporan verifikasi pra-review dan pembaruan data pengukuran performa Minggu 15.

4. **Moh. Irsyad Fiqi Ferdiansyah Difa Nanda (10241042)**
   - Membangun antarmuka manajemen pengguna & mata kuliah Admin, tampilan materi/tugas/pengumpulan/nilai mahasiswa, komponen footer & halaman Tentang, serta memimpin migrasi *stylesheet* antarmuka dosen dan mahasiswa ke Tailwind CSS dan tata letak *mobile responsive*.
   - Mengoptimalkan resolusi URL dan polling penghitung notifikasi *unread* di navbar guna menghilangkan kueri fallback N+1 (`NotificationWebTest`, `GradeNotificationFlowTest`).
   - Membangun infrastruktur kolaborasi tim berupa pipeline otomatis GitHub Actions (`.github/workflows/ci.yml`), `.github/pull_request_template.md`, panduan `CONTRIBUTING.md`, perapian `docs/api.md` & `docs/ci-testing.md`, pembaruan `README.md`, serta penggabungan `docs/laporan-akhir.md`.

---

## Bab 10. Lampiran

### Lampiran A. Bukti Tangkapan Layar & Visualisasi Arsitektur

**Gambar 10.1 Bukti Verifikasi Proses Web Server & Queue Worker (`supervisorctl status`) di Container Produksi**

![Verifikasi Supervisor Container Produksi](verifikasi-supervisor.png)

**Gambar 10.2 Bukti Pengujian Proteksi CSRF (`419 Page Expired`) pada Evaluasi Keamanan Form**

![Bukti Proteksi CSRF](minggu-04/img/csrf3.png)

**Gambar 10.3 Bukti Pengukuran & Inspeksi Query Halaman Aplikasi**

![Bukti Inspeksi Query](minggu-04/img/query1.png)

### Lampiran B. Keluaran Pengujian Otomatis & Verifikasi Produksi

**1. Hasil Eksekusi `php artisan test` pada Kondisi Akhir Proyek (1 Desember 2026):**

```text
   PASS  Tests\Unit\ExampleTest
   PASS  Tests\Unit\FileSizeTest
   PASS  Tests\Feature\AboutPageTest
   PASS  Tests\Feature\AdminCourseEnrollmentTest
   PASS  Tests\Feature\AdminCourseManagementTest
   PASS  Tests\Feature\AdminDashboardTest
   PASS  Tests\Feature\AdminUserManagementTest
   PASS  Tests\Feature\ApiLazyLoadingTest
   PASS  Tests\Feature\ApiSubmissionTest
   PASS  Tests\Feature\AssignmentPublishedTest
   PASS  Tests\Feature\AuthorizationErrorPagesTest
   PASS  Tests\Feature\DashboardRoutingTest
   PASS  Tests\Feature\DosenAssignmentsTest
   PASS  Tests\Feature\DosenCourseEditTest
   PASS  Tests\Feature\DosenCourseEnrollmentTest
   PASS  Tests\Feature\DosenDashboardTest
   PASS  Tests\Feature\DosenGradeComponentsTest
   PASS  Tests\Feature\DosenMaterialsTest
   PASS  Tests\Feature\GradeNotificationFlowTest
   PASS  Tests\Feature\LoginTest
   PASS  Tests\Feature\MahasiswaAccessTest
   PASS  Tests\Feature\MahasiswaGradesTest
   PASS  Tests\Feature\MahasiswaSubmissionRouteTest
   PASS  Tests\Feature\MaterialDownloadTest
   PASS  Tests\Feature\MaterialFileCleanupTest
   PASS  Tests\Feature\NotificationWebTest
   PASS  Tests\Feature\PolicyAccessTest
   PASS  Tests\Feature\SubmissionDownloadTest

  Tests:    175 passed (978 assertions)
  Duration: 9.58s
```

**2. Status Pipeline GitHub Actions CI (`main`):**
- **Workflow Run:** [#185 — CI (`9b8c65f`)](https://github.com/Zweilior/kampuslms-kelompok-B4/actions/runs/46648346200)
- **Tanggal Eksekusi:** 1 Desember 2026
- **Status Akhir:** `SUCCESS` (seluruh langkah *setup PHP 8.4*, *build Vite*, *SQLite migration*, dan *test suite* hijau).

**3. Ringkasan Verifikasi Skrip Otorisasi & API Produksi (`scripts/test-api.sh` & `scripts/test-authz.sh`):**
- Request tanpa token ke endpoint terproteksi → `401 Unauthorized` (Lulus)
- Mahasiswa mengakses endpoint pembuatan tugas / komponen nilai dosen → `403 Forbidden` (Lulus)
- Dosen A mengakses/menilai tugas atau *submission* milik Dosen B (uji anti-IDOR) → `403 Forbidden` (Lulus)
- Dosen memperbarui tugas/komponen nilai milik sendiri dengan *payload* kosong → `422 Unprocessable Entity` (Lulus)
- Admin, Dosen pengampu, dan Mahasiswa terdaftar mengakses resource sesuai haknya → `200 OK` (Lulus)

### Lampiran C. Daftar Dokumen Teknis & Arsip Anggota

Seluruh rincian teknis mendalam dan bukti pengerjaan individu setiap anggota tersedia pada repositori dan dirujuk langsung dari laporan ini:

1. [Indeks Dokumentasi Proyek](README.md)
2. [Kontrak Lengkap REST API v1](api.md)
3. [Pemetaan 55 Titik Rawan IDOR & Keamanan](keamanan.md)
4. [Laporan Pengukuran & Optimisasi Performa](performa.md)
5. [Panduan & Verifikasi Deployment Railway](deployment.md)
6. [Catatan Debugging & Pengujian Regresi Minggu 14–15](debugging.md)
7. [Dokumentasi GitHub Actions CI & Testing](ci-testing.md)
8. [Hasil Verifikasi Pra-Review](hasil-verifikasi-pra-review.md)
9. Catatan Refleksi & Riwayat Git Individu Minggu 13:
   - [Muhammad Arif Saputra (10241044)](minggu-13-arif.md)
   - [Marchelino Senduk Kaunang (10241040)](minggu-13-marchelino.md)
   - [Laudya Aprilia Khoirum (10241038)](minggu-13-laudya.md)
   - [Moh. Irsyad Fiqi Ferdiansyah Difa Nanda (10241042)](minggu-13-irsyad.md)
10. Arsip Tugas Mingguan Anggota: [Minggu 01](minggu-01/), [Minggu 02](minggu-02/), [Minggu 03](minggu-03/), [Minggu 04](minggu-04/), dan [Minggu 05](minggu-05/).
