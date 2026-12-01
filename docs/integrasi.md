# Dokumentasi Integrasi KampusLMS — Minggu 15

**Proyek:** KampusLMS / EduSpace
**Kelompok:** B4
**Periode Pengujian:** 1 Desember 2026
**Lingkungan Pengujian:** Railway Production
**URL Aplikasi:** https://kampuslms-kelompok-b4-production-1947.up.railway.app
**Penanggung Jawab Integrasi:** Muhammad Arif Saputra

---

## 1. Tujuan Pengujian

Dokumentasi ini dibuat untuk mencatat hasil pengujian integrasi aplikasi KampusLMS pada Minggu 15. Pengujian bertujuan memastikan bahwa fitur-fitur utama yang dikembangkan oleh setiap anggota kelompok dapat bekerja secara terhubung sesuai alur penggunaan aplikasi.

Pengujian mencakup proses pengelolaan mata kuliah oleh admin, pengelolaan materi dan tugas oleh dosen, pengumpulan tugas oleh mahasiswa, pemberian nilai, pengiriman notifikasi, serta penampilan statistik mata kuliah.

Pengujian dilakukan pada aplikasi yang telah di-deploy ke Railway agar alur aplikasi dapat diperiksa pada lingkungan production.

## 2. Lingkungan Pengujian

Pengujian integrasi dilakukan menggunakan lingkungan berikut:

| Komponen | Keterangan |
|---|---|
| Aplikasi | KampusLMS / EduSpace |
| Framework | Laravel 12 |
| Platform deployment | Railway |
| Database | MySQL Railway |
| Web server | Container Docker |
| Branch integrasi | `feat/week15-integration-arif` |
| Branch utama | `main` |
| Browser | Google Chrome |
| Tanggal pengujian | 1 Desember 2026 |

### 2.1 Verifikasi Continuous Integration

Sebelum pengujian production dilakukan, perubahan integrasi telah melalui Pull Request #179 dengan judul:

`feat: week 15 backend integration and production readiness`

Pull Request tersebut telah mendapatkan persetujuan review dan berhasil di-merge.

Workflow GitHub Actions setelah proses merge juga berhasil dijalankan. Tahapan yang berhasil meliputi:

- Checkout repository.
- Setup PHP dan Node.js.
- Instalasi dependency backend.
- Persiapan environment dan database.
- Build frontend menggunakan Vite.
- Migrasi database.
- Eksekusi automated test.

Hasil tersebut menunjukkan bahwa perubahan dapat melewati pipeline CI yang digunakan oleh repository.

Detail konfigurasi dan pengujian otomatis dijelaskan lebih lanjut pada `docs/ci-testing.md`.

### 2.2 Verifikasi Deployment

Aplikasi berhasil di-deploy pada Railway dengan status deployment berhasil dan service aplikasi berstatus aktif.

Pemeriksaan awal dilakukan dengan membuka URL production. Halaman login berhasil ditampilkan, proses login menggunakan akun admin berhasil dilakukan, dan dashboard admin dapat diakses tanpa error yang terlihat.

Detail konfigurasi deployment dapat dilihat pada `docs/deployment.md`.

## 3. Hasil Pengujian Alur Integrasi

Pengujian dilakukan berdasarkan alur penggunaan utama aplikasi yang melibatkan tiga jenis pengguna, yaitu admin, dosen, dan mahasiswa.

### 3.1 Pengujian Login dan Dashboard Admin

Admin mengakses aplikasi melalui halaman login production menggunakan akun yang telah disediakan.

Hasil pengujian:

- Halaman login berhasil ditampilkan.
- Admin berhasil melakukan autentikasi.
- Admin berhasil diarahkan ke dashboard.
- Dashboard dapat diakses tanpa error yang terlihat.

**Status:** Berhasil.

Bukti pengujian:

- `docs/evidence/week15/login.png`
- `docs/evidence/week15/dashboard admin.png`

### 3.2 Pengujian Pengelolaan Mata Kuliah

Admin melakukan proses pembuatan mata kuliah melalui halaman pengelolaan mata kuliah.

Setelah mata kuliah dibuat, data mata kuliah dapat ditemukan pada halaman daftar mata kuliah.

Hasil pengujian:

- Admin dapat membuat mata kuliah.
- Mata kuliah yang dibuat muncul pada daftar mata kuliah.
- Halaman daftar mata kuliah dapat diakses.

**Status:** Berhasil.

Bukti pengujian:

- `docs/evidence/week15/admin buat matkul.png`
- `docs/evidence/week15/daftar matkul admin.png`

### 3.3 Pengujian Pendaftaran Mahasiswa

Admin melakukan pendaftaran mahasiswa ke mata kuliah yang telah dibuat dengan jumlah 20 mahasiswa sesuai skenario pengujian.

Hasil pengujian:

- Admin dapat melakukan proses pendaftaran mahasiswa.
- Proses pendaftaran dilakukan melalui fitur pengelolaan mahasiswa pada mata kuliah.

**Status:** Berhasil berdasarkan bukti proses pendaftaran.

Bukti pengujian:

- `docs/evidence/week15/admin nugasin 20 mahasiswa.png`

### 3.4 Pengujian Pengelolaan Materi oleh Dosen

Dosen mengakses mata kuliah yang menjadi tanggung jawabnya, kemudian melakukan penambahan materi pembelajaran.

Hasil pengujian:

- Dosen dapat mengakses fitur pengelolaan materi.
- Dosen dapat menambahkan materi pada mata kuliah.

**Status:** Berhasil.

Bukti pengujian:

- `docs/evidence/week15/dosen bikin materi.png`

### 3.5 Pengujian Pembuatan Tugas

Dosen membuat tugas pada mata kuliah yang telah disiapkan dengan tenggat pengumpulan pada hari berikutnya.

Hasil pengujian:

- Dosen dapat membuat tugas.
- Tenggat pengumpulan dapat ditentukan.
- Tugas dibuat dengan tenggat sesuai skenario pengujian.

**Status:** Berhasil.

Bukti pengujian:

- `docs/evidence/week15/dosen bikin tugas tenggat besok.png`

### 3.6 Pengujian Notifikasi Tugas kepada Mahasiswa

Setelah tugas dibuat, dilakukan pemeriksaan notifikasi pada akun mahasiswa.

Hasil pengujian:

- Notifikasi tugas dapat ditemukan pada akun mahasiswa yang diperiksa.
- Pemeriksaan dilakukan menggunakan tiga akun mahasiswa.

**Status:** Berhasil berdasarkan pemeriksaan tiga akun mahasiswa.

Bukti pengujian:

- `docs/evidence/week15/mahasiswa 1 nerima notif.png`
- `docs/evidence/week15/mahasiswa 2 nerima notif.png`
- `docs/evidence/week15/mahasiswa 3 nerima notif.png`

### 3.7 Pengujian Pengumpulan Tugas

Pengujian pengumpulan tugas dilakukan menggunakan skenario yang melibatkan 20 mahasiswa. Berdasarkan tampilan rekap pengumpulan pada aplikasi, diperoleh hasil sebagai berikut:

| Status Pengumpulan | Jumlah Mahasiswa |
|---|---:|
| Mengumpulkan tepat waktu | 15 |
| Mengumpulkan terlambat | 3 |
| Tidak mengumpulkan | 2 |
| **Total** | **20** |

Pada halaman pengumpulan tugas, sistem menampilkan 20 mahasiswa, 18 mahasiswa sudah mengumpulkan, 2 mahasiswa belum mengumpulkan, dan 3 pengumpulan berstatus terlambat. Dengan demikian, jumlah pengumpulan tepat waktu adalah 15 mahasiswa.

**Status:** Berhasil.

Bukti pengujian:

- `docs/evidence/week15/ngumpul 15 terlambat 3 ga ngumpul 2.png`

### 3.8 Pengujian Pemberian Nilai oleh Dosen

Dosen melakukan proses pemberian nilai terhadap submission mahasiswa melalui fitur penilaian.

Hasil pengujian:

- Dosen dapat mengakses fitur penilaian.
- Proses pemberian nilai dapat dilakukan melalui aplikasi.

**Status:** Berhasil.

Bukti pengujian:

- `docs/evidence/week15/dosen ngasih nilai.png`

### 3.9 Pengujian Notifikasi Nilai

Setelah proses penilaian dilakukan, pemeriksaan dilanjutkan pada akun mahasiswa untuk memastikan informasi nilai dapat diterima melalui notifikasi.

Hasil pengujian:

- Notifikasi nilai dapat ditemukan pada akun mahasiswa.
- Informasi nilai dapat dilihat melalui notifikasi yang tersedia.

**Status:** Berhasil.

Bukti pengujian:

- `docs/evidence/week15/nilai masuk ke notif mahasiswa.png`

### 3.10 Pengujian Rekap Nilai Mahasiswa

Mahasiswa mengakses halaman rekap nilai untuk melihat hasil penilaian pada mata kuliah.

Hasil pengujian:

- Halaman rekap nilai dapat diakses.
- Informasi nilai ditampilkan melalui halaman rekap mahasiswa.

**Status:** Berhasil.

Bukti pengujian:

- `docs/evidence/week15/rekap nilai mahasiswa.png`
- `docs/evidence/week15/rekap nilai mhs.png`

### 3.11 Pengujian Statistik Mata Kuliah

Admin mengakses halaman statistik mata kuliah untuk memeriksa informasi terkait aktivitas pembelajaran.

Hasil pengujian:

- Halaman statistik mata kuliah dapat diakses.
- Informasi tugas dan materi dapat ditampilkan pada halaman statistik.

**Status:** Berhasil.

Bukti pengujian:

- `docs/evidence/week15/statistik mata kuliah tugas dan materi masuk.png`

## 4. Ringkasan Hasil Pengujian

Berdasarkan pengujian yang telah dilakukan, fitur utama aplikasi berhasil diperiksa melalui lingkungan production.

| No. | Skenario Pengujian | Hasil |
|---:|---|---|
| 1 | Login admin dan akses dashboard | Berhasil |
| 2 | Pembuatan mata kuliah | Berhasil |
| 3 | Pendaftaran 20 mahasiswa | Berhasil |
| 4 | Penambahan materi oleh dosen | Berhasil |
| 5 | Pembuatan tugas dengan tenggat | Berhasil |
| 6 | Pemeriksaan notifikasi tugas | Berhasil |
| 7 | Pengujian skenario pengumpulan tugas | Berhasil berdasarkan bukti |
| 8 | Pemberian nilai oleh dosen | Berhasil |
| 9 | Pemeriksaan notifikasi nilai | Berhasil |
| 10 | Pemeriksaan rekap nilai mahasiswa | Berhasil |
| 11 | Pemeriksaan statistik mata kuliah | Berhasil |

Pengujian automated test, CI, dan deployment merupakan pemeriksaan terpisah dari pengujian alur fitur secara manual. Hasilnya didokumentasikan pada bagian sebelumnya dan dokumen terkait.

## 5. Temuan dan Penanganan Masalah

Pada proses verifikasi integrasi, beberapa perbaikan backend Minggu 15 telah dilakukan sebelum deployment, antara lain:

1. Pengamanan penghapusan mata kuliah yang masih memiliki relasi akademik.
2. Pengamanan penghapusan assignment melalui API apabila sudah memiliki submission.
3. Penguatan proses pengumpulan dan pengiriman ulang submission melalui API menggunakan transaksi database.
4. Penyesuaian konfigurasi timezone aplikasi menjadi `Asia/Jakarta`.
5. Penyesuaian konfigurasi penghentian queue worker pada Supervisor.

Pengujian regresi untuk perubahan backend tersebut dilakukan melalui automated test.

Detail temuan dan perbaikan teknis dapat dilihat pada `docs/debugging.md`.

Catatan: Status service Railway yang aktif tidak dengan sendirinya membuktikan seluruh proses queue worker berjalan normal. Pemeriksaan khusus worker perlu dilakukan melalui log atau status proses Supervisor.

## 6. Dokumentasi Bukti Pengujian

Seluruh screenshot pengujian integrasi Minggu 15 disimpan dalam direktori:

`docs/evidence/week15/`

Daftar bukti yang disertakan:

| No. | Nama Berkas | Keterangan |
|---:|---|---|
| 1 | `login.png` | Halaman login |
| 2 | `dashboard admin.png` | Dashboard admin |
| 3 | `admin buat matkul.png` | Pembuatan mata kuliah |
| 4 | `daftar matkul admin.png` | Daftar mata kuliah |
| 5 | `admin nugasin 20 mahasiswa.png` | Pendaftaran mahasiswa |
| 6 | `dosen bikin materi.png` | Pembuatan materi |
| 7 | `dosen bikin tugas tenggat besok.png` | Pembuatan tugas |
| 8 | `mahasiswa 1 nerima notif.png` | Notifikasi mahasiswa pertama |
| 9 | `mahasiswa 2 nerima notif.png` | Notifikasi mahasiswa kedua |
| 10 | `mahasiswa 3 nerima notif.png` | Notifikasi mahasiswa ketiga |
| 11 | `ngumpul 15 terlambat 3 ga ngumpul 2.png` | Skenario pengumpulan |
| 12 | `dosen ngasih nilai.png` | Pemberian nilai |
| 13 | `nilai masuk ke notif mahasiswa.png` | Notifikasi nilai |
| 14 | `rekap nilai mahasiswa.png` | Rekap nilai mahasiswa |
| 15 | `rekap nilai mhs.png` | Tampilan rekap nilai tambahan |
| 16 | `statistik mata kuliah tugas dan materi masuk.png` | Statistik mata kuliah |

## 7. Kesimpulan

Berdasarkan hasil pemeriksaan CI, deployment Railway, dan pengujian fitur secara manual, integrasi fitur utama KampusLMS telah berhasil diverifikasi pada lingkungan production.

Alur pengelolaan mata kuliah oleh admin, pengelolaan materi dan tugas oleh dosen, pengumpulan tugas oleh mahasiswa, pemberian nilai, notifikasi, serta rekap dan statistik mata kuliah telah diperiksa dengan bukti screenshot yang disertakan.

Dokumentasi ini menjadi catatan pelaksanaan pengujian integrasi Minggu 15 sekaligus referensi untuk proses evaluasi dan pengembangan selanjutnya.

---

**Penanggung Jawab Integrasi:** Muhammad Arif Saputra
**Kelompok:** B4 — KampusLMS / EduSpace