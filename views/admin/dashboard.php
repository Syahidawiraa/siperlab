<?php
$pageTitle = 'Dashboard Admin Sarpras';
require __DIR__ . '/../layouts/header.php';
?>

<!-- Header Halaman Admin -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0.5">Dashboard Pengelola Sarpras &amp; Laboratorium</h4>
        <div class="text-secondary small">
            Login sebagai: <strong><?= htmlspecialchars($user['nama_lengkap']) ?></strong> (Administrator) &bull; <?= date('l, d F Y') ?>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('index.php?page=admin-pengajuan') ?>" class="btn btn-warning btn-sm text-dark fw-semibold">
            <i class="bi bi-inbox me-1"></i> Antrean Verifikasi (<?= $antreanMenunggu ?>)
        </a>
        <a href="<?= base_url('index.php?page=admin-ruangan') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Ruangan
        </a>
    </div>
</div>

<!-- 4 Metrik Eksekutif (Clean KPI Cards) -->
<div class="row g-3 mb-4">
    <!-- Antrean Menunggu -->
    <div class="col-sm-6 col-lg-3">
        <div class="metric-card">
            <div>
                <div class="metric-label">Antrean Masuk</div>
                <div class="metric-value text-warning"><?= $antreanMenunggu ?></div>
                <div class="text-secondary small mt-1" style="font-size: 11px;">Butuh persetujuan</div>
            </div>
            <div class="metric-icon bg-warning-subtle text-warning">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>
    </div>

    <!-- Peminjaman Hari Ini -->
    <div class="col-sm-6 col-lg-3">
        <div class="metric-card">
            <div>
                <div class="metric-label">Jadwal Hari Ini</div>
                <div class="metric-value text-success"><?= $peminjamanAktif ?></div>
                <div class="text-secondary small mt-1" style="font-size: 11px;">Aktif digunakan</div>
            </div>
            <div class="metric-icon bg-success-subtle text-success">
                <i class="bi bi-calendar-check"></i>
            </div>
        </div>
    </div>

    <!-- Total Ruangan -->
    <div class="col-sm-6 col-lg-3">
        <div class="metric-card">
            <div>
                <div class="metric-label">Total Ruangan</div>
                <div class="metric-value text-primary"><?= $totalRuangan ?></div>
                <div class="text-secondary small mt-1" style="font-size: 11px;"><?= $ruanganTersedia ?> siap dipinjam</div>
            </div>
            <div class="metric-icon bg-primary-subtle text-primary">
                <i class="bi bi-door-open"></i>
            </div>
        </div>
    </div>

    <!-- Total Peminjam -->
    <div class="col-sm-6 col-lg-3">
        <div class="metric-card">
            <div>
                <div class="metric-label">Peminjam Terdaftar</div>
                <div class="metric-value text-dark"><?= $totalPeminjam ?></div>
                <div class="text-secondary small mt-1" style="font-size: 11px;">Mahasiswa &amp; Dosen</div>
            </div>
            <div class="metric-icon bg-light text-secondary border">
                <i class="bi bi-people"></i>
            </div>
        </div>
    </div>
</div>

<!-- Baris Grafik Analitik Visual (Chart.js) -->
<div class="row g-3 mb-4">
    <!-- Grafik 1: Tren Aktivitas Bulanan -->
    <div class="col-lg-7">
        <div class="card card-custom h-100">
            <div class="card-header card-header-clean d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-graph-up text-primary me-1.5"></i>Tren Aktivitas Peminjaman</h6>
                    <span class="text-muted small" style="font-size: 11.5px;">Statistik permohonan masuk vs permohonan disetujui</span>
                </div>
                <span class="badge bg-light text-secondary border font-monospace" style="font-size: 11px;">Periode Bulanan</span>
            </div>
            <div class="card-body p-3">
                <div style="height: 270px; position: relative;">
                    <canvas id="chartTrenBulanan"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik 2 & Top Ruangan: Distribusi Status & Ruangan Terfavorit -->
    <div class="col-lg-5">
        <div class="card card-custom h-100">
            <div class="card-header card-header-clean d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-pie-chart text-success me-1.5"></i>Proporsi Status Pengajuan</h6>
                    <span class="text-muted small" style="font-size: 11.5px;">Distribusi status seluruh transaksi peminjaman</span>
                </div>
                <span class="badge bg-light text-secondary border" style="font-size: 11px;">Total <?= array_sum(array_column($statusDistribution, 'total')) ?></span>
            </div>
            <div class="card-body p-3">
                <div style="height: 165px; position: relative;" class="d-flex justify-content-center">
                    <canvas id="chartStatusDonut"></canvas>
                </div>
                
                <!-- 5 Ruangan Terpopuler Mini List -->
                <div class="mt-3 pt-2.5 border-top">
                    <span class="text-muted small d-block mb-2 fw-semibold" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.03em;">
                        <i class="bi bi-fire text-danger me-1"></i>Ruangan Paling Sering Digunakan:
                    </span>
                    <div class="d-flex flex-column gap-2">
                        <?php 
                        $maxPinjam = !empty($topRuangan) ? max(array_column($topRuangan, 'total_pinjam')) : 1;
                        if ($maxPinjam == 0) $maxPinjam = 1;
                        foreach ($topRuangan as $tr): 
                            $pct = round(($tr['total_pinjam'] / $maxPinjam) * 100);
                        ?>
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-0.5" style="font-size: 11.5px;">
                                    <span class="fw-semibold text-dark text-truncate" style="max-width: 220px;"><?= htmlspecialchars($tr['nama_ruangan']) ?></span>
                                    <span class="text-muted small fw-semibold font-monospace"><?= $tr['total_pinjam'] ?>x pinjam</span>
                                </div>
                                <div class="progress" style="height: 5px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $pct ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Antrean Pengajuan Terbaru -->
<div class="card card-custom mb-4">
    <div class="card-header card-header-clean d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold text-dark mb-0">Permohonan Peminjaman Menunggu Tindakan</h6>
            <span class="text-muted small" style="font-size: 12px;">Daftar pengajuan terkini yang memerlukan persetujuan jadwal</span>
        </div>
        <a href="<?= base_url('index.php?page=admin-pengajuan') ?>" class="btn btn-sm btn-outline-primary" style="font-size: 12px;">
            Semua Pengajuan (<?= count($daftarMenunggu) ?>) &rarr;
        </a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($daftarMenunggu)): ?>
            <div class="text-center py-5">
                <i class="bi bi-check-circle text-muted fs-2 d-block mb-1"></i>
                <div class="fw-semibold text-dark small">Tidak ada antrean pengajuan</div>
                <div class="text-muted small" style="font-size: 12px;">Seluruh pengajuan telah diverifikasi.</div>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Peminjam</th>
                            <th>Ruangan</th>
                            <th>Waktu Kegiatan</th>
                            <th>Keperluan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($daftarMenunggu, 0, 5) as $row): 
                            $words = explode(' ', trim($row['nama_lengkap']));
                            $rowInitials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                        ?>
                            <tr>
                                <td>
                                    <code class="text-dark fw-semibold" style="font-size: 11px;"><?= htmlspecialchars($row['kode_booking']) ?></code>
                                    <div class="text-muted" style="font-size: 11px;"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="user-avatar-box">
                                            <?= $rowInitials ?>
                                        </div>
                                        <div>
                                            <div class="d-flex align-items-center gap-1 flex-wrap">
                                                <span class="fw-semibold text-dark" style="font-size: 13px;"><?= htmlspecialchars($row['nama_lengkap']) ?></span>
                                                <?= badgeTierRole((int)($row['user_points'] ?? 0), true) ?>
                                            </div>
                                            <div class="text-muted" style="font-size: 11px;"><?= htmlspecialchars($row['nomor_induk']) ?> &bull; <?= htmlspecialchars($row['prodi_unit']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark" style="font-size: 13px;"><?= htmlspecialchars($row['nama_ruangan']) ?></div>
                                    <div class="text-muted" style="font-size: 11px;"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($row['lokasi']) ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark" style="font-size: 12px;"><?= formatTanggalIndo($row['tanggal_pinjam']) ?></div>
                                    <div class="text-muted" style="font-size: 11px;"><?= substr($row['jam_mulai'], 0, 5) ?> - <?= substr($row['jam_selesai'], 0, 5) ?> WIB</div>
                                </td>
                                <td>
                                    <?php if (!empty($row['is_open_event'])): ?>
                                        <span class="badge bg-primary text-white mb-0.5" style="font-size: 10px;">EVENT: <?= htmlspecialchars($row['kategori_acara'] ?? 'Seminar') ?></span>
                                        <div class="fw-semibold text-primary text-truncate" style="max-width: 220px; font-size: 12px;" title="<?= htmlspecialchars($row['judul_acara'] ?? '') ?>">
                                            <?= htmlspecialchars($row['judul_acara'] ?? $row['keperluan']) ?>
                                        </div>
                                        <div class="text-muted" style="font-size: 11px;">Kuota Maks: <?= (int)$row['kuota_maksimal'] ?> Audience</div>
                                    <?php else: ?>
                                        <div class="text-truncate" style="max-width: 220px; font-size: 12px;" title="<?= htmlspecialchars($row['keperluan']) ?>">
                                            <?= htmlspecialchars($row['keperluan']) ?>
                                        </div>
                                        <div class="text-muted" style="font-size: 11px;"><?= $row['jumlah_peserta'] ?> Peserta</div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1.5">
                                        <!-- Form Approve SweetAlert2 -->
                                        <form action="<?= base_url('index.php?page=admin-pengajuan-approve') ?>" method="POST" class="form-confirm" data-title="Setujui Peminjaman?" data-text="Pengajuan ruangan <?= htmlspecialchars($row['nama_ruangan']) ?> oleh <?= htmlspecialchars($row['nama_lengkap']) ?> akan disetujui." data-icon="question" data-confirm-text="Ya, Setujui" data-confirm-color="#059669">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-success px-2 py-1" style="font-size: 11px;" title="Setujui Permohonan">
                                                <i class="bi bi-check-lg me-0.5"></i> Terima
                                            </button>
                                        </form>

                                        <!-- Modal Tolak Button -->
                                        <button type="button" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 11px;" data-bs-toggle="modal" data-bs-target="#modalReject<?= $row['id'] ?>" title="Tolak Permohonan">
                                            <i class="bi bi-x-lg me-0.5"></i> Tolak
                                        </button>
                                    </div>

                                    <!-- Modal Tolak -->
                                    <div class="modal fade text-start" id="modalReject<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="<?= base_url('index.php?page=admin-pengajuan-reject') ?>" method="POST">
                                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                    <div class="modal-header">
                                                        <h6 class="modal-title fw-bold text-danger"><i class="bi bi-exclamation-triangle me-1.5"></i>Tolak Pengajuan Booking</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="p-2.5 bg-light border rounded small mb-3 text-secondary" style="font-size: 12px;">
                                                            <strong>Kode:</strong> <?= htmlspecialchars($row['kode_booking']) ?> &bull; 
                                                            <strong>Peminjam:</strong> <?= htmlspecialchars($row['nama_lengkap']) ?><br>
                                                            <strong>Ruangan:</strong> <?= htmlspecialchars($row['nama_ruangan']) ?>
                                                        </div>
                                                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                                        <textarea name="alasan_penolakan" class="form-control" rows="3" placeholder="Tuliskan keterangan alasan penolakan secara jelas..." required></textarea>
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
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Chart.js 4.4 CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Chart Tren Bulanan
    const ctxTren = document.getElementById('chartTrenBulanan');
    if (ctxTren) {
        const labelsBulan = <?= json_encode(array_column($monthlyStats, 'bulan_label')) ?>;
        const dataTotal = <?= json_encode(array_map('intval', array_column($monthlyStats, 'total_pinjam'))) ?>;
        const dataDisetujui = <?= json_encode(array_map('intval', array_column($monthlyStats, 'total_disetujui'))) ?>;

        new Chart(ctxTren, {
            type: 'bar',
            data: {
                labels: labelsBulan,
                datasets: [
                    {
                        label: 'Total Pengajuan Masuk',
                        data: dataTotal,
                        backgroundColor: 'rgba(37, 99, 235, 0.25)',
                        borderColor: '#2563eb',
                        borderWidth: 1.5,
                        borderRadius: 4,
                        barPercentage: 0.65
                    },
                    {
                        label: 'Disetujui / Selesai',
                        data: dataDisetujui,
                        backgroundColor: 'rgba(22, 163, 74, 0.85)',
                        borderColor: '#15803d',
                        borderWidth: 1.5,
                        borderRadius: 4,
                        barPercentage: 0.65
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            boxWidth: 12,
                            font: { family: "'Inter', sans-serif", size: 11, weight: '500' },
                            color: '#475569'
                        }
                    },
                    tooltip: {
                        padding: 10,
                        titleFont: { size: 12, weight: '600' },
                        bodyFont: { size: 11 }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            font: { size: 11 },
                            color: '#64748b'
                        },
                        grid: {
                            color: '#f1f5f9'
                        }
                    },
                    x: {
                        ticks: {
                            font: { size: 11 },
                            color: '#64748b'
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // 2. Chart Status Donut
    const ctxStatus = document.getElementById('chartStatusDonut');
    if (ctxStatus) {
        const rawStatus = <?= json_encode($statusDistribution) ?>;
        const statusLabels = [];
        const statusData = [];
        const statusColors = [];

        const colorMap = {
            'Disetujui': '#16a34a',
            'Menunggu': '#d97706',
            'Selesai': '#2563eb',
            'Ditolak': '#ef4444',
            'Dibatalkan': '#94a3b8'
        };

        rawStatus.forEach(function (item) {
            statusLabels.push(item.status);
            statusData.push(parseInt(item.total));
            statusColors.push(colorMap[item.status] || '#64748b');
        });

        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusData,
                    backgroundColor: statusColors,
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            boxWidth: 10,
                            font: { family: "'Inter', sans-serif", size: 10.5, weight: '500' },
                            color: '#475569',
                            padding: 8
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const val = ctx.raw || 0;
                                const pct = total > 0 ? Math.round((val / total) * 100) : 0;
                                return ` ${ctx.label}: ${val} (${pct}%)`;
                            }
                        }
                    }
                },
                cutout: '68%'
            }
        });
    }
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
