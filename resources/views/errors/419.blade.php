@include('errors.layout', [
    'statusCode' => '419',
    'pageTitle' => 'Sesi Kedaluwarsa',
    'heading' => 'Sesi Halaman Telah Berakhir',
    'message' => 'Sesi halaman dapat berakhir atau token keamanan tidak lagi valid. Silakan masuk kembali, lalu buka ulang halaman yang ingin Anda gunakan. Data formulir yang belum dikirim mungkin tidak tersimpan.',
    'primaryUrl' => route('login'),
    'primaryLabel' => 'Masuk Kembali',
])
