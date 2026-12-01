# Minggu 15 READ

**Nama:** Baihaqi Abimanyu Toro Putra   
**NIM:** 10241014   
**Pasangan Diskusi / Pemilik Kode:** Devina Dian Saputri

## 1. Alur Kerja Fitur Notifikasi

### A. Notifikasi Tugas Baru

1. **Penerbitan tugas.** Saat dosen atau admin menyimpan tugas dengan status `published`, sistem memicu proses pengiriman notifikasi.
2. **Validasi sebelum kirim.** Sistem memeriksa bahwa tugas tersebut benar-benar baru diterbitkan, bukan sekadar diedit. Pemeriksaan dilakukan sekali lagi saat notifikasi diproses, untuk memastikan tugas dan kelasnya masih aktif.
3. **Pemrosesan di latar belakang.** Pengiriman dijalankan lewat antrean (*queue*), sehingga dosen tidak perlu menunggu lama saat menyimpan tugas. Antrean ini mengambil daftar mahasiswa di kelas terkait, lalu membuat satu notifikasi untuk setiap mahasiswa.
4. **Tampilan bagi mahasiswa.** Ikon lonceng di bagian atas halaman menampilkan penanda notifikasi baru. Isinya adalah judul tugas, nama mata kuliah, dan batas waktu pengumpulan.

### B. Notifikasi Penilaian

1. **Input nilai.** Dosen mengisi nilai melalui halaman penilaian.
2. **Validasi akses dan data.** Sistem memastikan hanya dosen pengampu mata kuliah yang dapat menilai, dan nilai yang dimasukkan berada pada rentang yang wajar (0–100).
3. **Pengiriman notifikasi.** Notifikasi dikirim bila nilai atau catatan berubah, dan hanya jika mahasiswa tersebut berhak melihat nilainya. Pada penilaian ulang, teks notifikasi otomatis berbunyi "nilai diperbarui".
4. **Tampilan bagi mahasiswa.** Notifikasi hanya memberi tahu bahwa nilai sudah tersedia. Angka nilai dan catatan dosen sengaja tidak dicantumkan. Mahasiswa harus membuka halaman detail tugas untuk melihatnya.

### C. Menampilkan dan Membaca Notifikasi

1. **Pengecekan berkala.** Ikon lonceng memeriksa server setiap 30 detik. Pengecekan berhenti saat tab browser tidak aktif atau pengguna sudah *logout*.
2. **Menandai terbaca.** Saat notifikasi diklik, statusnya langsung menjadi "sudah dibaca" dan mahasiswa diarahkan ke halaman tugas terkait.

---

## 2. Pertanyaan dan Jawaban

**1. Mengapa pengiriman notifikasi dijalankan lewat antrean, bukan langsung saat tugas disimpan?**
Satu tugas bisa menghasilkan puluhan hingga ratusan notifikasi, sesuai jumlah mahasiswa di kelas. Jika semuanya diproses saat dosen menekan tombol simpan, halaman akan lambat merespons. Dengan antrean, penyimpanan tugas selesai cepat, dan pembuatan notifikasi berjalan sendiri di belakang.

**2. Bagaimana sistem mencegah notifikasi terkirim berulang setiap tugas diedit?**
Notifikasi hanya dipicu ketika status tugas berubah menjadi `published`, bukan setiap kali data tugas diperbarui. Karena itu, mengubah judul atau deskripsi tugas yang sudah terbit tidak mengirim notifikasi lagi.

**3. Mengapa isi notifikasi tidak memuat nilai maupun catatan dosen?**
Isi notifikasi tersimpan sebagai teks biasa di database, sehingga lebih rentan terbaca pihak yang tidak berwenang. Dengan menampilkan nilai hanya di halaman detail tugas, setiap akses nilai melewati pemeriksaan hak akses terlebih dahulu.

**4. Bagaimana sistem memastikan hanya dosen pengampu yang dapat memberi nilai?**
Sebelum nilai disimpan, sistem memeriksa apakah dosen tersebut terdaftar sebagai pengampu mata kuliah terkait. Rentang nilai juga divalidasi di sisi server, sehingga data yang tidak wajar ditolak sebelum masuk ke database.

**5. Mengapa notifikasi memakai pengecekan tiap 30 detik, bukan komunikasi *real-time*?**
Pengecekan berkala lebih sederhana dan tidak membutuhkan infrastruktur tambahan seperti server WebSocket. Untuk kebutuhan notifikasi tugas dan nilai, jeda beberapa detik masih dapat diterima. Jika kelak butuh respons instan, fitur ini bisa dikembangkan dengan Laravel Broadcasting.

**6. Apa tujuan pengecekan otomatis dihentikan saat tab tidak aktif atau pengguna *logout*?**
Untuk menghemat sumber daya. Tab yang tidak dilihat tidak perlu terus mengirim permintaan ke server. Pengguna yang sudah *logout* juga tidak berhak mengakses notifikasi, sehingga permintaan berikutnya hanya akan ditolak.

**7. Apa yang terjadi bila seseorang mencoba membuka notifikasi milik pengguna lain dengan menebak ID-nya?**
Pencarian notifikasi dibatasi pada milik pengguna yang sedang *login*. Notifikasi orang lain tidak ditemukan dan sistem menampilkan halaman 404. Ini sengaja tidak 403, agar penyerang tidak bisa mengetahui apakah suatu ID notifikasi benar-benar ada.

**8. Bagaimana sistem melindungi pengguna dari tautan berbahaya di dalam notifikasi?**
Setiap tautan tujuan disaring oleh fungsi `urlAman()`. Fungsi ini hanya meloloskan alamat internal aplikasi dan menolak tautan ke domain luar. Dengan begitu, notifikasi tidak bisa dipakai untuk mengalihkan mahasiswa ke situs palsu (*open redirect*).

**9. Apa yang terjadi pada notifikasi jika *queue worker* sedang mati?**
Pekerjaan pengiriman tidak hilang. Ia menunggu di tabel antrean database dan diproses setelah *worker* aktif kembali. Pada server produksi, pengelola proses seperti Supervisor biasanya dipakai untuk menghidupkan ulang *worker* secara otomatis.

**10. Apa saja batasan fitur ini dan rencana pengembangannya?**
- Notifikasi tidak muncul seketika karena bergantung pada interval 30 detik.
- Penerima ditentukan saat tugas diterbitkan, sehingga mahasiswa yang bergabung ke kelas setelahnya tidak menerima notifikasi tugas tersebut.
- Lonceng notifikasi baru tersedia untuk akun mahasiswa, belum untuk dosen maupun admin.
