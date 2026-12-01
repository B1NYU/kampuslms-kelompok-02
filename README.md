# KampusLMS — Kelompok 02

**Aplikasi live:** https://kampuslms-kelompok-02-production.up.railway.app  
**Repositori:** https://github.com/B1NYU/kampuslms-kelompok-02

Sistem manajemen pembelajaran kampus (mata kuliah, materi, tugas, penilaian) dengan tiga peran: admin, dosen, dan mahasiswa. Proyek mata kuliah Pemrograman Web, Laravel 12.

## Anggota

| Nama | NIM | Peran | Bagian yang dikerjakan |
|------|-----|-------|------------------------|
| Baihaqi Abimanyu Toro Putra | 10241014 | System Analyst | - `76c4863` test: close authorization gaps between lecturers and strengthen weak tests<br>- `e2c0f98` feat: Read minggu 13<br>- `65c719b` feat: usercontroller policy<br>- `782f9a5` feat(deploy): jalankan Apache dan queue worker via Supervisor<br>- `9dca0ef` fix(deploy): Dockerfile Railway dengan build Vite<br>- `38858fb` feat(deploy): Dockerfile Railway dengan build Vite<br>- `5eb59f0` perf: performance indexes migration<br>- `ab76eb9` perf: add performance indexes migration<br>- `f5eef2a` perf(database): add performance indexes migration<br>- `5ecc3d4` feat(notification): implement event-driven queue notifications and failed job handles<br>- `9f8f890` feat: password reset<br>- `ff4f209` feat: materials mahasiswa<br>- `764fa39` fix: rest-api-sanctum<br>- `5c047d0` feat: routing, middleware role, dan IDOR<br>- `3d6652b` feat: routing, middleware role, dan IDOR<br>- `9773337` skema database<br>- `c382283` CRUD Matkul<br>- `d1cb93c` update tailwind<br>- `d8b9386` update docs<br>- `c210b40` perbaiki readme<br>- `c2bfe50` update route & views<br>- `8c5b3d1` update docs<br>- `d253873` update all<br>- `168137c` tes<br>- `0be5e4b` update sedikit<br>- `4a29d03` update lagi<br>- `54a0875` update readme nih<br>- `ed25769` update readme lagi<br>- `27352cd` update readme<br>- `8920c1a` chore: update gitignore and readme<br>- `98d947f` first commit |
| Calvin Hidayat Winatajaya | 10241016 | Frontend 1 | - `096bd77` feat: tambah error 419/500 dan seragamkan UI mahasiswa/dosen<br>- `b8cc597` test: tambah test otorisasi dan pemetaan keamanan idor<br>- `798fae2` docs: menambahkan analisis riwayat git dan evaluasi commit minggu 13<br>- `25e078e` feat: implementasi penyesuaian tampilan responsif mobile pada landing page dan dashboard<br>- `4c2818c` feat: implementasi server side pagination menggunakan paginate dan withQueryStrin<br>- `f8412fe` fix: pemisahan kode javascript tampilan ke folder resources/js per role<br>- `94764df` fix: penyempurnaan UI mode mahasiswa dosen dan halaman lupa sandi<br>- `5d866b1` feat: pembaruan antarmuka portal dosen pada kelola mahasiswa unggah materi penilaian dan navbar<br>- `10b1716` fix: penyederhanaan form login general dan penyesuaian tata letak frontend<br>- `8f35395` feat: penyelarasan UI role, navigasi, dan restrukturisasi CSS<br>- `a1393e3` update tampilan 3 mode pengguna<br>- `6326581` update tampilan pengguna ke database<br>- `1a94a94` update 3 mode pengguna<br>- `cf24354` update tampilan<br>- `cf1d28b` update tampilan anggota<br>- `ff5a37f` summary<br>- `92c08c9` Create calvin.png<br>- `a3b64bf` Create minggu-01-Calvin-Hidayat-Winatajaya.md<br>- `7aeb5fd` Create calvin-4.png<br>- `8447c30` Create calvin-3.png<br>- `079c54e` Create calvin-2.png<br>- `17d74a5` Create calvin-1.png<br>- `540bfed` Update README.md<br>- `5048901` update readme<br>- `5d782a7` update Readme<br>- `92a0766` update REAd<br>- `2e10c4c` update REAd<br>- `d3e1d80` update README<br>- `23da0b6` update README |
| Clara Uenike Meylan Langi | 10241018 | Frontend 2 | - `3718fae` fix: seimbangkan tata letak navbar admin agar menu tidak bertabrakan dengan profil<br>- `99652d7` style: hapus tombol ganda pada empty state data kosong admin materi dan assignment<br>- `62a4c0d` feat: rapikan empty state, istilah, dan alert pada sisi admin dan auth<br>- `bf1c6e4` chore: rapikan .env.example sesuai stack KampusLMS<br>- `eb1f661` style: rapikan format kode PHP dengan Laravel Pint<br>- `52bfc4d` fix: seragamkan zona waktu WITA dan hapus berkas view/css mati<br>- `8d60f49` index on test/keamanan-baris-7-12: f21c22a Merge pull request #119 from B1NYU/feat/validasi-deadline-materi-ci<br>- `6835261` test(keamanan): lengkapi feature test dan pemetaan baris 7-12 keamanan.md<br>- `6d3ff9e` docs(week-13): tambahkan laporan evaluasi riwayat Git Clara (10241018)<br>- `f04f956` chore: hapus file catatan checkpoint dari repository<br>- `1da5d6d` refactor: migrasi styling portal dosen dan halaman bersama ke tailwind css murni<br>- `882c94c` refactor: migrasi styling portal mahasiswa dan navbar ke tailwind css murni<br>- `5466f99` refactor: migrasi halaman portal admin dan rekap nilai ke tailwind css murni<br>- `a65c69f` feat: implement tailwind admin dashboard and navbar<br>- `4234d9d` chore: ignore week 9 check point files<br>- `401b55c` chore: abaikan file uts-minggu-8.md dari repository<br>- `8f01d75` fix: perbaiki variabel submissions di AssignmentController, otorisasi StoreCourseRequest, dan tambah docs keamanan<br>- `b059db6` refactor(admin): convert CRUD forms to modal dialogs and expand tables to full-width<br>- `bae14de` style(navbar): gunakan safe route check untuk rute admin.nilai |
| Desta Rifqi Aunur Rahman | 10241020 | Backend 1 | - `73983f1` docs: tambah laporan minggu 15 (READ) pemahaman fitur notifikasi<br>- `501e0bf` perbaiki: ubah versi PHP di CI menjadi 8.4<br>- `48e6629` perbaiki: ubah versi PHP di CI menjadi 8.4<br>- `c531706` feat: tambah aturan tenggat tugas, perbaiki validasi materi, dan atur CI<br>- `5c7e1ac` fix(rekap): perbaiki agregat statistik kelas, tambah test paginasi dan docs/debugging.md<br>- `f1cda6c` fix(attendance): tingkatkan keamanan kode presensi, optimasi performa query, dan satukan logika verifikasi<br>- `04fa9bd` docs(week-13): tambahkan laporan evaluasi riwayat Git Desta (10241020)<br>- `b8a5d6d` fix: perbaiki case sensitivity Linux, validasi session tugas, dan aktifkan test di CI<br>- `82232c7` feat: complete week 12 deployment setup, deployment docs, and fix Mahasiswa PSR-4 casing<br>- `b56bc25` refactor(admin): gabungkan query dashboard dari ±22 menjadi ±9<br>- `30a3c9e` perf(week-11): optimize rekap nilai queries, add N+1 guard, and cleanup env calls<br>- `83041e3` feat(attendance): implementasi fitur presensi kelas berbasis kode unik dengan batas masa berlaku<br>- `9f28623` feat(week9): implement secure file management, storage cleanup, and timezone config<br>- `9d321f1` feat(authz): add test-authz script and fix policy null-checks<br>- `d4f5ec6` Feat: CRUD Membuat Tugas Admin<br>- `27e4b5d` feat: implement full CRUD materials for admin and dosen roles<br>- `2eee149` Update api.php<br>- `636fb24` Create test_api_auth.sh<br>- `4f6a14d` Update composer.lock<br>- `f01e98b` Update composer.json<br>- `76fef48` Update StoreCourseRequest.php<br>- `743c4bd` Update EnsureUserHasRole.php<br>- `5e4ad55` Update AuthController.php<br>- `1e12519` Update AssignmentController.php<br>- `ab0da66` docs: minggu 4 & minggu 5<br>- `b82905f` Update web.php<br>- `61c9884` Create MahasiswaCourseController.php<br>- `143ee0b` Delete CourseController.php<br>- `af4b9ac` Create AdminCourseController.php<br>- `c36c136` Update ERD and foreign key behavior analysis<br>- `ab2ae2f` Update Read Kelompok 2 Pemrograman Web content<br>- `2341dc6` Add files via upload<br>- `12a7cb7` Add files via upload<br>- `5cd3866` Create 0001_01_01_000009_create_notifications_table.php<br>- `4dbd798` Create 0001_01_01_000008_create_grades_table.php<br>- `d030de7` Create 0001_01_01_000007_create_submissions_table.php<br>- `f064a80` Create 0001_01_01_000006_create_assignments_table.php<br>- `b025424` Create 0001_01_01_000005_create_materials_table.php<br>- `46d48e5` Create 0001_01_01_000004_create_course_user_table.php<br>- `494f719` Create 0001_01_01_000003_create_courses_table.php<br>- `d31604a` Update 0001_01_01_000000_create_users_table.php<br>- `d5a36d6` Update web.php<br>- `07994a5` Update web.php<br>- `7bc1308` Update documentation for Laravel application structure<br>- `178465f` Add files via upload<br>- `ba955c1` Add files via upload<br>- `e7e9407` Update README.md<br>- `fdc1daa` Update README.md |
| Devina Dian Saputri | 10241022 | Backend 2 | - `d353896` docs: laporan minggu 15 memahami fitur anggota lain<br>- `8aaa12c` docs: perbarui deployment (supervisord, sandi demo) dan performa (temuan 2-4, build 8)<br>- `bcdfb13` refactor(routes): hapus rute admin.pendaftaran ganda, ganti closure dan view()->file dashboard<br>- `80850ea` perf(mahasiswa): kurangi query presensi di detail mata kuliah, tambah test jumlah query<br>- `97fbfcc` fix(docker): pindahkan startup ke start.sh, hapus || true, jalankan DemoAccountSeeder<br>- `91610bd` fix(seeder): DemoAccountSeeder mengganti sandi akun demo dari variabel lingkungan<br>- `38c4121` fix(migrasi): drop unique nim_nip di down() migrasi users + test rollback<br>- `317c598` fix(rekap-nilai): pisahkan logika rekap nilai ke RekapNilaiService<br>- `b72bc28` fix: pusatkan logika enroll dan unenroll beserta invalidasi cache di Course<br>- `eeea3a8` fix: batasi fallback MK dosen dan cache daftar MK di DosenDashboardStats<br>- `ec8e7f5` fix: paginasi pendaftaran di level query dan pindahkan filter MK aktif ke controller (temuan 1 dan 2 review PR #67)<br>- `3a4f1d1` docs: tambah jawaban READ riwayat git<br>- `f94b723` docs: tambah pull request template<br>- `308abfb` fix: lengkapi kontrak API 15 endpoint dan perbaiki docs/keamanan.md<br>- `a4b4774` docs: add production deployment documentation and update authz test script<br>- `cfad1d3` fix: add storage:link to composer scripts for railway deployment<br>- `0141fb9` refactor(course): optimize queries and link weekly materials/assignments in student view<br>- `a31cdf5` feat(dosen): implement dashboard caching, cache invalidation, and performance documentation<br>- `61ba4fa` feat: implementasi halaman notifikasi, rekap nilai, alur penilaian, dan penambahan test feature<br>- `bb09fb3` fix: implement missing authorization policies in blade views and add github ci<br>- `d1e91fd` feat: add authorization policies for blade views and github actions CI workflow<br>- `ddc5b96` feat(auth): implement policies, form requests, and role-based query filtering<br>- `707493b` fix: perbaiki integrasi database pada halaman pendaftaran MK admin<br>- `39c780e` fix: perbaiki integrasi database pada fitur penilaian dan mahasiswa dosen<br>- `d4c633d` fix: perbaiki fungsionalitas CRUD materi dosen<br>- `73ef7f4` Create api.php<br>- `a5dcbb2` Create api.md<br>- `e43bd89` Create 2026_10_06_050705_create_personal_access_tokens_table.php<br>- `18a0e8e` Create sanctum.php<br>- `4fd8909` Update composer.lock<br>- `99ad745` Update composer.json<br>- `1468d5d` Update app.php<br>- `7d34858` Update User.php<br>- `8867c47` Update Course.php<br>- `155dafc` Create UserSummaryResource.php<br>- `da8b58d` Create CourseResource.php<br>- `86ea34b` Create CourseCollection.php<br>- `cbae91d` Create AssignmentResource.php<br>- `ffbe1e8` Create AssignmentCollection.php<br>- `de0d5d5` Create ApiCollection.php<br>- `1c02561` Create CourseController.php<br>- `cdc34f2` Create AuthController.php<br>- `187336e` Create AssignmentController.php<br>- `64b84d6` Update web.php<br>- `8cef4e2` Update mahasiswa.dashboard.blade.php<br>- `783a645` Update show.blade.php<br>- `90d9a16` Update index.blade.php<br>- `7c99eec` Update layout.blade.php<br>- `c09423c` Update User.php<br>- `4010d12` Update web.php<br>- `52c29c6` Update tugas.blade.php<br>- `9d518c5` Update AssignmentController.php<br>- `8d25986` index on css-dashboard-dosen: a7241e5 Merge pull request #45 from B1NYU/feat/admin-course-prg-and-nav-notif<br>- `b577d52` update request validasi~<br>- `5b31da1` Update navbar-admin.blade.php<br>- `7430df5` Update admin.matkul.blade.php<br>- `de17605` Update AdminCourseController.php<br>- `58d5ff5` Create UpdateCourseRequest.php<br>- `05bcb9d` Create StoreCourseRequest.php<br>- `7c09bdf` Update CourseController.php<br>- `b5a8d6a` Update web.php<br>- `298d98c` Update DatabaseSeeder.php<br>- `89f8a4c` Update 2026_09_14_010700_create_notifications_table.php<br>- `1e399bf` Update 2026_09_14_010600_create_grades_table.php<br>- `c33a19f` Update 2026_09_14_010500_create_submissions_table.php<br>- `63a6389` Update 2026_09_14_010400_create_assignments_table.php<br>- `6c73d34` Update 2026_09_14_010300_create_materials_table.php<br>- `c2f3f9c` Update 2026_09_14_010200_create_course_user_table.php<br>- `6bccfaa` Update 2026_09_14_010100_create_courses_table.php<br>- `94cc7fb` Update 2026_09_14_010000_add_role_and_softdeletes_to_users_table.php<br>- `c4b7c57` Update 0001_01_01_000002_create_jobs_table.php<br>- `d789e07` Update 0001_01_01_000001_create_cache_table.php<br>- `a42d5a4` Update User.php<br>- `7d16a57` Update Submission.php<br>- `db934cf` Update Material.php<br>- `5b108a3` Update Grade.php<br>- `e9a0db5` Update Course.php<br>- `6a81ebf` Update Assignment.php<br>- `459a29b` Delete CourseController.php<br>- `e41094c` Update UserController.php<br>- `b35c9c4` Update CourseController.php<br>- `515233b` Update User.php<br>- `f4eb114` Create Submission.php<br>- `7d5522c` Create Material.php<br>- `f6c9b8b` Create Grade.php<br>- `653d3dc` Create Course.php<br>- `2e68b52` Create Assignment.php<br>- `c48d7aa` Update CourseController.php<br>- `f9cbec1` Create CourseController.php<br>- `5c2baa8` Create minggu-01-Devina Dian Saputri.md<br>- `ed9e0e8` Create Devina4.png<br>- `d32a647` Create Devina3-3.png<br>- `746f9e4` Create Devina3-2.png<br>- `175ad07` Create Devina3-1.png<br>- `c538529` Create Devina4.png<br>- `5644575` Create Devina3-3.png<br>- `59e9968` Create Devina3-2.png<br>- `4bc1904` Create minggu-01-Devina Dian Saputri.md<br>- `ac23a0f` Create Devina3-1.png<br>- `3f6ef85` Update README.md<br>- `c84f7c9` Update README.md<br>- `5767486` Update README.md |


## Fitur

### Wajib
- **F1 Autentikasi & role:** login/logout, reset kata sandi, middleware `role` untuk admin, dosen, mahasiswa
- **F2 Manajemen pengguna:** admin CRUD pengguna dan menetapkan role
- **F3 Mata kuliah:** admin CRUD mata kuliah dan menugaskan dosen
- **F4 Enrollment:** mendaftarkan mahasiswa ke mata kuliah; mahasiswa hanya melihat mata kuliah yang diikutinya
- **F5 Materi:** unggah PDF/PPTX atau tautan; unduh lewat controller dengan pemeriksaan Policy
- **F6 Tugas:** deadline, pengumpulan berkas, status belum/terkumpul/terlambat, opsi `allow_late`
- **F7 Penilaian:** nilai dan feedback; mahasiswa hanya melihat nilainya sendiri
- **F8 Rekap nilai:** per mata kuliah (dosen) dan per mahasiswa
- **F9 Notifikasi:** in-app saat tugas baru dan nilai keluar, diproses lewat queue
- **F10 Dashboard:** ringkasan sesuai role
- **REST API v1** dengan Sanctum, kontrak di `docs/api.md`

### Diferensiasi: Presensi kelas berbasis kode
Dosen membuka sesi presensi dengan kode yang punya masa berlaku; mahasiswa terdaftar mengisi kode untuk mencatat kehadiran.

## Teknologi
Laravel 12, PHP 8.4 (produksi), MySQL, Blade (server-rendered) dengan Vite, queue/cache/session berbasis database, PHPUnit, Docker + Apache + Supervisor di Railway.

## Instalasi lokal

Kebutuhan: PHP 8.2 atau lebih baru (ekstensi `pdo_mysql`, `mbstring`, `zip`, `fileinfo`), Composer, Node.js 22, MySQL.

```bash
git clone https://github.com/B1NYU/kampuslms-kelompok-02.git
cd kampuslms-kelompok-02

composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate
# buat database kosong bernama "kampuslms", lalu sesuaikan DB_* di .env

php artisan migrate:fresh --seed
php artisan serve                  # terminal 1
php artisan queue:work             # terminal 2, WAJIB untuk notifikasi
```

Alternatif satu perintah untuk pengembangan: `composer run dev` (server, queue, log, Vite).

## Akun demo

| Peran | Email |
|-------|-------|
| Admin | `admin@kampuslms.test` |
| Dosen | `dosen@kampuslms.test` |
| Mahasiswa | `mahasiswa@kampuslms.test` |

- **Lokal:** setelah `migrate:fresh --seed`, kata sandi ketiganya `password`.
- **Produksi:** kata sandi diganti oleh `DemoAccountSeeder` dari variabel Railway dan diberikan terpisah kepada dosen pengampu (lihat `docs/deployment.md` bagian 7).

## Queue dan notifikasi

Pengiriman notifikasi berjalan di latar lewat queue, bukan di dalam request dosen.

```
Dosen menerbitkan tugas ──► Event AssignmentPublished ──► Listener (queued)
                                      └─► 1 job notifikasi per mahasiswa ──► tabel notifications
Dosen menyimpan nilai  ──► Event SubmissionGraded     ──► Listener (queued) ──► job notifikasi nilai
```

- **Worker wajib berjalan.** Tanpa `php artisan queue:work`, job hanya menumpuk di tabel `jobs` dan tidak ada pesan error.
- Setiap Listener dan Notification memakai `$tries = 3`, `$backoff = [10, 60]`, dan `failed()` yang menulis log. Job yang gagal masuk tabel `failed_jobs` (`php artisan queue:failed`, `queue:retry all`).
- Lonceng di navbar memanggil `GET /notifikasi/ringkas` tiap 30 detik. Halaman daftar notifikasi dan tombol tandai dibaca tersedia.
- Payload notifikasi hanya berisi ID, judul, dan tautan; skor dan feedback tidak disimpan di tabel `notifications`.
- Setelah mengubah Listener atau Notification, jalankan `php artisan queue:restart`.
- Di produksi worker dijaga Supervisor di dalam container yang sama.

## Menjalankan test

```bash
php artisan test
```

`phpunit.xml` memakai SQLite in-memory dan `QUEUE_CONNECTION=sync`. CI GitHub Actions menjalankan `migrate:fresh --seed`, seluruh test, dan Pint pada setiap push dan Pull Request ke `main`.

## Deployment

Aplikasi berjalan di Railway (Dockerfile PHP 8.4 + Apache, MySQL Railway, worker lewat Supervisor). Langkah, variabel lingkungan, bukti keamanan, dan kendala ada di [`docs/deployment.md`](docs/deployment.md).

## Struktur dokumentasi

- [`docs/api.md`](docs/api.md): kontrak API
- [`docs/keamanan.md`](docs/keamanan.md): titik rawan IDOR dan penanganannya
- [`docs/performa.md`](docs/performa.md): pengukuran sebelum/sesudah
- [`docs/deployment.md`](docs/deployment.md): langkah dan kendala
- [`docs/debugging.md`](docs/debugging.md): bug yang ditemui
- [`docs/integrasi.md`](docs/integrasi.md): hasil uji alur penuh di produksi
- `docs/minggu-XX-*.md`: catatan latihan mingguan per anggota
