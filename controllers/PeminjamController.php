<?php
/**
 * Class PeminjamController
 * Menangani fungsi-fungsi untuk Mahasiswa / Dosen (Peminjam):
 * Dashboard user, katalog ruangan & cek jadwal kosong, form pengajuan booking, dan riwayat status.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/RuanganModel.php';
require_once __DIR__ . '/../models/PeminjamanModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/EventModel.php';

class PeminjamController {
    private RuanganModel $ruanganModel;
    private PeminjamanModel $peminjamanModel;
    private UserModel $userModel;
    private EventModel $eventModel;

    public function __construct() {
        requirePeminjam(); // Proteksi hak akses hanya untuk role 'peminjam'
        $this->ruanganModel    = new RuanganModel();
        $this->peminjamanModel = new PeminjamanModel();
        $this->userModel       = new UserModel();
        $this->eventModel      = new EventModel();

        // Sinkronisasi poin & peran kontributor terbaru dari database
        $freshUser = $this->userModel->findById((int)$_SESSION['user_id']);
        if ($freshUser) {
            $_SESSION['points']    = (int)$freshUser['points'];
            $_SESSION['tier_role'] = $freshUser['tier_role'];
        }
    }

    /**
     * Dashboard Peminjam
     */
    public function dashboard(): void {
        $userId = (int)$_SESSION['user_id'];

        $countMenunggu  = $this->peminjamanModel->countUserBookingByStatus($userId, 'Menunggu');
        $countDisetujui = $this->peminjamanModel->countUserBookingByStatus($userId, 'Disetujui');
        $countSelesai   = $this->peminjamanModel->countUserBookingByStatus($userId, 'Selesai');

        $riwayatSaya        = $this->peminjamanModel->getByUserId($userId);
        $pendingFeedbacks   = $this->eventModel->getPendingFeedbackEvents($userId);
        $myRegisteredEvents = $this->eventModel->getMyRegisteredEvents($userId);

        require __DIR__ . '/../views/peminjam/dashboard.php';
    }

    /**
     * Katalog Ruangan & Cek Ketersediaan Real-Time
     */
    public function katalogRuangan(): void {
        $kategori = $_GET['kategori'] ?? null;
        $keyword  = $_GET['keyword'] ?? null;

        $daftarRuangan = $this->ruanganModel->getAll($kategori, $keyword);

        // Ambil data inventaris untuk setiap ruangan agar informatif
        $ruanganDetail = [];
        foreach ($daftarRuangan as $r) {
            $inventaris = $this->ruanganModel->getInventarisByRuangan($r['id']);
            $jadwalMendatang = $this->peminjamanModel->getJadwalMendatangByRuangan($r['id']);
            $ruanganDetail[$r['id']] = [
                'data'             => $r,
                'inventaris'       => $inventaris,
                'jadwal_mendatang' => $jadwalMendatang
            ];
        }

        require __DIR__ . '/../views/peminjam/katalog_ruangan.php';
    }

    /**
     * Form Pengajuan Peminjaman
     */
    public function formPinjam(): void {
        $selectedRuanganId = (int)($_GET['ruangan_id'] ?? 0);
        $daftarRuangan     = $this->ruanganModel->getAll(null, null, 'Tersedia');
        
        $selectedRuangan = null;
        $jadwalHariIni   = [];
        if ($selectedRuanganId > 0) {
            $selectedRuangan = $this->ruanganModel->getById($selectedRuanganId);
            $jadwalHariIni   = $this->peminjamanModel->getJadwalMendatangByRuangan($selectedRuanganId);
        }

        require __DIR__ . '/../views/peminjam/form_pinjam.php';
    }

    /**
     * Proses Simpan Pengajuan Booking
     */
    public function prosesPinjam(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('index.php?page=peminjam-form'));
            exit;
        }

        $userId        = $_SESSION['user_id'];
        $ruanganId     = (int)($_POST['ruangan_id'] ?? 0);
        $tanggalPinjam = trim($_POST['tanggal_pinjam'] ?? '');
        $jamMulai      = trim($_POST['jam_mulai'] ?? '');
        $jamSelesai    = trim($_POST['jam_selesai'] ?? '');
        $keperluan     = trim($_POST['keperluan'] ?? '');
        $jumlahPeserta = (int)($_POST['jumlah_peserta'] ?? 1);

        // Parameter Event / Workshop / Seminar Terbuka
        $isOpenEvent    = !empty($_POST['is_open_event']) ? 1 : 0;
        $judulAcara     = trim($_POST['judul_acara'] ?? '');
        $kategoriAcara  = trim($_POST['kategori_acara'] ?? 'Seminar');
        $deskripsiAcara = trim($_POST['deskripsi_acara'] ?? '');
        $kuotaMaksimal  = (int)($_POST['kuota_maksimal'] ?? 30);

        if ($isOpenEvent === 1) {
            if (empty($keperluan) && !empty($judulAcara)) {
                $keperluan = $judulAcara;
            }
            if (empty($judulAcara) || empty($deskripsiAcara) || $kuotaMaksimal < 1) {
                setFlash('danger', 'Untuk pengajuan Event/Workshop/Seminar, harap isi Judul Acara, Deskripsi Manfaat, dan Kuota Maksimal Peserta.');
                header('Location: ' . base_url('index.php?page=peminjam-form&mode=event&ruangan_id=' . $ruanganId));
                exit;
            }
            $ruanganInfo = $this->ruanganModel->getById($ruanganId);
            if ($ruanganInfo && $kuotaMaksimal > (int)$ruanganInfo['kapasitas']) {
                setFlash('danger', 'Kuota maksimal peserta (' . $kuotaMaksimal . ' orang) melebihi kapasitas ruangan (' . $ruanganInfo['kapasitas'] . ' orang).');
                header('Location: ' . base_url('index.php?page=peminjam-form&mode=event&ruangan_id=' . $ruanganId));
                exit;
            }
            $jumlahPeserta = $kuotaMaksimal;
        }

        // Validasi kelengkapan form
        if ($ruanganId <= 0 || empty($tanggalPinjam) || empty($jamMulai) || empty($jamSelesai) || empty($keperluan)) {
            setFlash('danger', 'Harap lengkapi semua kolom form peminjaman.');
            header('Location: ' . base_url('index.php?page=peminjam-form&ruangan_id=' . $ruanganId));
            exit;
        }

        // Validasi tanggal tidak boleh sebelum hari ini
        if ($tanggalPinjam < date('Y-m-d')) {
            setFlash('danger', 'Tanggal peminjaman tidak boleh di masa lampau.');
            header('Location: ' . base_url('index.php?page=peminjam-form&ruangan_id=' . $ruanganId));
            exit;
        }

        // Validasi jam selesai harus lebih besar dari jam mulai
        if ($jamSelesai <= $jamMulai) {
            setFlash('danger', 'Jam selesai harus lebih akhir daripada jam mulai.');
            header('Location: ' . base_url('index.php?page=peminjam-form&ruangan_id=' . $ruanganId));
            exit;
        }

        // Validasi Bentrok Jadwal
        $bentrok = $this->peminjamanModel->cekBentrokJadwal($ruanganId, $tanggalPinjam, $jamMulai, $jamSelesai);
        if ($bentrok) {
            $pesanBentrok = "Jadwal bentrok! Ruangan tersebut sudah dipesan pada tanggal " . formatTanggalIndo($tanggalPinjam) . 
                            " pukul " . substr($bentrok['jam_mulai'], 0, 5) . " - " . substr($bentrok['jam_selesai'], 0, 5) . 
                            " oleh " . htmlspecialchars($bentrok['nama_lengkap']) . " (" . htmlspecialchars($bentrok['prodi_unit']) . ").";
            setFlash('danger', $pesanBentrok);
            header('Location: ' . base_url('index.php?page=peminjam-form&ruangan_id=' . $ruanganId));
            exit;
        }

        // Simpan ke database
        $saved = $this->peminjamanModel->createBooking([
            'user_id'         => $userId,
            'ruangan_id'      => $ruanganId,
            'tanggal_pinjam'  => $tanggalPinjam,
            'jam_mulai'       => $jamMulai,
            'jam_selesai'     => $jamSelesai,
            'keperluan'       => $keperluan,
            'jumlah_peserta'  => $jumlahPeserta,
            'is_open_event'   => $isOpenEvent,
            'judul_acara'     => $judulAcara,
            'kategori_acara'  => $kategoriAcara,
            'deskripsi_acara' => $deskripsiAcara,
            'kuota_maksimal'  => $kuotaMaksimal
        ]);

        if ($saved) {
            if ($isOpenEvent === 1) {
                setFlash('success', 'Pengajuan Event "' . htmlspecialchars($judulAcara) . '" berhasil dikirim ke Approver! Jika disetujui, event akan otomatis tampil di Portal Event untuk pendaftaran mahasiswa lain.');
            } else {
                setFlash('success', 'Pengajuan peminjaman berhasil dikirim! Silakan pantau status persetujuan dari Admin.');
            }
            header('Location: ' . base_url('index.php?page=peminjam-dashboard'));
            exit;
        } else {
            setFlash('danger', 'Terjadi kesalahan sistem saat mengirim pengajuan.');
            header('Location: ' . base_url('index.php?page=peminjam-form&ruangan_id=' . $ruanganId));
            exit;
        }
    }

    /**
     * Batalkan Pengajuan yang masih status 'Menunggu'
     */
    public function batalkanPinjam(): void {
        $id = (int)($_POST['id'] ?? 0);
        $userId = $_SESSION['user_id'];

        if ($id > 0) {
            $cancelled = $this->peminjamanModel->batalkanOlehUser($id, $userId);
            if ($cancelled) {
                setFlash('info', 'Pengajuan peminjaman berhasil dibatalkan.');
            } else {
                setFlash('danger', 'Pengajuan tidak dapat dibatalkan (mungkin sudah disetujui atau diproses).');
            }
        }

        header('Location: ' . base_url('index.php?page=peminjam-dashboard'));
        exit;
    }

    /**
     * Endpoint API JSON untuk pengecekan jadwal terpakai via AJAX
     */
    public function getJadwalAjax(): void {
        header('Content-Type: application/json');
        $ruanganId = (int)($_GET['ruangan_id'] ?? 0);
        $tanggal   = trim($_GET['tanggal'] ?? '');

        if ($ruanganId <= 0 || empty($tanggal)) {
            echo json_encode([]);
            exit;
        }

        $jadwal = $this->peminjamanModel->getJadwalByRuanganAndTanggal($ruanganId, $tanggal);
        echo json_encode($jadwal);
        exit;
    }

    /**
     * Cetak Surat Izin Peminjaman Resmi / E-Bukti Booking
     */
    public function cetakBukti(): void {
        $id = (int)($_GET['id'] ?? 0);
        $userId = $_SESSION['user_id'];

        $peminjaman = $this->peminjamanModel->findByIdWithDetails($id);
        if (!$peminjaman) {
            setFlash('danger', 'Data peminjaman tidak ditemukan.');
            header('Location: ' . base_url('index.php?page=peminjam-dashboard'));
            exit;
        }

        // Peminjam hanya boleh mencetak pengajuan miliknya sendiri
        if ($peminjaman['user_id'] != $userId) {
            setFlash('danger', 'Akses ditolak! Anda tidak berhak mencetak dokumen peminjaman orang lain.');
            header('Location: ' . base_url('index.php?page=peminjam-dashboard'));
            exit;
        }

        $inventaris = $this->ruanganModel->getInventarisByRuangan($peminjaman['ruangan_id']);
        require __DIR__ . '/../views/peminjam/cetak_bukti.php';
    }
}
