<?php
$pageTitle = 'Portal Event, Workshop & Seminar';
require __DIR__ . '/../layouts/header.php';
?>

<!-- Header Halaman -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0.5">Portal Event, Workshop &amp; Seminar Kampus</h4>
        <div class="text-secondary small">Temukan kegiatan akademik bermanfaat, daftar sebelum kuota penuh, dan berikan feedback pasca-acara</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('index.php?page=leaderboard') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-trophy text-warning me-1"></i> Leaderboard Poin
        </a>
        <?php if ($user['role'] === 'peminjam'): ?>
            <a href="<?= base_url('index.php?page=peminjam-form&mode=event') ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Ajukan Event Baru
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Banner Pengingat Feedback untuk Peminjam -->
<?php if ($user['role'] === 'peminjam' && !empty($pendingFeedbacks)): ?>
    <div class="alert alert-warning card-custom border-warning mb-3 py-2.5 px-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div class="small">
                <i class="bi bi-star-fill text-warning me-1.5"></i>
                Anda memiliki <strong><?= count($pendingFeedbacks) ?> acara selesai</strong> yang menunggu ulasan feedback Anda. Ulasan yang baik memberikan poin besar bagi penyelenggara!
            </div>
            <a href="<?= base_url('index.php?page=events&status=Selesai') ?>" class="btn btn-warning btn-sm text-dark fw-semibold" style="font-size: 11.5px;">
                Tampilkan Acara Selesai
            </a>
        </div>
    </div>
<?php endif; ?>

<!-- Toolbar Filter -->
<div class="card card-custom p-3 mb-3">
    <form method="GET" action="<?= base_url('index.php') ?>" class="row g-2 align-items-center">
        <input type="hidden" name="page" value="events">
        <div class="col-md-5">
            <select name="kategori" class="form-select form-select-sm">
                <option value="">-- Semua Kategori Acara --</option>
                <?php foreach (['Workshop', 'Seminar', 'Pelatihan', 'Kuliah Tamu', 'Diskusi Publik', 'Lainnya'] as $kat): ?>
                    <option value="<?= $kat ?>" <?= ($kategori === $kat) ? 'selected' : '' ?>><?= $kat ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm">
                <option value="">-- Semua Status (Buka &amp; Selesai) --</option>
                <option value="Disetujui" <?= ($statusFilter === 'Disetujui') ? 'selected' : '' ?>>Sedang Buka Pendaftaran / Disetujui</option>
                <option value="Selesai" <?= ($statusFilter === 'Selesai') ? 'selected' : '' ?>>Telah Selesai (Sesi Feedback)</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-primary flex-fill">Terapkan</button>
            <a href="<?= base_url('index.php?page=events') ?>" class="btn btn-sm btn-light border text-muted">Reset</a>
        </div>
    </form>
</div>

<!-- Grid Kartu Event -->
<?php if (empty($daftarEvents)): ?>
    <div class="card card-custom text-center py-5 mb-4">
        <i class="bi bi-calendar-x text-muted fs-2 d-block mb-1"></i>
        <div class="fw-semibold text-dark small">Belum ada acara yang sesuai filter</div>
        <div class="text-muted small" style="font-size: 12px;">Coba reset filter atau ajukan acara baru Anda sendiri untuk tampil di portal ini.</div>
    </div>
<?php else: ?>
    <div class="row g-3 mb-4">
        <?php foreach ($daftarEvents as $ev):
            $regCount = (int)$ev['registered_count'];
            $maxQuota = max(1, (int)$ev['kuota_maksimal']);
            $fillPct  = min(100, (int)round(($regCount / $maxQuota) * 100));
            $isFull   = ($regCount >= $maxQuota) || ((int)$ev['is_registration_closed'] === 1);
            $isOwner  = ((int)$ev['user_id'] === (int)$user['id']);
            $isReg    = ((int)$ev['is_registered'] > 0);
            $hasFb    = ((int)$ev['has_feedback'] > 0);
            $isDone   = ($ev['status'] === 'Selesai');
            $feedbackList = $eventFeedbackMap[$ev['id']] ?? [];
        ?>
            <div class="col-md-6 col-lg-4">
                <div class="room-card h-100 d-flex flex-column">
                    <!-- Header Status Bar -->
                    <div class="px-3 py-2 bg-light border-bottom d-flex justify-content-between align-items-center">
                        <span class="badge bg-white text-primary border" style="font-size: 10.5px;">
                            <?= htmlspecialchars($ev['kategori_acara'] ?? 'Seminar') ?>
                        </span>
                        <?php if ($isDone): ?>
                            <span class="badge badge-status-selesai" style="font-size: 10.5px;">
                                <i class="bi bi-check2-all me-1"></i>Selesai
                            </span>
                        <?php elseif ($isFull): ?>
                            <span class="badge badge-status-ditolak" style="font-size: 10.5px;">
                                <i class="bi bi-lock-fill me-1"></i>Kuota Penuh (Ditutup)
                            </span>
                        <?php else: ?>
                            <span class="badge badge-status-disetujui" style="font-size: 10.5px;">
                                <i class="bi bi-door-open me-1"></i>Buka Pendaftaran
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <!-- Judul Acara -->
                        <h6 class="fw-bold text-dark mb-1.5" style="font-size: 14.5px; line-height: 1.35;">
                            <?= htmlspecialchars($ev['judul_acara'] ?: $ev['keperluan']) ?>
                        </h6>

                        <!-- Penyelenggara & Tier Role -->
                        <div class="d-flex align-items-center flex-wrap gap-1.5 mb-2">
                            <span class="text-secondary small" style="font-size: 11.5px;">
                                Oleh: <strong class="text-dark"><?= htmlspecialchars($ev['organizer_nama']) ?></strong>
                            </span>
                            <?= badgeTierRole((int)$ev['organizer_points'], true) ?>
                        </div>

                        <!-- Deskripsi Manfaat -->
                        <p class="text-secondary small mb-3" style="font-size: 12px; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                            <?= htmlspecialchars($ev['deskripsi_acara'] ?: $ev['keperluan']) ?>
                        </p>

                        <!-- Info Ruangan & Jadwal -->
                        <div class="p-2.5 bg-light border rounded mb-3 small" style="font-size: 11.5px;">
                            <div class="mb-1 text-dark">
                                <i class="bi bi-calendar3 text-primary me-1.5"></i>
                                <strong><?= formatTanggalIndo($ev['tanggal_pinjam']) ?></strong> &bull; <?= substr($ev['jam_mulai'], 0, 5) ?> - <?= substr($ev['jam_selesai'], 0, 5) ?> WIB
                            </div>
                            <div class="text-secondary text-truncate" title="<?= htmlspecialchars($ev['nama_ruangan'] . ' - ' . $ev['lokasi']) ?>">
                                <i class="bi bi-geo-alt text-danger me-1.5"></i><?= htmlspecialchars($ev['nama_ruangan']) ?> (<?= htmlspecialchars($ev['lokasi']) ?>)
                            </div>
                        </div>

                        <!-- Bar Kuota Peserta -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 11.5px;">
                                <span class="text-secondary fw-semibold">
                                    <i class="bi bi-people me-1"></i>Kuota Audience
                                </span>
                                <span class="font-monospace fw-bold <?= $isFull ? 'text-danger' : 'text-dark' ?>">
                                    <?= $regCount ?> / <?= $maxQuota ?> Peserta
                                </span>
                            </div>
                            <div class="progress" style="height: 7px;">
                                <div class="progress-bar <?= $isFull ? 'bg-danger' : ($fillPct >= 80 ? 'bg-warning' : 'bg-success') ?>" style="width: <?= $fillPct ?>%;"></div>
                            </div>
                            <?php if ($isFull && !$isDone): ?>
                                <div class="text-danger mt-1" style="font-size: 10.5px;">
                                    <i class="bi bi-info-circle me-0.5"></i>Pendaftaran otomatis tertutup karena kuota maksimal telah tercapai.
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Ringkasan Feedback & Poin (Jika Event Selesai) -->
                        <?php if ($isDone): ?>
                            <div class="p-2 bg-white border rounded mb-3 d-flex justify-content-between align-items-center" style="font-size: 11.5px;">
                                <div>
                                    <i class="bi bi-star-fill text-warning me-1"></i>
                                    <strong><?= $ev['avg_rating'] ? $ev['avg_rating'] . '/5.0' : 'Belum ada' ?></strong>
                                    <span class="text-muted">(<?= (int)$ev['feedback_count'] ?> ulasan)</span>
                                </div>
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle font-monospace" style="font-size: 10.5px;">
                                    +<?= (int)$ev['point_awarded'] ?> Poin
                                </span>
                            </div>
                        <?php endif; ?>

                        <!-- Tombol Aksi -->
                        <div class="mt-auto pt-2.5 border-top d-flex gap-2">
                            <?php if (!empty($feedbackList)): ?>
                                <button type="button" class="btn btn-light border btn-sm" style="font-size: 12px;" data-bs-toggle="modal" data-bs-target="#modalUlasan<?= $ev['id'] ?>" title="Lihat Feedback Audience">
                                    <i class="bi bi-chat-quote me-1"></i>Ulasan
                                </button>
                            <?php endif; ?>

                            <?php if ($isOwner): ?>
                                <span class="btn btn-light border btn-sm flex-fill text-primary fw-semibold disabled" style="font-size: 12px;">
                                    <i class="bi bi-person-badge me-1"></i> Acara Anda
                                </span>
                            <?php elseif ($user['role'] === 'admin'): ?>
                                <a href="<?= base_url('index.php?page=admin-riwayat') ?>" class="btn btn-outline-secondary btn-sm flex-fill" style="font-size: 12px;">
                                    Kelola di Riwayat
                                </a>
                            <?php elseif ($isDone): ?>
                                <?php if ($isReg && !$hasFb): ?>
                                    <button type="button" class="btn btn-warning btn-sm flex-fill text-dark fw-semibold" style="font-size: 12px;" data-bs-toggle="modal" data-bs-target="#modalFeedback<?= $ev['id'] ?>">
                                        <i class="bi bi-star-fill me-1"></i> Beri Feedback
                                    </button>
                                <?php elseif ($isReg && $hasFb): ?>
                                    <span class="btn btn-light border btn-sm flex-fill text-success fw-semibold disabled" style="font-size: 12px;">
                                        <i class="bi bi-check2-circle me-1"></i> Feedback Terkirim
                                    </span>
                                <?php else: ?>
                                    <span class="btn btn-light border btn-sm flex-fill text-muted disabled" style="font-size: 12px;">
                                        Acara Telah Selesai
                                    </span>
                                <?php endif; ?>
                            <?php elseif ($isReg): ?>
                                <span class="btn btn-success btn-sm flex-fill disabled" style="font-size: 12px; opacity: 0.9;">
                                    <i class="bi bi-check-circle me-1"></i> Terdaftar
                                </span>
                                <form action="<?= base_url('index.php?page=event-batal') ?>" method="POST" class="form-confirm" data-title="Batalkan Pendaftaran?" data-text="Kursi Anda pada acara ini akan dilepaskan untuk mahasiswa lain." data-icon="warning" data-confirm-text="Ya, Batalkan" data-confirm-color="#dc2626">
                                    <input type="hidden" name="event_id" value="<?= $ev['id'] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm" style="font-size: 12px;" title="Batalkan Pendaftaran">
                                        Batal
                                    </button>
                                </form>
                            <?php elseif ($isFull): ?>
                                <button type="button" class="btn btn-secondary btn-sm flex-fill" style="font-size: 12px;" disabled>
                                    <i class="bi bi-lock-fill me-1"></i> Kuota Penuh (Ditutup)
                                </button>
                            <?php else: ?>
                                <form action="<?= base_url('index.php?page=event-daftar') ?>" method="POST" class="flex-fill d-flex form-confirm" data-title="Daftar ke Acara Ini?" data-text="Anda akan mendaftar sebagai audience di acara <?= htmlspecialchars($ev['judul_acara']) ?>." data-icon="question" data-confirm-text="Ya, Daftar Sekarang" data-confirm-color="#2563eb">
                                    <input type="hidden" name="event_id" value="<?= $ev['id'] ?>">
                                    <button type="submit" class="btn btn-primary btn-sm flex-fill" style="font-size: 12px;">
                                        <i class="bi bi-ticket-perforated me-1"></i> Daftar Sekarang
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Modal Isi Feedback Audience -->
                <?php if ($isDone && $isReg && !$hasFb): ?>
                    <div class="modal fade" id="modalFeedback<?= $ev['id'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="<?= base_url('index.php?page=event-feedback') ?>" method="POST">
                                    <input type="hidden" name="event_id" value="<?= $ev['id'] ?>">
                                    <input type="hidden" name="redirect_to" value="events">
                                    <div class="modal-header">
                                        <h6 class="modal-title fw-bold text-dark"><i class="bi bi-star-fill text-warning me-1.5"></i>Feedback Audience Pasca-Acara</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-3">
                                        <div class="p-2.5 bg-light border rounded small mb-3">
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($ev['judul_acara']) ?></div>
                                            <div class="text-muted" style="font-size: 11.5px;">Penyelenggara: <?= htmlspecialchars($ev['organizer_nama']) ?></div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Rating Kepuasan Acara <span class="text-danger">*</span></label>
                                            <select name="rating" class="form-select" required>
                                                <option value="5">⭐⭐⭐⭐⭐ (5/5) - Sangat Bagus &amp; Memuaskan (+Maks 180 Poin)</option>
                                                <option value="4">⭐⭐⭐⭐ (4/5) - Bagus &amp; Bermanfaat (+Maks 125 Poin)</option>
                                                <option value="3">⭐⭐⭐ (3/5) - Cukup Baik (+Maks 70 Poin)</option>
                                                <option value="2">⭐⭐ (2/5) - Kurang Memuaskan (+15 Poin)</option>
                                                <option value="1">⭐ (1/5) - Buruk (+0 Poin)</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Tingkat Kebermanfaatan (Meaningful Impact) <span class="text-danger">*</span></label>
                                            <select name="impact_score" class="form-select" required>
                                                <option value="5">5 - Sangat Meaningful &amp; Aplikatif</option>
                                                <option value="4">4 - Berdampak &amp; Menambah Wawasan</option>
                                                <option value="3">3 - Standar / Informatif</option>
                                                <option value="2">2 - Kurang Berdampak</option>
                                                <option value="1">1 - Tidak Bermanfaat</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="form-label">Ulasan &amp; Kesan Anda <span class="text-danger">*</span></label>
                                            <textarea name="komentar" class="form-control" rows="3" placeholder="Bagikan pendapat Anda tentang acara ini (minimal 20 karakter untuk bonus +15 poin ulasan)..." required></textarea>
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
                <?php endif; ?>

                <!-- Modal Daftar Ulasan Audience -->
                <?php if (!empty($feedbackList)): ?>
                    <div class="modal fade" id="modalUlasan<?= $ev['id'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h6 class="modal-title fw-bold text-dark"><i class="bi bi-chat-quote text-primary me-1.5"></i>Ulasan Audience: <?= htmlspecialchars($ev['judul_acara']) ?></h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-3">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center p-2.5 bg-light border rounded mb-3 small">
                                        <div>
                                            Rating Rata-Rata: <strong><?= $ev['avg_rating'] ?> / 5.0</strong> &bull;
                                            Impact Score: <strong><?= $ev['avg_impact'] ?> / 5.0</strong>
                                        </div>
                                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle font-monospace">
                                            Total Diperoleh: +<?= (int)$ev['point_awarded'] ?> Poin
                                        </span>
                                    </div>
                                    <div class="d-flex flex-column gap-2" style="max-height: 360px; overflow-y: auto;">
                                        <?php foreach ($feedbackList as $fb): ?>
                                            <div class="p-2.5 border rounded bg-white">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <div>
                                                        <strong class="text-dark small"><?= htmlspecialchars($fb['nama_lengkap']) ?></strong>
                                                        <span class="text-muted" style="font-size: 11px;"> &bull; <?= htmlspecialchars($fb['prodi_unit']) ?></span>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-1.5">
                                                        <span class="text-warning small fw-bold">
                                                            <?= str_repeat('★', (int)$fb['rating']) . str_repeat('☆', 5 - (int)$fb['rating']) ?>
                                                        </span>
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace" style="font-size: 10px;">
                                                            +<?= (int)$fb['points_generated'] ?> pts
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="text-secondary small" style="font-size: 12px;">"<?= htmlspecialchars($fb['komentar']) ?>"</div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
