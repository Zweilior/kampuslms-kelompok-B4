# Catatan READ Minggu 15: Moh Irsyad Fiqi Ferdiansyah Difa Nanda

**Nama:** Moh Irsyad Fiqi Ferdiansyah Difa Nanda  
**NIM:** 10241042  
**Program Studi:** Sistem Informasi

## 1. Fitur yang saya pelajari

Pada kegiatan READ minggu ini, saya mempelajari fitur **Enrollment Mahasiswa** yang dikerjakan oleh Arif. Fitur ini digunakan admin atau dosen untuk mendaftarkan mahasiswa ke mata kuliah. Setelah terdaftar, mahasiswa dapat mengakses materi, tugas, dan nilai pada mata kuliah tersebut.

Berkas yang saya baca adalah:
- `app/Http/Controllers/CourseEnrollmentController.php`
- `app/Policies/CoursePolicy.php`
- `resources/views/dosen/courses/enrollments.blade.php`
- `routes/web.php`

## 2. Alur kerja fitur

Alur enrollment yang saya pahami adalah sebagai berikut:

1. Dosen membuka halaman enrollment dari mata kuliah yang diampu. Route-nya menggunakan middleware `auth` dan `role:dosen`. Admin mendaftarkan mahasiswa dari halaman detail mata kuliah dengan route yang hanya dapat diakses role admin.
2. Pada halaman dosen, method `dosenIndex()` mengambil daftar mahasiswa yang sudah terdaftar dan daftar mahasiswa yang belum terdaftar. Daftar mahasiswa yang tersedia juga bisa dicari berdasarkan nama, NIM atau email.
3. Halaman `enrollments.blade.php` menampilkan pilihan mahasiswa. Dosen memilih satu atau beberapa mahasiswa, lalu mengirim form enrollment. Admin mengirim pilihan mahasiswa dari halaman detail mata kuliah.
4. Proses pendaftaran diteruskan ke `storeEnrollment()`. Sebelum menyimpan, sistem memeriksa izin menggunakan `Gate::authorize('manageEnrollment', $course)`.
5. Sistem memvalidasi pilihan mahasiswa. Daftar tidak boleh kosong, jumlah pilihan maksimal 50, dan setiap ID harus berasal dari akun dengan role `mahasiswa`.
6. Jika valid, sistem menyimpan relasi mahasiswa dan mata kuliah. Setelah berhasil, pengguna diarahkan kembali ke halaman sebelumnya dengan pesan bahwa mahasiswa berhasil didaftarkan.

## 3. Validasi dan penyimpanan enrollment

Di `storeEnrollment()`, data form divalidasi sebelum dimasukkan ke database. Aturan `Rule::exists('users', 'id')->where('role', 'mahasiswa')` memastikan bahwa ID yang dikirim memang milik akun mahasiswa, bukan akun dosen atau admin. Batas 50 mahasiswa diterapkan agar jumlah data dalam satu permintaan tetap dibatasi.

Relasi mahasiswa dan mata kuliah disimpan menggunakan:

```php
$course->students()->syncWithoutDetaching($enrollments);
```

Saya memahami bahwa `syncWithoutDetaching()` menambahkan mahasiswa yang dipilih tanpa menghapus mahasiswa lain yang sudah terdaftar. Jika mahasiswa yang sama dikirim lagi, relasi enrollment yang sudah ada tidak dibuat menjadi duplikat. Mahasiswa juga tetap bisa terdaftar pada mata kuliah lain.

Hak akses enrollment diatur melalui `CoursePolicy::manageEnrollment()`. Admin boleh mengelola enrollment, sedangkan dosen hanya boleh mengelola enrollment pada mata kuliah yang dia ampu. Mahasiswa tidak memiliki izin untuk mengubah daftar peserta.

## 4. Mengeluarkan mahasiswa dari mata kuliah

Fitur enrollment juga memiliki proses untuk mengeluarkan mahasiswa. Sebelum menghapus relasi, method `destroyEnrollment()` memeriksa izin pengguna dan memastikan akun tersebut adalah mahasiswa yang benar-benar terdaftar pada mata kuliah itu.

Sistem lalu memeriksa apakah mahasiswa masih memiliki riwayat pengumpulan tugas atau nilai akhir pada mata kuliah tersebut. Jika ada, mahasiswa tidak dapat dikeluarkan dan halaman menampilkan pesan error. Jika tidak ada riwayat tersebut, sistem menjalankan `detach()` pada relasi mahasiswa dan mata kuliah.

Proses ini hanya menghapus relasi enrollment, bukan akun mahasiswanya. Test enrollment juga memastikan akun pengguna tetap tersimpan setelah relasi mata kuliah dihapus.

## 5. Hal yang saya pelajari

Dari membaca fitur ini, saya belajar bahwa:

- Middleware membatasi route berdasarkan status login dan role pengguna.
- `Gate` dan `CoursePolicy` digunakan untuk memastikan hanya admin atau dosen pemilik mata kuliah yang dapat mengelola enrollment.
- Validasi tetap diperlukan di server meskipun pilihan mahasiswa sudah ditampilkan melalui halaman.
- `syncWithoutDetaching()` berguna untuk menambah relasi tanpa menghapus relasi yang sudah ada.
- Sebelum menghapus enrollment, sistem perlu memeriksa riwayat tugas dan nilai agar data akademik mahasiswa tetap terjaga.
- `detach()` menghapus hubungan mahasiswa dengan mata kuliah, bukan menghapus data akun mahasiswa.

## 6. Pengujian yang saya baca
`DosenCourseEnrollmentTest` dan `AdminCourseEnrollmentTest` memeriksa beberapa kondisi, di antaranya:

- Dosen pemilik mata kuliah dan admin dapat mendaftarkan mahasiswa.
- Akun yang bukan mahasiswa ditolak oleh validasi.
- Enrollment ganda tidak membuat relasi duplikat.
- Pendaftaran lebih dari 50 mahasiswa sekaligus ditolak.
- Dosen yang bukan pemilik mata kuliah tidak dapat mengubah enrollment.
- Mahasiswa yang memiliki riwayat pengumpulan tugas atau nilai akhir tidak dapat dikeluarkan.
- Mengeluarkan mahasiswa tidak menghapus akun pengguna.

## 7. Kesimpulan

Menurut pemahaman saya, alur Enrollment Mahasiswa dimulai dari pemilihan mahasiswa, dilanjutkan dengan pemeriksaan izin dan validasi data, lalu penyimpanan relasi mahasiswa dengan mata kuliah. Sistem juga menjaga riwayat akademik dengan mencegah mahasiswa dikeluarkan jika masih memiliki submission atau nilai akhir.

Fitur ini membantu saya memahami penggunaan relasi many-to-many, validasi input, Policy, serta perbedaan antara menghapus relasi dan menghapus data pengguna.