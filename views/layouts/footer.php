<?php
/**
 * Layout Footer
 */
?>
    </div><!-- End container -->
</main>

<footer class="py-4 mt-auto">
    <div class="container text-center">
        <div class="row align-items-center">
            <div class="col-md-6 text-md-start mb-2 mb-md-0">
                <span class="fw-semibold text-dark"><?= APP_NAME ?></span> &copy; <?= date('Y') ?> - Sistem Peminjaman Ruangan & Lab Kampus
            </div>
            
        </div>
    </div>
</footer>

<!-- Bootstrap 5 Bundle JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 CDN untuk Dialog Konfirmasi & Alert Modern -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Custom App JS -->
<script src="<?= base_url('assets/js/app.js?v=' . filemtime(__DIR__ . '/../../assets/js/app.js')) ?>"></script>

</body>
</html>
