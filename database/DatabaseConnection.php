<?php
/**
 * Class DatabaseConnection
 * Mengelola koneksi database MySQL menggunakan PDO dengan pola OOP Singleton.
 * Terisolasi penuh di folder database/ dan hanya diakses oleh models/.
 */

class DatabaseConnection {
    private static ?PDO $instance = null;
    private static bool $schemaChecked = false;
    public static ?string $lastError = null;
    
    private static string $host = '127.0.0.1';
    private static string $port = '3306';
    private static string $user = 'root';
    private static string $pass = '';
    private static string $dbname = 'db_siperlab';

    /**
     * Private constructor agar tidak bisa di-instansiasi langsung dari luar
     */
    private function __construct() {}

    /**
     * Mendapatkan instance PDO (Singleton)
     */
    public static function getConnection(): PDO {
        if (self::$instance === null) {
            try {
                $dsn = "mysql:host=" . self::$host . ";port=" . self::$port . ";dbname=" . self::$dbname . ";charset=utf8mb4";
                self::$instance = new PDO($dsn, self::$user, self::$pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => true,
                ]);
            } catch (PDOException $e) {
                // Jika error 1049 (Unknown database), inisialisasi otomatis dari db_peminjaman.sql
                if ($e->getCode() == 1049) {
                    self::initializeDatabase();
                } else {
                    die("<div style='font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif;max-width:650px;margin:50px auto;padding:25px;background:#fff1f2;border:1px solid #fecdd3;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,0.06);'>
                            <h3 style='color:#be123c;margin-top:0;'>⚠️ Gagal Menghubungkan ke MySQL Server</h3>
                            <p style='color:#334155;line-height:1.6;'>Aplikasi tidak dapat terhubung ke MySQL. Pastikan langkah berikut:</p>
                            <ol style='color:#475569;line-height:1.8;'>
                                <li>Buka <strong>XAMPP Control Panel</strong>.</li>
                                <li>Pastikan modul <strong>Apache</strong> dan <strong>MySQL</strong> dalam kondisi <strong>Running</strong> (hijau).</li>
                                <li>Pastikan konfigurasi user root dan port 3306 sudah sesuai.</li>
                            </ol>
                            <p style='background:#ffe4e6;padding:10px 14px;border-radius:6px;font-family:monospace;font-size:13px;color:#9f1239;margin-bottom:0;'>
                                Pesan Error: " . htmlspecialchars($e->getMessage()) . "
                            </p>
                         </div>");
                }
            }
        }

        if (self::$instance !== null && !self::$schemaChecked) {
            self::$schemaChecked = true;
            self::ensureSchemaUpToDate(self::$instance);
        }

        return self::$instance;
    }

    /**
     * Memastikan tabel utuh (auto-repair jika terjadi error 1932 / 1146 pada InnoDB XAMPP)
     * serta memastikan kolom & tabel fitur Event, Kuota, Feedback, Point & Leaderboard tersedia.
     */
    private static function ensureSchemaUpToDate(PDO $pdo): void {
        try {
            // Cek kesehatan tabel inti (menangkap error 1932 doesn't exist in engine atau 1146 missing table)
            $pdo->query("SELECT 1 FROM `users` LIMIT 1");
            $pdo->query("SELECT 1 FROM `ruangan` LIMIT 1");
            $pdo->query("SELECT 1 FROM `inventaris` LIMIT 1");
            $pdo->query("SELECT 1 FROM `peminjaman` LIMIT 1");
        } catch (PDOException $e) {
            // Jika tabel korup di engine (1932) atau hilang (1146), reset & bangun ulang database otomatis
            if (self::reloadDatabase()) {
                $dsn = "mysql:host=" . self::$host . ";port=" . self::$port . ";dbname=" . self::$dbname . ";charset=utf8mb4";
                self::$instance = new PDO($dsn, self::$user, self::$pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => true,
                ]);
                return;
            } else {
                die("<div style='font-family:Segoe UI, sans-serif;max-width:680px;margin:50px auto;padding:25px;background:#fff1f2;border:1px solid #fecdd3;border-radius:10px;'>
                        <h3 style='color:#be123c;margin-top:0;'>⚠️ Tabel Database Perlu Diperbaiki (Error 1932)</h3>
                        <p style='color:#334155;line-height:1.6;'>MySQL/MariaDB mendeteksi tabel <code>" . htmlspecialchars(self::$dbname) . "</code> rusak di engine InnoDB dan gagal diperbaiki otomatis.</p>
                        <p style='background:#ffe4e6;padding:10px 14px;border-radius:6px;font-family:monospace;font-size:12.5px;color:#9f1239;'>
                            Detail: " . htmlspecialchars(self::$lastError ?? $e->getMessage()) . "
                        </p>
                        <p style='color:#334155;margin-bottom:0;'><strong>Solusi Cepat di XAMPP:</strong> Stop MySQL di XAMPP Control Panel, hapus folder <code>C:\\xampp\\mysql\\data\\" . htmlspecialchars(self::$dbname) . "</code>, lalu Start MySQL kembali dan muat ulang halaman ini.</p>
                     </div>");
            }
        }

        try {
            $colCheck = $pdo->query("SHOW COLUMNS FROM `users` LIKE 'points'")->fetch();
            if (!$colCheck) {
                $pdo->exec("ALTER TABLE `users` ALGORITHM=COPY, ADD COLUMN `points` INT NOT NULL DEFAULT 0 AFTER `role`, ADD COLUMN `tier_role` VARCHAR(50) NOT NULL DEFAULT 'Campus Explorer' AFTER `points`");
            }

            $eventColCheck = $pdo->query("SHOW COLUMNS FROM `peminjaman` LIKE 'is_open_event'")->fetch();
            if (!$eventColCheck) {
                $pdo->exec("ALTER TABLE `peminjaman` ALGORITHM=COPY,
                    ADD COLUMN `is_open_event` TINYINT(1) NOT NULL DEFAULT 0 AFTER `jumlah_peserta`,
                    ADD COLUMN `judul_acara` VARCHAR(150) DEFAULT NULL AFTER `is_open_event`,
                    ADD COLUMN `kategori_acara` VARCHAR(50) DEFAULT NULL AFTER `judul_acara`,
                    ADD COLUMN `deskripsi_acara` TEXT DEFAULT NULL AFTER `kategori_acara`,
                    ADD COLUMN `kuota_maksimal` INT NOT NULL DEFAULT 30 AFTER `deskripsi_acara`,
                    ADD COLUMN `is_registration_closed` TINYINT(1) NOT NULL DEFAULT 0 AFTER `kuota_maksimal`,
                    ADD COLUMN `point_awarded` INT NOT NULL DEFAULT 0 AFTER `is_registration_closed`");
            }

            $pdo->exec("CREATE TABLE IF NOT EXISTS `event_registrations` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `peminjaman_id` INT NOT NULL,
                `user_id` INT NOT NULL,
                `status_kehadiran` ENUM('Terdaftar', 'Hadir', 'Batal') NOT NULL DEFAULT 'Terdaftar',
                `registered_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY `uq_event_user` (`peminjaman_id`, `user_id`),
                CONSTRAINT `fk_reg_peminjaman` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
                CONSTRAINT `fk_reg_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $pdo->exec("CREATE TABLE IF NOT EXISTS `event_feedback` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `peminjaman_id` INT NOT NULL,
                `user_id` INT NOT NULL,
                `rating` TINYINT NOT NULL,
                `impact_score` TINYINT NOT NULL DEFAULT 3,
                `komentar` TEXT NOT NULL,
                `points_generated` INT NOT NULL DEFAULT 0,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY `uq_feedback_user` (`peminjaman_id`, `user_id`),
                CONSTRAINT `fk_fb_peminjaman` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
                CONSTRAINT `fk_fb_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        } catch (Exception $e) {
            // Abaikan error migrasi non-fatal jika struktur sudah ada
        }
    }

    /**
     * Memuat ulang (reset & re-seed) seluruh 100 data lengkap dari db_peminjaman.sql
     */
    public static function reloadDatabase(): bool {
        try {
            self::$lastError = null;
            $sqlPath = __DIR__ . '/db_peminjaman.sql';
            if (file_exists($sqlPath)) {
                $rootDsn = "mysql:host=" . self::$host . ";port=" . self::$port . ";charset=utf8mb4";
                $options = [
                    PDO::ATTR_ERRMODE          => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => true,
                ];
                if (defined('PDO::MYSQL_ATTR_MULTI_STATEMENTS')) {
                    $options[PDO::MYSQL_ATTR_MULTI_STATEMENTS] = true;
                }
                $pdo = new PDO($rootDsn, self::$user, self::$pass, $options);
                $sqlContent = file_get_contents($sqlPath);
                $pdo->exec($sqlContent);
                self::$instance = null;
                return true;
            }
            self::$lastError = "File db_peminjaman.sql tidak ditemukan.";
        } catch (Exception $e) {
            self::$lastError = $e->getMessage();
            return false;
        }
        return false;
    }

    /**
     * Otomatis membuat database dan import skema SQL jika belum dibuat
     */
    private static function initializeDatabase(): void {
        try {
            if (self::reloadDatabase()) {
                $dsn = "mysql:host=" . self::$host . ";port=" . self::$port . ";dbname=" . self::$dbname . ";charset=utf8mb4";
                self::$instance = new PDO($dsn, self::$user, self::$pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => true,
                ]);
            } else {
                die("<div style='font-family:sans-serif;padding:30px;background:#fef2f2;border-radius:8px;max-width:600px;margin:40px auto;'>
                        <h3 style='color:#b91c1c;'>Inisialisasi Database Otomatis Gagal</h3>
                        <p style='color:#4b5563;'>" . htmlspecialchars(self::$lastError ?? 'Gagal mengimpor db_peminjaman.sql') . "</p>
                     </div>");
            }
        } catch (PDOException $ex) {
            die("<div style='font-family:sans-serif;padding:30px;background:#fef2f2;border-radius:8px;max-width:600px;margin:40px auto;'>
                    <h3 style='color:#b91c1c;'>Inisialisasi Database Otomatis Gagal</h3>
                    <p style='color:#4b5563;'>" . htmlspecialchars($ex->getMessage()) . "</p>
                 </div>");
        }
    }
}
