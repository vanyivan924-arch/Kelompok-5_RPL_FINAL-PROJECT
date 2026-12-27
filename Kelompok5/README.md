# PROYEK AKHIR RPL — KELOMPOK 5

Repository ini merangkum source code aplikasi **TugasKu**, database, dan dokumen proyek kelompok.

## Struktur repository

```text
Kelompok-5_RPL_FINAL-PROJECT/
├── website/
│   └── TugasKu/                 # Source code PHP aplikasi
│       ├── assets/css/          # Tampilan CSS
│       ├── index.php            # Halaman masuk
│       ├── register.php         # Registrasi
│       ├── dashboard.php        # Dashboard
│       ├── tasks.php            # Daftar tugas
│       ├── task_form.php        # Tambah/edit tugas
│       ├── task_delete.php      # Hapus tugas
│       ├── calendar.php         # Kalender
│       ├── profile.php          # Profil
│       ├── auth.php             # Pemeriksaan autentikasi
│       ├── config.php           # Koneksi database
│       └── setup.sql            # Salinan SQL bawaan project
├── database/
│   └── tugas_ku.sql             # SQL untuk membuat database
├── dokumen/
│   └── class-diagram/           # Dokumen class diagram
├── desain/                      # Simpan PDF/PNG dan tautan Figma di sini
├── pengujian/                   # Laporan pengujian aplikasi
├── presentasi/                  # Simpan PPT presentasi di sini
├── .gitignore
└── README.md
```

> Catatan: source code TugasKu yang tersedia saat ini belum memisahkan modul admin dan customer menjadi folder tersendiri. File PHP dipertahankan pada lokasi aslinya agar hubungan `include` dan navigasi aplikasi tidak rusak. Jangan membuat folder admin/customer kosong seolah-olah fiturnya sudah tersedia.

## Teknologi
- PHP
- MySQL
- HTML dan CSS
- XAMPP

## Cara menjalankan di komputer lokal

1. Install dan jalankan XAMPP.
2. Aktifkan Apache dan MySQL.
3. Salin folder `website/TugasKu` ke `C:\\xampp\\htdocs\\TugasKu`.
4. Buka `http://localhost/phpmyadmin/`.
5. Buat database bernama `tugas_ku` atau import langsung file `database/tugas_ku.sql`.
6. Periksa pengaturan koneksi pada `website/TugasKu/config.php` (default lokal: host `localhost`, user `root`, password kosong).
7. Buka `http://localhost/TugasKu/`.

## Dokumen yang perlu dilengkapi kelompok

- [ ] SRS
- [ ] Use Case Diagram
- [ ] Class Diagram (file yang tersedia sudah diletakkan di `dokumen/class-diagram/`)
- [ ] Activity Diagram
- [ ] Sequence Diagram
- [ ] Deployment Diagram
- [ ] Hasil desain Figma (PDF/PNG dan URL) di `desain/`
- [ ] Dokumen pengujian (file yang tersedia sudah diletakkan di `pengujian/`)
- [ ] Bukti/hasil sistem
- [ ] PPT presentasi di `presentasi/`

## Catatan keamanan

Repository ini sebaiknya tidak berisi password asli, token, atau data pribadi pengguna. Gunakan data contoh untuk demonstrasi. Periksa kembali isi database sebelum mengunggahnya ke repository publik.
