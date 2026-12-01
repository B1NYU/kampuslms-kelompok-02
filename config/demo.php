<?php

/*
|--------------------------------------------------------------------------
| Kata sandi akun demo (dipakai DemoAccountSeeder)
|--------------------------------------------------------------------------
|
| env() HANYA boleh dipanggil di berkas config/ seperti ini. Setelah
| `php artisan config:cache`, berkas .env tidak dibaca lagi, jadi kode lain
| harus memakai config('demo.accounts'), bukan env('DEMO_...').
|
| Nilainya diisi di Railway > Variables (BUKAN di repo):
|   DEMO_ADMIN_PASSWORD, DEMO_DOSEN_PASSWORD, DEMO_MAHASISWA_PASSWORD
|
*/

return [

    // email akun demo => kata sandi baru dari variabel lingkungan
    'accounts' => [
        'admin@kampuslms.test'     => env('DEMO_ADMIN_PASSWORD'),
        'dosen@kampuslms.test'     => env('DEMO_DOSEN_PASSWORD'),
        'mahasiswa@kampuslms.test' => env('DEMO_MAHASISWA_PASSWORD'),
    ],

    // Panjang minimum kata sandi produksi. "password" (9 karakter) otomatis ditolak.
    'min_length' => 12,

];
