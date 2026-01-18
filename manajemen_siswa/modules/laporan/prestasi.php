<?php
// modules/laporan/prestasi.php
check_login();

// Top 10 Prestasi
$sql = "SELECT s.nama, s.nis, k.nama_kelas, SUM(p.poin) as total_poin 
        FROM poin_prestasi p
        JOIN siswa s ON p.siswa_id = s.id
        JOIN kelas k ON s.kelas_id = k.id
        GROUP BY p.siswa_id
        ORDER BY total_poin DESC
        LIMIT 10";
$top_students = query($sql);

// Recent Achievements
$sql_recent = "SELECT p.*, s.nama, k.nama_kelas, cat.nama as kategori
               FROM poin_prestasi p
               JOIN siswa s ON p.siswa_id = s.id
               JOIN kelas k ON s.kelas_id = k.id
               JOIN poin_kategori cat ON p.kategori_id = cat.id
               ORDER BY p.created_at DESC
               LIMIT 20";
$recent = query($sql_recent);
?>
<div class="card">
    <div class="btn-print-hide" style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Laporan Prestasi Siswa</h2>
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak</button>
    </div>

    <div class="header-print" style="display:none; margin-bottom: 30px;">
        <div style="border-bottom: 3px solid #333; padding-bottom: 10px; margin-bottom: 20px;">
            <div style="text-align:center;">
                <h2 style="margin:0; font-size:24px; text-transform:uppercase; letter-spacing:2px;">LAPORAN PRESTASI SISWA</h2>
                <p style="margin:5px 0 0 0; font-size:14px; color:#555;">SMK NEGERI 1 MARABAHAN</p>
            </div>
            <div style="display:flex; justify-content:space-between; margin-top:10px; font-size:12px;">
                <div>Periode: 10 Siswa Terbaik</div>
                <div>Tanggal Cetak: <?= date('d F Y') ?></div>
            </div>
        </div>
    </div>

    <style>
    @media print { 
        @page { size: A4 landscape; margin: 5mm; }
        body { font-family: 'Segoe UI', sans-serif; -webkit-print-color-adjust: exact; width: 100%; }
        .sidebar, .header, .btn-print-hide { display: none !important; }
        .card { box-shadow: none; border: none; padding: 0; margin: 0; width: 100%; }
        .header-print { display: block !important; margin-bottom: 20px; }
        
        /* Fixed Layout */
        table { width: 100%; border-collapse: collapse; font-size: 11px; table-layout: fixed; margin-bottom: 5px; }
        th { background-color: #f8f9fa !important; color: #333; font-weight: bold; text-align: center; padding: 4px; border: 1px solid #ccc; overflow: hidden; }
        td { border: 1px solid #eee; padding: 4px; color: #333; word-wrap: break-word; vertical-align: middle; }
        tr:nth-child(even) { background-color: #fcfcfc !important; }
        
        h3 { margin-top: 10px !important; margin-bottom: 10px !important; font-size: 14px !important; }
        
        /* Page Break for History Section */
        .new-page { page-break-before: always; padding-top: 30px; }
        
        .footer-print { display: flex !important; justify-content: space-between; margin-top: 40px; page-break-inside: avoid; }
        .sign-box { text-align: center; width: 200px; font-size: 12px; }
        .sign-line { border-bottom: 1px solid #000; margin-top: 50px; width: 100%; display: block; }
    }
    </style>

    <h3 style="margin-bottom:15px; border-left:4px solid #4a90e2; padding-left:10px;">Top 10 Siswa Berprestasi</h3>
    <div class="table-responsive mb-3">
        <table>
            <colgroup>
                <col style="width: 5%">
                <col style="width: 45%">
                <col style="width: 25%">
                <col style="width: 25%">
            </colgroup>
            <thead>
                <tr>
                    <th style="border-top-left-radius: 12px;">Rank</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th style="border-top-right-radius: 12px;">Total Poin</th>
                </tr>
            </thead>
            <tbody>
                <?php $rank=1; foreach($top_students as $s): ?>
                <tr>
                    <td style="text-align:center;"><?= $rank++ ?></td>
                    <td style="font-weight:600;"><?= $s['nama'] ?> <span style="font-weight:normal; color:#777;">(<?= $s['nis'] ?>)</span></td>
                    <td style="text-align:center;"><?= $s['nama_kelas'] ?></td>
                    <td style="text-align:center;"><span class="badge badge-success"><?= $s['total_poin'] ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- NEW PAGE START -->
    <h3 class="new-page" style="margin-bottom:15px; border-left:4px solid #2ecc71; padding-left:10px;">Riwayat Prestasi (Terbaru)</h3>
    <div class="table-responsive">
        <table>
            <colgroup>
                <col style="width: 10%"> <!-- Tanggal -->
                <col style="width: 20%"> <!-- Nama -->
                <col style="width: 25%"> <!-- Prestasi -->
                <col style="width: 10%"> <!-- Poin -->
                <col style="width: 35%"> <!-- Keterangan -->
            </colgroup>
            <thead>
                <tr>
                    <th style="border-top-left-radius: 12px;">Tanggal</th>
                    <th>Nama Siswa</th>
                    <th>Prestasi</th>
                    <th>Poin</th>
                    <th style="border-top-right-radius: 12px;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($recent as $r): ?>
                <tr>
                    <td style="text-align:center;"><?= date('d/m/Y', strtotime($r['created_at'])) ?></td>
                    <td style="font-weight:600;"><?= $r['nama'] ?></td>
                    <td><?= $r['kategori'] ?></td>
                    <td style="text-align:center;"><span class="badge badge-success">+<?= $r['poin'] ?></span></td>
                    <td><?= $r['keterangan'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="footer-print" style="margin-top: 30px; display:none;">
        <div class="sign-box">
            <p>Koordinator Kesiswaan,</p>
            <div class="sign-line"></div>
        </div>
        <div class="sign-box">
            <p>Kepala Sekolah,</p>
            <div class="sign-line"></div>
        </div>
    </div>
</div>
