<?php
/**
 * Class EventModel
 * Mengelola seluruh logika Event/Workshop/Seminar terbuka, kuota otomatis tertutup saat penuh,
 * pendaftaran audience, feedback pasca-event, perhitungan poin kontributor, dan leaderboard acara.
 */

require_once __DIR__ . '/../database/DatabaseConnection.php';
require_once __DIR__ . '/UserModel.php';

class EventModel {
    private PDO $db;
    private UserModel $userModel;

    public function __construct() {
        $this->db = DatabaseConnection::getConnection();
        $this->userModel = new UserModel();
    }

    /**
     * Hitung poin yang diperoleh organizer dari satu feedback audience.
     * Semakin bagus rating & skor kebermanfaatan (meaningful), semakin besar poinnya.
     */
    public static function calculateFeedbackPoints(int $rating, int $impactScore, string $komentar): int {
        $rating = max(1, min(5, $rating));
        $impactScore = max(1, min(5, $impactScore));

        $basePoints = match ($rating) {
            5 => 90 + ($impactScore * 15), // 105 - 165 poin
            4 => 60 + ($impactScore * 10), // 70 - 110 poin
            3 => 30 + ($impactScore * 5),  // 35 - 55 poin
            2 => 15,                       // 15 poin
            default => 0                   // 0 poin untuk rating 1
        };

        $commentBonus = ($rating >= 3 && mb_strlen(trim($komentar)) >= 20) ? 15 : 0;
        return $basePoints + $commentBonus;
    }

    /**
     * Ambil daftar seluruh Open Event (yang sudah Disetujui atau Selesai)
     */
    public function getOpenEvents(?string $kategori = null, ?string $statusFilter = null, ?int $currentUserId = null): array {
        $sql = "SELECT p.*,
                       u.nama_lengkap AS organizer_nama,
                       u.prodi_unit AS organizer_prodi,
                       u.points AS organizer_points,
                       u.tier_role AS organizer_tier,
                       r.kode_ruangan, r.nama_ruangan, r.lokasi, r.kapasitas, r.foto,
                       (SELECT COUNT(*) FROM event_registrations er
                        WHERE er.peminjaman_id = p.id AND er.status_kehadiran != 'Batal') AS registered_count,
                       (SELECT ROUND(AVG(ef.rating), 1) FROM event_feedback ef
                        WHERE ef.peminjaman_id = p.id) AS avg_rating,
                       (SELECT ROUND(AVG(ef.impact_score), 1) FROM event_feedback ef
                        WHERE ef.peminjaman_id = p.id) AS avg_impact,
                       (SELECT COUNT(*) FROM event_feedback ef2
                        WHERE ef2.peminjaman_id = p.id) AS feedback_count";

        if ($currentUserId !== null) {
            $sql .= ",
                       (SELECT COUNT(*) FROM event_registrations er_me
                        WHERE er_me.peminjaman_id = p.id AND er_me.user_id = :uid_reg AND er_me.status_kehadiran != 'Batal') AS is_registered,
                       (SELECT COUNT(*) FROM event_feedback ef_me
                        WHERE ef_me.peminjaman_id = p.id AND ef_me.user_id = :uid_fb) AS has_feedback";
        } else {
            $sql .= ", 0 AS is_registered, 0 AS has_feedback";
        }

        $sql .= " FROM peminjaman p
                  JOIN users u ON p.user_id = u.id
                  JOIN ruangan r ON p.ruangan_id = r.id
                  WHERE p.is_open_event = 1";

        $params = [];
        if ($currentUserId !== null) {
            $params['uid_reg'] = $currentUserId;
            $params['uid_fb']  = $currentUserId;
        }

        if (!empty($statusFilter) && in_array($statusFilter, ['Disetujui', 'Selesai'], true)) {
            $sql .= " AND p.status = :status_filter";
            $params['status_filter'] = $statusFilter;
        } else {
            $sql .= " AND p.status IN ('Disetujui', 'Selesai')";
        }

        if (!empty($kategori)) {
            $sql .= " AND p.kategori_acara = :kategori";
            $params['kategori'] = $kategori;
        }

        $sql .= " ORDER BY FIELD(p.status, 'Disetujui', 'Selesai'), p.tanggal_pinjam ASC, p.jam_mulai ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Ambil event yang diikuti oleh user tertentu sebagai audience
     */
    public function getMyRegisteredEvents(int $userId): array {
        $sql = "SELECT p.*, er.status_kehadiran, er.registered_at,
                       u.nama_lengkap AS organizer_nama, u.prodi_unit AS organizer_prodi,
                       u.points AS organizer_points, u.tier_role AS organizer_tier,
                       r.nama_ruangan, r.kode_ruangan, r.lokasi,
                       (SELECT COUNT(*) FROM event_registrations er2
                        WHERE er2.peminjaman_id = p.id AND er2.status_kehadiran != 'Batal') AS registered_count,
                       (SELECT COUNT(*) FROM event_feedback ef
                        WHERE ef.peminjaman_id = p.id AND ef.user_id = :uid_fb) AS has_feedback
                FROM event_registrations er
                JOIN peminjaman p ON er.peminjaman_id = p.id
                JOIN users u ON p.user_id = u.id
                JOIN ruangan r ON p.ruangan_id = r.id
                WHERE er.user_id = :uid AND er.status_kehadiran != 'Batal'
                ORDER BY FIELD(p.status, 'Selesai', 'Disetujui', 'Dibatalkan'), p.tanggal_pinjam DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['uid' => $userId, 'uid_fb' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Ambil event selesai yang diikuti user dan belum diberi feedback
     */
    public function getPendingFeedbackEvents(int $userId): array {
        $sql = "SELECT p.id, p.kode_booking, p.judul_acara, p.kategori_acara, p.tanggal_pinjam,
                       u.nama_lengkap AS organizer_nama, r.nama_ruangan
                FROM event_registrations er
                JOIN peminjaman p ON er.peminjaman_id = p.id
                JOIN users u ON p.user_id = u.id
                JOIN ruangan r ON p.ruangan_id = r.id
                LEFT JOIN event_feedback ef ON ef.peminjaman_id = p.id AND ef.user_id = :uid_fb
                WHERE er.user_id = :uid
                  AND er.status_kehadiran != 'Batal'
                  AND p.is_open_event = 1
                  AND p.status = 'Selesai'
                  AND ef.id IS NULL
                ORDER BY p.tanggal_pinjam DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['uid' => $userId, 'uid_fb' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Daftar audience ke suatu Event/Workshop/Seminar dengan penguncian kuota & auto-close
     */
    public function daftarEvent(int $eventId, int $userId): array {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("SELECT * FROM peminjaman WHERE id = :id FOR UPDATE");
            $stmt->execute(['id' => $eventId]);
            $event = $stmt->fetch();

            if (!$event || (int)$event['is_open_event'] !== 1) {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Event / acara tidak ditemukan.'];
            }

            if ($event['status'] !== 'Disetujui') {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Pendaftaran hanya dibuka untuk acara berstatus Disetujui.'];
            }

            if ((int)$event['user_id'] === $userId) {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Anda adalah penyelenggara acara ini sehingga tidak dapat mendaftar sebagai audience.'];
            }

            // Cek apakah sudah pernah terdaftar
            $stmtCheck = $this->db->prepare("SELECT id, status_kehadiran FROM event_registrations WHERE peminjaman_id = :pid AND user_id = :uid LIMIT 1");
            $stmtCheck->execute(['pid' => $eventId, 'uid' => $userId]);
            $existing = $stmtCheck->fetch();

            if ($existing && $existing['status_kehadiran'] !== 'Batal') {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Anda sudah terdaftar sebagai peserta pada acara ini.'];
            }

            // Hitung jumlah peserta aktif saat ini
            $stmtCount = $this->db->prepare("SELECT COUNT(*) FROM event_registrations WHERE peminjaman_id = :pid AND status_kehadiran != 'Batal'");
            $stmtCount->execute(['pid' => $eventId]);
            $currentCount = (int)$stmtCount->fetchColumn();
            $kuotaMaks = max(1, (int)$event['kuota_maksimal']);

            if ((int)$event['is_registration_closed'] === 1 || $currentCount >= $kuotaMaks) {
                // Pastikan flag ditutup tersinkron
                $this->db->prepare("UPDATE peminjaman SET is_registration_closed = 1 WHERE id = :id")->execute(['id' => $eventId]);
                $this->db->commit();
                return ['success' => false, 'message' => 'Mohon maaf, kuota peserta sudah penuh (' . $currentCount . '/' . $kuotaMaks . ') dan pendaftaran otomatis ditutup!'];
            }

            if ($existing) {
                $stmtUpdReg = $this->db->prepare("UPDATE event_registrations SET status_kehadiran = 'Terdaftar', registered_at = NOW() WHERE id = :id");
                $stmtUpdReg->execute(['id' => $existing['id']]);
            } else {
                $stmtIns = $this->db->prepare("INSERT INTO event_registrations (peminjaman_id, user_id, status_kehadiran) VALUES (:pid, :uid, 'Terdaftar')");
                $stmtIns->execute(['pid' => $eventId, 'uid' => $userId]);
            }

            $newCount = $currentCount + 1;
            $autoClosed = false;
            if ($newCount >= $kuotaMaks) {
                $this->db->prepare("UPDATE peminjaman SET is_registration_closed = 1 WHERE id = :id")->execute(['id' => $eventId]);
                $autoClosed = true;
            }

            $this->db->commit();
            $msg = 'Berhasil mendaftar ke acara "' . ($event['judul_acara'] ?: $event['keperluan']) . '"! Kursi Anda tercatat (' . $newCount . '/' . $kuotaMaks . ').';
            if ($autoClosed) {
                $msg .= ' Kuota telah mencapai batas maksimal sehingga pendaftaran kini otomatis ditutup.';
            }

            return ['success' => true, 'message' => $msg, 'auto_closed' => $autoClosed];
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return ['success' => false, 'message' => 'Terjadi kesalahan sistem saat memproses pendaftaran.'];
        }
    }

    /**
     * Batalkan pendaftaran audience sebelum acara selesai (membuka kembali kuota jika sebelumnya penuh)
     */
    public function batalDaftar(int $eventId, int $userId): array {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("SELECT * FROM peminjaman WHERE id = :id FOR UPDATE");
            $stmt->execute(['id' => $eventId]);
            $event = $stmt->fetch();

            if (!$event || $event['status'] !== 'Disetujui') {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Pembatalan pendaftaran hanya berlaku untuk acara yang belum selesai.'];
            }

            $stmtDel = $this->db->prepare("UPDATE event_registrations SET status_kehadiran = 'Batal' WHERE peminjaman_id = :pid AND user_id = :uid AND status_kehadiran = 'Terdaftar'");
            $stmtDel->execute(['pid' => $eventId, 'uid' => $userId]);

            if ($stmtDel->rowCount() === 0) {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Data pendaftaran tidak ditemukan atau sudah dibatalkan.'];
            }

            // Cek ulang kuota setelah pembatalan -> buka kembali pendaftaran otomatis
            $stmtCount = $this->db->prepare("SELECT COUNT(*) FROM event_registrations WHERE peminjaman_id = :pid AND status_kehadiran != 'Batal'");
            $stmtCount->execute(['pid' => $eventId]);
            $currentCount = (int)$stmtCount->fetchColumn();

            if ($currentCount < (int)$event['kuota_maksimal']) {
                $this->db->prepare("UPDATE peminjaman SET is_registration_closed = 0 WHERE id = :id")->execute(['id' => $eventId]);
            }

            $this->db->commit();
            return ['success' => true, 'message' => 'Pendaftaran Anda telah dibatalkan. Kursi tersedia kembali untuk mahasiswa lain.'];
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return ['success' => false, 'message' => 'Gagal membatalkan pendaftaran.'];
        }
    }

    /**
     * Berikan feedback setelah acara selesai -> otomatis menghitung & memberikan poin ke organizer
     */
    public function submitFeedback(int $eventId, int $userId, int $rating, int $impactScore, string $komentar): array {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("SELECT * FROM peminjaman WHERE id = :id FOR UPDATE");
            $stmt->execute(['id' => $eventId]);
            $event = $stmt->fetch();

            if (!$event || (int)$event['is_open_event'] !== 1 || $event['status'] !== 'Selesai') {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Feedback hanya dapat diberikan pada Event/Workshop yang berstatus Selesai.'];
            }

            // Pastikan user terdaftar sebagai peserta
            $stmtReg = $this->db->prepare("SELECT id FROM event_registrations WHERE peminjaman_id = :pid AND user_id = :uid AND status_kehadiran != 'Batal' LIMIT 1");
            $stmtReg->execute(['pid' => $eventId, 'uid' => $userId]);
            $reg = $stmtReg->fetch();
            if (!$reg) {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Hanya peserta yang terdaftar pada acara ini yang dapat memberikan feedback.'];
            }

            // Pastikan belum pernah mengisi feedback sebelumnya
            $stmtExist = $this->db->prepare("SELECT id FROM event_feedback WHERE peminjaman_id = :pid AND user_id = :uid LIMIT 1");
            $stmtExist->execute(['pid' => $eventId, 'uid' => $userId]);
            if ($stmtExist->fetch()) {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Anda sudah mengirimkan feedback untuk acara ini.'];
            }

            $earnedPoints = self::calculateFeedbackPoints($rating, $impactScore, $komentar);

            $stmtIns = $this->db->prepare("
                INSERT INTO event_feedback (peminjaman_id, user_id, rating, impact_score, komentar, points_generated)
                VALUES (:pid, :uid, :rating, :impact, :komentar, :pts)
            ");
            $stmtIns->execute([
                'pid'      => $eventId,
                'uid'      => $userId,
                'rating'   => $rating,
                'impact'   => $impactScore,
                'komentar' => $komentar,
                'pts'      => $earnedPoints
            ]);

            // Tandai hadir pada registrasi
            $this->db->prepare("UPDATE event_registrations SET status_kehadiran = 'Hadir' WHERE id = :id")
                     ->execute(['id' => $reg['id']]);

            // Tambahkan point_awarded di tabel peminjaman
            $this->db->prepare("UPDATE peminjaman SET point_awarded = point_awarded + :pts WHERE id = :id")
                     ->execute(['pts' => $earnedPoints, 'id' => $eventId]);

            $this->db->commit();

            // Tambahkan poin ke penyelenggara acara & perbarui peran otomatis (tier_role)
            $organizerResult = $this->userModel->addPoints((int)$event['user_id'], $earnedPoints);

            return [
                'success'        => true,
                'message'        => 'Terima kasih atas feedback Anda! Penyelenggara memperoleh +' . $earnedPoints . ' poin dari penilaian Anda.',
                'points_earned'  => $earnedPoints,
                'organizer_tier' => $organizerResult['tier_role']
            ];
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return ['success' => false, 'message' => 'Terjadi kesalahan saat menyimpan feedback.'];
        }
    }

    /**
     * Berikan poin dasar penyelenggaraan saat Admin menandai Event Terbuka sebagai Selesai
     */
    public function awardCompletionBonus(int $peminjamanId): int {
        $stmt = $this->db->prepare("SELECT * FROM peminjaman WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $peminjamanId]);
        $event = $stmt->fetch();

        if (!$event || (int)$event['is_open_event'] !== 1) {
            return 0;
        }

        // Tutup pendaftaran & tandai peserta terdaftar sebagai Hadir
        $this->db->prepare("UPDATE peminjaman SET is_registration_closed = 1 WHERE id = :id")
                 ->execute(['id' => $peminjamanId]);
        $this->db->prepare("UPDATE event_registrations SET status_kehadiran = 'Hadir' WHERE peminjaman_id = :pid AND status_kehadiran = 'Terdaftar'")
                 ->execute(['pid' => $peminjamanId]);

        if ((int)$event['point_awarded'] > 0) {
            return 0; // Bonus dasar sudah pernah diberikan
        }

        $stmtCount = $this->db->prepare("SELECT COUNT(*) FROM event_registrations WHERE peminjaman_id = :pid AND status_kehadiran != 'Batal'");
        $stmtCount->execute(['pid' => $peminjamanId]);
        $audienceCount = (int)$stmtCount->fetchColumn();

        // 100 base poin penyelenggaraan + 10 poin per audience (maks +250)
        $baseBonus = 100 + min(250, $audienceCount * 10);

        $this->db->prepare("UPDATE peminjaman SET point_awarded = point_awarded + :pts WHERE id = :id")
                 ->execute(['pts' => $baseBonus, 'id' => $peminjamanId]);

        $this->userModel->addPoints((int)$event['user_id'], $baseBonus);
        return $baseBonus;
    }

    /**
     * Ambil acara paling meaningful (poin & rating tertinggi) untuk ditampilkan di Leaderboard
     */
    public function getTopMeaningfulEvents(int $limit = 6): array {
        $sql = "SELECT p.id, p.kode_booking, p.judul_acara, p.kategori_acara, p.tanggal_pinjam,
                       p.kuota_maksimal, p.point_awarded, p.status,
                       u.nama_lengkap AS organizer_nama, u.prodi_unit AS organizer_prodi,
                       u.points AS organizer_points, u.tier_role AS organizer_tier,
                       r.nama_ruangan,
                       (SELECT COUNT(*) FROM event_registrations er
                        WHERE er.peminjaman_id = p.id AND er.status_kehadiran != 'Batal') AS registered_count,
                       (SELECT ROUND(AVG(ef.rating), 1) FROM event_feedback ef
                        WHERE ef.peminjaman_id = p.id) AS avg_rating,
                       (SELECT COUNT(*) FROM event_feedback ef2
                        WHERE ef2.peminjaman_id = p.id) AS feedback_count
                FROM peminjaman p
                JOIN users u ON p.user_id = u.id
                JOIN ruangan r ON p.ruangan_id = r.id
                WHERE p.is_open_event = 1 AND p.status IN ('Selesai', 'Disetujui')
                ORDER BY p.point_awarded DESC, avg_rating DESC, registered_count DESC
                LIMIT :lim";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Ambil ulasan feedback pada satu event (beserta daftar nama peserta terdaftar)
     */
    public function getFeedbacksByEvent(int $eventId): array {
        $sql = "SELECT ef.*, u.nama_lengkap, u.prodi_unit
                FROM event_feedback ef
                JOIN users u ON ef.user_id = u.id
                WHERE ef.peminjaman_id = :pid
                ORDER BY ef.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $eventId]);
        return $stmt->fetchAll();
    }
}
