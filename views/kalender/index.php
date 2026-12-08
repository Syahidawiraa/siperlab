<?php
$pageTitle = 'Kalender Jadwal Pemakaian Ruangan';
require __DIR__ . '/../layouts/header.php';
?>

<!-- Header Halaman -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0.5">Kalender Jadwal Pemakaian Ruangan</h4>
        <div class="text-secondary small">Visualisasi agenda pemakaian sarana prasarana kampus secara real-time</div>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="<?= base_url('index.php?page=' . ($user['role'] === 'admin' ? 'admin-dashboard' : 'peminjam-form')) ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-<?= $user['role'] === 'admin' ? 'speedometer2' : 'calendar-plus' ?> me-1"></i>
            <?= $user['role'] === 'admin' ? 'Dashboard Admin' : 'Ajukan Booking Baru' ?>
        </a>
    </div>
</div>

<!-- Toolbar Filter & Legend Status -->
<div class="card card-custom p-3 mb-3">
    <div class="row g-2 align-items-center justify-content-between">
        <div class="col-md-5 col-lg-4">
            <form id="filterRuanganForm" method="GET" action="<?= base_url('index.php') ?>" class="d-flex gap-2">
                <input type="hidden" name="page" value="kalender">
                <select name="ruangan_id" id="selectFilterRuangan" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Tampilkan Semua Ruangan --</option>
                    <?php foreach ($daftarRuangan as $r): ?>
                        <option value="<?= $r['id'] ?>" <?= ($selectedRuanganId == $r['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($r['nama_ruangan']) ?> (<?= htmlspecialchars($r['kode_ruangan']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <div class="col-md-7 col-lg-8">
            <div class="d-flex flex-wrap align-items-center justify-content-md-end gap-3 text-secondary" style="font-size: 12px;">
                <span class="fw-semibold text-dark"><i class="bi bi-palette me-1"></i>Keterangan:</span>
                <span class="d-inline-flex align-items-center gap-1.5">
                    <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background-color: #16a34a;"></span>
                    Disetujui (Aktif)
                </span>
                <span class="d-inline-flex align-items-center gap-1.5">
                    <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background-color: #d97706;"></span>
                    Menunggu Verifikasi
                </span>
                <span class="d-inline-flex align-items-center gap-1.5">
                    <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background-color: #475569;"></span>
                    Selesai
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Container Kalender -->
<div class="card card-custom p-3 mb-4">
    <div id="calendar" style="min-height: 620px;"></div>
</div>

<!-- Modal Detail Event Peminjaman -->
<div class="modal fade" id="modalDetailEvent" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold text-dark d-flex align-items-center gap-1.5">
                    <i class="bi bi-calendar-event text-primary"></i>
                    <span>Detail Jadwal Peminjaman</span>
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <div>
                        <span class="text-muted d-block" style="font-size: 11px;">Kode Booking:</span>
                        <code id="eventKodeBooking" class="fs-6 fw-bold text-dark">-</code>
                    </div>
                    <div id="eventBadgeStatus"></div>
                </div>

                <div class="row g-2.5 small mb-3">
                    <div class="col-12">
                        <span class="text-muted d-block" style="font-size: 11px;">Ruangan &amp; Lokasi:</span>
                        <strong id="eventRuangan" class="text-dark d-block" style="font-size: 13px;">-</strong>
                        <span id="eventLokasi" class="text-secondary small" style="font-size: 11.5px;">-</span>
                    </div>

                    <div class="col-6">
                        <span class="text-muted d-block" style="font-size: 11px;">Tanggal Kegiatan:</span>
                        <strong id="eventTanggal" class="text-dark">-</strong>
                    </div>

                    <div class="col-6">
                        <span class="text-muted d-block" style="font-size: 11px;">Rentang Waktu:</span>
                        <strong id="eventJam" class="text-dark">-</strong>
                    </div>

                    <div class="col-12">
                        <span class="text-muted d-block" style="font-size: 11px;">Identitas Pemohon:</span>
                        <strong id="eventPeminjam" class="text-dark">-</strong>
                        <div id="eventUnit" class="text-secondary small" style="font-size: 11px;">-</div>
                    </div>

                    <div class="col-12">
                        <span class="text-muted d-block" style="font-size: 11px;">Perkiraan Peserta:</span>
                        <span id="eventPeserta" class="text-dark fw-semibold">-</span>
                    </div>

                    <div class="col-12">
                        <span class="text-muted d-block" style="font-size: 11px;">Keperluan / Nama Acara:</span>
                        <div id="eventKeperluan" class="p-2 bg-light border rounded text-dark mt-1" style="font-size: 12px; line-height: 1.5;">-</div>
                    </div>

                    <div id="eventBoxCatatan" class="col-12 d-none">
                        <span class="text-muted d-block" style="font-size: 11px;">Catatan Pengelola Sarpras:</span>
                        <div id="eventCatatan" class="p-2 bg-success-subtle text-success border border-success-subtle rounded mt-1" style="font-size: 12px;">-</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Tutup</button>
                <a id="btnLihatSuratIzin" href="#" class="btn btn-primary btn-sm d-none">
                    <i class="bi bi-printer me-1"></i> Cetak Surat Izin
                </a>
            </div>
        </div>
    </div>
</div>

<!-- FullCalendar 6 CDN Script -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    if (!calendarEl) return;

    const modalDetailEl = document.getElementById('modalDetailEvent');
    const modalDetail = new bootstrap.Modal(modalDetailEl);

    const selectedRuanganId = '<?= $selectedRuanganId ?>';
    const eventsUrl = '<?= base_url('index.php?page=kalender-events') ?>' + (selectedRuanganId ? '&ruangan_id=' + selectedRuanganId : '');

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'id',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
        },
        buttonText: {
            today: 'Hari Ini',
            month: 'Bulan',
            week: 'Minggu',
            day: 'Hari',
            list: 'Daftar Agenda'
        },
        height: 'auto',
        dayMaxEvents: 3,
        nowIndicator: true,
        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        },
        events: eventsUrl,
        eventClick: function (info) {
            info.jsEvent.preventDefault();
            const props = info.event.extendedProps;

            document.getElementById('eventKodeBooking').textContent = props.kode_booking;
            document.getElementById('eventRuangan').textContent = props.ruangan + ' (' + props.kode_ruangan + ')';
            document.getElementById('eventLokasi').textContent = props.lokasi;
            document.getElementById('eventTanggal').textContent = props.tanggal;
            document.getElementById('eventJam').textContent = props.jam;
            document.getElementById('eventPeminjam').textContent = props.peminjam;
            document.getElementById('eventUnit').textContent = props.nomor_induk + ' • ' + props.prodi_unit;
            document.getElementById('eventPeserta').textContent = props.peserta;
            document.getElementById('eventKeperluan').textContent = props.keperluan;

            // Status Badge
            const badgeContainer = document.getElementById('eventBadgeStatus');
            let badgeClass = 'bg-secondary';
            if (props.status === 'Disetujui') badgeClass = 'badge-status-disetujui';
            else if (props.status === 'Menunggu') badgeClass = 'badge-status-menunggu';
            else if (props.status === 'Selesai') badgeClass = 'badge-status-selesai';
            badgeContainer.innerHTML = `<span class="badge ${badgeClass}">${props.status}</span>`;

            // Catatan Admin
            const boxCatatan = document.getElementById('eventBoxCatatan');
            const txtCatatan = document.getElementById('eventCatatan');
            if (props.catatan_admin && props.catatan_admin !== '-') {
                boxCatatan.classList.remove('d-none');
                txtCatatan.textContent = props.catatan_admin;
            } else {
                boxCatatan.classList.add('d-none');
            }

            // Tombol Cetak Surat Izin (Hanya untuk Disetujui / Selesai)
            const btnSurat = document.getElementById('btnLihatSuratIzin');
            if (props.status === 'Disetujui' || props.status === 'Selesai') {
                btnSurat.href = '<?= base_url('index.php?page=cetak-bukti&id=') ?>' + info.event.id;
                btnSurat.classList.remove('d-none');
            } else {
                btnSurat.classList.add('d-none');
            }

            modalDetail.show();
        }
    });

    calendar.render();
});
</script>

<style>
/* FullCalendar Custom Theme Adjustments */
.fc {
    font-family: inherit;
    font-size: 0.85rem;
}
.fc .fc-toolbar-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: #0f172a;
}
.fc .fc-button-primary {
    background-color: #ffffff;
    border-color: #cbd5e1;
    color: #334155;
    font-weight: 500;
    font-size: 0.8rem;
    padding: 0.35rem 0.65rem;
    border-radius: 5px;
    box-shadow: none;
}
.fc .fc-button-primary:hover,
.fc .fc-button-primary:focus {
    background-color: #f1f5f9;
    border-color: #94a3b8;
    color: #0f172a;
    box-shadow: none;
}
.fc .fc-button-primary:not(:disabled).fc-button-active,
.fc .fc-button-primary:not(:disabled):active {
    background-color: #2563eb;
    border-color: #2563eb;
    color: #ffffff;
}
.fc .fc-col-header-cell-cushion {
    font-weight: 600;
    font-size: 0.75rem;
    text-transform: uppercase;
    color: #475569;
    padding: 6px 0;
}
.fc-event {
    cursor: pointer;
    border-radius: 4px;
    padding: 2px 4px;
    font-size: 0.75rem;
    font-weight: 500;
    transition: opacity 0.1s ease;
}
.fc-event:hover {
    opacity: 0.88;
}
</style>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
