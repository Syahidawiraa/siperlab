<?php
/**
 * Class UserModel
 * Model untuk menangani seluruh operasi query tabel `users`.
 * Berinteraksi langsung dengan DatabaseConnection.
 */

require_once __DIR__ . '/../database/DatabaseConnection.php';

class UserModel {
    private PDO $db;

    public function __construct() {
        $this->db = DatabaseConnection::getConnection();
    }

    /**
     * Cari pengguna berdasarkan username, email, atau nomor induk (NIM/NIP) untuk proses login
     */
    public function findByIdentifier(string $identifier): ?array {
        $stmt = $this->db->prepare("
            SELECT * FROM users 
            WHERE username = :id_username 
               OR email = :id_email 
               OR nomor_induk = :id_nim 
            LIMIT 1
        ");
        $stmt->execute([
            'id_username' => $identifier,
            'id_email'    => $identifier,
            'id_nim'      => $identifier
        ]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Ambil data pengguna berdasarkan ID
     */
    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT id, nama_lengkap, nomor_induk, username, email, no_telp, prodi_unit, role, points, tier_role, created_at FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Cek apakah username, email, atau nomor induk sudah terdaftar
     */
    public function isExists(string $username, string $email, string $nomorInduk): bool {
        $stmt = $this->db->prepare("
            SELECT id FROM users 
            WHERE username = :username OR email = :email OR nomor_induk = :nomor_induk 
            LIMIT 1
        ");
        $stmt->execute([
            'username'    => $username,
            'email'       => $email,
            'nomor_induk' => $nomorInduk
        ]);
        return (bool)$stmt->fetch();
    }

    /**
     * Mendaftarkan akun peminjam baru (Mahasiswa / Dosen)
     */
    public function register(array $data): bool {
        $sql = "INSERT INTO users (nama_lengkap, nomor_induk, username, email, password, no_telp, prodi_unit, role)
                VALUES (:nama_lengkap, :nomor_induk, :username, :email, :password, :no_telp, :prodi_unit, 'peminjam')";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nama_lengkap' => $data['nama_lengkap'],
            'nomor_induk'  => $data['nomor_induk'],
            'username'     => $data['username'],
            'email'        => $data['email'],
            'password'     => $data['password'], // sudah di-hash
            'no_telp'      => $data['no_telp'] ?? null,
            'prodi_unit'   => $data['prodi_unit'] ?? null
        ]);
    }

    /**
     * Ambil seluruh user dengan role 'peminjam'
     */
    public function getAllPeminjam(): array {
        $stmt = $this->db->query("SELECT id, nama_lengkap, nomor_induk, username, email, no_telp, prodi_unit, created_at FROM users WHERE role = 'peminjam' ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    /**
     * Hitung total peminjam terdaftar
     */
    public function countPeminjam(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'peminjam'");
        return (int)$stmt->fetchColumn();
    }

    /**
     * Tambahkan poin ke pengguna dan perbarui peran otomatis (tier_role) berdasarkan total poin
     */
    public function addPoints(int $userId, int $pointsToAdd): array {
        $user = $this->findById($userId);
        if (!$user) {
            return ['points' => 0, 'tier_role' => 'Campus Explorer', 'upgraded' => false];
        }

        $oldTier = $user['tier_role'] ?? 'Campus Explorer';
        $newPoints = max(0, (int)$user['points'] + $pointsToAdd);
        $tierInfo = getTierRoleByPoints($newPoints);
        $newTier = $tierInfo['current']['name'];

        $stmt = $this->db->prepare("UPDATE users SET points = :points, tier_role = :tier_role WHERE id = :id");
        $stmt->execute([
            'points'    => $newPoints,
            'tier_role' => $newTier,
            'id'        => $userId
        ]);

        return [
            'points'    => $newPoints,
            'tier_role' => $newTier,
            'upgraded'  => ($oldTier !== $newTier)
        ];
    }

    /**
     * Ambil data Leaderboard Kontributor & Penyelenggara Acara
     */
    public function getLeaderboard(int $limit = 30): array {
        $sql = "SELECT u.id, u.nama_lengkap, u.nomor_induk, u.prodi_unit, u.points, u.tier_role,
                       COUNT(DISTINCT CASE WHEN p.is_open_event = 1 AND p.status IN ('Disetujui', 'Selesai') THEN p.id END) AS total_events,
                       COUNT(DISTINCT CASE WHEN p.is_open_event = 1 AND p.status = 'Selesai' THEN p.id END) AS completed_events,
                       COALESCE((
                           SELECT COUNT(*) FROM event_registrations er
                           JOIN peminjaman p2 ON er.peminjaman_id = p2.id
                           WHERE p2.user_id = u.id AND er.status_kehadiran != 'Batal'
                       ), 0) AS total_audience,
                       COALESCE((
                           SELECT ROUND(AVG(ef.rating), 2) FROM event_feedback ef
                           JOIN peminjaman p3 ON ef.peminjaman_id = p3.id
                           WHERE p3.user_id = u.id
                       ), 0) AS avg_rating,
                       COALESCE((
                           SELECT COUNT(*) FROM event_feedback ef2
                           JOIN peminjaman p4 ON ef2.peminjaman_id = p4.id
                           WHERE p4.user_id = u.id
                       ), 0) AS total_feedback
                FROM users u
                LEFT JOIN peminjaman p ON p.user_id = u.id
                WHERE u.role = 'peminjam'
                GROUP BY u.id, u.nama_lengkap, u.nomor_induk, u.prodi_unit, u.points, u.tier_role
                ORDER BY u.points DESC, avg_rating DESC, total_audience DESC
                LIMIT :lim";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
