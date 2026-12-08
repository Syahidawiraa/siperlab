<?php
$pageTitle = 'Leaderboard & Peran Kontributor';
require __DIR__ . '/../layouts/header.php';
$topThree = array_slice($leaderboardUsers, 0, 3);
?>

<!-- Header Halaman -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0.5">Leaderboard</h4>
        <div class="text-secondary small">Peringkat mahasiswa dan dosen berdasarkan poin kebermanfaatan acara dan kualitas feedback audience</div>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('index.php?page=events') ?>" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-megaphone me-1"></i> Portal Event
        </a>
        <?php if ($user['role'] === 'peminjam'): ?>
            <a href="<?= base_url('index.php?page=peminjam-form&mode=event') ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Ajukan Event Meaningful
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Roadmap Jenjang Peran Otomatis (0 - 1000 - 2000 - 3000 - 4000+) -->
<div class="card card-custom p-3 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-2.5 pb-2 border-bottom gap-2">
        <div>
            <h6 class="fw-bold text-dark mb-0" style="font-size: 13.5px;">
                <i class="bi bi-diagram-3 text-primary me-1.5"></i>Jenjang Tier Otomatis Berdasarkan Poin
            </h6>
            <span class="text-muted small" style="font-size: 11.5px;">Setiap pencapaian kelipatan 1.000 poin otomatis membuka tier kehormatan yang lebih tinggi</span>
        </div>
        <?php if ($user['role'] === 'peminjam'): ?>
            <div class="d-flex align-items-center gap-2">
                <span class="small text-secondary">Posisi Anda:</span>
                <?= badgeTierRole((int)$user['points']) ?>
                <span class="badge bg-light text-dark border font-monospace"><?= number_format((int)$user['points']) ?> pts</span>
            </div>
        <?php endif; ?>
    </div>

    <div class="row g-2">
        <?php foreach ($tierCatalog as $tier):
            $isCurrent = ($user['role'] === 'peminjam' && $myTierInfo['current']['name'] === $tier['name']);
            $isUnlocked = ($user['role'] === 'peminjam' && (int)$user['points'] >= $tier['min_points']);
        ?>
            <div class="col-6 col-md">
                <div class="p-2.5 rounded h-100 border <?= $isCurrent ? 'border-primary shadow-sm' : '' ?>" style="background-color: <?= $isCurrent ? '#eff6ff' : ($isUnlocked ? '#ffffff' : '#f8fafc') ?>;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="rounded d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background-color: <?= $tier['bg'] ?>; color: <?= $tier['color'] ?>; border: 1px solid <?= $tier['border'] ?>;">
                            <i class="bi <?= $tier['icon'] ?>"></i>
                        </span>
                        <span class="font-monospace fw-bold" style="font-size: 10.5px; color: <?= $tier['color'] ?>;">
                            <?= $tier['max_points'] !== null ? number_format($tier['min_points']) . '-' . number_format($tier['max_points']) : number_format($tier['min_points']) . '+' ?>
                        </span>
                    </div>
                    <div class="fw-bold text-dark" style="font-size: 12px;"><?= htmlspecialchars($tier['name']) ?></div>
                    <div class="text-muted mt-0.5" style="font-size: 10.5px; line-height: 1.35;"><?= htmlspecialchars($tier['description']) ?></div>
                    <?php if ($isCurrent): ?>
                        <div class="mt-1.5">
                            <span class="badge bg-primary text-white" style="font-size: 9.5px;">Peran Saat Ini</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($user['role'] === 'peminjam' && $myTierInfo['next']): ?>
        <div class="mt-3 pt-2.5 border-top">
            <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 11.5px;">
                <span class="text-secondary">
                    Progres menuju <strong><?= htmlspecialchars($myTierInfo['next']['name']) ?></strong> (<?= number_format($myTierInfo['next']['min_points']) ?> poin)
                </span>
                <span class="fw-bold text-primary font-monospace"><?= $myTierInfo['progress_pct'] ?>% (butuh <?= number_format($myTierInfo['points_needed']) ?> poin lagi)</span>
            </div>
            <div class="progress" style="height: 8px;">
                <div class="progress-bar bg-primary" style="width: <?= $myTierInfo['progress_pct'] ?>%;"></div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Top 3 Kontributor Podium -->
<?php if (!empty($topThree)): ?>
    <div class="row g-3 mb-4">
        <?php
        $rankStyles = [
            0 => ['label' => 'Peringkat #1', 'accent' => '#d97706', 'bg' => '#fffbeb', 'border' => '#fde68a', 'medal' => 'bi-trophy-fill'],
            1 => ['label' => 'Peringkat #2', 'accent' => '#475569', 'bg' => '#f8fafc', 'border' => '#cbd5e1', 'medal' => 'bi-award-fill'],
            2 => ['label' => 'Peringkat #3', 'accent' => '#b45309', 'bg' => '#fff7ed', 'border' => '#fed7aa', 'medal' => 'bi-award']
        ];
        foreach ($topThree as $idx => $top):
            $st = $rankStyles[$idx];
            $words = explode(' ', trim($top['nama_lengkap']));
            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
        ?>
            <div class="col-md-4">
                <div class="card card-custom p-3 h-100" style="background-color: <?= $st['bg'] ?>; border-color: <?= $st['border'] ?>;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold small" style="color: <?= $st['accent'] ?>;">
                            <i class="bi <?= $st['medal'] ?> me-1"></i><?= $st['label'] ?>
                        </span>
                        <span class="badge bg-white text-dark border font-monospace fw-bold">
                            <?= number_format((int)$top['points']) ?> pts
                        </span>
                    </div>

                    <div class="d-flex align-items-center gap-2.5 mb-2.5">
                        <div class="user-avatar-box bg-white" style="width: 42px; height: 42px; font-size: 14px; border-color: <?= $st['border'] ?>;">
                            <?= $initials ?>
                        </div>
                        <div class="min-w-0">
                            <div class="fw-bold text-dark text-truncate" style="font-size: 14px;"><?= htmlspecialchars($top['nama_lengkap']) ?></div>
                            <div class="text-muted text-truncate" style="font-size: 11px;"><?= htmlspecialchars($top['prodi_unit']) ?></div>
                        </div>
                    </div>

                    <div class="mb-2.5">
                        <?= badgeTierRole((int)$top['points']) ?>
                    </div>

                    <div class="d-flex justify-content-between pt-2 border-top text-secondary" style="font-size: 11.5px; border-color: <?= $st['border'] ?> !important;">
                        <span><strong><?= (int)$top['total_events'] ?></strong> Event</span>
                        <span><strong><?= (int)$top['total_audience'] ?></strong> Audience</span>
                        <span>
                            <i class="bi bi-star-fill text-warning me-0.5"></i>
                            <strong><?= $top['avg_rating'] > 0 ? number_format((float)$top['avg_rating'], 1) : '-' ?></strong>
                        </span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Layout 2 Kolom: Tabel Peringkat & Acara Paling Meaningful -->
<div class="row g-3 mb-4">
    <!-- Kolom Kiri: Tabel Peringkat Kontributor -->
    <div class="col-lg-7">
        <div class="card card-custom overflow-hidden h-100">
            <div class="card-header card-header-clean d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold text-dark mb-0">Peringkat Kontributor Aktif</h6>
                    <span class="text-muted small" style="font-size: 11.5px;">Diurutkan berdasarkan total poin &amp; kepuasan feedback audience</span>
                </div>
                <span class="badge bg-light text-secondary border" style="font-size: 11px;">Top <?= count($leaderboardUsers) ?></span>
            </div>
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th style="width: 50px;">Rank</th>
                            <th>Kontributor</th>
                            <th>Peran Otomatis</th>
                            <th class="text-center">Event</th>
                            <th class="text-center">Rating</th>
                            <th class="text-end">Total Poin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $rank = 1; foreach ($leaderboardUsers as $lu):
                            $isMe = ((int)$lu['id'] === (int)$user['id']);
                        ?>
                            <tr class="<?= $isMe ? 'table-primary' : '' ?>">
                                <td class="fw-bold font-monospace text-center">#<?= $rank++ ?></td>
                                <td>
                                    <div class="fw-semibold text-dark" style="font-size: 12.5px;">
                                        <?= htmlspecialchars($lu['nama_lengkap']) ?>
                                        <?php if ($isMe): ?>
                                            <span class="badge bg-primary ms-1" style="font-size: 9.5px;">Anda</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-muted" style="font-size: 11px;"><?= htmlspecialchars($lu['prodi_unit']) ?></div>
                                </td>
                                <td><?= badgeTierRole((int)$lu['points'], true) ?></td>
                                <td class="text-center small">
                                    <strong><?= (int)$lu['total_events'] ?></strong>
                                    <div class="text-muted" style="font-size: 10px;"><?= (int)$lu['total_audience'] ?> peserta</div>
                                </td>
                                <td class="text-center small">
                                    <?php if ($lu['avg_rating'] > 0): ?>
                                        <span class="fw-semibold text-dark"><i class="bi bi-star-fill text-warning me-0.5"></i><?= number_format((float)$lu['avg_rating'], 1) ?></span>
                                        <div class="text-muted" style="font-size: 10px;"><?= (int)$lu['total_feedback'] ?> ulasan</div>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end font-monospace fw-bold text-primary">
                                    <?= number_format((int)$lu['points']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Acara Paling Meaningful & Skema Poin -->
    <div class="col-lg-5">
        <div class="card card-custom mb-3">
            <div class="card-header card-header-clean">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-stars text-warning me-1.5"></i>Acara Paling Meaningful</h6>
                <span class="text-muted small" style="font-size: 11.5px;">Event dengan perolehan poin &amp; apresiasi audience tertinggi</span>
            </div>
            <div class="card-body p-3">
                <?php if (empty($topEvents)): ?>
                    <div class="text-center py-4 text-muted small">Belum ada data acara terbuka yang tercatat.</div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2.5">
                        <?php foreach ($topEvents as $te): ?>
                            <div class="p-2.5 bg-light border rounded">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <span class="badge bg-white text-primary border" style="font-size: 10px;">
                                        <?= htmlspecialchars($te['kategori_acara'] ?? 'Event') ?>
                                    </span>
                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle font-monospace" style="font-size: 10.5px;">
                                        +<?= number_format((int)$te['point_awarded']) ?> pts
                                    </span>
                                </div>
                                <div class="fw-bold text-dark small mb-0.5"><?= htmlspecialchars($te['judul_acara']) ?></div>
                                <div class="text-secondary" style="font-size: 11px;">
                                    Penyelenggara: <strong><?= htmlspecialchars($te['organizer_nama']) ?></strong>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-1.5 pt-1.5 border-top text-muted" style="font-size: 11px;">
                                    <span><i class="bi bi-people me-1"></i><?= (int)$te['registered_count'] ?> / <?= (int)$te['kuota_maksimal'] ?> peserta</span>
                                    <span>
                                        <?php if ($te['avg_rating']): ?>
                                            <i class="bi bi-star-fill text-warning me-0.5"></i><strong><?= $te['avg_rating'] ?></strong> (<?= (int)$te['feedback_count'] ?> feedback)
                                        <?php else: ?>
                                            <?= badgeStatusBooking($te['status']) ?>
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Penjelasan Formula Poin -->
        <div class="card card-custom p-3">
            <h6 class="fw-bold text-dark mb-2" style="font-size: 13px;">
                <i class="bi bi-calculator text-primary me-1.5"></i>Aturan Perolehan Poin Feedback
            </h6>
            <div class="table-responsive">
                <table class="table table-sm table-bordered mb-2" style="font-size: 11.5px;">
                    <thead class="table-light">
                        <tr>
                            <th>Kualitas Feedback Audience</th>
                            <th class="text-end">Poin Organizer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Event Selesai Dilaksanakan</td>
                            <td class="text-end fw-semibold font-monospace">+100 s/d +350 pts</td>
                        </tr>
                        <tr>
                            <td>Rating 5 ★ &amp; Sangat Meaningful</td>
                            <td class="text-end fw-semibold text-success font-monospace">+165 s/d +180 pts</td>
                        </tr>
                        <tr>
                            <td>Rating 4 ★ &amp; Bermanfaat</td>
                            <td class="text-end fw-semibold text-primary font-monospace">+100 s/d +125 pts</td>
                        </tr>
                        <tr>
                            <td>Rating 3 ★ (Cukup Baik)</td>
                            <td class="text-end font-monospace">+45 s/d +70 pts</td>
                        </tr>
                        <tr>
                            <td>Rating 1–2 ★ (Kurang/Buruk)</td>
                            <td class="text-end text-muted font-monospace">0 s/d +15 pts</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="text-muted" style="font-size: 11px;">
                <i class="bi bi-info-circle me-0.5"></i>Ulasan tertulis minimal 20 karakter memberikan bonus tambahan <strong>+15 poin</strong> bagi penyelenggara (khusus rating 3–5 ★).
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
