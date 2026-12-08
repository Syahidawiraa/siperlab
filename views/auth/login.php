<?php
$pageTitle = 'Login';
require __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center my-4 py-2">
    <div class="col-md-5 col-lg-4">
        <div class="card card-custom p-4">
            <!-- Header Login -->
            <div class="text-center mb-4">
                <div class="mb-2 text-primary fs-1">
                    <i class="bi bi-building-gear"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1">SIPERLAB</h5>
                <p class="text-muted small mb-0">Sistem Peminjaman Ruangan &amp; Lab</p>
            </div>

            <!-- Form Login -->
            <form action="<?= base_url('index.php?page=login-proses') ?>" method="POST">
                <div class="mb-3">
                    <label for="identity" class="form-label">Username / NIM / NIP</label>
                    <input type="text" class="form-control" id="identity" name="identity" placeholder="Masukkan Username atau NIM" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control border-end-0" id="password" name="password" placeholder="Masukkan password" required>
                        <button class="btn btn-outline-secondary bg-white border-start-0 btn-toggle-password" type="button" data-target="password" title="Lihat password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </button>
                </div>
            </form>

            <div class="text-center pt-3 mt-3 border-top">
                <span class="text-muted small">Belum punya akun peminjam?</span>
                <a href="<?= base_url('index.php?page=register') ?>" class="text-primary small text-decoration-none fw-semibold ms-1">Daftar di sini</a>
            </div>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
