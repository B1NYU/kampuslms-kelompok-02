# Minggu 15 (READ) — Memahami Kode Anggota Lain

**Nama: Devina Dian Saputri**       
**NIM: 10241022**       
**Narasumber: Desta Rifqi Aunur Rahman** 

---

## 1. Cara Kerja Fitur

### Sisi Dosen

1. Saat menu presensi dibuka, sistem memfilter daftar mata kuliah khusus milik dosen yang bersangkutan, menampilkan ringkasan jumlah mahasiswa serta riwayat sesi, dan otomatis menyiapkan satu kode acak.

2. Dosen menentukan mata kuliah, judul pertemuan, durasi berlaku kode (menit), serta opsi memakai kode otomatis atau kustom. Setelah otorisasi pengampu terverifikasi, sesi disimpan sebagai aktif beserta waktu kedaluwarsanya.

3. Melalui halaman detail sesi, dosen dapat menayangkan kode unik ukuran besar untuk layar kelas, membuka/menutup sesi secara manual, menambah durasi waktu, memperbarui status kehadiran tiap mahasiswa (Hadir, Izin, Sakit, Alpha), hingga menghapus sesi.

### Sisi Mahasiswa

1. Mahasiswa mengirimkan kode melalui halaman presensi atau detail mata kuliah; sistem otomatis menyeragamkan huruf kapital dan menghapus spasi berlebih.

2. Pencatatan hanya diproses apabila seluruh kriteria terpenuhi:
   * Kode terdaftar di sistem.
   * Kode sesuai dengan mata kuliah yang sedang dibuka (jika diakses lewat halaman detail mata kuliah).
   * Mahasiswa berstatus terdaftar pada mata kuliah terkait.
   * Sesi dalam status aktif, sudah dimulai, dan belum melewati batas waktu.
   * Mahasiswa belum tercatat hadir pada sesi tersebut.

3. Jika seluruh pemeriksaan lolos, status mahasiswa otomatis tersimpan sebagai Hadir lengkap dengan timestamp berdasarkan sesi akun yang sedang login.

---

## 2. Sesi Pertanyaan

1. Mengapa pembangkitan kode unik membatasi karakter tertentu dan tidak menggunakan huruf/angka acak bebas?  (Agar mahasiswa tidak bingung membedakan karakter yang mirip di proyektor, seperti angka 0 dengan huruf O atau angka 1 dengan huruf I, sekaligus memastikan kode yang terbentuk selalu unik di database.)

2. Bagaimana respons sistem jika mahasiswa menginput kode milik mata kuliah lain pada halaman mata kuliah yang sedang dibuka? (Sistem akan langsung menolak dan menampilkan pesan bahwa kode tidak valid untuk mata kuliah tersebut, sehingga presensi tidak bisa salah masuk ke kelas lain.)

3. Mengapa sistem tidak menampilkan nama mata kuliah pemilik kode ketika mahasiswa yang tidak terdaftar mencoba memasukkan kode tersebut? (Untuk menjaga privasi dan mencegah kebocoran informasi. Mahasiswa yang mencoba menebak kode acak tidak boleh mengetahui kelas mana yang sedang membuka sesi presensi.)

4. Bagaimana mekanisme pencegahan presensi ganda maupun titip absen antar-akun? (Identitas pengisi selalu diambil dari akun yang sedang login, bukan dari form yang bisa dimanipulasi. Selain itu, sistem memeriksa apakah mahasiswa tersebut sudah tercatat hadir di sesi yang sama; jika sudah, pengisian ulang akan ditolak.)

5. Apa keterbatasan atau celah dari desain fitur presensi kode unik ini? (Setiap kali dosen membuka, mengubah, atau menghapus sesi, sistem selalu mengecek apakah dosen tersebut adalah pengampu mata kuliah yang bersangkutan. Jika bukan, akses langsung ditolak.)

6. Apa keterbatasan atau kelemahan dari desain fitur presensi kode unik ini? (
     a. Mahasiswa yang mengetahui kode dari temannya di luar kelas tetap bisa mengisi presensi dari jarak jauh selama terdaftar di kelas tersebut dan waktunya belum habis (belum ada pembatasan lokasi GPS atau jaringan Wi-Fi kampus).
     b. Jika waktu sesi habis terlalu cepat, dosen harus memperpanjang durasi secara manual atau mengubah status kehadiran mahasiswa satu per satu.)
