<?php
/**
 * Class PeminjamanModel
 * Model untuk menangani query transaksi peminjaman, pengecekan bentrok jadwal, approval, dan riwayat.
 */

require_once __DIR__ . '/../database/DatabaseConnection.php';

class PeminjamanModel {
    private PDO $db;

    public function __construct() {
        $this->db = DatabaseConnection::getConnection();
    }

    /**
     * Cek apakah ada jadwal bentrok pada ruangan, tanggal, dan rentang jam yang dipilih.
     * Algoritma overlap: (JamMulaiBaru < JamSelesaiAda) AND (JamSelesaiBaru > JamMulaiAda)
     * Hanya memeriksa peminjaman yang berstatus 'Disetujui' atau 'Menunggu'.
     */
    public function cekBentrokJadwal(int $ruanganId, string $tanggal, string $jamMulai, string $jamSelesai, ?int $excludeId = null): ?array {
        $sql = "SELECT p.*, u.nama_lengkap, u.prodi_unit 
                FROM peminjaman p
                JOIN users u ON p.user_id = u.id
                WHERE p.ruangan_id = :ruangan_id 
                  AND p.tanggal_pinjam = :tanggal 
                  AND p.status IN ('Disetujui', 'Menunggu')
                  AND (:jam_mulai < p.jam_selesai AND :jam_selesai > p.jam_mulai)";
        
        $params = [
            'ruangan_id'  => $ruanganId,
            'tanggal'     => $tanggal,
            'jam_mulai'   => $jamMulai,
            'jam_selesai' => $jamSelesai
        ];

        if ($excludeId !== null) {
            $sql .= " AND p.id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $sql .= " LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Ambil daftar jadwal terpakai pada ruangan dan tanggal tertentu
     */
    public function getJadwalByRuanganAndTanggal(int $ruanganId, string $tanggal): array {
        $sql = "SELECT p.*, u.nama_lengkap, u.prodi_unit 
                FROM peminjaman p
                JOIN users u ON p.user_id = u.id
                WHERE p.ruangan_id = :ruangan_id 
                  AND p.tanggal_pinjam = :tanggal 
                  AND p.status IN ('Disetujui', 'Menunggu')
                ORDER BY p.jam_mulai ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['ruangan_id' => $ruanganId, 'tanggal' => $tanggal]);
        return $stmt->fetchAll();
    }

    /**
     * Ambil jadwal mendatang yang sudah disetujui untuk ruangan tertentu
     */
    public function getJadwalMendatangByRuangan(int $ruanganId): array {
        $sql = "SELECT p.*, u.nama_lengkap 
                FROM peminjaman p
                JOIN users u ON p.user_id = u.id
                WHERE p.ruangan_id = :ruangan_id 
                  AND p.tanggal_pinjam >= CURDATE()
                  AND p.status = 'Disetujui'
                ORDER BY p.tanggal_pinjam ASC, p.jam_mulai ASC
                LIMIT 5";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['ruangan_id' => $ruanganId]);
        return $stmt->fetchAll();
    }

    /**
     * Generate Kode Booking Unik: BOOK-YYYYMMDD-XXXX
     */
    public function generateKodeBooking(): string {
        $prefix = 'BOOK-' . date('Ymd') . '-';
        $rand = strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
        return $prefix . $rand;
    }

    /**
     * Buat pengajuan peminjaman baru (atau pengajuan Event/Workshop/Seminar terbuka)
     */
    public function createBooking(array $data): bool {
        $isOpenEvent = !empty($data['is_open_event']) ? 1 : 0;
        $prefix = $isOpenEvent ? ('EVT-' . date('Ymd') . '-') : ('BOOK-' . date('Ymd') . '-');
        $kodeBooking = $prefix . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));

        $sql = "INSERT INTO peminjaman (
                    kode_booking, user_id, ruangan_id, tanggal_pinjam, jam_mulai, jam_selesai,
                    keperluan, jumlah_peserta, is_open_event, judul_acara, kategori_acara,
                    deskripsi_acara, kuota_maksimal, status
                ) VALUES (
                    :kode_booking, :user_id, :ruangan_id, :tanggal_pinjam, :jam_mulai, :jam_selesai,
                    :keperluan, :jumlah_peserta, :is_open_event, :judul_acara, :kategori_acara,
                    :deskripsi_acara, :kuota_maksimal, 'Menunggu'
                )";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'kode_booking'    => $kodeBooking,
            'user_id'         => $data['user_id'],
            'ruangan_id'      => $data['ruangan_id'],
            'tanggal_pinjam'  => $data['tanggal_pinjam'],
            'jam_mulai'       => $data['jam_mulai'],
            'jam_selesai'     => $data['jam_selesai'],
            'keperluan'       => $data['keperluan'],
            'jumlah_peserta'  => $data['jumlah_peserta'] ?? 1,
            'is_open_event'   => $isOpenEvent,
            'judul_acara'     => $isOpenEvent ? ($data['judul_acara'] ?? null) : null,
            'kategori_acara'  => $isOpenEvent ? ($data['kategori_acara'] ?? 'Seminar') : null,
            'deskripsi_acara' => $isOpenEvent ? ($data['deskripsi_acara'] ?? null) : null,
            'kuota_maksimal'  => $isOpenEvent ? max(1, (int)($data['kuota_maksimal'] ?? 30)) : 0
        ]);
    }

    /**
     * Ambil detail peminjaman berdasarkan ID
     */
    public function getById(int $id): ?array {
        $sql = "SELECT p.*, u.nama_lengkap, u.nomor_induk, u.email, u.no_telp, u.prodi_unit,
                       r.kode_ruangan, r.nama_ruangan, r.kategori, r.lokasi, r.kapasitas
                FROM peminjaman p
                JOIN users u ON p.user_id = u.id
                JOIN ruangan r ON p.ruangan_id = r.id
                WHERE p.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Ambil riwayat peminjaman untuk user tertentu
     */
    public function getByUserId(int $userId): array {
        $sql = "SELECT p.*, r.kode_ruangan, r.nama_ruangan, r.lokasi, r.foto,
                       (SELECT COUNT(*) FROM event_registrations er WHERE er.peminjaman_id = p.id AND er.status_kehadiran != 'Batal') AS registered_count,
                       (SELECT ROUND(AVG(ef.rating), 1) FROM event_feedback ef WHERE ef.peminjaman_id = p.id) AS avg_rating,
                       (SELECT COUNT(*) FROM event_feedback ef2 WHERE ef2.peminjaman_id = p.id) AS feedback_count
                FROM peminjaman p
                JOIN ruangan r ON p.ruangan_id = r.id
                WHERE p.user_id = :user_id
                ORDER BY p.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Ambil pengajuan yang butuh verifikasi (status: 'Menunggu')
     */
    public function getPengajuanMenunggu(): array {
        $sql = "SELECT p.*, u.nama_lengkap, u.nomor_induk, u.prodi_unit, u.no_telp,
                       u.points AS user_points, u.tier_role,
                       r.kode_ruangan, r.nama_ruangan, r.lokasi, r.kapasitas
                FROM peminjaman p
                JOIN users u ON p.user_id = u.id
                JOIN ruangan r ON p.ruangan_id = r.id
                WHERE p.status = 'Menunggu'
                ORDER BY p.created_at ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Ambil seluruh riwayat transaksi untuk admin dengan filter
     */
    public function getAllWithDetails(?string $status = null, ?string $tglAwal = null, ?string $tglAkhir = null): array {
        $sql = "SELECT p.*, u.nama_lengkap, u.nomor_induk, u.prodi_unit,
                       r.kode_ruangan, r.nama_ruangan, r.lokasi
                FROM peminjaman p
                JOIN users u ON p.user_id = u.id
                JOIN ruangan r ON p.ruangan_id = r.id
                WHERE 1=1";
        $params = [];

        if (!empty($status)) {
            $sql .= " AND p.status = :status";
            $params['status'] = $status;
        }

        if (!empty($tglAwal)) {
            $sql .= " AND p.tanggal_pinjam >= :tglAwal";
            $params['tglAwal'] = $tglAwal;
        }

        if (!empty($tglAkhir)) {
            $sql .= " AND p.tanggal_pinjam <= :tglAkhir";
            $params['tglAkhir'] = $tglAkhir;
        }

        $sql .= " ORDER BY p.tanggal_pinjam DESC, p.jam_mulai DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Verifikasi peminjaman (Approve / Reject)
     */
    public function updateStatus(int $id, string $status, ?string $catatanAdmin = null, ?string $alasanPenolakan = null): bool {
        $sql = "UPDATE peminjaman SET 
                    status = :status, 
                    catatan_admin = :catatan, 
                    alasan_penolakan = :alasan 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'      => $id,
            'status'  => $status,
            'catatan' => $catatanAdmin,
            'alasan'  => $alasanPenolakan
        ]);
    }

    /**
     * Catat pengembalian ruangan / inventaris (status: 'Selesai')
     */
    public function catatPengembalian(int $id, ?string $catatan = null): bool {
        $sql = "UPDATE peminjaman SET 
                    status = 'Selesai', 
                    tgl_pengembalian = NOW(),
                    catatan_admin = :catatan 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'      => $id,
            'catatan' => $catatan
        ]);
    }

    /**
     * Batalkan pengajuan oleh peminjam jika masih 'Menunggu'
     */
    public function batalkanOlehUser(int $id, int $userId): bool {
        $sql = "UPDATE peminjaman SET status = 'Dibatalkan' 
                WHERE id = :id AND user_id = :user_id AND status = 'Menunggu'";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }

    /**
     * Hitung total peminjaman berdasarkan status
     */
    public function countByStatus(string $status): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM peminjaman WHERE status = :status");
        $stmt->execute(['status' => $status]);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Hitung peminjaman aktif / berjalan hari ini yang sudah disetujui
     */
    public function countPeminjamanAktifHariIni(): int {
        $stmt = $this->db->query("
            SELECT COUNT(*) FROM peminjaman 
            WHERE status = 'Disetujui' 
              AND tanggal_pinjam = CURDATE()
        ");
        return (int)$stmt->fetchColumn();
    }

    /**
     * Hitung peminjaman user login berdasarkan status
     */
    public function countUserBookingByStatus(int $userId, string $status): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM peminjaman WHERE user_id = :user_id AND status = :status");
        $stmt->execute(['user_id' => $userId, 'status' => $status]);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Ambil detail peminjaman lengkap berdasarkan ID (untuk Cetak Surat Izin & Detail Modal)
     */
    public function findByIdWithDetails(int $id): ?array {
        $sql = "SELECT p.*, 
                       u.nama_lengkap, u.nomor_induk, u.email, u.prodi_unit, u.no_telp,
                       r.kode_ruangan, r.nama_ruangan, r.kategori, r.kapasitas, r.lokasi, r.fasilitas, r.foto
                FROM peminjaman p
                JOIN users u ON p.user_id = u.id
                JOIN ruangan r ON p.ruangan_id = r.id
                WHERE p.id = :id
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Ambil jadwal peminjaman untuk tampilan kalender interaktif
     */
    public function getJadwalKalender(?int $ruanganId = null, ?string $startDate = null, ?string $endDate = null): array {
        $sql = "SELECT p.id, p.kode_booking, p.tanggal_pinjam, p.jam_mulai, p.jam_selesai, 
                       p.keperluan, p.jumlah_peserta, p.status, p.catatan_admin,
                       u.nama_lengkap, u.nomor_induk, u.prodi_unit,
                       r.id AS ruangan_id, r.kode_ruangan, r.nama_ruangan, r.lokasi
                FROM peminjaman p
                JOIN users u ON p.user_id = u.id
                JOIN ruangan r ON p.ruangan_id = r.id
                WHERE p.status IN ('Disetujui', 'Menunggu', 'Selesai')";
        $params = [];

        if (!empty($ruanganId)) {
            $sql .= " AND p.ruangan_id = :ruangan_id";
            $params['ruangan_id'] = $ruanganId;
        }

        if (!empty($startDate)) {
            $sql .= " AND p.tanggal_pinjam >= :start_date";
            $params['start_date'] = $startDate;
        }

        if (!empty($endDate)) {
            $sql .= " AND p.tanggal_pinjam <= :end_date";
            $params['end_date'] = $endDate;
        }

        $sql .= " ORDER BY p.tanggal_pinjam ASC, p.jam_mulai ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Statistik Tren Peminjaman per Bulan (untuk Line/Bar Chart)
     */
    public function getMonthlyStats(): array {
        $sql = "SELECT DATE_FORMAT(tanggal_pinjam, '%Y-%m') AS ym,
                       DATE_FORMAT(tanggal_pinjam, '%b %Y') AS bulan_label,
                       COUNT(*) AS total_pinjam,
                       SUM(CASE WHEN status IN ('Disetujui', 'Selesai') THEN 1 ELSE 0 END) AS total_disetujui
                FROM peminjaman
                GROUP BY ym, bulan_label
                ORDER BY ym ASC
                LIMIT 6";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Distribusi Status Peminjaman (untuk Doughnut/Pie Chart)
     */
    public function getStatusDistribution(): array {
        $sql = "SELECT status, COUNT(*) AS total
                FROM peminjaman
                GROUP BY status
                ORDER BY total DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Top Ruangan Paling Sering Dipinjam (untuk Horizontal Bar Chart)
     */
    public function getTopRuangan(int $limit = 5): array {
        $sql = "SELECT r.nama_ruangan, r.kode_ruangan, COUNT(p.id) AS total_pinjam
                FROM peminjaman p
                JOIN ruangan r ON p.ruangan_id = r.id
                GROUP BY r.id, r.nama_ruangan, r.kode_ruangan
                ORDER BY total_pinjam DESC
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
