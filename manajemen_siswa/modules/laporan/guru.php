<?php
// modules/laporan/guru.php
check_login();
$teachers = query("SELECT * FROM users WHERE role = 'guru' ORDER BY name ASC");
?>
<div class="card">
    <div class="btn-print-hide" style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Laporan Data Guru</h2>
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak</button>
    </div>

    <div class="header-print" style="display:none; margin-bottom: 30px;">
        <div style="border-bottom: 3px solid #333; padding-bottom: 10px; margin-bottom: 20px;">
            <div style="text-align:center;">
                <h2 style="margin:0; font-size:24px; text-transform:uppercase; letter-spacing:2px;">DATA GURU PENGAJAR</h2>
                <p style="margin:5px 0 0 0; font-size:14px; color:#555;">SMK NEGERI 1 MARABAHAN</p>
            </div>
            <div style="display:flex; justify-content:space-between; margin-top:10px; font-size:12px;">
                <div>Total Guru: <?= count($teachers) ?></div>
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
    }
    </style>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th width="5%" style="border-top-left-radius: 12px;">No</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th style="border-top-right-radius: 12px;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($teachers as $t): ?>
                <tr>
                    <td style="text-align:center;"><?= $no++ ?></td>
                    <td style="font-weight:600;"><?= $t['name'] ?></td>
                    <td><?= $t['email'] ?></td>
                    <td style="text-align:center;">
                        <?php if($t['status']): ?>
                            <span class="badge badge-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Non-Aktif</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="footer-print" style="margin-top: 30px; display:none;">
        <div class="sign-box">
            <p>Koordinator TU,</p>
            <div class="sign-line"></div>
        </div>
        <div class="sign-box">
            <p>Kepala Sekolah,</p>
            <div class="sign-line"></div>
        </div>
    </div>
</div>
