<?php
$pageTitle = 'Form Pengajuan Peminjaman & Event';
require __DIR__ . '/../layouts/header.php';
$isEventMode = (($_GET['mode'] ?? '') === 'event');
?>

<!-- Header Halaman -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-3 pb-2 border-bottom gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0.5">Pengajuan Peminjaman Ruangan &amp; Event Kampus</h4>
        <div class="text-secondary small">Ajukan pemakaian ruangan biasa atau selenggarakan Event/Workshop/Seminar terbuka untuk meraih poin kontributor</div>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('index.php?page=events') ?>" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-megaphone me-1"></i> Portal Event
        </a>
        <a href="<?= base_url('index.php?page=katalog-ruangan') ?>" class="btn btn-outline-secondary btn-sm">
            &larr; Katalog Ruangan
        </a>
    </div>
</div>

<!-- Layout 2 Kolom -->
<div class="row g-3 mb-4">
    <!-- Kolom Kiri: Form Input -->
    <div class="col-lg-7">
        <div class="card card-custom p-3 mb-3">
            <!-- Info Pemohon & Peran Saat Ini -->
            <div class="p-2.5 bg-light border rounded mb-3 small text-secondary">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <span class="text-muted d-block" style="font-size: 11px;">Identitas Pengaju:</span>
                        <strong class="text-dark"><?= htmlspecialchars($user['nama_lengkap']) ?></strong> (<?= htmlspecialchars($user['nomor_induk']) ?>)
                        <div class="text-muted" style="font-size: 11px;"><?= htmlspecialchars($user['prodi_unit']) ?></div>
                    </div>
                    <div class="text-end">
                        <?= badgeTierRole((int)$user['points']) ?>
                        <div class="text-primary fw-semibold font-monospace mt-1" style="font-size: 11px;">
                            <?= number_format((int)$user['points']) ?> Poin Kontributor
                        </div>
                    </div>
                </div>
            </div>

            <form id="formPeminjamanRuangan" action="<?= base_url('index.php?page=peminjam-proses') ?>" method="POST">
                <!-- Pilihan Mode Pengajuan -->
                <div class="mb-3">
                    <label class="form-label d-block">Jenis Pengajuan <span class="text-danger">*</span></label>
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <input type="radio" class="btn-check" name="is_open_event" id="modeReguler" value="0" <?= !$isEventMode ? 'checked' : '' ?>>
                            <label class="btn btn-outline-secondary w-100 text-start p-2.5 h-100" for="modeReguler">
                                <div class="fw-semibold text-dark small"><i class="bi bi-door-open me-1 text-primary"></i>Peminjaman Biasa</div>
                                <div class="text-muted" style="font-size: 11px;">Praktikum, rapat internal, atau kegiatan kelas tertutup.</div>
                            </label>
                        </div>
                        <div class="col-sm-6">
                            <input type="radio" class="btn-check" name="is_open_event" id="modeEvent" value="1" <?= $isEventMode ? 'checked' : '' ?>>
                            <label class="btn btn-outline-primary w-100 text-start p-2.5 h-100" for="modeEvent">
                                <div class="fw-semibold small"><i class="bi bi-megaphone-fill me-1"></i>Event / Workshop / Seminar</div>
                                <div class="text-muted" style="font-size: 11px;">Terbuka untuk pendaftaran mahasiswa &amp; berhadiah poin leaderboard.</div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Bagian Khusus Event / Workshop / Seminar -->
                <div id="boxEventFields" class="p-3 bg-primary-subtle bg-opacity-10 border border-primary-subtle rounded mb-3 <?= $isEventMode ? '' : 'd-none' ?>">
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-1.5 border-bottom border-primary-subtle">
                        <span class="fw-bold text-primary small"><i class="bi bi-stars me-1"></i>Detail Event / Workshop / Seminar</span>
                        <span class="badge bg-primary text-white" style="font-size: 10px;">Terbuka untuk Audience</span>
                    </div>

                    <div class="row g-2.5">
                        <div class="col-12">
                            <label for="judul_acara" class="form-label">Judul Event / Workshop / Seminar <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="judul_acara" name="judul_acara" placeholder="Contoh: Workshop Fullstack Web Modern Tanpa Framework" <?= $isEventMode ? 'required' : '' ?>>
                        </div>

                        <div class="col-md-6">
                            <label for="kategori_acara" class="form-label">Kategori Acara <span class="text-danger">*</span></label>
                            <select class="form-select" id="kategori_acara" name="kategori_acara">
                                <option value="Workshop">Workshop</option>
                                <option value="Seminar">Seminar</option>
                                <option value="Pelatihan">Pelatihan</option>
                                <option value="Kuliah Tamu">Kuliah Tamu</option>
                                <option value="Diskusi Publik">Diskusi Publik</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="kuota_maksimal" class="form-label">Kuota Maksimal Audience <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" class="form-control border-end-0" id="kuota_maksimal" name="kuota_maksimal" min="1" value="30" <?= $isEventMode ? 'required' : '' ?>>
                                <span class="input-group-text bg-white text-muted">Kursi</span>
                            </div>
                            <div id="infoMaxKapasitas" class="text-muted mt-1" style="font-size: 10.5px;">Otomatis tertutup saat kuota terisi penuh.</div>
                        </div>

                        <div class="col-12">
                            <label for="deskripsi_acara" class="form-label">Deskripsi &amp; Nilai Manfaat Acara <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="deskripsi_acara" name="deskripsi_acara" rows="3" placeholder="Jelaskan materi, target peserta, dan manfaat yang akan didapatkan audience..." <?= $isEventMode ? 'required' : '' ?>></textarea>
                        </div>
                    </div>
                </div>

                <div class="row g-2.5">
                    <!-- Pilihan Ruangan -->
                    <div class="col-12">
                        <label for="ruangan_id" class="form-label">Ruangan / Laboratorium <span class="text-danger">*</span></label>
                        <select class="form-select" id="ruangan_id" name="ruangan_id" required>
                            <option value="">-- Pilih Ruangan --</option>
                            <?php foreach ($daftarRuangan as $r): ?>
                                <option value="<?= $r['id'] ?>" data-kapasitas="<?= (int)$r['kapasitas'] ?>" <?= ($selectedRuanganId == $r['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($r['nama_ruangan']) ?> (<?= htmlspecialchars($r['kode_ruangan']) ?>) - [Kapasitas: <?= $r['kapasitas'] ?> Orang]
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Tanggal Peminjaman -->
                    <div class="col-md-12">
                        <label for="tanggal_pinjam" class="form-label">Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_pinjam" name="tanggal_pinjam" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                    </div>

                    <!-- Jam Mulai & Selesai -->
                    <div class="col-md-6">
                        <label for="jam_mulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" value="09:00" required>
                    </div>

                    <div class="col-md-6">
                        <label for="jam_selesai" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" value="12:00" required>
                    </div>

                    <!-- Pengecekan Jadwal Terpakai AJAX -->
                    <div class="col-12">
                        <div id="boxJadwalTerpakai" class="p-2.5 bg-light border rounded d-none" style="font-size: 12px;">
                            <span class="fw-semibold text-dark d-block mb-1">
                                <i class="bi bi-calendar-event text-primary me-1"></i>Jadwal Terdaftar pada Ruangan &amp; Tanggal Terpilih:
                            </span>
                            <div id="listJadwalTerpakai"></div>
                        </div>
                    </div>

                    <!-- Estimasi Peserta & Keperluan (Mode Reguler) -->
                    <div id="boxRegulerFields" class="col-12 <?= $isEventMode ? 'd-none' : '' ?>">
                        <div class="row g-2.5">
                            <div class="col-12">
                                <label for="jumlah_peserta" class="form-label">Perkiraan Jumlah Peserta <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control border-end-0" id="jumlah_peserta" name="jumlah_peserta" min="1" value="20" <?= !$isEventMode ? 'required' : '' ?>>
                                    <span class="input-group-text bg-light text-muted">Orang</span>
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="keperluan" class="form-label">Nama Kegiatan / Keperluan Penggunaan <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="keperluan" name="keperluan" rows="3" placeholder="Jelaskan tujuan kegiatan akademik atau kemahasiswaan..." <?= !$isEventMode ? 'required' : '' ?>></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-3 pt-3 border-top">
                    <button type="submit" id="btnSubmitPengajuan" class="btn btn-primary w-100 py-2 shadow-none">
                        <?= $isEventMode ? 'Ajukan Event ke Approver' : 'Kirim Permohonan Peminjaman' ?>
                    </button>
                    <small class="text-muted text-center d-block mt-2" style="font-size: 11px;">
                        Tombol akan aktif setelah semua kolom wajib bertanda bintang (*) telah terisi.
                    </small>
                </div>
            </form>
        </div>
    </div>

    <!-- Kolom Kanan: Ringkasan Pengajuan & Skema Poin Meaningful Event -->
    <div class="col-lg-5">
        <div class="card card-custom p-3 mb-3 sticky-top" style="top: 80px;">
            <div class="card-header-clean px-0 pt-0 pb-2 mb-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0" style="font-size: 13px;">
                    <i class="bi bi-file-earmark-text text-primary me-1.5"></i> Ringkasan Pengajuan
                </h6>
                <span id="previewBadgeMode" class="badge <?= $isEventMode ? 'bg-primary' : 'bg-light text-secondary border' ?>" style="font-size: 10px;">
                    <?= $isEventMode ? 'EVENT TERBUKA' : 'REGULER' ?>
                </span>
            </div>

            <div class="small">
                <div id="previewEventTitleRow" class="mb-2 pb-2 border-bottom <?= $isEventMode ? '' : 'd-none' ?>">
                    <span class="text-muted d-block" style="font-size: 11px;">Judul Acara:</span>
                    <strong id="previewJudulAcara" class="text-primary">-</strong>
                </div>

                <div class="mb-2 pb-2 border-bottom">
                    <span class="text-muted d-block" style="font-size: 11px;">Ruangan / Lab:</span>
                    <strong id="previewRuangan" class="text-dark">Belum dipilih</strong>
                </div>

                <div class="row g-2 mb-2 pb-2 border-bottom">
                    <div class="col-6">
                        <span class="text-muted d-block" style="font-size: 11px;">Tanggal:</span>
                        <strong id="previewTanggal" class="text-dark"><?= formatTanggalIndo(date('Y-m-d', strtotime('+1 day'))) ?></strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block" style="font-size: 11px;">Waktu Kegiatan:</span>
                        <strong id="previewWaktu" class="text-dark">09:00 - 12:00 WIB</strong>
                    </div>
                </div>

                <div class="mb-2 pb-2 border-bottom">
                    <span class="text-muted d-block" style="font-size: 11px;" id="previewPesertaLabel">
                        <?= $isEventMode ? 'Kuota Maksimal Audience:' : 'Estimasi Peserta:' ?>
                    </span>
                    <strong id="previewPeserta" class="text-dark"><?= $isEventMode ? '30 Kursi' : '20 Orang' ?></strong>
                </div>

                <!-- Mekanisme Poin Event -->
                <div class="p-2.5 bg-light border rounded text-secondary mb-2" style="font-size: 11.5px; line-height: 1.55;">
                    <div class="fw-bold text-dark mb-1"><i class="bi bi-award text-warning me-1"></i>Sistem Poin &amp; Peran Event Meaningful</div>
                    <ul class="ps-3 mb-0">
                        <li>Pengajuan Event harus disetujui terlebih dahulu oleh <strong>Approver (Admin)</strong>.</li>
                        <li>Setelah disetujui, mahasiswa lain mendaftar dan kuota otomatis tertutup jika penuh.</li>
                        <li>Pasca acara selesai, feedback bagus dari audience menghasilkan <strong>hingga +180 poin / peserta</strong> untuk Anda!</li>
                        <li>Kumpulkan <strong>1.000 / 2.000 / 3.000 / 4.000+ poin</strong> untuk naik peran otomatis di Leaderboard.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formPeminjamanRuangan');
    const modeReguler = document.getElementById('modeReguler');
    const modeEvent = document.getElementById('modeEvent');
    const boxEvent = document.getElementById('boxEventFields');
    const boxReguler = document.getElementById('boxRegulerFields');
    const btnSubmit = document.getElementById('btnSubmitPengajuan');

    const inputJudul = document.getElementById('judul_acara');
    const inputKuota = document.getElementById('kuota_maksimal');
    const inputDeskripsi = document.getElementById('deskripsi_acara');
    const inputPeserta = document.getElementById('jumlah_peserta');
    const inputKeperluan = document.getElementById('keperluan');
    const selectRuangan = document.getElementById('ruangan_id');
    const infoMaxKapasitas = document.getElementById('infoMaxKapasitas');

    const previewBadgeMode = document.getElementById('previewBadgeMode');
    const previewEventTitleRow = document.getElementById('previewEventTitleRow');
    const previewJudulAcara = document.getElementById('previewJudulAcara');
    const previewPesertaLabel = document.getElementById('previewPesertaLabel');
    const previewPeserta = document.getElementById('previewPeserta');

    function syncMode() {
        const isEvent = modeEvent && modeEvent.checked;
        if (isEvent) {
            boxEvent.classList.remove('d-none');
            boxReguler.classList.add('d-none');
            inputJudul.setAttribute('required', 'required');
            inputKuota.setAttribute('required', 'required');
            inputDeskripsi.setAttribute('required', 'required');
            inputPeserta.removeAttribute('required');
            inputKeperluan.removeAttribute('required');
            btnSubmit.textContent = 'Ajukan Event ke Approver';
            previewBadgeMode.textContent = 'EVENT TERBUKA';
            previewBadgeMode.className = 'badge bg-primary';
            previewEventTitleRow.classList.remove('d-none');
            previewPesertaLabel.textContent = 'Kuota Maksimal Audience:';
            previewPeserta.textContent = (inputKuota.value || 0) + ' Kursi';
        } else {
            boxEvent.classList.add('d-none');
            boxReguler.classList.remove('d-none');
            inputJudul.removeAttribute('required');
            inputKuota.removeAttribute('required');
            inputDeskripsi.removeAttribute('required');
            inputPeserta.setAttribute('required', 'required');
            inputKeperluan.setAttribute('required', 'required');
            btnSubmit.textContent = 'Kirim Permohonan Peminjaman';
            previewBadgeMode.textContent = 'REGULER';
            previewBadgeMode.className = 'badge bg-light text-secondary border';
            previewEventTitleRow.classList.add('d-none');
            previewPesertaLabel.textContent = 'Estimasi Peserta:';
            previewPeserta.textContent = (inputPeserta.value || 0) + ' Orang';
        }
        if (typeof window.evaluateFormValidity === 'function') {
            window.evaluateFormValidity(form);
        }
    }

    function syncRoomCapacity() {
        const opt = selectRuangan.options[selectRuangan.selectedIndex];
        const kap = opt ? parseInt(opt.getAttribute('data-kapasitas') || '0', 10) : 0;
        if (kap > 0) {
            inputKuota.max = kap;
            infoMaxKapasitas.textContent = `Maksimal sesuai kapasitas ruangan: ${kap} kursi (otomatis tutup jika penuh).`;
            if (parseInt(inputKuota.value || '0', 10) > kap) {
                inputKuota.value = kap;
            }
        } else {
            inputKuota.removeAttribute('max');
            infoMaxKapasitas.textContent = 'Otomatis tertutup saat kuota terisi penuh.';
        }
        if (modeEvent && modeEvent.checked) {
            previewPeserta.textContent = (inputKuota.value || 0) + ' Kursi';
        }
    }

    if (modeReguler) modeReguler.addEventListener('change', syncMode);
    if (modeEvent) modeEvent.addEventListener('change', syncMode);
    if (selectRuangan) selectRuangan.addEventListener('change', syncRoomCapacity);
    if (inputJudul) inputJudul.addEventListener('input', () => {
        previewJudulAcara.textContent = inputJudul.value.trim() || '-';
    });
    if (inputKuota) inputKuota.addEventListener('input', () => {
        if (modeEvent && modeEvent.checked) {
            previewPeserta.textContent = (inputKuota.value || 0) + ' Kursi';
        }
    });

    syncMode();
    syncRoomCapacity();
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
