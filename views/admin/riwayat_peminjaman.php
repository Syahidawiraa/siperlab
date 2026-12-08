<?php
$pageTitle = 'Laporan Riwayat Peminjaman';
require __DIR__ . '/../layouts/header.php';
?>

<!-- Header Halaman -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0.5">Laporan Riwayat Peminjaman</h4>
        <div class="text-secondary small">Rekapitulasi seluruh riwayat peminjaman sarana prasarana dan pencatatan status pengembalian</div>
    </div>
    <div class="no-print">
        <button type="button" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1.5" onclick="window.print();">
            <i class="bi bi-printer"></i>
            <span>Cetak Rekap Laporan</span>
        </button>
    </div>
</div>

<!-- Header Khusus Print Cetak Resmi -->
<div class="d-none print-only mb-4 text-center border-bottom pb-3">
    <h5 class="fw-bold text-dark mb-0.5">BIRO SARANA DAN PRASARANA KAMPUS</h5>
    <div class="small fw-semibold text-secondary">REKAPITULASI PEMINJAMAN RUANGAN &amp; LABORATORIUM</div>
    <div class="text-muted small" style="font-size: 11px;">Tanggal Cetak: <?= date('d F Y, H:i') ?> WIB</div>
</div>

<!-- Toolbar Filter Laporan -->
<div class="card card-custom p-3 mb-3 no-print">
    <form method="GET" action="<?= base_url('index.php') ?>" class="row g-2 align-items-center">
        <input type="hidden" name="page" value="admin-riwayat">
        
        <div class="col-md-3">
            <label class="form-label mb-1">Status Peminjaman</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">-- Semua Status --</option>
                <option value="Menunggu" <?= (($_GET['status'] ?? '') === 'Menunggu') ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                <option value="Disetujui" <?= (($_GET['status'] ?? '') === 'Disetujui') ? 'selected' : '' ?>>Disetujui</option>
                <option value="Selesai" <?= (($_GET['status'] ?? '') === 'Selesai') ? 'selected' : '' ?>>Selesai (Dikembalikan)</option>
                <option value="Ditolak" <?= (($_GET['status'] ?? '') === 'Ditolak') ? 'selected' : '' ?>>Ditolak</option>
                <option value="Dibatalkan" <?= (($_GET['status'] ?? '') === 'Dibatalkan') ? 'selected' : '' ?>>Dibatalkan</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label mb-1">Dari Tanggal</label>
            <input type="date" name="tgl_awal" class="form-control form-control-sm" value="<?= htmlspecialchars($_GET['tgl_awal'] ?? '') ?>">
        </div>

        <div class="col-md-3">
            <label class="form-label mb-1">Sampai Tanggal</label>
            <input type="date" name="tgl_akhir" class="form-control form-control-sm" value="<?= htmlspecialchars($_GET['tgl_akhir'] ?? '') ?>">
        </div>

        <div class="col-md-3 d-flex align-items-end gap-2 pt-md-3">
            <button type="submit" class="btn btn-sm btn-primary flex-fill">
                <i class="bi bi-funnel me-1"></i> Terapkan
            </button>
            <a href="<?= base_url('index.php?page=admin-riwayat') ?>" class="btn btn-sm btn-light border text-muted">Reset</a>
        </div>
    </form>
</div>

<!-- Tabel Laporan Riwayat -->
<div class="card card-custom overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-custom mb-0">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Peminjam</th>
                    <th>Ruangan &amp; Lokasi</th>
                    <th>Waktu Kegiatan</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th class="text-end no-print">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftarRiwayat)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-1"></i>
                            <div class="fw-semibold text-dark small">Tidak ada data riwayat</div>
                            <div class="small" style="font-size: 12px;">Tidak ditemukan data yang sesuai dengan filter pencarian.</div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarRiwayat as $item): ?>
                        <tr>
                            <td>
                                <code class="text-dark fw-semibold" style="font-size: 11px;"><?= htmlspecialchars($item['kode_booking']) ?></code>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark" style="font-size: 13px;"><?= htmlspecialchars($item['nama_lengkap']) ?></div>
                                <div class="text-muted" style="font-size: 11px;"><?= htmlspecialchars($item['nomor_induk']) ?> &bull; <?= htmlspecialchars($item['prodi_unit']) ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark" style="font-size: 13px;"><?= htmlspecialchars($item['nama_ruangan']) ?></div>
                                <div class="text-muted" style="font-size: 11px;"><i class="bi bi-geo-alt me-0.5"></i><?= htmlspecialchars($item['lokasi']) ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark" style="font-size: 12px;"><?= formatTanggalIndo($item['tanggal_pinjam']) ?></div>
                                <div class="text-muted" style="font-size: 11px;"><?= substr($item['jam_mulai'], 0, 5) ?> - <?= substr($item['jam_selesai'], 0, 5) ?> WIB</div>
                            </td>
                            <td>
                                <?php if (!empty($item['is_open_event'])): ?>
                                    <span class="badge bg-primary text-white mb-0.5" style="font-size: 10px;">
                                        EVENT: <?= htmlspecialchars($item['kategori_acara'] ?? 'Seminar') ?>
                                    </span>
                                    <?php if ((int)($item['point_awarded'] ?? 0) > 0): ?>
                                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle mb-0.5" style="font-size: 10px;">
                                            <i class="bi bi-star-fill text-warning me-0.5"></i>+<?= (int)$item['point_awarded'] ?> pts
                                        </span>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <div class="text-truncate" style="max-width: 220px; font-size: 12px;" title="<?= htmlspecialchars($item['judul_acara'] ?: $item['keperluan']) ?>">
                                    <?= htmlspecialchars($item['judul_acara'] ?: $item['keperluan']) ?>
                                </div>
                                <?php if (!empty($item['catatan_admin'])): ?>
                                    <div class="text-success mt-0.5" style="font-size: 11px;"><i class="bi bi-chat-left-quote me-1"></i><?= htmlspecialchars($item['catatan_admin']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($item['alasan_penolakan'])): ?>
                                    <div class="text-danger mt-0.5" style="font-size: 11px;"><i class="bi bi-x-circle me-1"></i><?= htmlspecialchars($item['alasan_penolakan']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= badgeStatusBooking($item['status']) ?>
                                <?php if ($item['status'] === 'Selesai' && !empty($item['tgl_pengembalian'])): ?>
                                    <div class="text-muted mt-1" style="font-size: 11px;">Kembali: <?= date('d/m/Y H:i', strtotime($item['tgl_pengembalian'])) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end no-print">
                                <div class="d-inline-flex gap-1 align-items-center">
                                    <?php if ($item['status'] === 'Disetujui' || $item['status'] === 'Selesai'): ?>
                                        <a href="<?= base_url('index.php?page=cetak-bukti&id=' . $item['id']) ?>" class="btn btn-sm btn-light border px-2 py-1" style="font-size: 11px;" title="Cetak Surat Izin Resmi" target="_blank">
                                            <i class="bi bi-printer me-0.5"></i> Surat
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($item['status'] === 'Disetujui'): ?>
                                        <!-- Tombol Catat Pengembalian -->
                                        <button type="button" class="btn btn-sm btn-outline-primary px-2 py-1" style="font-size: 11px;" data-bs-toggle="modal" data-bs-target="#modalKembali<?= $item['id'] ?>">
                                            <i class="bi bi-box-arrow-in-down-left me-0.5"></i> Selesai
                                        </button>

                                        <!-- Modal Catat Pengembalian -->
                                        <div class="modal fade text-start" id="modalKembali<?= $item['id'] ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="<?= base_url('index.php?page=admin-pengembalian') ?>" method="POST">
                                                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                                        <div class="modal-header">
                                                            <h6 class="modal-title fw-bold text-dark"><i class="bi bi-check2-circle text-primary me-1.5"></i>Catat Pengembalian Ruangan</h6>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body p-3">
                                                            <div class="p-2.5 bg-light border rounded small mb-3 text-secondary" style="font-size: 12px;">
                                                                Konfirmasi ruangan <strong><?= htmlspecialchars($item['nama_ruangan']) ?></strong> 
                                                                telah selesai digunakan oleh <strong><?= htmlspecialchars($item['nama_lengkap']) ?></strong> 
                                                                dan seluruh inventaris telah diperiksa.
                                                            </div>
                                                            <label class="form-label">Catatan Pemeriksaan Inventaris:</label>
                                                            <textarea name="catatan_pengembalian" class="form-control" rows="3" placeholder="Contoh: Ruangan telah dirapikan kembali, AC dan proyektor dimatikan, semua perangkat lengkap.">Ruangan dan inventaris telah dicek dan dikembalikan dalam kondisi lengkap &amp; baik.</textarea>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-primary btn-sm">Simpan Status Selesai</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php elseif ($item['status'] !== 'Disetujui' && $item['status'] !== 'Selesai'): ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
