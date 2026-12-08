<?php
/**
 * View Cetak Bukti / Surat Izin Peminjaman Ruangan & Lab Resmi
 */
$pageTitle = 'Surat Izin Peminjaman - ' . htmlspecialchars($peminjaman['kode_booking']);
$nomorSurat = 'SIP/SARPRAS/' . date('Y', strtotime($peminjaman['tanggal_pinjam'])) . '/' . htmlspecialchars($peminjaman['kode_booking']);
$qrData = urlencode("SIPERLAB VERIFIED\nKode Booking: " . $peminjaman['kode_booking'] . "\nRuangan: " . $peminjaman['nama_ruangan'] . "\nPeminjam: " . $peminjaman['nama_lengkap'] . "\nStatus: " . $peminjaman['status']);
$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=115x115&data=" . $qrData;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000000;
            background-color: #f1f5f9;
            font-size: 11pt;
            line-height: 1.4;
        }

        .paper-sheet {
            background: #ffffff;
            width: 210mm;
            min-height: 297mm;
            margin: 25px auto;
            padding: 20mm 20mm 20mm 20mm;
            border: 1px solid #cbd5e1;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            box-sizing: border-box;
        }

        /* Kop Surat Resmi */
        .kop-surat {
            text-align: center;
            border-bottom: 3px double #000000;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }
        .kop-instansi {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 2px;
        }
        .kop-unit {
            font-size: 15pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            margin-bottom: 2px;
        }
        .kop-alamat {
            font-size: 9.5pt;
            font-style: italic;
            color: #222222;
        }

        /* Judul Dokumen */
        .judul-surat {
            text-align: center;
            margin-bottom: 18px;
        }
        .judul-surat h5 {
            font-size: 12.5pt;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 3px;
            letter-spacing: 0.02em;
        }
        .judul-surat .nomor {
            font-size: 10pt;
        }

        /* Tabel Formal */
        .table-data {
            width: 100%;
            margin-bottom: 14px;
            font-size: 10.5pt;
        }
        .table-data td {
            padding: 3px 6px;
            vertical-align: top;
        }
        .table-data .lbl {
            width: 28%;
            font-weight: bold;
        }
        .table-data .sep {
            width: 2%;
            text-align: center;
        }

        .table-inventaris {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
            margin-top: 6px;
            margin-bottom: 14px;
        }
        .table-inventaris th, .table-inventaris td {
            border: 1px solid #000000;
            padding: 5px 8px;
        }
        .table-inventaris th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }

        /* Tanda Tangan */
        .signature-box {
            margin-top: 25px;
            width: 100%;
        }

        /* Toolbar Layar */
        .toolbar-top {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 10px 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .paper-sheet {
                border: none !important;
                box-shadow: none !important;
                margin: 0 !important;
                width: 100% !important;
                min-height: auto !important;
                padding: 12mm 15mm !important;
            }
            @page {
                size: A4;
                margin: 10mm;
            }
        }
    </style>
</head>
<body>

<!-- Toolbar Print & Navigasi -->
<div class="toolbar-top sticky-top no-print shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <span class="text-secondary small">
                Surat Izin Resmi: <strong><?= htmlspecialchars($peminjaman['kode_booking']) ?></strong>
            </span>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary btn-sm px-3">
                <i class="bi bi-printer me-1.5"></i> Cetak Dokumen / Simpan PDF
            </button>
        </div>
    </div>
</div>

<!-- Lembar Kertas Dokumen Resmi -->
<div class="paper-sheet">
    <!-- Kop Surat Kampus -->
    <div class="kop-surat">
        <div class="kop-instansi">KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</div>
        <div class="kop-unit">BIRO SARANA DAN PRASARANA KAMPUS</div>
        <div class="kop-alamat">
            Gedung Rektorat Lt. 1, Kampus Terpadu &bull; Telepon: (021) 7891234 &bull; Email: sarpras@kampus.ac.id
        </div>
    </div>

    <!-- Judul & Nomor Surat -->
    <div class="judul-surat">
        <h5>SURAT IZIN PENGGUNAAN RUANGAN DAN SARANA PRASARANA</h5>
        <div class="nomor">Nomor: <?= $nomorSurat ?></div>
    </div>

    <p style="text-align: justify; margin-bottom: 10px;">
        Berdasarkan permohonan peminjaman sarana prasarana yang diajukan melalui portal SIPERLAB, Pengelola Sarana &amp; Prasarana dengan ini memberikan izin pemakaian fasilitas kampus kepada:
    </p>

    <!-- Data Pemohon -->
    <table class="table-data">
        <tr>
            <td class="lbl">Nama Pemohon</td>
            <td class="sep">:</td>
            <td><strong><?= htmlspecialchars($peminjaman['nama_lengkap']) ?></strong></td>
        </tr>
        <tr>
            <td class="lbl">NIM / NIP</td>
            <td class="sep">:</td>
            <td><?= htmlspecialchars($peminjaman['nomor_induk']) ?></td>
        </tr>
        <tr>
            <td class="lbl">Program Studi / Unit</td>
            <td class="sep">:</td>
            <td><?= htmlspecialchars($peminjaman['prodi_unit']) ?></td>
        </tr>
        <tr>
            <td class="lbl">Kontak WhatsApp / Telp</td>
            <td class="sep">:</td>
            <td><?= htmlspecialchars($peminjaman['no_telp'] ?? '-') ?></td>
        </tr>
    </table>

    <p style="margin-bottom: 8px;">Untuk mempergunakan sarana prasarana dengan rincian jadwal kegiatan sebagai berikut:</p>

    <!-- Rincian Ruangan & Jadwal -->
    <table class="table-data">
        <tr>
            <td class="lbl">Ruangan / Laboratorium</td>
            <td class="sep">:</td>
            <td><strong><?= htmlspecialchars($peminjaman['nama_ruangan']) ?></strong> (Kode: <?= htmlspecialchars($peminjaman['kode_ruangan']) ?>)</td>
        </tr>
        <tr>
            <td class="lbl">Lokasi Gedung</td>
            <td class="sep">:</td>
            <td><?= htmlspecialchars($peminjaman['lokasi']) ?></td>
        </tr>
        <tr>
            <td class="lbl">Hari, Tanggal Pelaksanaan</td>
            <td class="sep">:</td>
            <td><strong><?= formatTanggalIndo($peminjaman['tanggal_pinjam']) ?></strong></td>
        </tr>
        <tr>
            <td class="lbl">Waktu Pemakaian</td>
            <td class="sep">:</td>
            <td><strong><?= substr($peminjaman['jam_mulai'], 0, 5) ?> s/d <?= substr($peminjaman['jam_selesai'], 0, 5) ?> WIB</strong></td>
        </tr>
        <tr>
            <td class="lbl">Perkiraan Peserta</td>
            <td class="sep">:</td>
            <td><?= $peminjaman['jumlah_peserta'] ?> Orang (Kapasitas: <?= $peminjaman['kapasitas'] ?> Orang)</td>
        </tr>
        <tr>
            <td class="lbl">Keperluan / Nama Acara</td>
            <td class="sep">:</td>
            <td><?= htmlspecialchars($peminjaman['keperluan']) ?></td>
        </tr>
    </table>

    <!-- Daftar Inventaris Terpasang -->
    <div style="margin-top: 10px; margin-bottom: 4px; font-weight: bold; font-size: 10.5pt;">
        Daftar Peralatan &amp; Inventaris Terpasang pada Ruangan:
    </div>
    <?php if (empty($inventaris)): ?>
        <p class="small text-muted italic" style="font-size: 9.5pt;">Tidak ada peralatan inventaris khusus yang terdata.</p>
    <?php else: ?>
        <table class="table-inventaris">
            <thead>
                <tr>
                    <th style="width: 35px;">No</th>
                    <th style="width: 110px;">Kode Barang</th>
                    <th>Nama Peralatan / Inventaris</th>
                    <th style="width: 70px;">Jumlah</th>
                    <th style="width: 110px;">Kondisi Awal</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($inventaris as $inv): ?>
                    <tr>
                        <td style="text-align: center;"><?= $no++ ?></td>
                        <td style="text-align: center; font-family: monospace;"><?= htmlspecialchars($inv['kode_barang']) ?></td>
                        <td><?= htmlspecialchars($inv['nama_barang']) ?></td>
                        <td style="text-align: center;"><?= $inv['jumlah'] ?> Unit</td>
                        <td style="text-align: center;"><?= htmlspecialchars($inv['kondisi']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- Ketentuan Pemakaian -->
    <div style="font-size: 9.5pt; margin-top: 10px; border: 1px solid #999999; padding: 7px 10px; background-color: #fafafa;">
        <strong>Ketentuan dan Catatan Pengelola Sarpras:</strong>
        <div style="font-style: italic; margin-top: 2px;">
            "<?= !empty($peminjaman['catatan_admin']) ? htmlspecialchars($peminjaman['catatan_admin']) : 'Disetujui. Harap menjaga ketertiban, kebersihan, dan mematikan AC serta proyektor setelah selesai kegiatan.' ?>"
        </div>
        <ul style="margin: 4px 0 0 16px; padding: 0;">
            <li>Kunci ruangan dapat diambil di Pos Sarpras 15 menit sebelum acara dengan menunjukkan surat izin ini.</li>
            <li>Segala bentuk kerusakan atau kehilangan inventaris menjadi tanggung jawab pihak pemohon.</li>
        </ul>
    </div>

    <!-- Tanda Tangan & QR Code Verifikasi -->
    <table class="signature-box">
        <tr>
            <td style="width: 25%; text-align: center; vertical-align: middle;">
                <img src="<?= $qrUrl ?>" alt="QR Verifikasi" style="width: 95px; height: 95px; border: 1px solid #cccccc; padding: 2px;">
                <div style="font-size: 7.5pt; color: #555555; margin-top: 3px; line-height: 1.2;">
                    Pindai untuk verifikasi<br>keaslian dokumen
                </div>
            </td>
            <td style="width: 35%; text-align: center; vertical-align: top; font-size: 10.5pt;">
                <div>Pemohon Peminjaman,</div>
                <div style="height: 60px;"></div>
                <div><u><strong><?= htmlspecialchars($peminjaman['nama_lengkap']) ?></strong></u></div>
                <div>NIM/NIP: <?= htmlspecialchars($peminjaman['nomor_induk']) ?></div>
            </td>
            <td style="width: 40%; text-align: center; vertical-align: top; font-size: 10.5pt;">
                <div>Dikeluarkan pada: <?= date('d F Y', strtotime($peminjaman['created_at'])) ?></div>
                <div>Kepala Biro Sarpras &amp; Laboran,</div>
                <div style="height: 60px;"></div>
                <div><u><strong>Administrator Sarpras</strong></u></div>
                <div>NIP: 198507152010121002</div>
            </td>
        </tr>
    </table>
</div>

</body>
</html>
