# Catatan READ Minggu 15: Laudya Aprilia Khoirum

**Nama:** Laudya Aprilia Khoirum  
**NIM:** 10241038  
**Program Studi:** Sistem Informasi

## 1. Fitur yang saya pelajari

Pada kegiatan READ minggu ini, saya mempelajari fitur **Rekap Nilai Admin** yang dibuat oleh Marchelino. Fitur ini membantu admin memantau nilai submission mahasiswa dari berbagai tugas dan mata kuliah.

Berkas utama yang saya baca adalah:

- `app/Http/Controllers/AdminGradeController.php`
- `resources/views/admin/grades/index.blade.php`

Saya juga membaca model `Grade`, `Submission`, `Assignment`, dan `Course` untuk memahami hubungan data yang digunakan oleh halaman ini.

## 2. Alur kerja fitur

Saya memahami alur fitur ini seperti berikut:

1. Admin membuka halaman `/admin/grades`. Rute berada di dalam grup yang menggunakan middleware `auth` dan `role:admin`, jadi pengguna harus login sebagai admin.
2. Method `index()` pada `AdminGradeController` memeriksa izin menggunakan `Gate::authorize('viewAny', Grade::class)`.
3. Controller mengambil data nilai dari model `Grade`, mengurutkannya, dan menyiapkan ringkasan jumlah serta rata-rata nilai.
4. Data tersebut dikirim ke view `admin.grades.index`.
5. View menampilkan ringkasan dan daftar nilai dalam tabel. Jika data cukup banyak, admin dapat berpindah halaman menggunakan pagination.

## 3. Cara controller mengambil data

Controller menggunakan `Grade::with([...])` untuk mengambil nilai sekaligus relasi yang diperlukan:

- `submission.student` untuk mendapatkan submission dan data mahasiswanya.
- `submission.assignment.course` untuk mendapatkan tugas dan mata kuliah.
- `grader` untuk mendapatkan nama pengguna yang memberi nilai.

Saya belajar bahwa pemanggilan `with()` disebut **eager loading**. Cara ini membantu mengurangi query berulang ketika halaman menampilkan banyak nilai. Tanpa eager loading, aplikasi berpotensi meminta data relasi satu per satu untuk setiap baris tabel.

Hubungan data yang saya pahami adalah:

```text
Grade
├── Submission
│   ├── Student (User)
│   └── Assignment
│       └── Course
└── Grader (User)
```

Relasi tersebut didefinisikan di model masing-masing. Contohnya, `Grade` memiliki relasi `submission()` dan `grader()`, sedangkan `Submission` memiliki relasi `student()` dan `assignment()`.

## 4. Pengurutan, pagination, dan ringkasan

Data diurutkan dengan `orderByDesc('graded_at')`, artinya nilai yang baru dinilai ditampilkan lebih dahulu. Lalu `paginate(15)` membatasi tampilan menjadi paling banyak 15 nilai per halaman.

Untuk ringkasan, controller menggunakan:

- `$grades->total()` untuk mengetahui jumlah semua data nilai yang cocok dengan query, bukan hanya jumlah nilai di halaman yang sedang dibuka.
- `Grade::avg('score')` untuk menghitung rata-rata nilai dari seluruh data nilai di database, bukan hanya dari 15 baris pada halaman saat ini.

Saya juga melihat bahwa view mengubah tampilan angka dengan `number_format`. Jumlah nilai ditampilkan sebagai bilangan, rata-rata ditampilkan dengan satu angka desimal, sedangkan nilai pada tabel ditampilkan dengan dua angka desimal.

## 5. Informasi yang ditampilkan pada halaman

Di `resources/views/admin/grades/index.blade.php`, saya menemukan dua kartu ringkasan, yaitu **Submission Dinilai** dan **Rata-rata Nilai**. Di bawahnya ada tabel yang menampilkan:

- nama dan kode mata kuliah;
- judul tugas;
- nama dan NIM/NIP mahasiswa;
- nilai mahasiswa dibandingkan dengan nilai maksimum tugas;
- nama pemberi nilai; dan
- tanggal penilaian.

View menggunakan relasi-relasi yang sudah disiapkan controller untuk mengambil informasi setiap baris. Operator `?->` digunakan agar akses ke relasi yang kosong tidak menyebabkan error. Jika data tertentu tidak ditemukan, halaman menampilkan teks pengganti seperti “Mahasiswa tidak ditemukan” atau tanda “—”. Jika belum ada nilai, tabel menampilkan pesan bahwa belum ada nilai submission yang tersimpan.

Tautan pagination ditampilkan hanya jika data memiliki lebih dari satu halaman. Untuk tampilannya, view menggunakan pagination khusus `vendor.pagination.custom-pagination`.

## 6. Hal yang saya pelajari

Dari membaca fitur ini, saya belajar bahwa:

- **Controller** bertugas memeriksa izin, mengambil data, dan menyiapkan informasi yang dibutuhkan halaman.
- **Model Eloquent** membantu menghubungkan data nilai dengan submission, mahasiswa, tugas, mata kuliah, dan pemberi nilai.
- **Eager loading** berguna untuk mengambil relasi dengan lebih efisien.
- **Pagination** membagi data ke beberapa halaman agar daftar yang panjang lebih mudah dilihat.
- **Aggregate query** seperti `avg()` dapat menghitung ringkasan langsung dari database.
- **Blade** bertugas menampilkan data, format angka, kondisi data kosong, dan tautan pagination.

## 7. Kesimpulan

Menurut pemahaman saya, fitur Rekap Nilai Admin memiliki alur yang cukup jelas: controller mengambil nilai beserta relasinya, kemudian view menampilkan ringkasan dan tabel untuk admin. Fitur ini menjadi contoh yang baik untuk memahami Eloquent, relasi antar-model, eager loading, pengurutan, pagination, dan perhitungan rata-rata.
