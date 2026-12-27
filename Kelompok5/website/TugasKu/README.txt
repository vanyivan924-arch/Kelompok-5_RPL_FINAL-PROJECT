TUGASKU - WEBSITE PHP & MYSQL (XAMPP)
====================================

FITUR
- Registrasi dan login mahasiswa (password disimpan dengan password_hash).
- Dashboard dengan ringkasan total tugas, selesai, dan belum selesai.
- Tambah, edit, dan hapus tugas.
- Kalender deadline: tombol panah untuk pindah bulan, klik angka tanggal untuk
  membuat tugas pada tanggal tersebut, dan klik nama tugas untuk mengeditnya.
- Profil mahasiswa: ubah nama, kelas, dan email.
- Logout dan pembatasan halaman untuk pengguna yang belum login.
- Tampilan responsif untuk desktop dan ponsel.

CARA INSTALASI DI WINDOWS / XAMPP
1. Ekstrak ZIP ini.
2. Salin folder bernama "TugasKu" ke C:\xampp\htdocs\
   Hasilnya harus seperti ini: C:\xampp\htdocs\TugasKu\index.php
3. Buka XAMPP Control Panel, lalu klik Start pada Apache dan MySQL.
4. Buka http://localhost/phpmyadmin
5. Pilih tab Import, pilih file C:\xampp\htdocs\TugasKu\setup.sql,
   lalu klik Import / Go. File ini membuat database "tugas_ku" dan tabelnya.
6. Buka http://localhost/TugasKu/
7. Klik "Daftar di sini" untuk membuat akun mahasiswa, kemudian login.

PENGATURAN DATABASE
File config.php menggunakan pengaturan standar XAMPP:
- Host: localhost
- Database: tugas_ku
- Username: root
- Password: (kosong)
Jika MySQL kamu menggunakan password, ubah nilai $pass di config.php.

JIKA KALENDER TIDAK TERBUKA
- Pastikan file bernama tepat "calendar.php" (bukan calendar.php.php).
- Pastikan file berada langsung di folder C:\xampp\htdocs\TugasKu\
- Buka alamat http://localhost/TugasKu/calendar.php setelah login.
- Pastikan Apache dan MySQL sama-sama berstatus Running di XAMPP.
- Jika muncul error koneksi database, import ulang setup.sql dan cek config.php.

CATATAN
- Setiap mahasiswa hanya dapat melihat dan mengelola tugas miliknya sendiri.
- Ikon Font Awesome dimuat dari CDN, sehingga ikon membutuhkan koneksi internet.
- Proyek ini ditujukan untuk pembelajaran / penggunaan lokal di XAMPP.
