<?php
/**
 * Class EventController
 * Menangani Portal Event/Workshop/Seminar, Pendaftaran Audience (Auto-Close Kuota),
 * Pengiriman Feedback Audience, dan Leaderboard Kontributor & Tier Role.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/EventModel.php';
require_once __DIR__ . '/../models/UserModel.php';

class EventController {
    private EventModel $eventModel;
    private UserModel $userModel;

    public function __construct() {
        requireLogin();
        $this->eventModel = new EventModel();
        $this->userModel  = new UserModel();
        $this->syncSessionPoints();
    }

    /**
     * Sinkronisasi poin & tier_role terbaru dari DB ke session
     */
    private function syncSessionPoints(): void {
        if (isset($_SESSION['user_id'])) {
            $freshUser = $this->userModel->findById((int)$_SESSION['user_id']);
            if ($freshUser) {
                $_SESSION['points']    = (int)$freshUser['points'];
                $_SESSION['tier_role'] = $freshUser['tier_role'];
            }
        }
    }

    /**
     * Halaman Portal Event, Workshop & Seminar
     */
    public function index(): void {
        $user = currentUser();
        $kategori     = $_GET['kategori'] ?? null;
        $statusFilter = $_GET['status'] ?? null;

        $daftarEvents      = $this->eventModel->getOpenEvents($kategori, $statusFilter, (int)$user['id']);
        $myRegistered      = $this->eventModel->getMyRegisteredEvents((int)$user['id']);
        $pendingFeedbacks  = $this->eventModel->getPendingFeedbackEvents((int)$user['id']);

        // Ambil feedback detail per event untuk ditampilkan di modal ulasan
        $eventFeedbackMap = [];
        foreach ($daftarEvents as $ev) {
            if ((int)$ev['feedback_count'] > 0) {
                $eventFeedbackMap[$ev['id']] = $this->eventModel->getFeedbacksByEvent((int)$ev['id']);
            }
        }

        require __DIR__ . '/../views/events/index.php';
    }

    /**
     * Proses Daftar sebagai Audience Event
     */
    public function daftar(): void {
        requirePeminjam();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('index.php?page=events'));
            exit;
        }

        $eventId = (int)($_POST['event_id'] ?? 0);
        $userId  = (int)$_SESSION['user_id'];

        if ($eventId <= 0) {
            setFlash('danger', 'Acara tidak valid.');
            header('Location: ' . base_url('index.php?page=events'));
            exit;
        }

        $result = $this->eventModel->daftarEvent($eventId, $userId);
        setFlash($result['success'] ? 'success' : 'danger', $result['message']);
        header('Location: ' . base_url('index.php?page=events'));
        exit;
    }

    /**
     * Proses Batalkan Pendaftaran Audience
     */
    public function batalDaftar(): void {
        requirePeminjam();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('index.php?page=events'));
            exit;
        }

        $eventId = (int)($_POST['event_id'] ?? 0);
        $userId  = (int)$_SESSION['user_id'];

        $result = $this->eventModel->batalDaftar($eventId, $userId);
        setFlash($result['success'] ? 'info' : 'danger', $result['message']);
        header('Location: ' . base_url('index.php?page=events'));
        exit;
    }

    /**
     * Proses Kirim Feedback Pasca-Event & Berikan Poin Otomatis ke Organizer
     */
    public function submitFeedback(): void {
        requirePeminjam();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('index.php?page=events'));
            exit;
        }

        $eventId     = (int)($_POST['event_id'] ?? 0);
        $userId      = (int)$_SESSION['user_id'];
        $rating      = (int)($_POST['rating'] ?? 5);
        $impactScore = (int)($_POST['impact_score'] ?? 5);
        $komentar    = trim($_POST['komentar'] ?? '');
        $redirectTo  = $_POST['redirect_to'] ?? 'events';

        if ($eventId <= 0 || $rating < 1 || $rating > 5 || empty($komentar)) {
            setFlash('danger', 'Harap pilih rating bintang dan tuliskan ulasan feedback Anda.');
            header('Location: ' . base_url('index.php?page=' . ($redirectTo === 'dashboard' ? 'peminjam-dashboard' : 'events')));
            exit;
        }

        $result = $this->eventModel->submitFeedback($eventId, $userId, $rating, $impactScore, $komentar);
        setFlash($result['success'] ? 'success' : 'danger', $result['message']);

        header('Location: ' . base_url('index.php?page=' . ($redirectTo === 'dashboard' ? 'peminjam-dashboard' : 'events')));
        exit;
    }

    /**
     * Halaman Leaderboard Kontributor & Jenjang Peran Otomatis
     */
    public function leaderboard(): void {
        $user = currentUser();
        $leaderboardUsers = $this->userModel->getLeaderboard(50);
        $topEvents        = $this->eventModel->getTopMeaningfulEvents(6);
        $tierCatalog      = getTierRolesCatalog();
        $myTierInfo       = getTierRoleByPoints((int)$user['points']);

        require __DIR__ . '/../views/events/leaderboard.php';
    }
}
