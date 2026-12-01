# Catatan READ Minggu 15

**Nama:** Marchelino Senduk Kaunang  
**NIM:** `10241040`  
**Program Studi:** Sistem Informasi

## 1. Fitur yang saya pelajari

Pada kegiatan READ minggu ini, saya membaca dan mempelajari fitur **Dashboard Admin** yang dikerjakan oleh Laudya. Halaman ini menjadi tampilan pertama yang dilihat oleh admin setelah berhasil masuk ke sistem KampusLMS (EduSpace). Fungsinya adalah memberikan gambaran singkat mengenai kondisi data di dalam sistem, mulai dari total seluruh pengguna, jumlah dosen, jumlah mahasiswa, sampai jumlah mata kuliah yang terdaftar, sehingga admin bisa langsung memantaunya tanpa harus membuka menu pengelolaan satu per satu.

Untuk memahami bagaimana fitur ini bekerja dari belakang layar sampai tampil di browser, saya membaca beberapa berkas berikut:

- `routes/web.php`
- `app/Http/Controllers/DashboardController.php`
- `resources/views/admin/dashboard.blade.php`

Selain ketiga file di atas, saya juga sempat mengecek `app/Models/User.php` dan `app/Models/Course.php` karena di dalam controller ada penggunaan *cache* yang ternyata terhubung langsung dengan kedua model tersebut.

## 2. Alur kerja fitur

Dari hasil penelusuran kode, alur kerja fitur Dashboard Admin berjalan cukup ringkas:

1. Admin membuka halaman `/admin/dashboard` (dengan nama rute `admin.dashboard`). Di `routes/web.php`, rute ini diletakkan di dalam grup yang memakai middleware `auth` dan `role:admin`. Artinya, pengguna wajib login terlebih dahulu dan perannya harus `admin`. Kalau belum login akan diarahkan ke halaman login, sedangkan kalau dosen atau mahasiswa mencoba membuka URL ini secara langsung akan ditolak dengan pesan `403 Forbidden`.
2. Permintaan yang lolos pengecekan rute kemudian masuk ke method `adminDashboard()` di `DashboardController`.
3. Di dalam method ini, controller tidak langsung melakukan penghitungan ke database setiap kali halaman di-*refresh*. Controller mengecek dulu apakah data statistik dengan kunci `dashboard:admin:stats` sudah tersimpan di *cache*. Kalau belum ada atau sudah lewat 10 menit, barulah controller menjalankan query untuk menghitung jumlah user dan mata kuliah, lalu menyimpannya ke *cache*.
4. Hasil penghitungan tadi dikemas dalam array `$stats` yang berisi empat data utama (`totalUsers`, `totalLecturers`, `totalStudents`, dan `totalCourses`), lalu dikirim ke view `admin.dashboard`.
5. Terakhir, Blade menerima keempat variabel tersebut, merapikan format angkanya, dan menampilkannya dalam bentuk empat kartu statistik.

## 3. Cara controller mengambil data

Awalnya controller akan memanggil `User::count()` berkali-kali untuk menghitung total user, jumlah dosen, dan jumlah mahasiswa secara terpisah. Ternyata di `DashboardController::adminDashboard()`, penghitungannya digabung menjadi satu query saja supaya lebih hemat:

```php
$userCounts = User::query()
    ->selectRaw('role, COUNT(*) as total')
    ->groupBy('role')
    ->pluck('total', 'role');
```

Kode tersebut meminta database mengelompokkan data di tabel `users` berdasarkan kolom `role`, lalu menghitung jumlah baris di tiap kelompoknya. Hasil dari `pluck('total', 'role')` berupa pasangan nilai seperti `['admin' => 1, 'dosen' => 5, 'mahasiswa' => 40]`. Dari satu hasil query ini, controller langsung mengolah tiga angka sekaligus:

- `totalUsers` didapat dari `$userCounts->sum()`, yaitu menjumlahkan seluruh angka dari semua role yang ada.
- `totalLecturers` mengambil nilai `$userCounts['dosen'] ?? 0`. Penggunaan `?? 0` di sini berfungsi sebagai nilai cadangan supaya kalau belum ada akun dosen sama sekali, hasilnya tetap `0` dan tidak menimbulkan error. - `totalStudents` mengambil nilai `$userCounts['mahasiswa'] ?? 0` dengan cara yang sama.
- Ketiganya juga diubah secara eksplisit menjadi tipe integer memakai `(int)` sebelum dikirim ke view, sementara `totalCourses` diambil langsung lewat `Course::count()`.

Hal lain yang cukup menarik adalah cara fitur ini menjaga agar angka di *cache* tidak ketinggalan zaman. Data statistik disimpan selama 10 menit menggunakan `Cache::remember('dashboard:admin:stats', now()->addMinutes(10), ...)`. Waktu saya cek file model `User` dan `Course`, keduanya ternyata punya *event* `saved` dan `deleted` di dalam method `booted()` yang otomatis memanggil `Cache::forget('dashboard:admin:stats')`. Jadi, setiap kali ada user atau mata kuliah baru yang ditambahkan, diubah, maupun dihapus, *cache* lama langsung dibersihkan dan dashboard akan menghitung ulang angka terbarunya saat dibuka kembali.

## 4. Informasi yang ditampilkan pada halaman

Pada berkas `resources/views/admin/dashboard.blade.php`, tampilan dibungkus dengan komponen `<x-layout title="Dashboard Admin - KampusLMS" active-nav="dashboard">` dan dibagi menjadi dua bagian utama:

- **Bagian Header:** Menampilkan sapaan `Halo, {{ auth()->user()->name }}` sesuai nama admin yang sedang login, ditambah kalimat singkat `"Pantau pengguna dan mata kuliah yang tersimpan di EduSpace."` di bawahnya.
- **Bagian Kartu Statistik:** Menggunakan pengaturan grid Tailwind (`grid-cols-1 sm:grid-cols-2 xl:grid-cols-4`) sehingga susunan kartunya otomatis menyesuaikan lebar layar—mulai dari 1 kolom di HP, 2 kolom di tablet, sampai 4 kolom sejajar di layar laptop atau desktop. Empat kartu yang ditampilkan yaitu:
  - **Total User** (`$totalUsers`) dengan keterangan `"Seluruh akun terdaftar"`.
  - **Total Dosen** (`$totalLecturers`) dengan keterangan `"Akun dengan role dosen"`.
  - **Total Mahasiswa** (`$totalStudents`) dengan keterangan `"Akun dengan role mahasiswa"`.
  - **Mata Kuliah** (`$totalCourses`) dengan keterangan `"Total mata kuliah terdaftar"`.

Di setiap kartu, angkanya tidak langsung dicetak mentah, melainkan dilewatkan dulu ke fungsi `number_format(...)` (contohnya `{{ number_format($totalUsers) }}`). Tujuannya agar kalau datanya sudah mencapai ribuan, angkanya tampil dengan pemisah ribuan sehingga lebih enak dibaca.

## 5. Hal yang saya pelajari

Dari membaca kode fitur Dashboard Admin ini, ada beberapa hal penting yang saya pelajari:

- Menghitung beberapa kategori data dari tabel yang sama tidak harus memakai banyak query `count()` terpisah; memakai `selectRaw()` dan `groupBy()` membuat pengambilan datanya jauh lebih ringkas.
- Menggunakan `Cache::remember()` sangat membantu mengurangi beban query berulang pada halaman dashboard yang sering dibuka, dan memadukannya dengan `Cache::forget()` di dalam *model event* (`saved` dan `deleted`) membuat data di *cache* tetap sinkron setiap kali ada perubahan di database.
- Pembagian tugas antara controller dan Blade terlihat jelas: controller fokus menyiapkan data dan memastikan tipe angkanya rapi, sedangkan Blade fokus mengatur tata letak responsif, ikon, serta format tampilan angka menggunakan `number_format()`.