# Minggu 15 (READ) — Memahami Kode Anggota Lain

**Nama:** Desta Rifqi Aunur Rahman

**NIM:** 10241020

**Pasangan Diskusi / Pemilik Kode:** Devina Dian Saputri (10241022)

---

## 1. Cara Kerja Fitur

### A. Saat Tugas Baru Dibuat (Notifikasi Tugas)

1. **Dosen Menerbitkan Tugas:** Dosen atau admin membuat tugas baru. Begitu tugas disimpan dengan status aktif (`published`), sistem langsung mengirim sinyal bahwa ada tugas baru.

2. **Pengecekan Ganda (Keamanan):** Notifikasi tidak langsung dikirim begitu saja. Sistem memastikan tugas ini memang baru saja diterbitkan. Saat proses pengiriman berjalan, sistem juga mengecek ulang apakah tugas dan kelasnya masih aktif.

3. **Proses di Belakang Layar:** Pengiriman notifikasi dikerjakan di latar belakang (antrean sistem) supaya website tidak terasa lemot atau *loading* lama saat dosen menyimpan tugas. Sistem akan mendata semua mahasiswa di kelas tersebut, lalu membuatkan notifikasi untuk masing-masing mahasiswa.

4. **Tampilan di Layar Mahasiswa:** Mahasiswa akan melihat tanda titik merah atau angka di ikon lonceng bagian atas halaman yang berisi info judul tugas, nama mata kuliah, dan batas waktu (*deadline*).

### B. Saat Nilai Keluar (Notifikasi Penilaian)

1. **Dosen Memasukkan Nilai:** Dosen menginput nilai tugas mahasiswa melalui halaman penilaian.

2. **Pengecekan Hak Akses & Nilai:** Sistem memastikan hanya dosen pengampu mata kuliah tersebut yang boleh memberi nilai, dan angka yang dimasukkan masuk akal (misalnya antara 0 sampai 100).

3. **Pengiriman Notifikasi:** Jika nilai berhasil disimpan atau ada perubahan nilai/catatan, sistem kembali mengecek apakah mahasiswa tersebut memang berhak melihat nilainya. Jika ya, notifikasi langsung dikirim. Jika dosen melakukan penilaian ulang, teks notifikasinya otomatis berubah menjadi "nilai diperbarui".

4. **Tampilan di Layar Mahasiswa:** Mahasiswa menerima pemberitahuan bahwa nilainya sudah keluar. Demi keamanan, **angka nilai dan catatan dosen sengaja tidak ditampilkan langsung di notifikasi**, melainkan mahasiswa harus membuka halaman detail tugas untuk melihatnya.

### C. Menampilkan & Membaca Notifikasi

1. **Pengecekan Otomatis:** Ikon lonceng di halaman mahasiswa akan otomatis mengecek ke server setiap 30 detik apakah ada notifikasi baru (pengecekan otomatis berhenti jika tab browser ditinggal atau pengguna sudah *logout*).

2. **Membaca Notifikasi:** Saat notifikasi diklik, sistem langsung menandainya sebagai "sudah dibaca" dan mengarahkan mahasiswa menuju halaman tugas yang dimaksud.

---

## 2. Pertanyaan yang Diajukan

1. **Kenapa kode pengiriman notifikasi dipisah dan tidak digabung langsung di bagian penyimpanan data?**
   - *Jawaban:* Supaya kode bagian penyimpanan data tetap rapi, fokus pada tugas utamanya, dan tidak terlalu panjang. Selain itu, tugas bisa diterbitkan lewat 3 pintu berbeda (halaman Dosen, Admin, dan aplikasi/API). Dengan dipisah, kode pengiriman notifikasi cukup ditulis satu kali saja dan bisa dipakai bersama-sama.

2. **Apa yang terjadi pada notifikasi jika sistem antrean di server tiba-tiba mati?**
   - *Jawaban:* Notifikasinya tidak akan hilang, melainkan hanya tertahan di daftar antrean database. Begitu sistem antrean dinyalakan kembali, semua notifikasi yang tertunda akan langsung diproses dan terkirim ke mahasiswa. Di server asli, ada program penjaga otomatis yang akan langsung menyalakan ulang sistem antrean jika sewaktu-waktu mati.

3. **Kenapa angka nilai dan komentar dosen tidak langsung ditampilkan di teks notifikasi?**
   - *Jawaban:* Demi menjaga privasi dan keamanan data mahasiswa. Isi pesan notifikasi disimpan sebagai teks biasa di database. Dengan mewajibkan mahasiswa membuka halaman detail tugas, sistem bisa memastikan hanya mahasiswa pemilik tugas yang benar-benar bisa melihat nilainya.

4. **Kenapa jika ada orang iseng menebak ID notifikasi orang lain, sistem memunculkan pesan "Halaman Tidak Ditemukan (404)" bukannya "Akses Ditolak (403)"?**
   - *Jawaban:* Untuk mencegah kebocoran informasi. Sistem hanya mencari notifikasi di dalam daftar milik pengguna yang sedang login, sehingga notifikasi orang lain dianggap "tidak ada". Jika muncul pesan "Akses Ditolak", orang iseng tersebut jadi tahu bahwa ID notifikasi itu memang ada di dalam sistem.

5. **Apa itu bahaya *Open Redirect* (pengalihan link palsu) pada notifikasi, dan bagaimana cara kode ini mencegahnya?**
   - *Jawaban:* *Open Redirect* terjadi jika peretas memanipulasi link di dalam notifikasi agar mengarahkan pengguna ke website palsu (penipuan/pencurian akun). Kode ini mencegahnya dengan menyaring alamat tujuan menggunakan fungsi khusus (`urlAman()`), yang menolak semua link keluar website dan hanya mengizinkan alamat internal di dalam website ini saja.

6. **Bagaimana jika dosen tidak sengaja mengubah status tugas menjadi *Draft* (konsep), lalu menerbitkannya kembali?**
   - *Jawaban:* Notifikasi akan terkirim ulang ke mahasiswa. Hal ini memang sengaja dibuat begitu agar mahasiswa mendapat pemberitahuan baru bahwa tugas tersebut sudah resmi dibuka kembali dan bisa dikumpulkan.

7. **Apa saja kekurangan atau keterbatasan dari fitur notifikasi ini?**
   - *Jawaban:*
     1. Karena sistem mengecek notifikasi baru setiap 30 detik sekali, notifikasi tidak muncul seketika pada detik itu juga (*real-time*).
     2. Daftar penerima notifikasi dikunci saat tugas diterbitkan, jadi mahasiswa yang baru masuk ke kelas *setelah* tugas dibuat tidak akan mendapat notifikasi tugas lama tersebut.
     3. Fitur lonceng notifikasi ini saat ini baru tersedia untuk akun mahasiswa saja.