<?php
/**
 * Konfigurasi Aplikasi Sistem Peminjaman Ruangan & Lab
 */

// 1. Inisialisasi Session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Set Zona Waktu Default
date_default_timezone_set('Asia/Jakarta');

// 3. Deteksi BASE_URL Otomatis
$serverPort = $_SERVER['SERVER_PORT'] ?? 80;
$serverHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $serverPort == 443) ? "https://" : "http://";
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$baseUrl = rtrim($protocol . $serverHost . $scriptDir, '/') . '/';

define('BASE_URL', $baseUrl);
define('APP_NAME', 'SIPERLAB');
define('APP_TITLE', 'Sistem Peminjaman Ruangan & Lab Kampus');

// 4. Helper URL
function base_url($path = '') {
    return BASE_URL . ltrim($path, '/');
}

// 5. Helper Flash Message
function setFlash($type, $message) {
    $_SESSION['flash_message'] = [
        'type'    => $type, // success, danger, warning, info
        'message' => $message
    ];
}

function getFlash() {
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $flash;
    }
    return null;
}

// 6. Helper Auth & Hak Akses
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function currentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    return [
        'id'           => $_SESSION['user_id'],
        'nama_lengkap' => $_SESSION['nama_lengkap'] ?? '',
        'nomor_induk'  => $_SESSION['nomor_induk'] ?? '',
        'username'     => $_SESSION['username'] ?? '',
        'email'        => $_SESSION['email'] ?? '',
        'role'         => $_SESSION['role'] ?? '',
        'prodi_unit'   => $_SESSION['prodi_unit'] ?? '',
        'points'       => (int)($_SESSION['points'] ?? 0),
        'tier_role'    => $_SESSION['tier_role'] ?? 'Campus Explorer'
    ];
}

function requireLogin() {
    if (!isLoggedIn()) {
        setFlash('warning', 'Silakan masuk (login) terlebih dahulu.');
        header('Location: ' . base_url('index.php?page=login'));
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if ($_SESSION['role'] !== 'admin') {
        setFlash('danger', 'Akses ditolak! Halaman ini hanya dapat diakses oleh Pengelola Sarpras/Lab (Admin).');
        header('Location: ' . base_url('index.php?page=peminjam-dashboard'));
        exit;
    }
}

function requirePeminjam() {
    requireLogin();
    if ($_SESSION['role'] !== 'peminjam') {
        setFlash('warning', 'Halaman ini khusus untuk Peminjam.');
        header('Location: ' . base_url('index.php?page=admin-dashboard'));
        exit;
    }
}

// 7. Helper Formatting
function formatTanggalIndo($tanggal) {
    if (!$tanggal || $tanggal === '0000-00-00') return '-';
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $ts = strtotime($tanggal);
    return date('d', $ts) . ' ' . $bulan[(int)date('m', $ts)] . ' ' . date('Y', $ts);
}

function badgeStatusBooking($status) {
    switch ($status) {
        case 'Menunggu':
            return '<span class="badge badge-status-menunggu"><i class="bi bi-hourglass-split me-1"></i>Menunggu</span>';
        case 'Disetujui':
            return '<span class="badge badge-status-disetujui"><i class="bi bi-check-circle me-1"></i>Disetujui</span>';
        case 'Ditolak':
            return '<span class="badge badge-status-ditolak"><i class="bi bi-x-circle me-1"></i>Ditolak</span>';
        case 'Selesai':
            return '<span class="badge badge-status-selesai"><i class="bi bi-check2-all me-1"></i>Selesai</span>';
        case 'Dibatalkan':
            return '<span class="badge badge-status-dibatalkan"><i class="bi bi-slash-circle me-1"></i>Dibatalkan</span>';
        default:
            return '<span class="badge bg-light text-dark border">' . htmlspecialchars($status) . '</span>';
    }
}

// 8. Helper Sistem Poin & Jenjang Peran Otomatis (Tier Roles)
function getTierRolesCatalog(): array {
    return [
        [
            'tier'        => 1,
            'name'        => 'Campus Explorer',
            'min_points'  => 0,
            'max_points'  => 999,
            'icon'        => 'bi-compass',
            'color'       => '#64748b',
            'bg'          => '#f1f5f9',
            'border'      => '#cbd5e1',
            'description' => 'Tahap awal kontributor acara & peserta aktif kegiatan kampus.'
        ],
        [
            'tier'        => 2,
            'name'        => 'Event Contributor',
            'min_points'  => 1000,
            'max_points'  => 1999,
            'icon'        => 'bi-lightning-charge-fill',
            'color'       => '#0284c7',
            'bg'          => '#e0f2fe',
            'border'      => '#bae6fd',
            'description' => 'Terbuka pada 1.000+ poin. Penggerak seminar/pelatihan dengan umpan balik positif.'
        ],
        [
            'tier'        => 3,
            'name'        => 'Workshop Mentor',
            'min_points'  => 2000,
            'max_points'  => 2999,
            'icon'        => 'bi-mortarboard-fill',
            'color'       => '#2563eb',
            'bg'          => '#dbeafe',
            'border'      => '#bfdbfe',
            'description' => 'Terbuka pada 2.000+ poin. Diakui sebagai pemateri & fasilitator workshop berdampak.'
        ],
        [
            'tier'        => 4,
            'name'        => 'Lead Organizer',
            'min_points'  => 3000,
            'max_points'  => 3999,
            'icon'        => 'bi-stars',
            'color'       => '#7c3aed',
            'bg'          => '#ede9fe',
            'border'      => '#ddd6fe',
            'description' => 'Terbuka pada 3.000+ poin. Inisiator utama acara berdampak tinggi & berating unggul.'
        ],
        [
            'tier'        => 5,
            'name'        => 'Campus Visionary',
            'min_points'  => 4000,
            'max_points'  => null,
            'icon'        => 'bi-trophy-fill',
            'color'       => '#b45309',
            'bg'          => '#fef3c7',
            'border'      => '#fde68a',
            'description' => 'Peran tertinggi (4.000+ poin). Duta inovasi akademik dan panutan civitas kampus.'
        ]
    ];
}

function getTierRoleByPoints(int $points): array {
    $catalog = getTierRolesCatalog();
    $current = $catalog[0];
    $next = $catalog[1];

    foreach ($catalog as $idx => $tier) {
        if ($points >= $tier['min_points']) {
            $current = $tier;
            $next = $catalog[$idx + 1] ?? null;
        }
    }

    $progressPct = 100;
    $pointsNeeded = 0;
    if ($next !== null) {
        $range = $next['min_points'] - $current['min_points'];
        $gained = $points - $current['min_points'];
        $progressPct = $range > 0 ? min(100, max(0, (int)round(($gained / $range) * 100))) : 100;
        $pointsNeeded = max(0, $next['min_points'] - $points);
    }

    return [
        'current'       => $current,
        'next'          => $next,
        'progress_pct'  => $progressPct,
        'points_needed' => $pointsNeeded
    ];
}

function badgeTierRole(int $points, bool $compact = false): string {
    $info = getTierRoleByPoints($points)['current'];
    $pad = $compact ? 'font-size: 10.5px; padding: 0.25em 0.55em;' : 'font-size: 11px;';
    return '<span class="badge d-inline-flex align-items-center gap-1" style="background-color: ' . $info['bg'] . '; color: ' . $info['color'] . '; border: 1px solid ' . $info['border'] . '; ' . $pad . '">
                <i class="bi ' . $info['icon'] . '"></i>
                <span>' . htmlspecialchars($info['name']) . '</span>
            </span>';
}
