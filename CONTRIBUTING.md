# Panduan Alur Kontribusi (Contributing Guide)

Panduan ini mengatur standar kolaborasi Git, penulisan pesan commit, pembuatan *Pull Request* (PR), dan *peer review* bagi seluruh anggota Kelompok B4 pada repositori **EduSpace (KampusLMS)**.

## 1. Alur Percabangan (Branching Workflow)

Branch `main` dijaga agar selalu stabil, lulus seluruh test, dan siap dideploy ke server produksi Railway. Setiap pekerjaan wajib dilakukan di branch terpisah:

```bash
git switch main
git pull origin main
git switch -c feat/nama-fitur-singkat
```

Konvensi penamaan branch yang disarankan:
- `feat/<modul>-<deskripsi>` — penambahan fitur baru
- `fix/<modul>-<deskripsi>` — perbaikan *bug* atau regresi
- `docs/<topik>` — pembaruan dokumentasi atau laporan
- `test/<modul>` — penambahan atau perapian pengujian otomatis
- `perf/<modul>` — optimasi performa query, cache, atau indeks

## 2. Standar Pesan Commit (Conventional Commits)

Setiap commit harus bersifat **atomik** (satu commit mewakili satu perubahan logis yang utuh) dan mengikuti format **Conventional Commits**:

```text
<tipe>(<scope>): <deskripsi singkat dalam huruf kecil>
```

Contoh yang benar:
- `feat(enrollment): batasi pendaftaran maksimal 50 mahasiswa per request`
- `fix(api): tolak payload pembaruan kosong pada endpoint grade component`
- `perf(assignments): hilangkan query N+1 course pada daftar tugas dosen`
- `test(security): tambah feature test otorisasi unduhan submission`
- `docs(readme): perbarui panduan instalasi lokal dan tabel kontribusi`

Tipe standar yang digunakan: `feat`, `fix`, `docs`, `style`, `refactor`, `perf`, `test`, `build`, `ci`, `chore`, `revert`. Hindari melakukan banyak commit percobaan beruntun di `main`; rapikan di branch kerja terlebih dahulu sebelum membuka PR.

## 3. Pemeriksaan Wajib Sebelum Membuka Pull Request

Sebelum melakukan `git push` dan membuka PR, jalankan pemeriksaan berikut di lokal:

```bash
# 1. Pastikan kompilasi aset Vite berhasil tanpa error
npm run build

# 2. Pastikan seluruh unit & feature test lulus (SQLite in-memory)
php artisan test
```

Pastikan juga:
- Tidak ada `dd()`, `dump()`, `var_dump()`, atau `console.log()` debug yang tertinggal.
- Tidak ada file sensitif (`.env`, kredensial database, `DEMO_PASSWORD` produksi, token API, maupun dump data pribadi) yang ikut ter-*stage* (`git status` dan `git diff`).

## 4. Pembuatan Pull Request & Peer Review

1. Dorong branch ke GitHub: `git push -u origin <nama-branch>`.
2. Buka **Pull Request** dengan target branch `main`.
3. Isi seluruh bagian pada template [`.github/pull_request_template.md`](.github/pull_request_template.md):
   - **Ringkasan Perubahan** & **Alasan/Konteks**
   - **Langkah Pengujian** yang dapat direproduksi oleh reviewer
   - **Checklist Dokumentasi** (termasuk sinkronisasi `docs/api.md` bila menyentuh endpoint API)
   - **Checklist Keamanan & Otorisasi** (Middleware, Policy, `scopeBindings()`, validasi input)
   - **Checklist Performa Query** (bebas N+1 / pelanggaran `preventLazyLoading`)
   - **Transparansi Penggunaan AI** (sebutkan *tool*, bagian yang dibantu, dan verifikasi manual)
4. Tunggu pipeline otomatis **GitHub Actions (`CI`)** selesai dan pastikan berstatus **centang hijau (SUCCESS)**.
5. Minimal satu anggota tim lain melakukan *code review* dan memberikan persetujuan sebelum PR digabungkan (*merge*) ke `main`. Jangan melakukan *force-push* pada branch bersama tanpa koordinasi tim.
