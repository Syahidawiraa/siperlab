<?php
/**
 * Layout Navbar
 */
$user = currentUser();
$currentPage = $_GET['page'] ?? 'home';
?>
<nav class="navbar navbar-expand-lg navbar-custom sticky-top no-print">
    <div class="container">
        <!-- Logo Brand -->
        <a class="navbar-brand" href="<?= base_url() ?>">
            <i class="bi bi-building-gear"></i>
            <span>SIPERLAB</span>
        </a>

        <!-- Toggler Mobile -->
        <button class="navbar-toggler border-0 shadow-none p-1" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-1">
                <?php if (isLoggedIn()): ?>
                    <?php if ($user['role'] === 'admin'): ?>
                        <!-- Menu Admin -->
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'admin-dashboard' ? 'active' : '' ?>" href="<?= base_url('index.php?page=admin-dashboard') ?>">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'admin-ruangan' ? 'active' : '' ?>" href="<?= base_url('index.php?page=admin-ruangan') ?>">
                                <i class="bi bi-door-open me-1"></i> Kelola Ruangan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'admin-pengajuan' ? 'active' : '' ?>" href="<?= base_url('index.php?page=admin-pengajuan') ?>">
                                <i class="bi bi-check2-square me-1"></i> Verifikasi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'admin-riwayat' ? 'active' : '' ?>" href="<?= base_url('index.php?page=admin-riwayat') ?>">
                                <i class="bi bi-file-earmark-text me-1"></i> Riwayat
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'events' ? 'active' : '' ?>" href="<?= base_url('index.php?page=events') ?>">
                                <i class="bi bi-megaphone me-1"></i> Portal Event
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'leaderboard' ? 'active' : '' ?>" href="<?= base_url('index.php?page=leaderboard') ?>">
                                <i class="bi bi-trophy me-1"></i> Leaderboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'kalender' ? 'active' : '' ?>" href="<?= base_url('index.php?page=kalender') ?>">
                                <i class="bi bi-calendar3 me-1"></i> Kalender
                            </a>
                        </li>

                    <?php elseif ($user['role'] === 'peminjam'): ?>
                        <!-- Menu Peminjam -->
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'peminjam-dashboard' ? 'active' : '' ?>" href="<?= base_url('index.php?page=peminjam-dashboard') ?>">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'katalog-ruangan' ? 'active' : '' ?>" href="<?= base_url('index.php?page=katalog-ruangan') ?>">
                                <i class="bi bi-grid me-1"></i> Ruangan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'events' ? 'active' : '' ?>" href="<?= base_url('index.php?page=events') ?>">
                                <i class="bi bi-megaphone me-1"></i> Event &amp; Workshop
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'leaderboard' ? 'active' : '' ?>" href="<?= base_url('index.php?page=leaderboard') ?>">
                                <i class="bi bi-trophy me-1"></i> Leaderboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'kalender' ? 'active' : '' ?>" href="<?= base_url('index.php?page=kalender') ?>">
                                <i class="bi bi-calendar3 me-1"></i> Kalender
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'peminjam-form' ? 'active' : '' ?>" href="<?= base_url('index.php?page=peminjam-form') ?>">
                                <i class="bi bi-calendar-plus me-1"></i> Ajukan
                            </a>
                        </li>
                    <?php endif; ?>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'katalog-ruangan' ? 'active' : '' ?>" href="<?= base_url('index.php?page=katalog-ruangan') ?>">
                            <i class="bi bi-grid me-1"></i> Katalog Ruangan
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <!-- Sisi Kanan: Akun Pengguna / Tombol Masuk -->
            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <?php if (isLoggedIn()): ?>
                    <div class="dropdown">
                        <button class="btn btn-light border btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle text-secondary"></i>
                            <span class="fw-semibold text-dark"><?= htmlspecialchars($user['nama_lengkap']) ?></span>
                            <?php if ($user['role'] === 'admin'): ?>
                                <span class="badge bg-secondary" style="font-size: 11px;">Admin</span>
                            <?php else: ?>
                                <?= badgeTierRole((int)$user['points'], true) ?>
                                <span class="badge bg-white text-dark border font-monospace" style="font-size: 10.5px;">
                                    <?= number_format((int)$user['points']) ?> pts
                                </span>
                            <?php endif; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-1" style="min-width: 230px;">
                            <li class="px-3 py-2 text-muted small border-bottom">
                                <div><strong><?= htmlspecialchars($user['nama_lengkap']) ?></strong></div>
                                <div><?= htmlspecialchars($user['nomor_induk'] ?? '') ?></div>
                                <div style="font-size: 11px;"><?= htmlspecialchars($user['prodi_unit'] ?? '') ?></div>
                                <?php if ($user['role'] === 'peminjam'): ?>
                                    <div class="mt-1.5 pt-1.5 border-top d-flex justify-content-between align-items-center">
                                        <?= badgeTierRole((int)$user['points'], true) ?>
                                        <strong class="text-primary font-monospace"><?= number_format((int)$user['points']) ?> Poin</strong>
                                    </div>
                                <?php endif; ?>
                            </li>
                            <?php if ($user['role'] === 'peminjam'): ?>
                                <li>
                                    <a class="dropdown-item py-2" href="<?= base_url('index.php?page=leaderboard') ?>">
                                        <i class="bi bi-trophy text-warning me-1.5"></i> Lihat Leaderboard &amp; Peran
                                    </a>
                                </li>
                            <?php endif; ?>
                            <li>
                                <a class="dropdown-item text-danger py-2" href="<?= base_url('index.php?page=logout') ?>">
                                    <i class="bi bi-box-arrow-right me-1.5"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= base_url('index.php?page=login') ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                    <a href="<?= base_url('index.php?page=register') ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-person-plus me-1"></i> Daftar
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
