<<<<<<< HEAD
# SIPERLAB - Sistem Peminjaman Ruangan & Inventaris Kampus / Lab

Sistem Informasi Manajemen Peminjaman Ruangan & Inventaris Kampus / Laboratorium berbasis **PHP Native (OOP)** dengan arsitektur **MVC Murni (Model - View - Controller)** tanpa menggunakan framework external.

---

## 👥 Dua Role Pengguna & Hak Akses

1. **Admin (Pengelola Sarpras / Laboran)**:
   - **Dashboard Statistik**: Memantau total ruangan, ruangan tersedia, peminjaman aktif hari ini, dan antrean pengajuan yang menunggu verifikasi.
   - **Kelola Ruangan (CRUD)**: Menambah ruangan baru (dengan upload foto), mengedit data, menghapus, serta mengatur kapasitas dan lokasi.
   - **Kelola Inventaris**: Mengelola daftar perangkat/alat di setiap ruangan (misal: PC, Switch Cisco, Proyektor, Sound System) beserta kondisi barang (Baik / Rusak).
   - **Verifikasi Pengajuan (Approve / Reject)**: Menerima atau menolak pengajuan booking peminjam disertai catatan admin dan alasan penolakan.
   - **Pencatatan Pengembalian & Riwayat**: Mencatat pengembalian kunci/ruangan (status selesai) dan mencetak rekap laporan peminjaman.

2. **Peminjam (Mahasiswa / Dosen)**:
   - **Katalog & Jadwal Real-Time**: Melihat katalog ruangan, kapasitas, fasilitas, serta jadwal terpakai.
   - **Pencegahan Bentrok Otomatis**: Sistem otomatis memvalidasi tanggal dan rentang jam agar tidak terjadi double-booking.
   - **Form Pengajuan Booking**: Mengajukan tanggal, jam mulai, jam selesai, jumlah peserta, dan keperluan acara.
   - **Dashboard Peminjam**: Memantau status pengajuan (*Menunggu*, *Disetujui*, *Ditolak*, atau *Selesai*) dan fitur pembatalan mandiri jika masih menunggu verifikasi.

---

## 📂 Struktur Direktori Proyek (Pola MVC Murni)

```text
TugasAkhir-PemrogramanWeb2/
├── index.php                       # Entry point & routing utama berbasis parameter URL (?page=...)
│
├── config/
│   └── config.php                  # Pengaturan BASE_URL otomatis, zona waktu Asia/Jakarta, & session
│
├── database/
│   ├── DatabaseConnection.php      # Class koneksi database PDO OOP (Singleton & auto-initialize)
│   └── db_peminjaman.sql           # Skema tabel & seed data awal ruangan, inventaris, dan user
│
├── models/
│   ├── UserModel.php               # Query autentikasi login & manajemen akun peminjam
│   ├── RuanganModel.php            # Query CRUD data ruangan, kapasitas, fasilitas, & inventaris
│   └── PeminjamanModel.php         # Query pengajuan booking, cek bentrok jadwal, approval, & riwayat
│
├── controllers/
│   ├── AuthController.php          # Menangani proses login, register peminjam baru, & logout
│   ├── AdminController.php         # Logika verifikasi peminjaman, kelola ruangan, & rekap riwayat
│   └── PeminjamController.php      # Logika cek jadwal kosong, form booking, & riwayat user
│
├── views/
│   ├── layouts/
│   │   ├── header.php              # Struktur HTML atas, meta tags, & load Bootstrap 5 CSS
│   │   ├── navbar.php              # Menu navigasi dinamis berdasarkan role sesi pengguna
│   │   └── footer.php              # Load JavaScript & penutup HTML
│   │
│   ├── auth/
│   │   ├── login.php               # Halaman login tunggal untuk Admin dan Peminjam
│   │   └── register.php            # Halaman pendaftaran akun khusus Peminjam baru
│   │
│   ├── admin/
│   │   ├── dashboard.php           # Ringkasan total ruangan, peminjaman aktif, & antrean verifikasi
│   │   ├── kelola_ruangan.php      # Halaman tambah, edit, hapus ruangan & inventaris
│   │   ├── daftar_pengajuan.php    # Halaman daftar permintaan masuk (tombol Terima / Tolak)
│   │   └── riwayat_peminjaman.php  # Halaman rekap seluruh transaksi & status pengembalian
│   │
│   └── peminjam/
│       ├── dashboard.php           # Status peminjaman milik user yang sedang login
│       ├── katalog_ruangan.php     # Daftar ruangan beserta status ketersediaan & jadwal terpakai
│       └── form_pinjam.php         # Halaman pengajuan tanggal, jam mulai, jam selesai, & keperluan
│
└── assets/
    ├── css/
    │   └── style.css               # Styling antarmuka kustom (Inter typography & card layout)
    ├── js/
    │   └── app.js                  # Validasi tanggal/jam real-time & AJAX cek jadwal bentrok
    └── uploads/
        └── foto_ruangan/           # Penyimpanan gambar fisik ruangan/inventaris
```

---

## 🚀 Panduan Menjalankan di XAMPP

1. **Jalankan Apache & MySQL** pada **XAMPP Control Panel**.
2. Buka browser dan akses URL:
   ```text
   http://localhost/TugasAkhir-PemrogramanWeb2/
   ```
3. *Catatan*: Database `db_siperlab` memiliki fitur **auto-initialize** melalui `DatabaseConnection.php`. Jika database belum ada di MySQL Anda, sistem akan secara otomatis membaca dan mengeksekusi `database/db_peminjaman.sql` saat pertama kali diakses.
   *(Alternatif manual: Anda juga dapat mengimpor file `database/db_peminjaman.sql` via phpMyAdmin).*

---

## 🔑 Akun Default untuk Pengujian (Demo)

Sistem telah dilengkapi dengan **100 Data Lengkap** pada masing-masing tabel:
- **100 Pengguna (`users`)**: Admin Sarpras, puluhan Dosen dan Mahasiswa dari berbagai program studi.
- **100 Ruangan (`ruangan`)**: Laboratorium, Ruang Kelas, Auditorium, dan Ruang Seminar di berbagai gedung dan lantai.
- **120 Item Inventaris (`inventaris`)**: Perangkat jaringan, workstation, GPU, proyektor, audio mixer, smartboard, dll.
- **100 Transaksi Peminjaman (`peminjaman`)**: Beragam status (*Menunggu*, *Disetujui*, *Selesai*, *Ditolak*, *Dibatalkan*).

| Role | Identitas / Username | Password | Keterangan |
|---|---|---|---|
| **Admin Sarpras/Lab** | `admin` | `admin123` | Pengelola Sarpras & Laboran Kampus |
| **Peminjam (Mahasiswa)** | `mhs` (atau NIM: `220101001`) | `mhs123` | Mahasiswa S1 Teknik Informatika |
| **Peminjam (Dosen)** | `dosen` (atau NIP: `198507122010121001`) | `dosen123` | Dosen Sistem Informasi |

> **Tips Memuat 100 Data ke MySQL:**
> 1. Pastikan modul **Apache** dan **MySQL** di XAMPP Control Panel sudah aktif.
> 2. Pada halaman login (`http://localhost/TugasAkhir-PemrogramanWeb2/index.php?page=login`), Anda dapat mengklik tombol **"Muat Ulang Database (100 Record Lengkap)"**, atau cukup impor file [database/db_peminjaman.sql](file:///c:/xampp/htdocs/TugasAkhir-PemrogramanWeb2/database/db_peminjaman.sql) via phpMyAdmin.
=======
# siperlab
php tugas akhir
>>>>>>> 30ca8bec1d1f3a363a5fff0cf1e09bfefb2c552e
