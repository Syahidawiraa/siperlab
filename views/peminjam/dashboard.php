<?php
$pageTitle = 'Dashboard Peminjam';
require __DIR__ . '/../layouts/header.php';
$tierInfo = getTierRoleByPoints((int)$user['points']);
?>

<!-- Header Peminjam -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0.5">Layanan Peminjaman &amp; Event Kampus</h4>
        <div class="text-secondary small">
            <?= htmlspecialchars($user['nama_lengkap']) ?> (<?= htmlspecialchars($user['nomor_induk']) ?>) &bull; <?= htmlspecialchars($user['prodi_unit']) ?>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('index.php?page=events') ?>" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-megaphone me-1"></i> Portal Event
        </a>
        <a href="<?= base_url('index.php?page=peminjam-form&mode=event') ?>" class="btn btn-outline-success btn-sm">
            <i class="bi bi-stars me-1"></i> Ajukan Event
        </a>
        <a href="<?= base_url('index.php?page=peminjam-form') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-calendar-plus me-1"></i> Ajukan Ruangan
        </a>
    </div>
</div>

<!-- Kartu Progres Poin & Peran Kontributor -->
<div class="card card-custom p-3 mb-3">
    <div class="row g-3 align-items-center">
        <div class="col-md-5">
            <div class="d-flex align-items-center gap-3">
                <div class="metric-icon" style="background-color: <?= $tierInfo['current']['bg'] ?>; color: <?= $tierInfo['current']['color'] ?>; border: 1px solid <?= $tierInfo['current']['border'] ?>;">
                    <i class="bi <?= $tierInfo['current']['icon'] ?>"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold" style="font-size: 11px; text-transform: uppercase;">Peran Kontributor Anda</div>
                    <div class="d-flex align-items-center gap-2 mt-0.5">
                        <?= badgeTierRole((int)$user['points']) ?>
                        <span class="fw-bold text-dark font-monospace" style="font-size: 15px;"><?= number_format((int)$user['points']) ?> pts</span>
                    </div>
                    <div class="text-muted mt-0.5" style="font-size: 11px;"><?= htmlspecialchars($tierInfo['current']['description']) ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <?php if ($tierInfo['next']): ?>
                <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 11.5px;">
                    <span class="text-secondary">Menuju <strong><?= htmlspecialchars($tierInfo['next']['name']) ?></strong></span>
                    <span class="text-primary fw-semibold font-monospace"><?= number_format($tierInfo['points_needed']) ?> pts lagi</span>
                </div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-primary" style="width: <?= $tierInfo['progress_pct'] ?>%;"></div>
                </div>
                <div class="text-muted mt-1" style="font-size: 10.5px;">Target jenjang berikutnya: <?= number_format($tierInfo['next']['min_points']) ?> poin</div>
            <?php else: ?>
                <div class="p-2 bg-warning-subtle text-dark border border-warning-subtle rounded small" style="font-size: 11.5px;">
                    <i class="bi bi-trophy-fill text-warning me-1"></i> <strong>Peran Tertinggi Tercapai!</strong> Anda berada di puncak jenjang <em>Campus Visionary</em>.
                </div>
            <?php endif; ?>
        </div>
        <div class="col-md-3 text-md-end">
            <a href="<?= base_url('index.php?page=leaderboard') ?>" class="btn btn-light border btn-sm w-100 w-md-auto">
                <i class="bi bi-trophy text-warning me-1"></i> Lihat Leaderboard &amp; Peran
            </a>
        </div>
    </div>
</div>

<!-- Notifikasi Event Menunggu Feedback Audience -->
<?php if (!empty($pendingFeedbacks)): ?>
    <div class="card card-custom border-warning mb-3" style="background-color: #fffbeb;">
        <div class="card-body p-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-2">
                <div class="fw-bold text-dark small">
                    <i class="bi bi-chat-square-heart-fill text-warning me-1.5"></i>
                    <?= count($pendingFeedbacks) ?> Event yang Anda ikuti telah selesai — Berikan Feedback untuk Penyelenggara!
                </div>
                <span class="text-muted" style="font-size: 11px;">Feedback Anda menentukan poin &amp; peringkat penyelenggara di Leaderboard.</span>
            </div>
            <div class="d-flex flex-column gap-2">
                <?php foreach ($pendingFeedbacks as $pf): ?>
                    <div class="bg-white border rounded p-2.5 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                        <div>
                            <div class="fw-semibold text-dark small"><?= htmlspecialchars($pf['judul_acara']) ?></div>
                            <div class="text-muted" style="font-size: 11px;">
                                Penyelenggara: <strong><?= htmlspecialchars($pf['organizer_nama']) ?></strong> &bull; <?= formatTanggalIndo($pf['tanggal_pinjam']) ?> &bull; <?= htmlspecialchars($pf['nama_ruangan']) ?>
                            </div>
                        </div>
                        <button type="button" class="btn btn-warning btn-sm text-dark fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#modalFeedbackDash<?= $pf['id'] ?>">
                            <i class="bi bi-star-fill me-1"></i> Beri Feedback
                        </button>
                    </div>

                    <!-- Modal Feedback dari Dashboard -->
                    <div class="modal fade text-start" id="modalFeedbackDash<?= $pf['id'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="<?= base_url('index.php?page=event-feedback') ?>" method="POST">
                                    <input type="hidden" name="event_id" value="<?= $pf['id'] ?>">
                                    <input type="hidden" name="redirect_to" value="dashboard">
                                    <div class="modal-header">
                                        <h6 class="modal-title fw-bold text-dark"><i class="bi bi-star-fill text-warning me-1.5"></i>Feedback Audience</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-3">
                                        <div class="p-2.5 bg-light border rounded small mb-3">
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($pf['judul_acara']) ?></div>
                                            <div class="text-muted" style="font-size: 11.5px;">Penyelenggara: <?= htmlspecialchars($pf['organizer_nama']) ?></div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Penilaian Keseluruhan Acara <span class="text-danger">*</span></label>
                                            <select name="rating" class="form-select" required>
                                                <option value="5">⭐⭐⭐⭐⭐ (5/5) - Luar Biasa &amp; Sangat Memuaskan (+Maks 180 Poin)</option>
                                                <option value="4">⭐⭐⭐⭐ (4/5) - Bagus &amp; Bermanfaat (+Maks 125 Poin)</option>
                                                <option value="3">⭐⭐⭐ (3/5) - Cukup Baik (+Maks 70 Poin)</option>
                                                <option value="2">⭐⭐ (2/5) - Kurang Memuaskan (+15 Poin)</option>
                                                <option value="1">⭐ (1/5) - Tidak Sesuai Harapan (+0 Poin)</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Seberapa Meaningful / Berdampak Acara Ini? <span class="text-danger">*</span></label>
                                            <select name="impact_score" class="form-select" required>
                                                <option value="5">5 - Sangat Meaningful &amp; Aplikatif</option>
                                                <option value="4">4 - Cukup Berdampak &amp; Menambah Wawasan</option>
                                                <option value="3">3 - Standar / Informatif</option>
                                                <option value="2">2 - Kurang Berdampak</option>
                                                <option value="1">1 - Tidak Bermanfaat</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="form-label">Kesan &amp; Ulasan Anda <span class="text-danger">*</span></label>
                                            <textarea name="komentar" class="form-control" rows="3" placeholder="Tuliskan apa yang Anda pelajari atau saran perbaikan (minimal 20 karakter untuk bonus poin ulasan)..." required></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary btn-sm">Kirim Feedback</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- 3 Kartu Metrik Peminjam -->
<div class="row g-3 mb-4">
    <!-- Menunggu Verifikasi -->
    <div class="col-sm-4">
        <div class="metric-card">
            <div>
                <div class="metric-label">Menunggu Verifikasi</div>
                <div class="metric-value text-warning"><?= $countMenunggu ?></div>
                <div class="text-secondary small mt-1" style="font-size: 11px;">Sedang ditinjau oleh Approver</div>
            </div>
            <div class="metric-icon bg-warning-subtle text-warning">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>
    </div>

    <!-- Disetujui (Siap Pakai) -->
    <div class="col-sm-4">
        <div class="metric-card">
            <div>
                <div class="metric-label">Disetujui / Aktif</div>
                <div class="metric-value text-success"><?= $countDisetujui ?></div>
                <div class="text-secondary small mt-1" style="font-size: 11px;">Ruangan / Event berjalan</div>
            </div>
            <div class="metric-icon bg-success-subtle text-success">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>
    </div>

    <!-- Selesai Digunakan -->
    <div class="col-sm-4">
        <div class="metric-card">
            <div>
                <div class="metric-label">Selesai Dilaksanakan</div>
                <div class="metric-value text-primary"><?= $countSelesai ?></div>
                <div class="text-secondary small mt-1" style="font-size: 11px;">Riwayat kegiatan tuntas</div>
            </div>
            <div class="metric-icon bg-primary-subtle text-primary">
                <i class="bi bi-check2-all"></i>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Riwayat Pengajuan Peminjaman & Event Saya -->
<div class="card card-custom mb-4">
    <div class="card-header card-header-clean d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold text-dark mb-0">Riwayat Pengajuan Ruangan &amp; Event yang Saya Buat</h6>
            <span class="text-muted small" style="font-size: 12px;">Pantau status persetujuan, kuota peserta, serta perolehan poin event Anda</span>
        </div>
        <a href="<?= base_url('index.php?page=peminjam-form') ?>" class="btn btn-sm btn-primary" style="font-size: 12px;">
            <i class="bi bi-plus-lg me-1"></i> Pengajuan Baru
        </a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($riwayatSaya)): ?>
            <div class="text-center py-5">
                <i class="bi bi-calendar-x text-muted fs-2 d-block mb-1"></i>
                <div class="fw-semibold text-dark small">Belum ada pengajuan peminjaman atau event</div>
                <div class="text-muted small mb-2" style="font-size: 12px;">Anda belum memiliki permohonan yang aktif.</div>
                <a href="<?= base_url('index.php?page=peminjam-form&mode=event') ?>" class="btn btn-primary btn-sm px-3">
                    Ajukan Event Pertama Anda
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Ruangan &amp; Lokasi</th>
                            <th>Waktu Kegiatan</th>
                            <th>Acara / Keperluan</th>
                            <th>Status &amp; Poin</th>
                            <th class="text-end">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayatSaya as $row): ?>
                            <tr>
                                <td>
                                    <code class="text-dark fw-semibold" style="font-size: 11px;"><?= htmlspecialchars($row['kode_booking']) ?></code>
                                    <div class="text-muted" style="font-size: 11px;"><?= date('d/m/Y', strtotime($row['created_at'])) ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark" style="font-size: 13px;"><?= htmlspecialchars($row['nama_ruangan']) ?></div>
                                    <code class="text-muted" style="font-size: 10px;"><?= htmlspecialchars($row['kode_ruangan']) ?></code>
                                    <div class="text-muted" style="font-size: 11px;"><i class="bi bi-geo-alt me-0.5"></i><?= htmlspecialchars($row['lokasi']) ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark" style="font-size: 12px;"><?= formatTanggalIndo($row['tanggal_pinjam']) ?></div>
                                    <div class="text-muted" style="font-size: 11px;"><?= substr($row['jam_mulai'], 0, 5) ?> - <?= substr($row['jam_selesai'], 0, 5) ?> WIB</div>
                                </td>
                                <td>
                                    <?php if (!empty($row['is_open_event'])): ?>
                                        <span class="badge bg-primary text-white mb-0.5" style="font-size: 10px;">
                                            EVENT: <?= htmlspecialchars($row['kategori_acara'] ?? 'Seminar') ?>
                                        </span>
                                        <div class="fw-semibold text-primary text-truncate" style="max-width: 220px; font-size: 12.5px;" title="<?= htmlspecialchars($row['judul_acara'] ?? '') ?>">
                                            <?= htmlspecialchars($row['judul_acara'] ?: $row['keperluan']) ?>
                                        </div>
                                        <div class="text-muted" style="font-size: 11px;">
                                            Peserta: <strong><?= (int)$row['registered_count'] ?> / <?= (int)$row['kuota_maksimal'] ?></strong> kursi
                                            <?php if ((int)$row['is_registration_closed'] === 1): ?>
                                                <span class="badge bg-secondary ms-1" style="font-size: 9.5px;">Tutup</span>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-truncate" style="max-width: 220px; font-size: 12px;" title="<?= htmlspecialchars($row['keperluan']) ?>">
                                            <?= htmlspecialchars($row['keperluan']) ?>
                                        </div>
                                        <div class="text-muted" style="font-size: 11px;"><?= $row['jumlah_peserta'] ?> Peserta</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= badgeStatusBooking($row['status']) ?>

                                    <?php if (!empty($row['is_open_event']) && (int)$row['point_awarded'] > 0): ?>
                                        <div class="mt-1">
                                            <span class="badge bg-warning-subtle text-dark border border-warning-subtle" style="font-size: 10.5px;">
                                                <i class="bi bi-star-fill text-warning me-0.5"></i>+<?= (int)$row['point_awarded'] ?> Poin
                                                <?php if ((int)$row['feedback_count'] > 0): ?>
                                                    &bull; <?= $row['avg_rating'] ?>/5 (<?= (int)$row['feedback_count'] ?> ulasan)
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($row['catatan_admin'])): ?>
                                        <div class="text-success mt-1" style="font-size: 11px;">
                                            <i class="bi bi-chat-left-dots me-1"></i><strong>Admin:</strong> <?= htmlspecialchars($row['catatan_admin']) ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($row['alasan_penolakan'])): ?>
                                        <div class="text-danger mt-1" style="font-size: 11px;">
                                            <i class="bi bi-x-circle me-1"></i><strong>Alasan:</strong> <?= htmlspecialchars($row['alasan_penolakan']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <?php if ($row['status'] === 'Menunggu'): ?>
                                        <form action="<?= base_url('index.php?page=peminjam-batal') ?>" method="POST" class="d-inline form-confirm" data-title="Batalkan Pengajuan?" data-text="Pengajuan ini akan dibatalkan." data-icon="warning" data-confirm-text="Ya, Batalkan" data-confirm-color="#dc2626">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm px-2 py-1" style="font-size: 11px;" title="Batalkan Pengajuan">
                                                <i class="bi bi-x-circle me-0.5"></i> Batalkan
                                            </button>
                                        </form>
                                    <?php elseif ($row['status'] === 'Disetujui' || $row['status'] === 'Selesai'): ?>
                                        <a href="<?= base_url('index.php?page=cetak-bukti&id=' . $row['id']) ?>" class="btn btn-outline-primary btn-sm px-2 py-1" style="font-size: 11px;" title="Cetak Surat Izin Resmi">
                                            <i class="bi bi-printer me-0.5"></i> Surat Izin
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Tabel Event / Workshop yang Saya Ikuti sebagai Audience -->
<div class="card card-custom mb-4">
    <div class="card-header card-header-clean d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold text-dark mb-0">Event &amp; Workshop yang Saya Ikuti (Audience)</h6>
            <span class="text-muted small" style="font-size: 12px;">Daftar acara yang telah Anda daftari dan riwayat feedback Anda</span>
        </div>
        <a href="<?= base_url('index.php?page=events') ?>" class="btn btn-sm btn-outline-primary" style="font-size: 12px;">
            Jelajahi Event &rarr;
        </a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($myRegisteredEvents)): ?>
            <div class="text-center py-4 text-muted small">
                Anda belum terdaftar sebagai peserta pada event atau workshop manapun.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Acara</th>
                            <th>Penyelenggara</th>
                            <th>Jadwal &amp; Lokasi</th>
                            <th>Status Acara</th>
                            <th class="text-end">Aksi Audience</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($myRegisteredEvents as $ev): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-light text-primary border mb-0.5" style="font-size: 10px;"><?= htmlspecialchars($ev['kategori_acara'] ?? 'Event') ?></span>
                                    <div class="fw-semibold text-dark" style="font-size: 13px;"><?= htmlspecialchars($ev['judul_acara']) ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark" style="font-size: 12.5px;"><?= htmlspecialchars($ev['organizer_nama']) ?></div>
                                    <?= badgeTierRole((int)$ev['organizer_points'], true) ?>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark" style="font-size: 12px;"><?= formatTanggalIndo($ev['tanggal_pinjam']) ?></div>
                                    <div class="text-muted" style="font-size: 11px;"><?= substr($ev['jam_mulai'], 0, 5) ?> - <?= substr($ev['jam_selesai'], 0, 5) ?> WIB &bull; <?= htmlspecialchars($ev['nama_ruangan']) ?></div>
                                </td>
                                <td><?= badgeStatusBooking($ev['status']) ?></td>
                                <td class="text-end">
                                    <?php if ($ev['status'] === 'Selesai' && (int)$ev['has_feedback'] === 0): ?>
                                        <a href="<?= base_url('index.php?page=events') ?>" class="btn btn-warning btn-sm text-dark fw-semibold" style="font-size: 11px;">
                                            <i class="bi bi-star-fill me-0.5"></i> Isi Feedback
                                        </a>
                                    <?php elseif ((int)$ev['has_feedback'] > 0): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 11px;">
                                            <i class="bi bi-check2-circle me-0.5"></i> Feedback Terkirim
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-secondary border" style="font-size: 11px;">Terdaftar</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
