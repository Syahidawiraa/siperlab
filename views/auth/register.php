<?php
$pageTitle = 'Pendaftaran Akun Peminjam';
require __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center my-4 py-2">
    <div class="col-md-8 col-lg-7">
        <div class="card card-custom p-4">
            <!-- Header Registrasi -->
            <div class="text-center mb-4">
                <div class="mb-2 text-primary fs-1">
                    <i class="bi bi-person-plus"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1">Registrasi Akun Peminjam</h5>
                <p class="text-muted small mb-0">Pendaftaran akun bagi Mahasiswa dan Dosen untuk peminjaman ruangan</p>
            </div>

            <form action="<?= base_url('index.php?page=register-proses') ?>" method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Nama lengkap" required>
                    </div>

                    <div class="col-md-6">
                        <label for="nomor_induk" class="form-label">NIM / NIP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nomor_induk" name="nomor_induk" placeholder="NIM atau NIP" required>
                    </div>

                    <div class="col-md-6">
                        <label for="prodi_unit" class="form-label">Program Studi / Unit</label>
                        <input type="text" class="form-control" id="prodi_unit" name="prodi_unit" placeholder="Contoh: S1 Teknik Informatika">
                    </div>

                    <div class="col-md-6">
                        <label for="no_telp" class="form-label">Nomor WhatsApp / HP</label>
                        <input type="text" class="form-control" id="no_telp" name="no_telp" placeholder="08xxxxxxxxxx">
                    </div>

                    <div class="col-md-6">
                        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Username tanpa spasi" required>
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">Email Kampus / Aktif <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="nama@kampus.ac.id" required>
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control border-end-0" id="password" name="password" placeholder="Minimal 6 karakter" required>
                            <button class="btn btn-outline-secondary bg-white border-start-0 btn-toggle-password" type="button" data-target="password" title="Lihat password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="confirm_password" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control border-end-0" id="confirm_password" name="confirm_password" placeholder="Ulangi password" required>
                            <button class="btn btn-outline-secondary bg-white border-start-0 btn-toggle-password" type="button" data-target="confirm_password" title="Lihat password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-check2-circle me-1"></i> Daftar Sekarang
                    </button>
                </div>
            </form>

            <div class="text-center pt-3 mt-3 border-top">
                <span class="text-muted small">Sudah memiliki akun?</span>
                <a href="<?= base_url('index.php?page=login') ?>" class="text-primary small text-decoration-none fw-semibold ms-1">Login di sini</a>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
