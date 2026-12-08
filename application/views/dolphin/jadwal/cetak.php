<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengumuman Shift - <?= date('d F Y', strtotime($tanggal)) ?></title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif; /* Font formal untuk pengumuman */
            color: #000;
            margin: 0;
            padding: 40px;
        }
        .header {
            text-align: center;
            border-bottom: 4px double #000;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            text-transform: uppercase;
        }
        .header h2 {
            margin: 5px 0 0 0;
            font-size: 18px;
            font-weight: normal;
        }
        .info {
            text-align: center;
            font-size: 16px;
            margin-bottom: 40px;
        }
        .info strong {
            font-size: 18px;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .shift-container {
            margin-bottom: 30px;
        }
        .shift-title {
            background-color: #f0f0f0;
            border: 1px solid #000;
            padding: 10px;
            font-size: 16px;
            font-weight: bold;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px 12px;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #f9f9f9;
            font-weight: bold;
            text-align: center;
        }
        td.text-center { text-align: center; }
        
        .footer {
            margin-top: 60px;
            text-align: right;
            font-size: 14px;
        }
        
        /* Agar saat di-print, tombol hilang dan warna tercetak dengan baik */
        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
            th { background-color: #f9f9f9 !important; -webkit-print-color-adjust: exact; }
            .shift-title { background-color: #f0f0f0 !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body onload="window.print()">

    <!-- Tombol aksi (hanya muncul di layar, tidak saat dicetak) -->
    <div class="no-print" style="margin-bottom: 20px; text-align: center; border-bottom: 1px dashed #ccc; padding-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background-color: #FF7A00; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">
            🖨️ Cetak / Simpan PDF
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background-color: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; margin-left: 10px;">
            Tutup
        </button>
    </div>

    <!-- Header Pengumuman -->
    <div class="header">
        <h1>PENGUMUMAN JADWAL SHIFT KERJA</h1>
        <h2><?= ($tipe == 'yayasan') ? 'Karyawan Yayasan Rajawali' : 'Karyawan PT Dolphin Food & Beverage' ?></h2>
    </div>

    <div class="info">
        Hari / Tanggal: <strong><?= date('l, d F Y', strtotime($tanggal)) ?></strong>
    </div>

    <!-- List Jadwal per Shift -->
    <?php if(empty($jadwal)): ?>
        <div style="text-align: center; padding: 50px; font-size: 18px; color: #888;">
            ( Tidak ada jadwal shift pada tanggal ini )
        </div>
    <?php else: ?>
        <?php foreach($jadwal as $shift_name => $karyawan_list): ?>
            <div class="shift-container">
                <div class="shift-title">
                    SHIFT: <?= strtoupper(html_escape($shift_name)) ?> 
                    (<?= date('H:i', strtotime($karyawan_list[0]->jam_masuk)) ?> - <?= date('H:i', strtotime($karyawan_list[0]->jam_pulang)) ?>)
                </div>
                <table>
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Karyawan</th>
                            <th>Bagian / Divisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($karyawan_list as $k): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><strong><?= html_escape($k->nama) ?></strong></td>
                                <td><?= html_escape($k->bagian_nama ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Footer Tanda Tangan -->
    <div class="footer">
        <p>Dicetak pada: <?= date('d F Y H:i') ?></p>
        <br><br><br>
        <p>_________________________<br>Admin PT Dolphin</p>
    </div>

</body>
</html>