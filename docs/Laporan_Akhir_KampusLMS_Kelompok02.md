# KampusLMS - Kelompok 02

**Link website:** https://kampuslms-kelompok-02-production.up.railway.app/

## Anggota

| Nama | NIM |
|---|---|
| Baihaqi Abimanyu Toro Putra | 10241014 |
| Calvin Hidayat Winatajaya | 10241016 |
| Clara Uenike Meylan Langi | 10241018 |
| Desta Rifqi Aunur Rahman | 10241020 |
| Devina Dian Saputri | 10241022 |

---

## BAB 1 PENDAHULUAN

### Latar Belakang

Proses pembelajaran di perguruan tinggi membutuhkan platform terpusat untuk mengelola materi perkuliahan, penugasan, pengumpulan berkas jawaban, presensi kehadiran berbasis sesi, hingga rekapitulasi penilaian secara terstruktur. Pengelolaan manual atau tersebar di berbagai platform sering menimbulkan kendala seperti inkonsistensi hak akses antar-peran, potensi manipulasi pengumpulan tugas melewati batas waktu (deadline), keterlambatan notifikasi akademik, serta minimnya antarmuka pemrograman aplikasi (REST API) untuk integrasi klien eksternal maupun aplikasi seluler. Untuk menjawab kebutuhan tersebut, dikembangkan KampusLMS, sebuah aplikasi web dan REST API berbasis Laravel 12 yang dirancang dengan standar keamanan otorisasi berlapis, performa kueri teroptimasi, serta kesiapan deployment berbasis kontainer.

### Tujuan

1. Membangun sistem manajemen pembelajaran (LMS) terpadu yang mendukung tiga peran pengguna utama (Admin, Dosen, dan Mahasiswa) dengan pemisahan hak akses yang ketat.
2. Menyediakan layanan REST API v1 berbasis token (Laravel Sanctum) lengkap dengan dokumentasi kontrak endpoint untuk kebutuhan integrasi eksternal.
3. Menerapkan mekanisme keamanan berlapis guna mencegah kerentanan Insecure Direct Object Reference (IDOR), Mass Assignment, Cross-Site Scripting (XSS), serta kebocoran berkas privat.
4. Mengoptimalkan performa basis data melalui eager loading, pengindeksan kolom strategis (database indexing), paginasi, dan caching statistik dasbor.
5. Menyiapkan alur pengujian otomatis (Feature Test) dan kesiapan deployment produksi menggunakan Docker dan Apache.

### Ruang Lingkup

Ruang lingkup pengembangan KampusLMS mencakup:

1. **Modul Autentikasi & Manajemen Akun:** Login berbasis sesi web, login/logout token REST API v1, lupa dan reset kata sandi via email, serta pembaruan kata sandi mandiri.
2. **Modul Administrasi (Admin):** Manajemen pengguna (Admin, Dosen, Mahasiswa) dengan soft deletes, manajemen mata kuliah, pendaftaran/penempatan mahasiswa ke mata kuliah, serta pengelolaan terpusat materi, tugas, dan nilai.
3. **Modul Perkuliahan Dosen:** Pengelolaan materi perkuliahan per pertemuan/sesi, pembuatan tugas dan tenggat waktu, penilaian dan umpan balik pengumpulan mahasiswa, pengelolaan sesi presensi berbasis token/kode, serta rekapitulasi nilai.
4. **Modul Pembelajaran Mahasiswa:** Akses daftar mata kuliah dan anggota kelas, pengunduhan materi, pengumpulan berkas tugas dengan validasi tenggat waktu, pengisian presensi mandiri, pantauan rekap nilai, dan pusat notifikasi akademik.
5. **Modul Non-Fungsional:** REST API v1 (`/api/v1`), sistem notifikasi berbasis Event-Listener (`AssignmentPublished`, `SubmissionGraded`), optimasi indeks basis data, dan konfigurasi kontainerisasi Docker.

---

## BAB 2 ANALISIS KEBUTUHAN

### Peran

KampusLMS punya tiga peran. Setiap peran hanya boleh mengakses fitur miliknya.

| Peran | Yang Bisa Dilakukan | Yang Tidak Boleh |
|---|---|---|
| **Admin** | Mengelola pengguna (tambah, ubah, nonaktifkan, atur role), mata kuliah (dan menugaskan dosen), mendaftarkan mahasiswa ke mata kuliah, mengelola materi dan tugas secara terpusat, melihat dashboard | Memberikan nilai pada submission dari mahasiswa, hanya bisa memantau saja |
| **Dosen** | Mengunggah materi per pertemuan, membuat tugas dengan tenggat, menilai pengumpulan dan memberi feedback, membuka sesi presensi, melihat rekap nilai, mengelola mahasiswa di kelasnya | Mengakses kelas dosen lain, membuka halaman admin, mengubah role |
| **Mahasiswa** | Melihat mata kuliah yang diikuti dan anggota kelas, mengunduh materi, mengumpulkan tugas, mengisi presensi, melihat nilai sendiri, membaca notifikasi | Melihat tugas yang masih draft, melihat berkas atau nilai mahasiswa lain, mengakses mata kuliah yang tidak diikuti |

### Fitur

**1. Fitur Wajib**

- **F1 Autentikasi dan role:** login/logout, lupa dan reset kata sandi lewat email, ubah kata sandi sendiri, middleware `role` untuk admin, dosen, mahasiswa.
- **F2 Manajemen pengguna:** admin menambah, mengubah, dan menonaktifkan pengguna (soft delete) serta menetapkan role.
- **F3 Mata kuliah:** admin mengelola mata kuliah dan menugaskan dosen pengampu.
- **F4 Enrollment:** mahasiswa didaftarkan ke mata kuliah dan hanya melihat mata kuliah yang diikutinya.
- **F5 Materi:** unggah PDF/PPT/PPTX/DOCX atau tautan, per pertemuan. Unduh lewat controller dengan pemeriksaan Policy.
- **F6 Tugas:** tenggat waktu, pengumpulan berkas, status belum / terkumpul / terlambat, opsi `allow_late` (boleh terlambat atau tidak).
- **F7 Penilaian:** dosen memberi nilai dan feedback. Mahasiswa hanya melihat nilainya sendiri.
- **F8 Rekap nilai:** per mata kuliah (dosen) dan per mahasiswa.
- **F9 Notifikasi:** pemberitahuan di dalam aplikasi saat ada tugas baru dan saat nilai keluar, diproses lewat antrean (queue).
- **F10 Dashboard:** ringkasan sesuai peran.

**2. Fitur Tambahan**

- **REST API v1** berbasis token Laravel Sanctum, 15 endpoint, kontraknya ada di `docs/api.md`.
- **Presensi berbasis kode (diferensiasi):** dosen membuka sesi presensi dengan kode unik yang punya masa berlaku. Mahasiswa terdaftar memasukkan kode untuk tercatat hadir. Dosen juga bisa mengubah status manual (hadir, izin, sakit, alpa).

### Batasan

1. Satu mahasiswa hanya bisa mengumpulkan satu kali per tugas (dijaga oleh aturan unik di database).
2. Jika tenggat sudah lewat dan `allow_late` dimatikan, pengumpulan ditolak. Jika `allow_late` aktif, pengumpulan diterima dan ditandai `is_late`.
3. Tugas berstatus draft tidak terlihat oleh mahasiswa.
4. Tugas yang sudah punya pengumpulan tidak bisa dihapus.
5. Status mata kuliah (`draft`, `active`, `archived`) memengaruhi aksi: misalnya dosen hanya bisa menilai pada mata kuliah `active`.
6. Berkas tugas: PDF, DOC, DOCX, ZIP, TXT, maksimal 10 MB. Berkas materi: PDF, PPT, PPTX, DOCX, maksimal 20 MB.
7. Token API berlaku 12 jam. Login API dibatasi 5 percobaan per menit, endpoint lain 60 permintaan per menit.
8. Zona waktu aplikasi: WITA (Asia/Makassar).
9. Notifikasi hanya berjalan jika queue worker menyala.

---

## BAB 3 PERANCANGAN

### ERD

<img src = "image/erd02.jpeg">

a. **Relasi inti:** satu dosen mengampu banyak mata kuliah. Mahasiswa dan mata kuliah berhubungan banyak-ke-banyak lewat `course_user`. Satu mata kuliah punya banyak materi, tugas, dan sesi presensi. Satu tugas punya banyak pengumpulan, dan satu pengumpulan punya paling banyak satu nilai.

b. **Perilaku saat data dihapus (foreign key):** dosen yang masih mengampu mata kuliah tidak bisa dihapus permanen (`restrictOnDelete`). Menghapus mata kuliah ikut menghapus materi, tugas, pendaftaran, dan sesi presensinya (`cascadeOnDelete`). Pengguna tidak dihapus sungguhan, melainkan di-soft delete agar riwayatnya tetap ada.

### Struktur Route

Route web dikelompokkan menurut peran, sehingga pembatasan akses terlihat jelas dari URL-nya.

| Kelompok | Prefix | Pembatas | Contoh |
|---|---|---|---|
| Publik | `/`, `/login`, `/lupa-sandi`, `/reset-sandi/{token}` | `guest`, `throttle:5,1` pada kirim tautan dan reset | Halaman login |
| Semua yang login | `/notifikasi`, `/logout` | `auth` | Lonceng notifikasi |
| Mahasiswa | `/mahasiswa/...` | `role:mahasiswa` | Dashboard, mata kuliah, presensi, nilai, kumpul tugas |
| Dosen | `/dosen/...` | `role:dosen` | Materi, tugas, penilaian, rekap, presensi, kelola mahasiswa |
| Admin | `/admin/...` | `role:admin` | Pengguna, mata kuliah, materi, tugas, nilai, pendaftaran |
| Bersama | `/assignments/{id}`, `/submissions/{id}` | `role:mahasiswa,dosen,admin` + Policy di controller | Detail tugas dan pengumpulan |

### Kontrak API

Base URL: `/api/v1`. Autentikasi memakai Bearer token dari `POST /auth/login`. Format sukses `{ data: ... }` (koleksi ditambah `meta` untuk paginasi), format gagal selalu JSON `{ message: ... }`.

| Method | Endpoint | Siapa | Sukses |
|---|---|---|---|
| POST | `/auth/login` | Publik (5/menit) | 200 |
| POST | `/auth/logout` | Login | 200 |
| GET | `/me` | Login | 200 |
| GET | `/courses` | Login (isi sesuai peran) | 200 |
| GET | `/courses/{course}` | Dosen pengampu, mahasiswa terdaftar, admin | 200 |
| GET | `/courses/{course}/assignments` | Dosen pengampu, mahasiswa terdaftar, admin | 200 |
| GET | `/courses/{course}/materials` | Dosen pengampu, mahasiswa terdaftar, admin | 200 |
| POST | `/assignments` | Admin atau dosen pengampu | 201 |
| PUT/PATCH | `/assignments/{assignment}` | Admin atau dosen pengampu | 200 |
| DELETE | `/assignments/{assignment}` | Admin atau dosen pengampu | 204 |
| GET | `/assignments/{assignment}/submissions` | Dosen pengampu | 200 |
| POST | `/assignments/{assignment}/submissions` | Mahasiswa terdaftar | 201 |
| PUT | `/submissions/{submission}/grade` | Dosen pengampu (mata kuliah active) | 201/200 |
| GET | `/notifications` | Login (milik sendiri) | 200 |
| POST | `/notifications/{id}/read` | Login (milik sendiri) | 200 |

Arti kode status: **401** token tidak ada atau tidak valid, **403** sudah login tetapi tidak berhak, **404** data tidak ada (notifikasi orang lain juga 404 supaya keberadaan ID tidak bocor), **409** tugas sudah punya pengumpulan sehingga tidak bisa dihapus, **422** validasi gagal, **429** terlalu banyak permintaan. Pemeriksaan hak akses (403) selalu dilakukan sebelum validasi (422).

---

## BAB 4 IMPLEMENTASI

### Teknologi

| Bagian | Pilihan |
|---|---|
| Backend | Laravel 12, PHP 8.4 (produksi) |
| Tampilan | Blade (dirender di server), Tailwind CSS, Vite, JavaScript dipisah per peran di `resources/js` |
| Database | MySQL (produksi dan lokal), SQLite in-memory untuk test |
| API | Laravel Sanctum |
| Antrean, cache, sesi | Driver `database` |
| Test | PHPUnit (Feature Test), GitHub Actions untuk CI |
| Deploy | Docker (PHP 8.4 + Apache + Supervisor) di Railway |

### Arsitektur

Kode disusun supaya tiap bagian punya satu tugas:

1. **Controller** menerima request dan memanggil logika. Dipisah per peran (`Admin/`, `Dosen/`, `Mahasiswa/`, `Api/V1/`).
2. **Form Request** memeriksa input (misalnya `StoreSubmissionRequest`, `GradeSubmissionRequest`).
3. **Policy** memutuskan siapa boleh melakukan apa pada data tertentu (`CoursePolicy`, `AssignmentPolicy`, `SubmissionPolicy`, dan lainnya).
4. **API Resource** menentukan field apa saja yang boleh keluar lewat API.
5. **Event dan Listener** mengirim notifikasi di latar belakang (`AssignmentPublished`, `SubmissionGraded`).
6. **Support class** menyimpan logika hitungan yang dipakai bersama (`RekapNilaiService`, `DosenDashboardStats`).

Alur notifikasi: dosen menerbitkan tugas, event `AssignmentPublished` dikirim, listener masuk antrean, lalu satu job dibuat untuk tiap mahasiswa dan hasilnya masuk tabel `notifications`. Alur yang sama berlaku saat nilai disimpan (`SubmissionGraded`).

### Keputusan Penting beserta Alasannya

| Keputusan | Alasan |
|---|---|
| Akses dicek berlapis: login, role, Policy, lalu validasi input | Middleware role saja tidak cukup. Dosen A masih bisa menyentuh data dosen B kalau tidak ada pemeriksaan per data (celah IDOR). Policy menutup celah itu. |
| Berkas materi dan tugas disimpan di disk privat dan diunduh lewat controller | URL berkas tidak bisa ditebak lalu dibuka langsung. Setiap unduhan diperiksa Policy dulu. |
| Notifikasi lewat Event-Listener dan queue | Dosen tidak perlu menunggu ratusan notifikasi terkirim. Kode pengiriman ditulis sekali dan dipakai oleh halaman dosen, admin, dan API. |
| Listener dan notifikasi dicoba ulang 3 kali (`$tries = 3`) dan mencatat log jika gagal | Kegagalan sesaat tidak membuat notifikasi hilang, dan kegagalan tetap terlihat di `failed_jobs`. |
| `user_id` pengumpul selalu diambil dari akun yang login | Input dari form tidak dipercaya, sehingga identitas pengumpul tidak bisa dipalsukan. |
| Perhitungan rekap nilai dipisah ke `RekapNilaiService` | Ditemukan bug: kartu statistik berubah mengikuti halaman paginasi (lihat Bug #3 di `docs/debugging.md`). Memisahkan hitungan dari tampilan menyelesaikannya. |
| Statistik dashboard dosen di-cache 10 menit, tetapi nilai, status pengumpulan, dan notifikasi sengaja tidak di-cache | Angka kartu boleh terlambat beberapa menit. Nilai dan tenggat tidak boleh basi karena langsung merugikan mahasiswa. |
| Index database ditambah (5 index) dan paginasi 10 data per halaman | Mempercepat query yang paling sering dipakai. Hasilnya dibuktikan dengan EXPLAIN. |
| `Model::preventLazyLoading` aktif di luar produksi | Query berulang (N+1) langsung memunculkan error saat pengembangan, bukan baru ketahuan setelah lambat. |
| Queue, cache, dan sesi memakai driver `database` | Lebih sederhana karena tidak perlu layanan tambahan seperti Redis. Konsekuensinya setiap pembacaan cache adalah satu query. |
| Worker queue dijalankan di container yang sama lewat Supervisor | Tidak perlu service terpisah di Railway, dan worker otomatis dihidupkan ulang kalau mati. |
| Kata sandi akun demo tidak ditulis di repo, diatur lewat variabel Railway oleh `DemoAccountSeeder` | Kata sandi tidak bocor di repositori publik. Jika variabel kosong atau kurang dari 12 karakter, startup berhenti dengan pesan jelas. |
| Tidak memakai `env()` di luar folder `config/` | Supaya aplikasi tetap berjalan benar setelah `config:cache` di produksi. |

---

## BAB 5 PENGUJIAN

### Daftar Test

| Berkas test | Yang Diuji |
|---|---|
| `AuthAndRoleTest`, `AdminUserGuardTest` | Login, pembatasan role, pencegahan eskalasi role menjadi admin |
| `IdorTest` | Mahasiswa dan dosen tidak bisa mengintip atau mengubah data milik orang lain |
| `OtorisasiAntarDosenTest` | Dosen A ditolak (403) saat menyentuh kelas, tugas, dan nilai dosen B, dan data terbukti tidak berubah |
| `MahasiswaMateriTugasTest` | Unduh materi dan berkas, pengumpulan tugas oleh mahasiswa |
| `SubmissionDeadlineTest` | Aturan tenggat dan `allow_late` (web dan API) |
| `ApiV1Test`, `ApiV1EndpointBaruTest` | Seluruh endpoint API: status, format, otorisasi, validasi |
| `NotifikasiTest` | Notifikasi tugas dan nilai, tidak ada skor di payload, hanya milik sendiri |
| `AttendanceTest` | Sesi presensi, kode, masa berlaku |
| `KataSandiTest` | Lupa, reset, dan ubah kata sandi |
| `DashboardDosenCacheTest` | Hitungan benar, cache terbentuk dan dibersihkan, angka Perlu dinilai selalu segar |
| `RekapNilaiPaginasiTest` | Kartu statistik konsisten di semua halaman |
| `MahasiswaDetailQueryCountTest` | Jumlah query tetap walau data bertambah |
| `MigrationRollbackTest` | Semua migrasi bisa di-rollback dan dijalankan ulang |

Hasil akhir `php artisan test`: **225 passed (861 assertions)**. Keluaran lengkap ada di BAB 10 Lampiran.

### Pengujian di Produksi

- Skrip otorisasi `scripts/test-authz.sh` dijalankan ke situs live. Hasilnya semua lolos: mahasiswa ditolak (403) saat membuka data mahasiswa lain, dosen ditolak saat menyentuh kelas dosen lain atau halaman admin, admin berhasil (200).
- Uji alur penuh (`docs/integrasi.md`) dengan 20 akun mahasiswa: admin membuat mata kuliah, dosen membuat tugas, notifikasi sampai ke semua mahasiswa, 15 mengumpulkan tepat waktu, 3 terlambat, 2 tidak mengumpulkan, dosen menilai semua, mahasiswa menerima notifikasi nilai. Semua langkah dan pemeriksaan silang lulus.
- Uji dari HP (Chrome Android, 10 November 2026): login, dashboard, unggah tugas, lonceng notifikasi, dan tabel lebar tampil benar.
- Temuan dari uji produksi: tugas baru yang dibuat admin tidak terlihat di daftar karena urutan tampilan membuat tugas masuk halaman terakhir. Diperbaiki dengan mengurutkan dari yang terbaru.

---

## BAB 6 KEAMANAN

### Pertahanan Berlapis

Setiap request melewati empat lapisan pemeriksaan:

1. **Autentikasi:** apakah pengguna sudah login (middleware `auth` atau token Sanctum).
2. **Peran:** apakah role-nya boleh masuk ke modul itu (`role:admin`, `role:dosen`, `role:mahasiswa`).
3. **Otorisasi data:** apakah data spesifik itu miliknya (Policy dan Gate). Lapisan inilah yang mencegah IDOR.
4. **Integritas input:** hanya field yang sudah divalidasi yang dipakai (Form Request).

### Titik Rawan dan Penanganannya

| Ancaman | Penjelasan Singkat | Penanganan |
|---|---|---|
| **IDOR** (Insecure Direct Object Reference) | Mengganti angka ID di URL untuk melihat atau mengubah data orang lain | Policy pada setiap objek. 12 titik rawan terpetakan di `docs/keamanan.md`, masing-masing punya test. Hasil yang diharapkan: 403. |
| **Eskalasi hak akses** | Mahasiswa atau dosen mencoba mengubah role menjadi admin | Middleware `role:admin`, `UserPolicy`, dan `Gate::authorize('changeRole')`. Diuji di `AdminUserGuardTest`. |
| **Mass Assignment** | Menyisipkan field tambahan (misalnya `user_id` korban) di form | Semua model memakai `$fillable`. Controller memakai `validated()` dan mengisi `user_id` dari akun yang login, bukan dari input. |
| **XSS** (Cross-Site Scripting) | Menyisipkan skrip lewat teks yang ditampilkan | Blade `{{ }}` otomatis meng-escape. Tempat yang memakai `{!! !!}` (instruksi tugas, feedback, dashboard admin) selalu membungkus data dengan `e()` terlebih dahulu. |
| **Kebocoran berkas privat** | Mengunduh berkas tugas atau materi lewat URL langsung | Berkas disimpan di disk privat, bukan di `/storage`. Unduhan lewat controller yang memanggil Policy. |
| **Unggahan berbahaya** | Mengunggah berkas dengan ekstensi menyamar | Validasi `mimes` (cek isi berkas) dan `extensions` (cek nama), plus batas ukuran. |
| **Tebak kata sandi** | Mencoba banyak kombinasi login | Login API 5 per menit per IP, ditambah pembatas per identitas dan IP. Kirim tautan reset dan reset sandi dibatasi 5 per menit. Pesan error login sama untuk akun tidak ada maupun sandi salah, supaya akun tidak bisa ditebak. |
| **Kebocoran data lewat API** | Field sensitif ikut terkirim | API Resource bertindak sebagai daftar putih. `password`, `remember_token`, dan `file_path` tidak pernah keluar. |
| **Kebocoran data lewat notifikasi** | Nilai terbaca dari isi notifikasi | Notifikasi hanya berisi ID, judul, dan tautan. Nilai dan feedback tidak disimpan di tabel `notifications`. |
| **Pengumpulan melewati tenggat** | Mengirim tugas setelah deadline | Dicek di `SubmissionPolicy` dengan aturan `allow_late`, berlaku untuk web dan API. |
| **Berkas sensitif server** | `.env` atau log terunduh | Document root Apache diarahkan ke `public/`. Diuji di produksi: `/.env`, `/storage/logs/laravel.log`, dan `/composer.json` semuanya 404. |

### Keamanan di Produksi

- `APP_DEBUG=false`, `APP_ENV=production`, dan cookie sesi aman (`SESSION_SECURE_COOKIE=true`).
- HTTP otomatis dialihkan ke HTTPS (301). Database hanya diakses lewat jaringan privat Railway.
- Kata sandi akun demo tidak ada di repo dan diatur lewat variabel lingkungan.
- Skrip `scripts/test-authz.sh` dijalankan ke situs live dan semua lolos: mahasiswa ditolak (403) saat membuka data mahasiswa lain, dosen ditolak saat menyentuh kelas dosen lain atau halaman admin, admin berhasil (200).

---

## BAB 7 DEPLOYMENT

### Arsitektur Server

Aplikasi berjalan di **Railway** sebagai satu container Docker.

| Komponen | Nilai |
|---|---|
| Image | `php:8.4-apache` (aset Vite dibuild di tahap pertama dengan Node 22) |
| Web server | Apache, document root `public/` |
| Proses di container | Apache dan `queue:work`, dijaga Supervisor (dihidupkan ulang otomatis bila mati) |
| Database | MySQL Railway |
| Queue, sesi, cache | Driver `database` |
| HTTPS | Otomatis dari Railway |
| Port | 8080 |

Alur startup container: `docker/start.sh` menjalankan `migrate --force` dan `DemoAccountSeeder`, lalu menyerahkan proses ke Supervisor. Jika migrasi atau seeder gagal, container berhenti dan penyebabnya muncul di Deploy Logs, jadi kegagalan tidak lagi tersembunyi.

### Langkah Deployment

1. Siapkan `Dockerfile`, buat project Railway, lalu tambahkan service MySQL.
2. Hubungkan repo GitHub (branch `main`, Auto Deploy aktif).
3. Generate Domain terlebih dahulu, baru isi variabel lingkungan (termasuk `APP_URL`).
4. Deploy pertama dengan `FRESH_SEED=true`, lalu **hapus variabel itu** karena jika terus aktif akan menghapus semua data.
5. Deploy ulang cukup dengan `git push origin main`.

### Kendala yang Dihadapi

| Kendala | Penyebab | Perbaikan |
|---|---|---|
| Deploy pertama crash | `APP_URL` memakai domain Railway yang belum dibuat | Generate Domain dulu, baru isi `APP_URL` |
| Error 500 di halaman materi | Route unduh materi admin menunjuk ke controller yang salah | Diarahkan ke `MaterialController` |
| Unggahan besar gagal padahal batas aplikasi 20 MB | Batas bawaan PHP di image hanya 2 MB | Menaikkan `upload_max_filesize` dan `post_max_size` di Dockerfile. Berkas sekitar 15 MB berhasil diunggah |
| `composer install` gagal | Image PHP 8.3, padahal butuh 8.4 | Memakai `FROM php:8.4-apache` |
| 404 di semua halaman selain `/` | `.htaccess` tidak terbaca | Mengaktifkan `mod_rewrite` dan `AllowOverride All` |
| Error nama folder yang hanya muncul di Linux | Windows tidak membedakan huruf besar-kecil, Linux membedakan | Penamaan folder disamakan (misalnya `Mahasiswa`) |
| Tugas baru dari admin tidak tampil di daftar | Urutan data membuat tugas baru jatuh ke halaman terakhir | Urutan diubah ke yang terbaru lebih dulu |

---

## BAB 8 REFLEKSI

### Berhasil

- **Otorisasi berlapis terbukti bekerja.** Semua titik rawan IDOR punya test, dan uji di situs live lolos semua.
- **Perbaikan performa terukur.** Dashboard dosen turun dari 69 model menjadi 2 model yang dimuat, dan index terbukti terpakai lewat EXPLAIN.
- **Notifikasi tidak membebani dosen** karena berjalan di antrean dan worker dijaga Supervisor.
- **Aplikasi live dan teruji penuh**, termasuk alur dengan 20 mahasiswa dan uji dari HP.
- **Kami belajar menguji kualitas test**, bukan hanya membuat test hijau. Hasil akhirnya 225 test lulus.

### Tidak Berjalan Mulus

- Test awal terlihat lengkap tetapi lemah: 29 dari 54 titik otorisasi bisa dihapus tanpa ada test yang gagal.
- Beberapa bug baru muncul di produksi, bukan di laptop: urutan data admin (data lokal sedikit, produksi banyak), huruf besar-kecil nama folder di Linux, dan route yang salah controller.
- Dugaan awal soal N+1 pada halaman detail mata kuliah ternyata salah. Setelah diukur, jumlah query memang tetap.
- `APP_KEY` sempat ikut ke repo publik dan harus diganti.
- CI baru dikerjakan di minggu-minggu akhir, sehingga banyak masalah menumpuk di akhir.

### Akan Dilakukan Berbeda

- Menyiapkan CI sejak minggu pertama.
- Menulis test jalur ditolak bersamaan dengan fitur, bukan setelahnya.
- Menguji dengan data banyak sejak awal agar masalah paginasi dan urutan cepat terlihat.
- Tidak menaruh kunci atau kata sandi di repo, dan memasang Railway Volume untuk berkas sejak awal.

---

## BAB 9 PEMBAGIAN KERJA

| Nama | NIM | Peran | Kontribusi |
|---|---|---|---|
| Baihaqi Abimanyu Toro Putra | 10241014 | System Analyst | Skema database, routing dan middleware role, pemetaan IDOR, REST API Sanctum, reset kata sandi, notifikasi event-queue, migrasi index performa, Dockerfile dan Supervisor, test otorisasi antar dosen, policy pada UserController |
| Calvin Hidayat Winatajaya | 10241016 | Frontend 1 | Tampilan tiga peran (admin, dosen, mahasiswa), tampilan responsif HP, paginasi sisi server, pemisahan JavaScript per peran, halaman error 419 dan 500, test otorisasi |
| Clara Uenike Meylan Langi | 10241018 | Frontend 2 | Migrasi styling ke Tailwind, form admin berbentuk modal, empty state dan alert, perbaikan navbar, penyeragaman zona waktu WITA, Pint, `.env.example`, test keamanan |
| Desta Rifqi Aunur Rahman | 10241020 | Backend 1 | CRUD materi dan tugas admin, presensi berbasis kode, skrip `test-authz`, optimasi query rekap dan dashboard admin, setup deployment, CI, aturan tenggat tugas, perbaikan rekap nilai |
| Devina Dian Saputri | 10241022 | Backend 2 | Model dan migrasi awal, API v1 awal, Policy dan Form Request, cache dashboard dosen, notifikasi dan rekap nilai, dokumen performa, `DemoAccountSeeder`, test jumlah query, uji integrasi |

---

## BAB 10 LAMPIRAN

### Hasil Test

```text
Tests:    225 passed (861 assertions)
Duration: 76.08s
```

### Bukti Lainnya

Repositori: https://github.com/B1NYU/kampuslms-kelompok-02

| Lampiran | Bukti di Repo |
|---|---|
| Daftar titik rawan IDOR | `docs/keamanan.md` |
| EXPLAIN index dan angka performa (Debugbar) | `docs/performa.md` |
| Hasil `test-authz.sh` di produksi | `docs/deployment.md`, bagian Uji otorisasi |
| Bukti `.env` dan log tidak bisa diakses (404) | `docs/deployment.md`, bagian Bukti Keamanan |
| Uji alur penuh 20 mahasiswa dan uji dari HP | `docs/integrasi.md` dan `docs/deployment.md` |
| Daftar bug dan perbaikannya | `docs/debugging.md` |
| Kontrak API lengkap | `docs/api.md` |
| Skrip uji | `scripts/test-authz.sh`, `scripts/test-api.sh` |