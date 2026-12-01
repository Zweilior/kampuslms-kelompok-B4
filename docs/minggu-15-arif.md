# Dokumentasi READ Minggu 15 — Arif

**Proyek:** KampusLMS / EduSpace
**Kelompok:** B4
**Nama:** Arif
**Kegiatan:** READ — Mempelajari Kode Anggota Kelompok Lain
**Rekan Belajar:** Irsyad
**Fitur yang Dipelajari:** Manajemen Materi Admin

## 1. Tujuan Kegiatan

Kegiatan READ Minggu 15 bertujuan untuk memahami kode program yang dikembangkan oleh anggota kelompok lain. Melalui kegiatan ini, setiap anggota diharapkan mampu menjelaskan fungsi, alur kerja, serta implementasi fitur yang sebelumnya tidak dikerjakan secara langsung.

Pada kegiatan ini, saya mempelajari fitur Manajemen Materi Admin yang dikembangkan oleh Irsyad.

## 2. Fitur yang Dipelajari

Fitur yang dipelajari adalah **Manajemen Materi Admin**, yaitu fitur yang digunakan oleh administrator untuk mengelola materi pembelajaran dalam sistem KampusLMS.

Fitur ini mencakup beberapa operasi utama:

- Menampilkan daftar materi.
- Menambahkan materi baru.
- Mengedit materi yang sudah tersedia.
- Menghapus materi.
- Melakukan pencarian dan penyaringan materi berdasarkan mata kuliah.
- Mengelola materi dalam bentuk file maupun tautan.

## 3. File Program yang Dipelajari

| File | Fungsi |
|---|---|
| `resources/views/admin/materials/index.blade.php` | Menampilkan daftar materi, pencarian, filter, dan tindakan pengelolaan materi. |
| `resources/views/admin/materials/form.blade.php` | Menampilkan form tambah dan edit materi. |
| `app/Http/Controllers/MaterialController.php` | Menangani proses pengambilan data, penambahan, pembaruan, dan penghapusan materi. |
| `routes/web.php` | Mendefinisikan route untuk operasi Manajemen Materi Admin. |

## 4. Hasil Pembelajaran

### 4.1 Menampilkan Daftar Materi

Halaman daftar materi menggunakan `index.blade.php`. Halaman ini menampilkan informasi materi seperti mata kuliah, judul, jenis materi, pengunggah, tanggal, dan tindakan yang dapat dilakukan administrator.

Halaman ini juga menyediakan fitur pencarian dan filter berdasarkan mata kuliah untuk memudahkan administrator menemukan materi tertentu.

### 4.2 Menambahkan Materi

Proses penambahan materi menggunakan dua bagian utama, yaitu `adminCreate()` dan `adminStore()`.

- `adminCreate()` menyiapkan data mata kuliah dan menampilkan halaman form tambah materi.
- `adminStore()` memproses data yang dikirimkan melalui form, mulai dari mencari mata kuliah berdasarkan ID, memeriksa hak akses, melakukan validasi, hingga menyimpan materi baru ke database.

Jika materi berupa file, sistem juga menyimpan file beserta metadata yang diperlukan. Setelah berhasil, administrator diarahkan kembali ke halaman daftar materi dengan notifikasi keberhasilan.

Form menggunakan atribut enctype="multipart/form-data" agar browser dapat mengirimkan file yang diunggah bersama data form ke server

### 4.3 Mengedit Materi

Proses pembaruan materi ditangani oleh `adminUpdate()`.

Sistem terlebih dahulu memeriksa hak akses pengguna, kemudian melakukan validasi terhadap data yang dikirimkan. Data yang lolos validasi dimasukkan ke objek materi menggunakan `fill()` dan disimpan melalui `save()`.

Sistem juga menangani perubahan file, termasuk menyimpan file baru dan menghapus file lama apabila sudah tidak digunakan.

Proses tambah dan edit menggunakan file Blade yang sama, yaitu form.blade.php. Penggunaan satu form bertujuan mengurangi duplikasi kode dengan menyesuaikan action dan method form berdasarkan kondisi data materi yang sedang dikelola.

### 4.4 Menghapus Materi

Proses penghapusan materi ditangani oleh `adminDestroy()`.

Sebelum menghapus materi, sistem melakukan pemeriksaan hak akses menggunakan `Gate::authorize('delete', $material)`. Jika pengguna tidak memiliki izin, permintaan akan ditolak dengan respons 403 Forbidden.

Jika diizinkan, sistem menjalankan proses penghapusan menggunakan `$material->delete()` dan mengarahkan administrator kembali ke halaman daftar materi dengan notifikasi keberhasilan.

Pemeriksaan hak akses tetap dilakukan pada sisi backend agar pengguna yang tidak berwenang tidak dapat menghapus materi hanya dengan mengakses endpoint secara langsung.

### 4.5 Pemahaman HTTP Method

Dalam mempelajari fitur ini, saya juga memahami penggunaan HTTP method:

- **GET:** Mengambil atau menampilkan data materi.
- **POST:** Mengirimkan data untuk menambahkan materi baru.
- **PUT:** Memperbarui data materi yang sudah tersedia.
- **DELETE:** Menghapus materi dari sistem.

Saya juga memahami bahwa HTML form secara native hanya mendukung GET dan POST. Oleh karena itu, Laravel menggunakan method spoofing melalui `@method('PUT')` dan `@method('DELETE')` untuk menangani kedua metode tersebut.

## 5. Pemahaman Alur Kerja Fitur

Secara keseluruhan, fitur Manajemen Materi Admin bekerja melalui hubungan antara Route, Controller, dan Blade View.

Route menerima request dari pengguna dan meneruskannya ke method yang sesuai pada `MaterialController`. Controller kemudian memproses request, melakukan pemeriksaan hak akses dan validasi, serta berinteraksi dengan model untuk mengelola data materi. Setelah proses selesai, sistem mengembalikan tampilan atau mengarahkan pengguna ke halaman yang sesuai.

Melalui kegiatan ini, saya memahami bahwa pengelolaan materi tidak hanya melibatkan operasi CRUD, tetapi juga membutuhkan validasi input, pengelolaan file, serta pemeriksaan hak akses untuk menjaga keamanan sistem.

## 6. Pertanyaan yang Belum Terjawab

Tidak terdapat pertanyaan yang belum terjawab selama kegiatan pembelajaran. Materi dapat dipahami dengan baik melalui penjelasan rekan kelompok dan pemahaman terhadap struktur kode yang digunakan.

Sebelumnya, saya juga pernah terlibat dalam pemeriksaan pull request anggota kelompok sehingga sudah memiliki gambaran awal mengenai beberapa fitur yang dikembangkan oleh anggota lain.

## 7. Kesimpulan

Kegiatan READ Minggu 15 memberikan pemahaman mengenai implementasi fitur Manajemen Materi Admin yang dikembangkan oleh anggota kelompok lain. Saya dapat memahami hubungan antara Route, Controller, dan Blade View, serta proses CRUD, validasi data, pengelolaan file, dan pemeriksaan hak akses.

Hasil pembelajaran ini menambah pemahaman terhadap sistem KampusLMS secara keseluruhan dan membantu saya mengenali implementasi fitur di luar bagian yang sebelumnya saya kerjakan.
