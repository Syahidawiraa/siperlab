<?php
$pageTitle = 'Verifikasi Pengajuan';
require __DIR__ . '/../layouts/header.php';
?>

<!-- Header Halaman -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0.5">Verifikasi Permohonan Peminjaman</h4>
        <div class="text-secondary small">Daftar permintaan booking sarana prasarana yang memerlukan peninjauan dan persetujuan jadwal</div>
    </div>
    <div>
        <span class="badge badge-status-menunggu px-2.5 py-1.5" style="font-size: 12px;">
            <i class="bi bi-inbox me-1"></i><?= count($daftarPengajuan) ?> Permohonan Masuk
        </span>
    </div>
</div>

<!-- Tabel Pengajuan -->
<div class="card card-custom overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-custom mb-0">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Peminjam</th>
                    <th>Ruangan &amp; Lokasi</th>
                    <th>Jadwal Kegiatan</th>
                    <th>Keperluan</th>
                    <th class="text-end">Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftarPengajuan)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-check2-circle text-muted fs-2 d-block mb-1"></i>
                            <div class="fw-semibold text-dark small">Tidak ada antrean verifikasi</div>
                            <div class="text-muted small" style="font-size: 12px;">Seluruh pengajuan peminjaman telah diproses.</div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarPengajuan as $p): 
                        $words = explode(' ', trim($p['nama_lengkap']));
                        $pInitials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                    ?>
                        <tr>
                            <td>
                                <code class="text-dark fw-semibold" style="font-size: 11px;"><?= htmlspecialchars($p['kode_booking']) ?></code>
                                <div class="text-muted" style="font-size: 11px;"><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar-box">
                                        <?= $pInitials ?>
                                    </div>
                                    <div>
                                        <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                            <span class="fw-semibold text-dark" style="font-size: 13px;"><?= htmlspecialchars($p['nama_lengkap']) ?></span>
                                            <?= badgeTierRole((int)($p['user_points'] ?? 0), true) ?>
                                        </div>
                                        <div class="text-muted" style="font-size: 11px;"><?= htmlspecialchars($p['nomor_induk']) ?> &bull; <?= htmlspecialchars($p['prodi_unit']) ?></div>
                                        <div class="text-muted" style="font-size: 11px;"><i class="bi bi-telephone me-0.5"></i><?= htmlspecialchars($p['no_telp'] ?? '-') ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark" style="font-size: 13px;"><?= htmlspecialchars($p['nama_ruangan']) ?></div>
                                <code class="text-muted" style="font-size: 10px;"><?= htmlspecialchars($p['kode_ruangan']) ?></code>
                                <div class="text-muted" style="font-size: 11px;"><i class="bi bi-geo-alt me-0.5"></i><?= htmlspecialchars($p['lokasi']) ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark" style="font-size: 12px;"><?= formatTanggalIndo($p['tanggal_pinjam']) ?></div>
                                <div class="text-muted" style="font-size: 11px;"><?= substr($p['jam_mulai'], 0, 5) ?> - <?= substr($p['jam_selesai'], 0, 5) ?> WIB</div>
                            </td>
                            <td>
                                <?php if (!empty($p['is_open_event'])): ?>
                                    <div class="mb-1">
                                        <span class="badge bg-primary text-white" style="font-size: 10px;">
                                            <i class="bi bi-megaphone me-0.5"></i>EVENT: <?= htmlspecialchars($p['kategori_acara'] ?? 'Seminar') ?>
                                        </span>
                                    </div>
                                    <div class="fw-bold text-primary" style="font-size: 12.5px;"><?= htmlspecialchars($p['judul_acara'] ?? $p['keperluan']) ?></div>
                                    <div class="text-secondary text-truncate" style="max-width: 240px; font-size: 11.5px;" title="<?= htmlspecialchars($p['deskripsi_acara'] ?? '') ?>">
                                        <?= htmlspecialchars($p['deskripsi_acara'] ?? $p['keperluan']) ?>
                                    </div>
                                    <div class="text-muted mt-0.5" style="font-size: 11px;">
                                        <i class="bi bi-people-fill me-0.5"></i>Kuota Maksimal: <strong><?= (int)$p['kuota_maksimal'] ?> Audience</strong>
                                    </div>
                                <?php else: ?>
                                    <div class="text-truncate" style="max-width: 220px; font-size: 12px;" title="<?= htmlspecialchars($p['keperluan']) ?>">
                                        <?= htmlspecialchars($p['keperluan']) ?>
                                    </div>
                                    <div class="text-muted" style="font-size: 11px;"><?= $p['jumlah_peserta'] ?> Peserta</div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1.5">
                                    <!-- Tombol Terima (Modal Approve) -->
                                    <button type="button" class="btn btn-sm btn-success px-2.5 py-1" style="font-size: 12px;" data-bs-toggle="modal" data-bs-target="#modalApprove<?= $p['id'] ?>">
                                        <i class="bi bi-check-lg me-0.5"></i> Terima
                                    </button>

                                    <!-- Tombol Tolak (Modal Reject) -->
                                    <button type="button" class="btn btn-sm btn-outline-danger px-2.5 py-1" style="font-size: 12px;" data-bs-toggle="modal" data-bs-target="#modalReject<?= $p['id'] ?>">
                                        <i class="bi bi-x-lg me-0.5"></i> Tolak
                                    </button>
                                </div>

                                <!-- Modal Terima (Approve) -->
                                <div class="modal fade text-start" id="modalApprove<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="<?= base_url('index.php?page=admin-pengajuan-approve') ?>" method="POST">
                                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                                <div class="modal-header">
                                                    <h6 class="modal-title fw-bold text-success"><i class="bi bi-check-circle me-1.5"></i>Persetujuan Permohonan Peminjaman</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-3">
                                                    <div class="p-2.5 bg-light border rounded small mb-3 text-secondary" style="font-size: 12px;">
                                                        <strong>Kode:</strong> <?= htmlspecialchars($p['kode_booking']) ?> &bull; 
                                                        <strong>Ruangan:</strong> <?= htmlspecialchars($p['nama_ruangan']) ?><br>
                                                        <strong>Jadwal:</strong> <?= formatTanggalIndo($p['tanggal_pinjam']) ?> (<?= substr($p['jam_mulai'], 0, 5) ?> - <?= substr($p['jam_selesai'], 0, 5) ?> WIB)<br>
                                                        <strong>Peminjam:</strong> <?= htmlspecialchars($p['nama_lengkap']) ?>
                                                    </div>
                                                    <label class="form-label">Catatan Persetujuan (Opsional)</label>
                                                    <textarea name="catatan_admin" class="form-control" rows="3" placeholder="Contoh: Disetujui. Pengambilan kunci di pos Sarpras 15 menit sebelum kegiatan.">Disetujui oleh Pengelola Sarpras/Lab.</textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-success btn-sm">Konfirmasi Terima</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Tolak (Reject) -->
                                <div class="modal fade text-start" id="modalReject<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="<?= base_url('index.php?page=admin-pengajuan-reject') ?>" method="POST">
                                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                                <div class="modal-header">
                                                    <h6 class="modal-title fw-bold text-danger"><i class="bi bi-x-circle me-1.5"></i>Penolakan Permohonan Peminjaman</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-3">
                                                    <div class="p-2.5 bg-light border rounded small mb-3 text-secondary" style="font-size: 12px;">
                                                        <strong>Kode:</strong> <?= htmlspecialchars($p['kode_booking']) ?> &bull; 
                                                        <strong>Peminjam:</strong> <?= htmlspecialchars($p['nama_lengkap']) ?><br>
                                                        <strong>Ruangan:</strong> <?= htmlspecialchars($p['nama_ruangan']) ?>
                                                    </div>
                                                    <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                                    <textarea name="alasan_penolakan" class="form-control" rows="3" placeholder="Tuliskan alasan penolakan secara jelas..." required></textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger btn-sm">Konfirmasi Tolak</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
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
