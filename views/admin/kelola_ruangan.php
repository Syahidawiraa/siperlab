<?php
$pageTitle = 'Data Ruangan & Inventaris';
require __DIR__ . '/../layouts/header.php';
?>

<!-- Header Halaman -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0.5">Manajemen Ruangan &amp; Inventaris</h4>
        <div class="text-secondary small">Daftar sarana prasarana, kapasitas, lokasi, dan peralatan laboratorium</div>
    </div>
    <div>
        <button type="button" class="btn btn-primary btn-sm d-flex align-items-center gap-1.5" data-bs-toggle="modal" data-bs-target="#modalTambahRuangan">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Ruangan Baru</span>
        </button>
    </div>
</div>

<!-- Toolbar Filter -->
<div class="card card-custom p-3 mb-3">
    <form method="GET" action="<?= base_url('index.php') ?>" class="row g-2 align-items-center">
        <input type="hidden" name="page" value="admin-ruangan">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" name="keyword" class="form-control border-start-0" placeholder="Cari nama, kode ruangan, atau fasilitas..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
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
            <a href="<?= base_url('index.php?page=admin-ruangan') ?>" class="btn btn-sm btn-light border text-muted">Reset</a>
        </div>
    </form>
</div>

<!-- Tabel Ruangan -->
<div class="card card-custom overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-custom mb-0">
            <thead>
                <tr>
                    <th style="width: 70px;">Media</th>
                    <th>Kode &amp; Nama Ruangan</th>
                    <th>Kategori</th>
                    <th>Kapasitas &amp; Lokasi</th>
                    <th>Fasilitas</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftarRuangan)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-folder-x fs-2 d-block mb-1"></i>
                            <div class="fw-semibold text-dark small">Data tidak ditemukan</div>
                            <div class="small" style="font-size: 12px;">Coba gunakan kata kunci pencarian yang berbeda.</div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarRuangan as $r): ?>
                        <tr>
                            <td>
                                <?php 
                                    $fotoFile = __DIR__ . '/../../assets/uploads/foto_ruangan/' . $r['foto'];
                                    $fotoUrl = (!empty($r['foto']) && file_exists($fotoFile)) 
                                        ? base_url('assets/uploads/foto_ruangan/' . $r['foto']) 
                                        : 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=300&q=80';
                                ?>
                                <img src="<?= $fotoUrl ?>" alt="Foto" class="rounded object-fit-cover border" style="width: 60px; height: 42px;">
                            </td>
                            <td>
                                <code class="text-dark fw-semibold" style="font-size: 11px;"><?= htmlspecialchars($r['kode_ruangan']) ?></code>
                                <div class="fw-semibold text-dark" style="font-size: 13px;"><?= htmlspecialchars($r['nama_ruangan']) ?></div>
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border">
                                    <?= htmlspecialchars($r['kategori']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark" style="font-size: 12px;"><?= $r['kapasitas'] ?> Orang</div>
                                <div class="text-muted" style="font-size: 11px;"><i class="bi bi-geo-alt me-0.5"></i><?= htmlspecialchars($r['lokasi']) ?></div>
                            </td>
                            <td>
                                <div class="text-truncate text-secondary" style="max-width: 240px; font-size: 12px;" title="<?= htmlspecialchars($r['fasilitas']) ?>">
                                    <?= htmlspecialchars($r['fasilitas']) ?>
                                </div>
                                <div class="text-muted mt-0.5" style="font-size: 11px;">
                                    <i class="bi bi-box-seam me-1"></i><?= $r['total_inventaris'] ?> item alat terdata
                                </div>
                            </td>
                            <td>
                                <?php if ($r['status'] === 'Tersedia'): ?>
                                    <span class="badge badge-status-disetujui">Tersedia</span>
                                <?php elseif ($r['status'] === 'Perbaikan'): ?>
                                    <span class="badge badge-status-menunggu">Perbaikan</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-dark border">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-light border btn-sm text-secondary" data-bs-toggle="modal" data-bs-target="#modalInventaris<?= $r['id'] ?>" title="Inventaris Alat">
                                        <i class="bi bi-box-seam"></i>
                                    </button>
                                    <button type="button" class="btn btn-light border btn-sm text-secondary" data-bs-toggle="modal" data-bs-target="#modalEditRuangan<?= $r['id'] ?>" title="Edit Data">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="javascript:void(0)" onclick="konfirmasiHapus('<?= base_url('index.php?page=admin-ruangan-hapus&id=' . $r['id']) ?>', 'Hapus Ruangan?', 'Apakah Anda yakin ingin menghapus data ruangan <?= addslashes(htmlspecialchars($r['nama_ruangan'])) ?>?');" class="btn btn-light border btn-sm text-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>

                                <!-- Modal Inventaris -->
                                <div class="modal fade text-start" id="modalInventaris<?= $r['id'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title fw-bold text-dark">Inventaris Alat: <?= htmlspecialchars($r['nama_ruangan']) ?></h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-3">
                                                <!-- Form Tambah Inventaris -->
                                                <div class="p-3 bg-light border rounded mb-3">
                                                    <span class="fw-semibold text-dark small d-block mb-2">Tambah Item Alat Baru:</span>
                                                    <form action="<?= base_url('index.php?page=admin-inventaris-tambah') ?>" method="POST" class="row g-2">
                                                        <input type="hidden" name="ruangan_id" value="<?= $r['id'] ?>">
                                                        <div class="col-md-3">
                                                            <input type="text" name="kode_barang" class="form-control form-control-sm" placeholder="Kode (opsional)">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <input type="text" name="nama_barang" class="form-control form-control-sm" placeholder="Nama Barang / Alat" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input type="number" name="jumlah" class="form-control form-control-sm" placeholder="Jumlah" min="1" value="1" required>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <select name="kondisi" class="form-select form-select-sm">
                                                                <option value="Baik">Kondisi: Baik</option>
                                                                <option value="Rusak Ringan">Rusak Ringan</option>
                                                                <option value="Rusak Berat">Rusak Berat</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-12 text-end">
                                                            <button type="submit" class="btn btn-sm btn-primary">Simpan Barang</button>
                                                        </div>
                                                    </form>
                                                </div>

                                                <?php 
                                                    $modelRuangan = new RuanganModel();
                                                    $items = $modelRuangan->getInventarisByRuangan($r['id']);
                                                ?>
                                                <span class="fw-semibold text-dark small d-block mb-1.5">Daftar Alat Terpasang:</span>
                                                <?php if (empty($items)): ?>
                                                    <div class="text-muted small py-2">Belum ada barang inventaris terdaftar pada ruangan ini.</div>
                                                <?php else: ?>
                                                    <div class="table-responsive">
                                                        <table class="table table-sm table-bordered mb-0">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>Kode</th>
                                                                    <th>Nama Barang</th>
                                                                    <th>Jumlah</th>
                                                                    <th>Kondisi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($items as $it): ?>
                                                                    <tr>
                                                                        <td><code><?= htmlspecialchars($it['kode_barang']) ?></code></td>
                                                                        <td class="fw-semibold text-dark"><?= htmlspecialchars($it['nama_barang']) ?></td>
                                                                        <td><?= $it['jumlah'] ?> Unit</td>
                                                                        <td>
                                                                            <span class="badge <?= $it['kondisi'] === 'Baik' ? 'badge-status-disetujui' : 'badge-status-menunggu' ?>">
                                                                                <?= $it['kondisi'] ?>
                                                                            </span>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Edit Ruangan -->
                                <div class="modal fade text-start" id="modalEditRuangan<?= $r['id'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <form action="<?= base_url('index.php?page=admin-ruangan-update') ?>" method="POST" enctype="multipart/form-data">
                                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                                <div class="modal-header">
                                                    <h6 class="modal-title fw-bold text-dark">Edit Data Ruangan</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-3">
                                                    <div class="row g-2.5">
                                                        <div class="col-md-4">
                                                            <label class="form-label">Kode Ruangan</label>
                                                            <input type="text" name="kode_ruangan" class="form-control" value="<?= htmlspecialchars($r['kode_ruangan']) ?>" required>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <label class="form-label">Nama Ruangan</label>
                                                            <input type="text" name="nama_ruangan" class="form-control" value="<?= htmlspecialchars($r['nama_ruangan']) ?>" required>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">Kategori</label>
                                                            <select name="kategori" class="form-select">
                                                                <option value="Laboratorium" <?= $r['kategori'] === 'Laboratorium' ? 'selected' : '' ?>>Laboratorium</option>
                                                                <option value="Ruang Kelas" <?= $r['kategori'] === 'Ruang Kelas' ? 'selected' : '' ?>>Ruang Kelas</option>
                                                                <option value="Auditorium" <?= $r['kategori'] === 'Auditorium' ? 'selected' : '' ?>>Auditorium</option>
                                                                <option value="Ruang Rapat/Seminar" <?= $r['kategori'] === 'Ruang Rapat/Seminar' ? 'selected' : '' ?>>Ruang Rapat/Seminar</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">Kapasitas (Orang)</label>
                                                            <input type="number" name="kapasitas" class="form-control" value="<?= $r['kapasitas'] ?>" min="1" required>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">Status Ruangan</label>
                                                            <select name="status" class="form-select">
                                                                <option value="Tersedia" <?= $r['status'] === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                                                <option value="Perbaikan" <?= $r['status'] === 'Perbaikan' ? 'selected' : '' ?>>Perbaikan (Maintenance)</option>
                                                                <option value="Nonaktif" <?= $r['status'] === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-12">
                                                            <label class="form-label">Lokasi Gedung / Lantai</label>
                                                            <input type="text" name="lokasi" class="form-control" value="<?= htmlspecialchars($r['lokasi']) ?>" required>
                                                        </div>
                                                        <div class="col-12">
                                                            <label class="form-label">Fasilitas Ruangan</label>
                                                            <textarea name="fasilitas" class="form-control" rows="3"><?= htmlspecialchars($r['fasilitas']) ?></textarea>
                                                        </div>
                                                        <div class="col-12">
                                                            <label class="form-label">Ganti Foto (Opsional)</label>
                                                            <input type="file" name="foto" class="form-control" accept="image/*">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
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

<!-- Modal Tambah Ruangan -->
<div class="modal fade" id="modalTambahRuangan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="<?= base_url('index.php?page=admin-ruangan-simpan') ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold text-dark">Tambah Data Ruangan Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="row g-2.5">
                        <div class="col-md-4">
                            <label class="form-label">Kode Ruangan <span class="text-danger">*</span></label>
                            <input type="text" name="kode_ruangan" class="form-control" placeholder="Contoh: LAB-NET-301" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Nama Ruangan <span class="text-danger">*</span></label>
                            <input type="text" name="nama_ruangan" class="form-control" placeholder="Contoh: Lab Jaringan Komputer" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select">
                                <option value="Laboratorium">Laboratorium</option>
                                <option value="Ruang Kelas">Ruang Kelas</option>
                                <option value="Auditorium">Auditorium</option>
                                <option value="Ruang Rapat/Seminar">Ruang Rapat/Seminar</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kapasitas (Orang) <span class="text-danger">*</span></label>
                            <input type="number" name="kapasitas" class="form-control" value="30" min="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status Awal</label>
                            <select name="status" class="form-select">
                                <option value="Tersedia">Tersedia</option>
                                <option value="Perbaikan">Perbaikan</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Lokasi Gedung / Lantai <span class="text-danger">*</span></label>
                            <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Gedung B Lantai 3" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Fasilitas Ruangan</label>
                            <textarea name="fasilitas" class="form-control" rows="3" placeholder="Contoh: 40 Workstation Core i7, 8 Rack Server Cisco, AC Sentral"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Foto Ruangan (Opsional)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Ruangan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
