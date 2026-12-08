<?php
$pageTitle = 'Katalog Ruangan Kampus';
require __DIR__ . '/../layouts/header.php';
?>

<!-- Header Halaman -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0.5">Katalog Ruangan &amp; Laboratorium</h4>
        <div class="text-secondary small">Informasi kapasitas, fasilitas penunjang, dan jadwal ketersediaan pemakaian</div>
    </div>
    <div>
        <a href="<?= base_url('index.php?page=peminjam-form') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-calendar-plus me-1"></i> Form Pengajuan Langsung
        </a>
    </div>
</div>

<!-- Toolbar Filter -->
<div class="card card-custom p-3 mb-3">
    <form method="GET" action="<?= base_url('index.php') ?>" class="row g-2 align-items-center">
        <input type="hidden" name="page" value="katalog-ruangan">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" name="keyword" class="form-control border-start-0" placeholder="Cari nama ruangan, gedung, atau fasilitas..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
            </div>
        </div>
        <div class="col-md-4">
            <select name="kategori" class="form-select form-select-sm">
                <option value="">-- Semua Kategori Ruangan --</option>
                <option value="Laboratorium" <?= (($_GET['kategori'] ?? '') === 'Laboratorium') ? 'selected' : '' ?>>Laboratorium</option>
                <option value="Ruang Kelas" <?= (($_GET['kategori'] ?? '') === 'Ruang Kelas') ? 'selected' : '' ?>>Ruang Kelas</option>
                <option value="Auditorium" <?= (($_GET['kategori'] ?? '') === 'Auditorium') ? 'selected' : '' ?>>Auditorium</option>
                <option value="Ruang Rapat/Seminar" <?= (($_GET['kategori'] ?? '') === 'Ruang Rapat/Seminar') ? 'selected' : '' ?>>Ruang Rapat/Seminar</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-primary flex-fill">Terapkan</button>
            <a href="<?= base_url('index.php?page=katalog-ruangan') ?>" class="btn btn-sm btn-light border text-muted">Reset</a>
        </div>
    </form>
</div>

<!-- Grid Card Ruangan (Clean Institutional Catalog) -->
<?php if (empty($ruanganDetail)): ?>
    <div class="card card-custom text-center py-5">
        <i class="bi bi-search text-muted fs-2 d-block mb-1"></i>
        <div class="fw-semibold text-dark small">Ruangan tidak ditemukan</div>
        <div class="text-muted small" style="font-size: 12px;">Coba gunakan kata kunci pencarian atau kategori yang berbeda.</div>
    </div>
<?php else: ?>
    <div class="row g-3 mb-4">
        <?php foreach ($ruanganDetail as $id => $item): 
            $r = $item['data'];
            $inv = $item['inventaris'];
            $jadwal = $item['jadwal_mendatang'];

            $fotoFile = __DIR__ . '/../../assets/uploads/foto_ruangan/' . $r['foto'];
            $fotoUrl = (!empty($r['foto']) && file_exists($fotoFile)) 
                ? base_url('assets/uploads/foto_ruangan/' . $r['foto']) 
                : 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=600&q=80';
        ?>
            <div class="col-md-6 col-lg-4">
                <div class="room-card h-100 d-flex flex-column">
                    <img src="<?= $fotoUrl ?>" class="room-card-media" alt="<?= htmlspecialchars($r['nama_ruangan']) ?>">

                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div class="d-flex align-items-center gap-1.5">
                                <span class="badge bg-light text-secondary border">
                                    <?= htmlspecialchars($r['kategori']) ?>
                                </span>
                                <?php if ($r['status'] === 'Tersedia'): ?>
                                    <span class="badge badge-status-disetujui" style="font-size: 10px;">Tersedia</span>
                                <?php else: ?>
                                    <span class="badge badge-status-ditolak" style="font-size: 10px;"><?= htmlspecialchars($r['status']) ?></span>
                                <?php endif; ?>
                            </div>
                            <span class="text-secondary small fw-semibold" style="font-size: 11px;">
                                <i class="bi bi-people me-1"></i><?= $r['kapasitas'] ?> Orang
                            </span>
                        </div>

                        <h6 class="fw-bold text-dark mt-1 mb-1" style="font-size: 14px;"><?= htmlspecialchars($r['nama_ruangan']) ?></h6>
                        <div class="text-muted small mb-2" style="font-size: 11px;">
                            <code class="text-dark"><?= htmlspecialchars($r['kode_ruangan']) ?></code> &bull; <i class="bi bi-geo-alt me-0.5"></i><?= htmlspecialchars($r['lokasi']) ?>
                        </div>

                        <!-- Fasilitas -->
                        <div class="mb-2.5">
                            <span class="text-muted small d-block mb-0.5" style="font-size: 11px; font-weight: 600;">Fasilitas Utama:</span>
                            <div class="text-secondary small text-truncate" style="font-size: 12px; line-height: 1.45;" title="<?= htmlspecialchars($r['fasilitas']) ?>">
                                <?= htmlspecialchars($r['fasilitas']) ?>
                            </div>
                        </div>

                        <!-- Inventaris Singkat -->
                        <?php if (!empty($inv)): ?>
                            <div class="mb-3">
                                <span class="text-muted small d-block mb-1" style="font-size: 11px; font-weight: 600;">Alat Terpasang:</span>
                                <div class="d-flex flex-wrap gap-1">
                                    <?php foreach (array_slice($inv, 0, 2) as $iv): ?>
                                        <span class="badge bg-light text-secondary border" style="font-size: 10px;">
                                            <?= htmlspecialchars($iv['nama_barang']) ?>
                                        </span>
                                    <?php endforeach; ?>
                                    <?php if (count($inv) > 2): ?>
                                        <span class="badge bg-light text-muted border" style="font-size: 10px;">+<?= count($inv) - 2 ?> alat lainnya</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Tombol Aksi -->
                        <div class="mt-auto pt-2.5 border-top d-flex gap-2">
                            <button type="button" class="btn btn-light border btn-sm flex-fill" style="font-size: 12px;" data-bs-toggle="modal" data-bs-target="#modalJadwal<?= $r['id'] ?>">
                                <i class="bi bi-calendar-range me-1"></i> Cek Jadwal
                            </button>

                            <?php if ($r['status'] === 'Tersedia'): ?>
                                <a href="<?= base_url('index.php?page=peminjam-form&ruangan_id=' . $r['id']) ?>" class="btn btn-primary btn-sm flex-fill" style="font-size: 12px;">
                                    Ajukan Pinjam
                                </a>
                            <?php else: ?>
                                <button class="btn btn-light border btn-sm flex-fill text-muted" style="font-size: 12px;" disabled>
                                    Nonaktif
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Modal Jadwal -->
                <div class="modal fade" id="modalJadwal<?= $r['id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h6 class="modal-title fw-bold text-dark">Jadwal Pemakaian: <?= htmlspecialchars($r['nama_ruangan']) ?></h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-3">
                                <div class="text-muted small mb-2" style="font-size: 12px;">Daftar peminjaman mendatang yang telah disetujui resmi:</div>

                                <?php if (empty($jadwal)): ?>
                                    <div class="p-3 bg-light border rounded text-success small mb-0" style="font-size: 12px;">
                                        <i class="bi bi-check-circle me-1"></i> Tidak ada jadwal pemakaian mendatang. Ruangan siap dipinjam.
                                    </div>
                                <?php else: ?>
                                    <div class="list-group list-group-flush border rounded">
                                        <?php foreach ($jadwal as $jw): ?>
                                            <div class="list-group-item p-2.5">
                                                <div class="d-flex justify-content-between align-items-center mb-0.5">
                                                    <strong class="text-dark small" style="font-size: 12px;"><?= formatTanggalIndo($jw['tanggal_pinjam']) ?></strong>
                                                    <span class="badge bg-light text-dark border font-monospace" style="font-size: 11px;">
                                                        <?= substr($jw['jam_mulai'], 0, 5) ?> - <?= substr($jw['jam_selesai'], 0, 5) ?> WIB
                                                    </span>
                                                </div>
                                                <div class="text-secondary small" style="font-size: 12px;"><?= htmlspecialchars($jw['keperluan']) ?></div>
                                                <div class="text-muted" style="font-size: 11px;">Peminjam: <?= htmlspecialchars($jw['nama_lengkap']) ?></div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Tutup</button>
                                <?php if ($r['status'] === 'Tersedia'): ?>
                                    <a href="<?= base_url('index.php?page=peminjam-form&ruangan_id=' . $r['id']) ?>" class="btn btn-primary btn-sm">
                                        Lanjut ke Form Pinjam
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
