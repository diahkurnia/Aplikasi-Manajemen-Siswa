<?php
// modules/laporan/poin.php
check_login();

// Default Top Violators
$top_violators = query("SELECT s.nama, k.nama_kelas, SUM(p.poin) as total_poin 
                        FROM poin_pelanggaran p 
                        JOIN siswa s ON p.siswa_id = s.id 
                        LEFT JOIN kelas k ON s.kelas_id = k.id 
                        GROUP BY p.siswa_id 
                        ORDER BY total_poin DESC LIMIT 10");

// Recent lists
// Recent lists (UNION ALL)
$recent = query("SELECT p.created_at, p.poin, p.keterangan, s.nama as nama_siswa, k.nama as kategori, k.tipe, s_k.nama_kelas
                 FROM poin_pelanggaran p
                 JOIN siswa s ON p.siswa_id = s.id
                 JOIN poin_kategori k ON p.kategori_id = k.id
                 LEFT JOIN kelas s_k ON s.kelas_id = s_k.id
                 UNION ALL
                 SELECT p.created_at, p.poin, p.keterangan, s.nama as nama_siswa, k.nama as kategori, k.tipe, s_k.nama_kelas
                 FROM poin_prestasi p
                 JOIN siswa s ON p.siswa_id = s.id
                 JOIN poin_kategori k ON p.kategori_id = k.id
                 LEFT JOIN kelas s_k ON s.kelas_id = s_k.id
                 ORDER BY created_at DESC LIMIT 50");
?>
<div class="card">
    <div class="btn-print-hide" style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Laporan Poin Pelanggaran</h2>
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak</button>
    </div>

    <div class="header-print" style="display:none; margin-bottom: 30px;">
        <div style="border-bottom: 3px solid #333; padding-bottom: 10px; margin-bottom: 20px;">
            <div style="text-align:center;">
                <h2 style="margin:0; font-size:24px; text-transform:uppercase; letter-spacing:2px;">LAPORAN POIN & PRESTASI</h2>
                <p style="margin:5px 0 0 0; font-size:14px; color:#555;">SMK NEGERI 1 MARABAHAN</p>
            </div>
            <div style="display:flex; justify-content:space-between; margin-top:10px; font-size:12px;">
                <div>Periode: Semua Data</div>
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
        
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        th { background-color: #f8f9fa !important; color: #333; font-weight: bold; text-align: center; padding: 8px; border: 1px solid #ccc; }
        td { border: 1px solid #eee; padding: 6px; color: #333; }
        tr:nth-child(even) { background-color: #fcfcfc !important; }
        
        .footer-print { display: flex !important; justify-content: space-between; margin-top: 40px; page-break-inside: avoid; }
        .sign-box { text-align: center; width: 200px; font-size: 12px; }
        .sign-line { border-bottom: 1px solid #000; margin-top: 50px; width: 100%; display: block; }
        
        /* Page Break for History */
        .new-page { page-break-before: always; padding-top: 30px; }
    }
    </style>

    <!-- Top Violators Section -->
    <div style="margin-bottom: 40px;">
        <h3 style="margin-bottom:15px; border-left:4px solid #e74c3c; padding-left:10px;">Top 10 Siswa Terbanyak Melanggar</h3>
        <div class="table-responsive">
            <table>
                <colgroup>
                    <col style="width: 5%">
                    <col style="width: 45%">
                    <col style="width: 25%">
                    <col style="width: 25%">
                </colgroup>
                <thead>
                    <tr>
                        <th width="5%" style="border-top-left-radius: 12px;">No</th>
                        <th>Nama Siswa</th>
                        <th style="text-align:center;">Kelas</th>
                        <th width="15%" style="border-top-right-radius: 12px; text-align:center;">Total Poin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($top_violators as $t): ?>
                    <tr>
                        <td style="text-align:center;"><?= $no++ ?></td>
                        <td style="font-weight:600;"><?= $t['nama'] ?></td>
                        <td style="text-align:center;"><?= $t['nama_kelas'] ?></td>
                        <td style="text-align:center;"><span class="badge badge-danger"><?= $t['total_poin'] ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Recent History -->
    <div>
        <h3 class="new-page" style="margin-bottom:15px; border-left:4px solid #4a90e2; padding-left:10px;">Riwayat Poin (Terbaru)</h3>
        <div class="table-responsive">
            <table>
                <colgroup>
                    <col style="width: 12%">
                    <col style="width: 20%">
                    <col style="width: 10%">
                    <col style="width: 15%">
                    <col style="width: 33%">
                    <col style="width: 10%">
                </colgroup>
                <thead>
                    <tr>
                        <th style="border-top-left-radius: 12px; text-align:center;">Tanggal</th>
                        <th>Nama Siswa</th>
                        <th style="text-align:center;">Kelas</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th style="border-top-right-radius: 12px; text-align:center;">Poin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($recent as $r): ?>
                    <tr>
                        <td style="text-align:center;"><?= date('d/m/Y', strtotime($r['created_at'])) ?></td>
                        <td style="font-weight:600;"><?= $r['nama_siswa'] ?></td>
                        <td style="text-align:center;"><?= $r['nama_kelas'] ?></td>
                        <td>
                             <?= $r['kategori'] ?> 
                             <span style="font-size:10px; color:#777;">(<?= ucfirst($r['tipe']) ?>)</span>
                        </td>
                        <td><?= $r['keterangan'] ?></td>
                        <td style="text-align:center;">
                            <?php if($r['tipe'] == 'prestasi'): ?>
                                <span class="badge badge-success">+<?= $r['poin'] ?></span>
                            <?php else: ?>
                                <span class="badge badge-danger"><?= $r['poin'] ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="footer-print" style="margin-top: 30px; display:none;">
        <div class="sign-box">
            <p>Koordinator BK,</p>
            <div class="sign-line"></div>
        </div>
        <div class="sign-box">
            <p>Kepala Sekolah,</p>
            <div class="sign-line"></div>
        </div>
    </div>
