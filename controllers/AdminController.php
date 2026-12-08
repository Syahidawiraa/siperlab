<?php


require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/RuanganModel.php';
require_once __DIR__ . '/../models/PeminjamanModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/EventModel.php';

class AdminController {
    private RuanganModel $ruanganModel;
    private PeminjamanModel $peminjamanModel;
    private UserModel $userModel;
    private EventModel $eventModel;

    public function __construct() {
        requireAdmin(); 
        $this->ruanganModel    = new RuanganModel();
        $this->peminjamanModel = new PeminjamanModel();
        $this->userModel       = new UserModel();
        $this->eventModel      = new EventModel();
    }

    public function dashboard(): void {
        $totalRuangan     = $this->ruanganModel->countTotal();
        $ruanganTersedia  = $this->ruanganModel->countTersedia();
        $antreanMenunggu  = $this->peminjamanModel->countByStatus('Menunggu');
        $peminjamanAktif  = $this->peminjamanModel->countPeminjamanAktifHariIni();
        $totalPeminjam    = $this->userModel->countPeminjam();

        $daftarMenunggu = $this->peminjamanModel->getPengajuanMenunggu();

        $monthlyStats       = $this->peminjamanModel->getMonthlyStats();
        $statusDistribution = $this->peminjamanModel->getStatusDistribution();
        $topRuangan         = $this->peminjamanModel->getTopRuangan(5);

        require __DIR__ . '/../views/admin/dashboard.php';
    }

    public function kelolaRuangan(): void {
        $kategori = $_GET['kategori'] ?? null;
        $keyword  = $_GET['keyword'] ?? null;

        $daftarRuangan = $this->ruanganModel->getAll($kategori, $keyword);
        require __DIR__ . '/../views/admin/kelola_ruangan.php';
    }

    public function simpanRuangan(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('index.php?page=admin-ruangan'));
            exit;
        }

        $kodeRuangan = trim($_POST['kode_ruangan'] ?? '');
        $namaRuangan = trim($_POST['nama_ruangan'] ?? '');
        $kategori    = trim($_POST['kategori'] ?? 'Laboratorium');
        $kapasitas   = (int)($_POST['kapasitas'] ?? 30);
        $lokasi      = trim($_POST['lokasi'] ?? '');
        $fasilitas   = trim($_POST['fasilitas'] ?? '');
        $status      = trim($_POST['status'] ?? 'Tersedia');

        if (empty($kodeRuangan) || empty($namaRuangan) || empty($lokasi)) {
            setFlash('danger', 'Kode ruangan, nama ruangan, dan lokasi wajib diisi.');
            header('Location: ' . base_url('index.php?page=admin-ruangan'));
            exit;
        }

        $fotoName = 'default_ruangan.jpg';
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($ext, $allowed)) {
                $fotoName = 'room_' . time() . '_' . uniqid() . '.' . $ext;
                $target = __DIR__ . '/../assets/uploads/foto_ruangan/' . $fotoName;
                move_uploaded_file($_FILES['foto']['tmp_name'], $target);
            }
        }

        $created = $this->ruanganModel->create([
            'kode_ruangan' => $kodeRuangan,
            'nama_ruangan' => $namaRuangan,
            'kategori'     => $kategori,
            'kapasitas'    => $kapasitas,
            'lokasi'       => $lokasi,
            'fasilitas'    => $fasilitas,
            'status'       => $status,
            'foto'         => $fotoName
        ]);

        if ($created) {
            setFlash('success', 'Data ruangan ' . htmlspecialchars($namaRuangan) . ' berhasil ditambahkan.');
        } else {
            setFlash('danger', 'Gagal menambahkan ruangan. Pastikan kode ruangan belum pernah digunakan.');
        }

        header('Location: ' . base_url('index.php?page=admin-ruangan'));
        exit;
    }

    public function updateRuangan(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('index.php?page=admin-ruangan'));
            exit;
        }

        $id          = (int)($_POST['id'] ?? 0);
        $kodeRuangan = trim($_POST['kode_ruangan'] ?? '');
        $namaRuangan = trim($_POST['nama_ruangan'] ?? '');
        $kategori    = trim($_POST['kategori'] ?? 'Laboratorium');
        $kapasitas   = (int)($_POST['kapasitas'] ?? 30);
        $lokasi      = trim($_POST['lokasi'] ?? '');
        $fasilitas   = trim($_POST['fasilitas'] ?? '');
        $status      = trim($_POST['status'] ?? 'Tersedia');

        $data = [
            'kode_ruangan' => $kodeRuangan,
            'nama_ruangan' => $namaRuangan,
            'kategori'     => $kategori,
            'kapasitas'    => $kapasitas,
            'lokasi'       => $lokasi,
            'fasilitas'    => $fasilitas,
            'status'       => $status
        ];

        // Cek upload foto baru
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($ext, $allowed)) {
                $fotoName = 'room_' . time() . '_' . uniqid() . '.' . $ext;
                $target = __DIR__ . '/../assets/uploads/foto_ruangan/' . $fotoName;
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
                    $data['foto'] = $fotoName;
                }
            }
        }

        $updated = $this->ruanganModel->update($id, $data);
        if ($updated) {
            setFlash('success', 'Data ruangan berhasil diperbarui.');
        } else {
            setFlash('danger', 'Gagal memperbarui data ruangan.');
        }

        header('Location: ' . base_url('index.php?page=admin-ruangan'));
        exit;
    }

    public function hapusRuangan(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->ruanganModel->delete($id);
            setFlash('success', 'Ruangan berhasil dihapus.');
        }
        header('Location: ' . base_url('index.php?page=admin-ruangan'));
        exit;
    }

    public function tambahInventaris(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ruanganId   = (int)($_POST['ruangan_id'] ?? 0);
            $kodeBarang  = trim($_POST['kode_barang'] ?? '');
            $namaBarang  = trim($_POST['nama_barang'] ?? '');
            $jumlah      = (int)($_POST['jumlah'] ?? 1);
            $kondisi     = trim($_POST['kondisi'] ?? 'Baik');
            $keterangan  = trim($_POST['keterangan'] ?? '');

            if ($ruanganId > 0 && !empty($namaBarang)) {
                $this->ruanganModel->addInventaris([
                    'ruangan_id'  => $ruanganId,
                    'kode_barang' => $kodeBarang ?: ('INV-' . strtoupper(bin2hex(random_bytes(3)))),
                    'nama_barang' => $namaBarang,
                    'jumlah'      => $jumlah,
                    'kondisi'     => $kondisi,
                    'keterangan'  => $keterangan
                ]);
                setFlash('success', 'Item inventaris berhasil ditambahkan.');
            }
        }
        header('Location: ' . base_url('index.php?page=admin-ruangan'));
        exit;
    }

    public function daftarPengajuan(): void {
        $daftarPengajuan = $this->peminjamanModel->getPengajuanMenunggu();
        require __DIR__ . '/../views/admin/daftar_pengajuan.php';
    }

    public function approvePengajuan(): void {
        $id = (int)($_POST['id'] ?? 0);
        $catatan = trim($_POST['catatan_admin'] ?? 'Pengajuan disetujui oleh Admin Sarpras/Lab.');

        if ($id > 0) {
          
            $peminjaman = $this->peminjamanModel->getById($id);
            if ($peminjaman) {
                $bentrok = $this->peminjamanModel->cekBentrokJadwal(
                    $peminjaman['ruangan_id'],
                    $peminjaman['tanggal_pinjam'],
                    $peminjaman['jam_mulai'],
                    $peminjaman['jam_selesai'],
                    $id
                );

                if ($bentrok && $bentrok['status'] === 'Disetujui') {
                    setFlash('danger', 'Gagal menyetujui! Ada jadwal yang sudah disetujui sebelumnya pada waktu yang sama (' . $bentrok['jam_mulai'] . ' - ' . $bentrok['jam_selesai'] . ').');
                    header('Location: ' . base_url('index.php?page=admin-pengajuan'));
                    exit;
                }

                $this->peminjamanModel->updateStatus($id, 'Disetujui', $catatan, null);
                setFlash('success', 'Pengajuan booking ' . $peminjaman['kode_booking'] . ' berhasil disetujui.');
            }
        }

        header('Location: ' . base_url('index.php?page=admin-pengajuan'));
        exit;
    }

    public function rejectPengajuan(): void {
        $id = (int)($_POST['id'] ?? 0);
        $alasan = trim($_POST['alasan_penolakan'] ?? 'Maaf, ruangan tidak dapat dipinjam pada jadwal tersebut.');

        if ($id > 0) {
            $this->peminjamanModel->updateStatus($id, 'Ditolak', null, $alasan);
            setFlash('info', 'Pengajuan peminjaman telah ditolak.');
        }

        header('Location: ' . base_url('index.php?page=admin-pengajuan'));
        exit;
    }

    public function riwayatPeminjaman(): void {
        $status   = $_GET['status'] ?? null;
        $tglAwal  = $_GET['tgl_awal'] ?? null;
        $tglAkhir = $_GET['tgl_akhir'] ?? null;

        $daftarRiwayat = $this->peminjamanModel->getAllWithDetails($status, $tglAwal, $tglAkhir);
        require __DIR__ . '/../views/admin/riwayat_peminjaman.php';
    }

    public function catatPengembalian(): void {
        $id = (int)($_POST['id'] ?? 0);
        $catatan = trim($_POST['catatan_pengembalian'] ?? 'Ruangan dan inventaris telah dicek dan dikembalikan dalam kondisi baik.');

        if ($id > 0) {
            $this->peminjamanModel->catatPengembalian($id, $catatan);
            $bonus = $this->eventModel->awardCompletionBonus($id);
            if ($bonus > 0) {
                setFlash('success', 'Event/Workshop ditandai Selesai! Penyelenggara menerima bonus awal +' . $bonus . ' poin & kolom feedback audience kini terbuka.');
            } else {
                setFlash('success', 'Peminjaman telah diselesaikan dan ruangan dinyatakan siap digunakan kembali.');
            }
        }

        header('Location: ' . base_url('index.php?page=admin-riwayat'));
        exit;
    }

    public function cetakBukti(): void {
        $id = (int)($_GET['id'] ?? 0);

        $peminjaman = $this->peminjamanModel->findByIdWithDetails($id);
        if (!$peminjaman) {
            setFlash('danger', 'Data peminjaman tidak ditemukan.');
            header('Location: ' . base_url('index.php?page=admin-riwayat'));
            exit;
        }

        $inventaris = $this->ruanganModel->getInventarisByRuangan($peminjaman['ruangan_id']);
        require __DIR__ . '/../views/peminjam/cetak_bukti.php';
    }
}
