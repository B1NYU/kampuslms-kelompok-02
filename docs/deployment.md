# Dokumentasi Deployment — KampusLMS Kelompok 02

**Aplikasi live:** https://kampuslms-kelompok-02-production.up.railway.app      
**Repositori:** https://github.com/B1NYU/kampuslms-kelompok-02          
**Tanggal deployment dan uji:** 10 November 2026  
**Terakhir diperbarui:** 1 Desember 2026 (worker lewat supervisord, seeder kata sandi demo, startup `docker/start.sh`)

---

## 1. Spesifikasi

Aplikasi berjalan di **Railway.app** sebagai container Docker (Apache, bukan Nginx).

| Komponen | Produksi | Lokal |
|---|---|---|
| Platform | Railway (edge `sin1`) | Laptop Windows |
| Image | `php:8.4-apache` | - |
| PHP | 8.4.27 | 8.5.10 |
| Laravel | 12.x | 12.68.0 |
| Web server | Apache (document root `public/`) | Laragon |
| Database | MySQL Railway | MySQL |
| Queue, session, cache | `database` | `database` |
| Mode | `production`, `APP_DEBUG=false` | `local`, debug aktif |
| HTTPS | Otomatis dari Railway | tidak ada |

---

## 2. Langkah Deployment dari Nol

Rincian dan tangkapan layar ada di `PANDUAN_DEPLOY_RAILWAY.md`. Ringkasannya:

1. Siapkan `Dockerfile` di akar repo (PHP 8.4 + Apache, document root `public/`, izin `storage`, batas upload).
2. Buat project di Railway, login dengan GitHub.
3. Tambahkan service **MySQL**.
4. Hubungkan repo GitHub, branch `main`, aktifkan Auto Deploy.
5. **Generate Domain** (Settings → Networking, port `8080`).
6. Isi **Variables** (tabel di bawah). Domain harus dibuat dulu karena `APP_URL` bergantung padanya.
7. Deploy pertama pada database kosong: tambahkan `FRESH_SEED=true`, deploy, lalu **hapus variabel itu** (lihat bagian 7 untuk alasannya). Migrasi, seed, dan penggantian kata sandi demo dijalankan oleh `docker/start.sh`.
8. Buka situs, login dengan akun demo, uji fitur.

Variabel utama (nilai rahasia tidak ditulis di sini):

| Variabel | Nilai |
|---|---|
| `APP_ENV` / `APP_DEBUG` | `production` / `false` |
| `APP_KEY` | dibuat dengan `php artisan key:generate --show`, hanya di Railway Variables |
| `APP_URL` | `https://${{RAILWAY_PUBLIC_DOMAIN}}` |
| `DB_*` | referensi `${{MySQL.MYSQLHOST}}`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, `MYSQLPASSWORD` |
| `SESSION_DRIVER` / `QUEUE_CONNECTION` | `database` |
| `SESSION_SECURE_COOKIE` | `true` |
| `LOG_CHANNEL` | `stderr` |
| `DEMO_ADMIN_PASSWORD`, `DEMO_DOSEN_PASSWORD`, `DEMO_MAHASISWA_PASSWORD` | kata sandi akun demo, minimal 12 karakter, **wajib terisi** (bagian 7) |
| `FRESH_SEED` / `RUN_SEED` | hanya sementara, `true` untuk deploy pertama (bagian 7), lalu dihapus |

---

## 3. Deploy Ulang

1. Perbaiki kode di lokal, lalu `git push origin main`.
2. Railway otomatis membangun ulang image. Saat container start, `docker/start.sh` menjalankan `migrate --force` dan `DemoAccountSeeder`. Kalau salah satunya gagal, container berhenti dan penyebabnya tampil di Deploy Logs.
3. Cek **Deploy Logs**, cari baris berawalan `[start]`, pastikan tidak ada error, lalu buka situsnya.

Manual tanpa push: `Ctrl + K`, ketik `redeploy`, Enter.

Railway membangun container baru dari `Dockerfile`, sehingga `git pull`, `composer install`, dan mode maintenance dari `deploy.sh` versi VPS tidak diperlukan.
Skrip `./scripts/deploy.sh` yang dijalankan di terminal lokal berfungsi untuk otomatisasi pemeliharaan, pembaruan dependensi composer, build aset frontend via Vite, hingga membersihkan *cache* konfigurasi sebelum perubahan didorong ke repositori. File skrip ini berada di dalam direktori `scripts/` pada repositori.

---

## 4. Membaca Log

`APP_DEBUG` tidak pernah dinyalakan di produksi. Penyebab error dicari lewat:

- **Build Logs**: Service → Deployments → Build Logs (error `composer install` atau Docker).
- **Deploy Logs**: Service → Deployments → Deploy Logs (Apache, hasil migrasi, error Laravel bila `LOG_CHANNEL=stderr`).

---

## 5. Bukti Keamanan

Diuji 10 November 2026, pukul 14:38 GMT, dari PowerShell dengan `curl.exe -I`.

| URL | Hasil | Arti |
|---|---|---|
| `/.env` | 404 | Aman |
| `/storage/logs/laravel.log` | 404 | Aman |
| `/composer.json` | 404 | Aman |
| `http://...` | 301 ke `https://...` | HTTP dialihkan ke HTTPS |

Ketiga berkas sensitif memberi 404 karena document root Apache adalah `public/`, sehingga `.env`, `composer.json`, dan `storage/` ada di luar folder yang disajikan. Permintaannya diteruskan ke Laravel, yang tidak punya route untuk path itu. Kalau document root salah, ketiganya akan terunduh dengan status 200.

Konfigurasi:
- `APP_DEBUG=false`, `APP_ENV=production`.
- Document root diarahkan ke `/var/www/html/public` di Dockerfile.
- Database hanya diakses lewat jaringan privat Railway.

Uji unduh *submission* menggunakan `curl` pada rute `/submissions/2/unduh` menghasilkan status `302 Found` yang mengarahkan ke halaman `/login` karena akses memerlukan autentikasi sesi.

### Uji otorisasi (`scripts/test-authz.sh`)

Dijalankan terhadap produksi (`BASE_URL` menunjuk ke domain Railway). Semua lolos:

```text
[1] MAHASISWA
Mahasiswa mendaftar submission mahasiswa lain ........ PASSED (403)
Mahasiswa mengunduh submission mahasiswa lain ........ PASSED (403)
Mahasiswa membuka detail MK tidak terdaftar (Web) ... PASSED (403)
Mahasiswa membuka tugas MK tidak terdaftar .......... PASSED (403)
Mahasiswa mengubah role via endpoint Admin User ..... PASSED (403)

[2] DOSEN
Dosen menghapus mahasiswa dari MK lain .............. PASSED (403)
Dosen mengakses dashboard Admin ..................... PASSED (403)
Dosen mengubah role via Admin User Endpoint ......... PASSED (403)

[3] ADMIN
Admin mengakses dashboard Admin ..................... PASSED (200)
```

### Uji dari HP

10 November 2026, sekitar pukul 21:55. Perangkat dan browser: Google Chrome mobile di Android. Situs terbuka lewat HTTPS, login sebagai mahasiswa berhasil, dashboard menampilkan 2 mata kuliah aktif, 7 SKS, dan 4 tugas belum dikumpulkan, dan tata letak tidak rusak.

---

## 6. Queue Worker

`QUEUE_CONNECTION=database`, sehingga tanpa worker notifikasi menumpuk di tabel `jobs` tanpa pesan error. Worker sekarang berjalan **di container yang sama** dengan Apache, dikelola **supervisord** (`docker/supervisord.conf`, dipasang di Dockerfile). Tidak ada lagi service worker terpisah di Railway.

| Program | Perintah | Catatan |
|---|---|---|
| `apache` | `apache2-foreground` | prioritas 10, otomatis dijalankan ulang bila mati |
| `queue-worker` | `php artisan queue:work --sleep=3 --tries=3 --max-time=3600` | berjalan sebagai `www-data`, prioritas 20, otomatis dijalankan ulang |

Alur startup: `CMD` Dockerfile menjalankan `docker/start.sh` (migrasi, seeder sandi demo, `chown`), lalu `exec supervisord`. Supervisord menjadi proses utama container (PID 1) dan menjalankan kedua program di atas. Keluaran keduanya diteruskan ke stdout/stderr, jadi log worker ikut tampil di **Deploy Logs**.

Pilihan desain:

- `--max-time=3600`: worker berhenti sendiri tiap satu jam lalu dijalankan ulang supervisord, sehingga kebocoran memori tidak menumpuk.
- `stopwaitsecs=60`: saat deploy, worker diberi waktu 60 detik menyelesaikan job yang sedang berjalan.
- `queue:restart` tidak diperlukan di Railway, karena tiap deploy membangun container baru (hanya relevan untuk `scripts/deploy.sh` di VPS).
- Kalau sebelumnya ada service worker terpisah di Railway, **hapus atau matikan** agar tidak ada dua worker.

### Cara memeriksa

Dari terminal lokal (Railway CLI sudah login dan terhubung ke project):

```bash
railway ssh
supervisorctl status
```

Format keluaran yang diharapkan (kedua program berstatus `RUNNING`):

```text
apache                           RUNNING   pid 14, uptime 0:12:40
queue-worker                     RUNNING   pid 15, uptime 0:12:40
```

![Keluaran supervisorctl status di container produksi](image/devina-supervisorctl-status.png)

> Berkas gambar di atas diganti dengan tangkapan layar `supervisorctl status` milik sendiri dari produksi, bukan contoh keluaran di atas.

Bukti worker memproses antrean:

1. Login sebagai dosen, buat tugas baru (notifikasi tugas baru memakai `ShouldQueue`).
2. Login sebagai mahasiswa peserta mata kuliah itu: lonceng notifikasi menampilkan notifikasi baru dalam beberapa detik.
3. Tabel `jobs` kembali kosong dan `failed_jobs` tidak bertambah.

---

## 7. Akun Demo

| Peran | Login |
|---|---|
| Admin | `admin@kampuslms.test` |
| Dosen | `dosen@kampuslms.test` |
| Mahasiswa | `mahasiswa@kampuslms.test` |

**Kebijakan kata sandi (sesuai ketentuan dosen pengampu):** kata sandi tidak ditulis di repo, README, laporan, maupun dokumen ini. Kata sandi diberikan terpisah kepada dosen pengampu. Kata sandi bawaan seeder (`password`) tidak boleh berlaku di produksi.

Cara kerjanya:

1. `DatabaseSeeder` tetap membuat ketiga akun dengan kata sandi bawaan, karena dipakai untuk data uji lokal dan CI.
2. Di produksi, `DemoAccountSeeder` menggantinya dengan nilai dari tiga variabel Railway: `DEMO_ADMIN_PASSWORD`, `DEMO_DOSEN_PASSWORD`, `DEMO_MAHASISWA_PASSWORD`. Nilainya dibaca lewat `config('demo.accounts')` (`config/demo.php`), bukan `env()` langsung, sehingga tetap berfungsi setelah `config:cache`.
3. Seeder ini dijalankan `docker/start.sh` di **setiap start container**, sebelum Apache dibuka. Pada deploy pertama dengan `FRESH_SEED=true`, kata sandi `password` sudah diganti sebelum ada pengguna yang bisa mengakses situs.
4. Aturan: semua variabel harus terisi dan minimal 12 karakter. Kalau ada yang tidak memenuhi, tidak ada akun yang diubah dan **startup gagal dengan pesan jelas di Deploy Logs**, bukan diam-diam memakai `password`.
5. Seeder hanya mengubah kata sandi (dan membatalkan token "ingat saya"). Data lain tidak disentuh, sehingga aman diulang.

Mengganti kata sandi demo: ubah nilai variabel di Railway lalu redeploy. Tanpa redeploy, jalankan lewat `railway ssh`:

```bash
php artisan db:seed --class=DemoAccountSeeder --force
```

Variabel `FRESH_SEED` dan `RUN_SEED` hanya dipakai sementara pada deploy pertama. `FRESH_SEED=true` menjalankan `migrate:fresh` yang **menghapus semua data**, jadi variabelnya wajib dihapus setelah deploy pertama selesai.

Akibat yang disengaja: kalau dosen atau mahasiswa demo mengubah kata sandinya lewat menu "Ubah kata sandi", nilainya dikembalikan ke variabel Railway pada deploy berikutnya.

---

## 8. Masalah yang Ditemui

**M1. Crash karena urutan langkah `APP_URL`**
- Gejala: deploy pertama crash saat mengikuti panduan asisten dosen.
- Penyebab: `APP_URL` memakai `${{RAILWAY_PUBLIC_DOMAIN}}`, yang baru ada setelah domain dibuat (langkah 5), padahal di panduan variabel diisi lebih dulu.
- Perbaikan: Generate Domain dulu, lalu isi `APP_URL`, lalu redeploy.

**M2. Error 500 di halaman materi**
- Gejala: Error 500 terjadi pada bagian dosen unggah materi, admin unggah materi, dan admin unduh materi.
- Cara menemukan: Melalui Deploy Logs di dashboard Railway.
- Penyebab: di `routes/web.php`, route unduh materi milik admin menunjuk ke `AdminMaterialController`, padahal method `download` ada di `MaterialController`.
  ```php
  // sebelum
  Route::get('/materi/{material}/download', [AdminMaterialController::class, 'download'])->name('materi.download');
  // sesudah
  Route::get('/materi/{material}/download', [MaterialController::class, 'download'])->name('materi.download');
  ```
- Kerusakan pada rute unduh admin disebabkan oleh ketidaksesuaian pemetaan kontroler tersebut, sedangkan pembatasan ukuran berkas diatur terpisah pada penanganan unggahan.

**M3. Batas unggah berkas**
- Gejala: unggahan besar gagal, padahal aplikasi mengizinkan 20 MB.
- Penyebab: image `php:8.4-apache` membatasi upload 2 MB. Batas PHP diperiksa sebelum validasi Laravel (sama seperti percobaan minggu 9).
- Perbaikan: tambahan di Dockerfile.
  ```dockerfile
  RUN { echo "upload_max_filesize=25M"; echo "post_max_size=30M"; } > /usr/local/etc/php/conf.d/uploads.ini
  ```
- Bukti: Berkas berukuran ±15 MB berhasil diunggah dengan sukses di lingkungan produksi.

Masalah lain dari panduan:

| Gejala | Penyebab | Perbaikan |
|---|---|---|
| `composer install` gagal, butuh PHP >= 8.4.1 | Image PHP 8.3 | `FROM php:8.4-apache` |
| `AH00534: More than one MPM loaded` | `mpm_event` ikut aktif | Hapus `mpm_event`/`mpm_worker`, aktifkan `mpm_prefork` |
| 404 di semua halaman selain `/` | `.htaccess` diabaikan | `a2enmod rewrite` + `AllowOverride All` |
| `502 Application failed to respond` | Port publik tidak sama dengan port Apache | Samakan dengan `8080`, periksa `APP_KEY` dan `DB_*` |
| `Data truncated for column 'status'` saat seed | Nilai enum tidak sesuai migrasi | Pakai `'active'` |

---

## 9. Keterbatasan

- **Berkas upload bisa hilang saat redeploy**, karena filesystem container Railway bersifat sementara (Railway Volume dipasang pada `storage/app` untuk menjaga persistensi data unggahan).
- Sebelumnya `db:seed` berjalan di tiap deploy dengan `|| true`, sehingga kegagalan seed maupun migrasi senyap. Sekarang `docker/start.sh` memakai `set -e`: `migrate` yang gagal menghentikan startup, `db:seed` lengkap hanya jalan bila `RUN_SEED=true` atau `FRESH_SEED=true`, dan `DemoAccountSeeder` selalu jalan. Konsekuensinya, ketiga variabel `DEMO_*` wajib terisi sebelum deploy, kalau tidak container berhenti dan berulang kali dijalankan ulang oleh Railway.
- `DemoAccountSeeder` hanya mengamankan tiga akun demo. Akun lain dari `DatabaseSeeder` (`dosenB@kampuslms.test` dan akun acak dari factory) masih memakai kata sandi `password` di database yang di-seed. Untuk aplikasi sungguhan, jangan jalankan seed lengkap di produksi.
- `APP_KEY` sempat tertulis di repo publik (`PANDUAN_DEPLOY_RAILWAY.md`), namun kunci enkripsi telah diganti dengan yang baru pada 10 November 2026 dan referensi dalam panduan telah diperbarui menjadi placeholder.
