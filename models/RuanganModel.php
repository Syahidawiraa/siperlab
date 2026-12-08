<?php
/**
 * Class RuanganModel
 * Model untuk menangani seluruh operasi query tabel `ruangan` dan `inventaris`.
 */

require_once __DIR__ . '/../database/DatabaseConnection.php';

class RuanganModel {
    private PDO $db;

    public function __construct() {
        $this->db = DatabaseConnection::getConnection();
    }

    /**
     * Ambil semua data ruangan dengan filter opsional
     */
    public function getAll(?string $kategori = null, ?string $keyword = null, ?string $status = null): array {
        $sql = "SELECT r.*, COUNT(i.id) AS total_inventaris 
                FROM ruangan r 
                LEFT JOIN inventaris i ON r.id = i.ruangan_id 
                WHERE 1=1";
        $params = [];

        if (!empty($kategori)) {
            $sql .= " AND r.kategori = :kategori";
            $params['kategori'] = $kategori;
        }

        if (!empty($status)) {
            $sql .= " AND r.status = :status";
            $params['status'] = $status;
        }

        if (!empty($keyword)) {
            $sql .= " AND (r.nama_ruangan LIKE :kw1 OR r.kode_ruangan LIKE :kw2 OR r.lokasi LIKE :kw3 OR r.fasilitas LIKE :kw4)";
            $params['kw1'] = '%' . $keyword . '%';
            $params['kw2'] = '%' . $keyword . '%';
            $params['kw3'] = '%' . $keyword . '%';
            $params['kw4'] = '%' . $keyword . '%';
        }

        $sql .= " GROUP BY r.id ORDER BY r.nama_ruangan ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Ambil data detail satu ruangan berdasarkan ID
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM ruangan WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Tambah ruangan baru
     */
    public function create(array $data): bool {
        $sql = "INSERT INTO ruangan (kode_ruangan, nama_ruangan, kategori, kapasitas, lokasi, fasilitas, status, foto)
                VALUES (:kode_ruangan, :nama_ruangan, :kategori, :kapasitas, :lokasi, :fasilitas, :status, :foto)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'kode_ruangan' => $data['kode_ruangan'],
            'nama_ruangan' => $data['nama_ruangan'],
            'kategori'     => $data['kategori'],
            'kapasitas'    => $data['kapasitas'],
            'lokasi'       => $data['lokasi'],
            'fasilitas'    => $data['fasilitas'],
            'status'       => $data['status'] ?? 'Tersedia',
            'foto'         => $data['foto'] ?? 'default_ruangan.jpg'
        ]);
    }

    /**
     * Update data ruangan
     */
    public function update(int $id, array $data): bool {
        $sql = "UPDATE ruangan SET 
                    kode_ruangan = :kode_ruangan,
                    nama_ruangan = :nama_ruangan,
                    kategori     = :kategori,
                    kapasitas    = :kapasitas,
                    lokasi       = :lokasi,
                    fasilitas    = :fasilitas,
                    status       = :status";
        
        $params = [
            'id'           => $id,
            'kode_ruangan' => $data['kode_ruangan'],
            'nama_ruangan' => $data['nama_ruangan'],
            'kategori'     => $data['kategori'],
            'kapasitas'    => $data['kapasitas'],
            'lokasi'       => $data['lokasi'],
            'fasilitas'    => $data['fasilitas'],
            'status'       => $data['status']
        ];

        if (!empty($data['foto'])) {
            $sql .= ", foto = :foto";
            $params['foto'] = $data['foto'];
        }

        $sql .= " WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Hapus ruangan
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM ruangan WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Hitung total semua ruangan
     */
    public function countTotal(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM ruangan");
        return (int)$stmt->fetchColumn();
    }

    /**
     * Hitung total ruangan dengan status 'Tersedia'
     */
    public function countTersedia(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM ruangan WHERE status = 'Tersedia'");
        return (int)$stmt->fetchColumn();
    }

    /**
     * Ambil inventaris yang berada pada ruangan tertentu
     */
    public function getInventarisByRuangan(int $ruanganId): array {
        $stmt = $this->db->prepare("SELECT * FROM inventaris WHERE ruangan_id = :ruangan_id ORDER BY nama_barang ASC");
        $stmt->execute(['ruangan_id' => $ruanganId]);
        return $stmt->fetchAll();
    }

    /**
     * Tambah item inventaris baru
     */
    public function addInventaris(array $data): bool {
        $sql = "INSERT INTO inventaris (ruangan_id, kode_barang, nama_barang, jumlah, kondisi, keterangan)
                VALUES (:ruangan_id, :kode_barang, :nama_barang, :jumlah, :kondisi, :keterangan)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'ruangan_id'  => $data['ruangan_id'],
            'kode_barang' => $data['kode_barang'],
            'nama_barang' => $data['nama_barang'],
            'jumlah'      => $data['jumlah'],
            'kondisi'     => $data['kondisi'] ?? 'Baik',
            'keterangan'  => $data['keterangan'] ?? null
        ]);
    }

    /**
     * Hapus inventaris
     */
    public function deleteInventaris(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM inventaris WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
