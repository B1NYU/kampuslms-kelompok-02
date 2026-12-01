# Uji Integrasi Alur Penuh di Produksi

**Aplikasi:** https://kampuslms-kelompok-02-production.up.railway.app   
**Penguji:** Devina Dian Saputri & Desta Rifqi Aunur Rahman     


## 1. Persiapan

| Langkah | Selesai | Catatan |
|---------|---------|---------|
| Data produksi dalam keadaan bersih (atau dicatat kondisi awalnya) | ☑ | |
| Worker queue berjalan | ☑ | |
| 20 akun mahasiswa uji tersedia | ☑ | |

## 2. Skenario (7 langkah)

| # | Langkah | Yang diharapkan | Hasil | Lulus | Temuan |
|---|---------|-----------------|-------|-------|--------|
| 1 | Admin membuat mata kuliah, menugaskan dosen, mendaftarkan 20 mahasiswa | Mata kuliah muncul; 20 mahasiswa terdaftar tanpa duplikat | Sesuai harapan dengan berhasil membuat dan mendaftarkan | ☑ | - |
| 2 | Dosen mengunggah materi dan membuat tugas dengan deadline besok (published) | Materi dan tugas tampil bagi mahasiswa terdaftar | Sesuai harapan dengan hasil materi dan tugas yang berhasil tersimpan dan tampil | ☑ | - |
| 3 | Seluruh mahasiswa menerima notifikasi tugas baru | Satu notifikasi per mahasiswa, tidak ganda; skor tidak ada di payload | Sesuai harapan dengan tampilan notif untuk setiap mahasiswa yang bersangkutan | ☑ | - |
| 4 | 15 mahasiswa mengumpulkan tepat waktu, 3 terlambat, 2 tidak mengumpulkan | 15 terkumpul, 3 terlambat (`is_late`), 2 belum | Sesuai harapan dengan data terkumpul, terlambat, dan tidak mengumpulkan yang tampil | ☑ | - |
| 5 | Dosen melihat daftar pengumpulan dan menilai seluruhnya | Daftar lengkap dan terpaginasi; nilai tersimpan | Sesuai harapan dengan hasil rekap nilai yang tertampil jelas serta fitur nilai yang berfungsi penuh | ☑ | - |
| 6 | Mahasiswa menerima notifikasi nilai dan membuka rekap | Notifikasi nilai sampai; rekap sesuai nilai | Sesuai harapan dengan tampilan notif dan rekap yang berfungsi | ☑ | - |
| 7 | Admin membuka statistik mata kuliah | Angka sama dengan hasil langkah 1-6 | Sesuai harapan yaitu menampilkan secara menyeluruh dari kebutuhan tampilan | ☑ | - |

## 3. Pemeriksaan silang

| Pemeriksaan | Hasil | Lulus |
|-------------|-------|-------|
| Tidak ada notifikasi ganda untuk satu peristiwa | Sesuai harapan | ☑ |
| Jumlah pengumpulan sama di halaman dosen, rekap, dan statistik admin | Sesuai harapan | ☑ |
| Status "terlambat" konsisten di halaman mahasiswa, dosen, dan API | Sesuai harapan | ☑ |
| Rata-rata/jumlah nilai sama di rekap dosen dan rekap mahasiswa | Sesuai harapan | ☑ |
| Mahasiswa A tidak bisa membuka berkas atau nilai mahasiswa B (URL langsung) | Sesuai harapan | ☑ |
| Berkas privat tidak bisa diakses lewat URL `/storage/...` langsung | Sesuai harapan | ☑ |

## 4. Empty state dan halaman error

| Halaman | Kondisi kosong menampilkan pesan yang jelas | Lulus |
|---------|----------------------------------------------|-------|
| Daftar mata kuliah mahasiswa | Sesuai harapan dengan menampilkan pesan "anda belum terdaftar di mata kuliah mana pun. hubungi admin atau dosen pengampu untuk didaftarkan." | ☑ |
| Daftar tugas | Sesuai harapan dengan hanya menampilkan informasi mata kuliah saja | ☑ |
| Daftar materi | Sesuai harapan dengan hanya menampilkan informasi mata kuliah saja | ☑ |
| Daftar pengumpulan (dosen) | Sesuai harapan dengan menampilkan pesan "Belum ada submission dari mahasiswa." | ☑ |
| Rekap nilai | Sesuai harapan dengan menampilkan pesan "Belum ada tugas yang dipubliskan dimata kuliah ini." | ☑ |
| Presensi | Sesuai harapan dengan menampilkan pesan "Belum ada sesi presensi untuk mata kuliah ini." | ☑ |
| Daftar notifikasi | Sesuai harapan dengan menampilkan pesan "Belum ada notifikasi." | ☑ |

| Halaman error | Tampilan layak, tanpa detail teknis, ada tautan kembali | Lulus |
|---------------|----------------------------------------------------------|-------|
| 403 | Sesuai harapan dengan menampikan pesan error 403 serta terdapat tombol untuk kembali ke halaman dashboard yang sedang login atau kembali ke halaman sebelumnya | ☑ |
| 404 | Sesuai harapan dengan menampikan pesan error 404 serta terdapat tombol untuk kembali ke halaman dashboard yang sedang login atau kembali ke halaman sebelumnya | ☑ |
| 419 (sesi habis) | Sesuai harapan dengan menampikan pesan error serta terdapat tombol untuk kembali ke halaman login atau memuat ulang halaman | ☑ |
| 500 | Sesuai harapan dengan menampikan pesan error 404 serta terdapat tombol untuk kembali ke halaman dashboard yang sedang login atau kembali ke halaman sebelumnya | ☑ |

## 5. Uji dari HP

| Halaman | Hasil | Lulus |
|---------|-------|-------|
| Login | Sesuai harapan | ☑ |
| Dashboard mahasiswa | Sesuai harapan | ☑ |
| Unggah pengumpulan | Sesuai harapan | ☑ |
| Lonceng notifikasi | Sesuai harapan | ☑ |
| Tabel lebar (rekap) tidak keluar layar | Sesuai harapan | ☑ |

## 6. Temuan dan perbaikan

| # | Temuan | Dampak | Perbaikan | PR / commit | Diverifikasi ulang |
|---|--------|--------|-----------|-------------|--------------------|
| 1 | Admin gagal membuat tugas baru lewat halaman Admin > Tugas (`POST /admin/tugas`). Ditemukan saat uji langsung di produksi live. | CRUD tugas dari sisi admin tidak dapat dipakai untuk membuat tugas. Alur dosen tidak terdampak. | Saat admin menambah tugas baru di halaman Manajemen Assignment (/admin/tugas), pesan "berhasil ditambahkan" muncul dan data tersimpan di database, tetapi tugasnya tidak terlihat di daftar. Respons 302 di Network tab bukan error. Itu redirect normal setelah POST, karena method store() mengarahkan kembali ke halaman daftar. Penyebab sebenarnya ada di method index() pada AdminAssignmentController, yang mengurutkan tugas dengan orderBy('due_at') (deadline dari yang paling lama) dan membaginya 10 data per halaman. Tugas baru dengan deadline di depan jatuh ke halaman paling belakang, sedangkan setelah redirect admin selalu masuk halaman 1, sehingga tugas itu tidak terlihat. Masalah ini tidak muncul di lokal karena datanya sedikit dan hanya satu halaman, sedangkan di deploy ada 28 tugas dari seeder dan data baru, jadi terbagi menjadi tiga halaman. Perbaikannya mengganti urutan menjadi orderByDesc('created_at') dan orderByDesc('id'), sehingga tugas yang paling baru dibuat selalu tampil di kartu pertama halaman 1. Sebagai catatan lanjutan, fitur pencarian dan filter di halaman ini masih berjalan di sisi klien dan hanya mencakup 10 kartu pada halaman yang sedang dibuka, jadi sebaiknya dipindah ke sisi server agar mencari di seluruh data. | fix(admin): perbaiki controller untuk web deploy #125 | ☑ |

