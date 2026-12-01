# Indeks Dokumentasi Proyek EduSpace (KampusLMS — Kelompok B4)

Dokumentasi ini menghimpun laporan akhir proyek, kontrak REST API, pengujian dan CI, keamanan, performa, debugging, deployment produksi, serta arsip pembelajaran mingguan seluruh anggota Kelompok B4.

## Dokumen Utama Proyek

| Dokumen | Ringkasan Isi |
| :--- | :--- |
| [Laporan Akhir Proyek](laporan-akhir.md) | Dokumen final gabungan 10 bab: pendahuluan, analisis kebutuhan, perancangan (ERD, arsitektur, route, API), implementasi, pengujian, keamanan, deployment, refleksi kelompok, pembagian kontribusi, dan lampiran bukti. |
| [Kontrak REST API v1](api.md) | Spesifikasi endpoint `/api/v1`, autentikasi token Laravel Sanctum, pembatasan laju (*rate limiting*), format respons JSON Resource, dan matriks hak akses. |
| [Keamanan & Pemetaan IDOR](keamanan.md) | Pemetaan 55 titik akses parameter objek, mekanisme pertahanan berlapis (*Middleware*, `scopeBindings`, *Policy*, dan query terfilter), serta status pengujian keamanan. |
| [Pengukuran & Optimasi Performa](performa.md) | Metodologi dan hasil pengukuran sebelum/sesudah optimisasi pada 14 halaman (`perf:measure` & Debugbar), pembuktian `EXPLAIN` indeks database, *caching*, dan paginasi. |
| [Deployment Produksi](deployment.md) | Rancangan *multi-stage* Docker, orkestrasi Supervisor (`serve` + `queue:work`), konfigurasi Railway & MySQL, riwayat kendala deployment, dan hasil uji API produksi. |
| [Debugging & Perbaikan Regresi](debugging.md) | Analisis akar masalah, dampak, perbaikan kode/transaksi database, dan pengujian regresi pada temuan Minggu 14 dan Minggu 15. |
| [CI & Pengujian Otomatis](ci-testing.md) | Konfigurasi GitHub Actions `.github/workflows/ci.yml`, isolasi pengujian SQLite *in-memory*, hasil run CI terbaru, dan panduan eksekusi test. |
| [Hasil Verifikasi Pra-Review](hasil-verifikasi-pra-review.md) | Catatan lingkungan uji lokal, eksekusi PHPUnit pra-review, serta rujukan pengujian skrip API/otorisasi. |

## Arsip Pembelajaran Mingguan (Minggu 1–5)

Folder berikut memuat catatan individu dan kelompok pada tahap fondasi arsitektur web, skema database, validasi form, dan autentikasi/otorisasi awal:

- [Minggu 01 — Fondasi HTTP, Routing, dan Blade](minggu-01/)
- [Minggu 02 — Controller, Request, dan Tampilan Dasar](minggu-02/)
- [Minggu 03 — Skema Database, ERD, dan Relasi Eloquent](minggu-03/) (termasuk [READ Kelompok B4](minggu-03/minggu-03-kelompok-04.md))
- [Minggu 04 — Validasi Form, CSRF, dan Keamanan Input](minggu-04/)
- [Minggu 05 — Autentikasi, Middleware Role, dan Pemetaan Route](minggu-05/)

## Catatan Analisis Riwayat Git & Refleksi Individu (Minggu 13)

Catatan berikut menjadi salah satu sumber evaluasi objektif dalam penyusunan bagian Pembagian Kerja dan Refleksi Kelompok pada Laporan Akhir:

- [Muhammad Arif Saputra (10241044)](minggu-13-arif.md)
- [Marchelino Senduk Kaunang (10241040)](minggu-13-marchelino.md)
- [Laudya Aprilia Khoirum (10241038)](minggu-13-laudya.md)
- [Moh. Irsyad Fiqi Ferdiansyah Difa Nanda (10241042)](minggu-13-irsyad.md)
