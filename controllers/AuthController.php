<?php
/**
 * Class AuthController
 * Menangani proses otentikasi: login, register peminjam baru, dan logout.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/UserModel.php';

class AuthController {
    private UserModel $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    /**
     * Tampilkan halaman login
     */
    public function showLogin(): void {
        if (isLoggedIn()) {
            if ($_SESSION['role'] === 'admin') {
                header('Location: ' . base_url('index.php?page=admin-dashboard'));
            } else {
                header('Location: ' . base_url('index.php?page=peminjam-dashboard'));
            }
            exit;
        }

        require __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Proses autentikasi login (Admin & Peminjam)
     */
    public function processLogin(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('index.php?page=login'));
            exit;
        }

        $identity = trim($_POST['identity'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($identity) || empty($password)) {
            setFlash('danger', 'Username/Email/NIM dan Password wajib diisi.');
            header('Location: ' . base_url('index.php?page=login'));
            exit;
        }

        $user = $this->userModel->findByIdentifier($identity);

        if ($user && password_verify($password, $user['password'])) {
            // Set session login
            $_SESSION['user_id']      = $user['id'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['nomor_induk']  = $user['nomor_induk'];
            $_SESSION['username']     = $user['username'];
            $_SESSION['email']        = $user['email'];
            $_SESSION['role']         = $user['role'];
            $_SESSION['prodi_unit']   = $user['prodi_unit'];
            $_SESSION['points']       = (int)($user['points'] ?? 0);
            $_SESSION['tier_role']    = $user['tier_role'] ?? 'Campus Explorer';

            setFlash('success', 'Selamat datang, ' . htmlspecialchars($user['nama_lengkap']) . '!');

            if ($user['role'] === 'admin') {
                header('Location: ' . base_url('index.php?page=admin-dashboard'));
            } else {
                header('Location: ' . base_url('index.php?page=peminjam-dashboard'));
            }
            exit;
        } else {
            setFlash('danger', 'Kombinasi identitas atau kata sandi tidak valid.');
            header('Location: ' . base_url('index.php?page=login'));
            exit;
        }
    }

    /**
     * Tampilkan form registrasi akun peminjam baru
     */
    public function showRegister(): void {
        if (isLoggedIn()) {
            header('Location: ' . base_url('index.php?page=peminjam-dashboard'));
            exit;
        }

        require __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Proses pendaftaran akun peminjam baru
     */
    public function processRegister(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . base_url('index.php?page=register'));
            exit;
        }

        $namaLengkap = trim($_POST['nama_lengkap'] ?? '');
        $nomorInduk  = trim($_POST['nomor_induk'] ?? '');
        $username    = trim($_POST['username'] ?? '');
        $email       = trim($_POST['email'] ?? '');
        $noTelp      = trim($_POST['no_telp'] ?? '');
        $prodiUnit   = trim($_POST['prodi_unit'] ?? '');
        $password    = trim($_POST['password'] ?? '');
        $confirmPass = trim($_POST['confirm_password'] ?? '');

        // Validasi input
        if (empty($namaLengkap) || empty($nomorInduk) || empty($username) || empty($email) || empty($password)) {
            setFlash('danger', 'Semua kolom yang memiliki tanda bintang (*) wajib diisi.');
            header('Location: ' . base_url('index.php?page=register'));
            exit;
        }

        if ($password !== $confirmPass) {
            setFlash('danger', 'Konfirmasi password tidak cocok.');
            header('Location: ' . base_url('index.php?page=register'));
            exit;
        }

        if (strlen($password) < 6) {
            setFlash('danger', 'Password minimal 6 karakter.');
            header('Location: ' . base_url('index.php?page=register'));
            exit;
        }

        // Cek duplikasi
        if ($this->userModel->isExists($username, $email, $nomorInduk)) {
            setFlash('danger', 'NIM/NIP, Username, atau Email sudah terdaftar dalam sistem.');
            header('Location: ' . base_url('index.php?page=register'));
            exit;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $saved = $this->userModel->register([
            'nama_lengkap' => $namaLengkap,
            'nomor_induk'  => $nomorInduk,
            'username'     => $username,
            'email'        => $email,
            'no_telp'      => $noTelp,
            'prodi_unit'   => $prodiUnit,
            'password'     => $hashedPassword
        ]);

        if ($saved) {
            setFlash('success', 'Pendaftaran akun berhasil! Silakan masuk dengan akun Anda.');
            header('Location: ' . base_url('index.php?page=login'));
            exit;
        } else {
            setFlash('danger', 'Terjadi kesalahan sistem saat mendaftar. Silakan coba kembali.');
            header('Location: ' . base_url('index.php?page=register'));
            exit;
        }
    }

    /**
     * Logout
     */
    public function logout(): void {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        
        session_start();
        setFlash('info', 'Anda telah berhasil keluar dari sistem.');
        header('Location: ' . base_url('index.php?page=login'));
        exit;
    }
}
