<?php
/**
 * Class KalenderController
 * Controller untuk mengelola tampilan kalender interaktif jadwal pemakaian ruangan kampus
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/RuanganModel.php';
require_once __DIR__ . '/../models/PeminjamanModel.php';

class KalenderController {
    private RuanganModel $ruanganModel;
    private PeminjamanModel $peminjamanModel;

    public function __construct() {
        $this->ruanganModel = new RuanganModel();
        $this->peminjamanModel = new PeminjamanModel();
    }

    /**
     * Tampilkan Halaman Kalender Jadwal
     */
    public function index(): void {
        requireLogin();
        $user = currentUser();
        $daftarRuangan = $this->ruanganModel->getAll();
        $selectedRuanganId = isset($_GET['ruangan_id']) ? (int)$_GET['ruangan_id'] : 0;

        require __DIR__ . '/../views/kalender/index.php';
    }

    /**
     * Endpoint API JSON untuk FullCalendar
     */
    public function eventsAjax(): void {
        requireLogin();
        header('Content-Type: application/json; charset=utf-8');

        $ruanganId = !empty($_GET['ruangan_id']) ? (int)$_GET['ruangan_id'] : null;
        $start = $_GET['start'] ?? null;
        $end = $_GET['end'] ?? null;

        // Ambil potongan tanggal Y-m-d dari parameter ISO FullCalendar jika ada
        $startDate = $start ? substr($start, 0, 10) : null;
        $endDate = $end ? substr($end, 0, 10) : null;

        $records = $this->peminjamanModel->getJadwalKalender($ruanganId, $startDate, $endDate);

        $events = [];
        foreach ($records as $row) {
            $status = $row['status'];
            $bgColor = '#2563eb';
            $borderColor = '#1d4ed8';
            $textColor = '#ffffff';

            if ($status === 'Disetujui') {
                $bgColor = '#16a34a';
                $borderColor = '#15803d';
            } elseif ($status === 'Menunggu') {
                $bgColor = '#d97706';
                $borderColor = '#b45309';
            } elseif ($status === 'Selesai') {
                $bgColor = '#475569';
                $borderColor = '#334155';
            }

            $startDateTime = $row['tanggal_pinjam'] . 'T' . substr($row['jam_mulai'], 0, 8);
            $endDateTime = $row['tanggal_pinjam'] . 'T' . substr($row['jam_selesai'], 0, 8);

            $events[] = [
                'id'              => $row['id'],
                'title'           => '[' . $row['kode_ruangan'] . '] ' . $row['keperluan'],
                'start'           => $startDateTime,
                'end'             => $endDateTime,
                'backgroundColor' => $bgColor,
                'borderColor'     => $borderColor,
                'textColor'       => $textColor,
                'extendedProps'   => [
                    'kode_booking'  => $row['kode_booking'],
                    'ruangan'       => $row['nama_ruangan'],
                    'kode_ruangan'  => $row['kode_ruangan'],
                    'lokasi'        => $row['lokasi'],
                    'peminjam'      => $row['nama_lengkap'],
                    'nomor_induk'   => $row['nomor_induk'],
                    'prodi_unit'    => $row['prodi_unit'],
                    'tanggal'       => formatTanggalIndo($row['tanggal_pinjam']),
                    'jam'           => substr($row['jam_mulai'], 0, 5) . ' - ' . substr($row['jam_selesai'], 0, 5) . ' WIB',
                    'keperluan'     => $row['keperluan'],
                    'peserta'       => $row['jumlah_peserta'] . ' Orang',
                    'status'        => $row['status'],
                    'catatan_admin' => $row['catatan_admin'] ?? '-'
                ]
            ];
        }

        echo json_encode($events);
        exit;
    }
}
