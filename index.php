<?php
/**
 * ========================================================
 * SIPERLAB - Sistem Informasi Peminjaman Sarpras Kampus
 * Entry Point & Router Utama Berbasis Pola MVC Murni
 * ========================================================
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/controllers/PeminjamController.php';
require_once __DIR__ . '/controllers/KalenderController.php';
require_once __DIR__ . '/controllers/EventController.php';

// Tangkap parameter rute dari URL (?page=...)
$page = $_GET['page'] ?? 'home';

switch ($page) {
    // --------------------------------------------------------
    // RUTE AUTENTIKASI (LOGIN, REGISTER, LOGOUT)
    // --------------------------------------------------------
    case 'login':
        (new AuthController())->showLogin();
        break;

    case 'login-proses':
        (new AuthController())->processLogin();
        break;

    case 'register':
        (new AuthController())->showRegister();
        break;

    case 'register-proses':
        (new AuthController())->processRegister();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    case 'seed-db':
        require_once __DIR__ . '/database/DatabaseConnection.php';
        if (DatabaseConnection::reloadDatabase()) {
            setFlash('success', 'Database berhasil diisi dengan 100 data lengkap per tabel (Users, Ruangan, Inventaris, Peminjaman)!');
        } else {
            setFlash('danger', 'Gagal memuat ulang data. Pastikan service MySQL di XAMPP sudah berjalan.');
        }
        header('Location: ' . base_url('index.php?page=login'));
        exit;

    // --------------------------------------------------------
    // RUTE ROLE ADMIN (PENGELOLA SARPRAS & LAB)
    // --------------------------------------------------------
    case 'admin-dashboard':
        (new AdminController())->dashboard();
        break;

    case 'admin-ruangan':
        (new AdminController())->kelolaRuangan();
        break;

    case 'admin-ruangan-simpan':
        (new AdminController())->simpanRuangan();
        break;

    case 'admin-ruangan-update':
        (new AdminController())->updateRuangan();
        break;

    case 'admin-ruangan-hapus':
        (new AdminController())->hapusRuangan();
        break;

    case 'admin-inventaris-tambah':
        (new AdminController())->tambahInventaris();
        break;

    case 'admin-pengajuan':
        (new AdminController())->daftarPengajuan();
        break;

    case 'admin-pengajuan-approve':
        (new AdminController())->approvePengajuan();
        break;

    case 'admin-pengajuan-reject':
        (new AdminController())->rejectPengajuan();
        break;

    case 'admin-riwayat':
        (new AdminController())->riwayatPeminjaman();
        break;

    case 'admin-pengembalian':
        (new AdminController())->catatPengembalian();
        break;

    // --------------------------------------------------------
    // RUTE ROLE PEMINJAM (MAHASISWA & DOSEN)
    // --------------------------------------------------------
    case 'peminjam-dashboard':
        (new PeminjamController())->dashboard();
        break;

    case 'katalog-ruangan':
        (new PeminjamController())->katalogRuangan();
        break;

    case 'peminjam-form':
        (new PeminjamController())->formPinjam();
        break;

    case 'peminjam-proses':
        (new PeminjamController())->prosesPinjam();
        break;

    case 'peminjam-batal':
        (new PeminjamController())->batalkanPinjam();
        break;

    case 'ajax-jadwal':
        (new PeminjamController())->getJadwalAjax();
        break;

    // --------------------------------------------------------
    // RUTE FITUR BARU: KALENDER JADWAL & CETAK BUKTI PERMIT
    // --------------------------------------------------------
    case 'kalender':
        (new KalenderController())->index();
        break;

    case 'kalender-events':
        (new KalenderController())->eventsAjax();
        break;

    case 'cetak-bukti':
        requireLogin();
        if ($_SESSION['role'] === 'admin') {
            (new AdminController())->cetakBukti();
        } else {
            (new PeminjamController())->cetakBukti();
        }
        break;

    // --------------------------------------------------------
    // RUTE EVENT, PENDAFTARAN AUDIENCE, FEEDBACK & LEADERBOARD
    // --------------------------------------------------------
    case 'events':
        (new EventController())->index();
        break;

    case 'event-daftar':
        (new EventController())->daftar();
        break;

    case 'event-batal':
        (new EventController())->batalDaftar();
        break;

    case 'event-feedback':
        (new EventController())->submitFeedback();
        break;

    case 'leaderboard':
        (new EventController())->leaderboard();
        break;

    // --------------------------------------------------------
    // RUTE BERANDA / DEFAULT
    // --------------------------------------------------------
    case 'home':
    default:
        if (isLoggedIn()) {
            if ($_SESSION['role'] === 'admin') {
                header('Location: ' . base_url('index.php?page=admin-dashboard'));
            } else {
                header('Location: ' . base_url('index.php?page=peminjam-dashboard'));
            }
            exit;
        }

        header('Location: ' . base_url('index.php?page=login'));
        exit;
}
