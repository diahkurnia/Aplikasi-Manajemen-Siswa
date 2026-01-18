<?php
// modules/laporan/kelas.php
check_login();

// Query Statistics per Class
$sql = "SELECT k.nama_kelas, u.name as wali_kelas,
        (SELECT COUNT(*) FROM siswa WHERE kelas_id = k.id) as total_siswa,
        (SELECT COUNT(*) FROM siswa WHERE kelas_id = k.id AND jenis_kelamin = 'L') as total_l,
        (SELECT COUNT(*) FROM siswa WHERE kelas_id = k.id AND jenis_kelamin = 'P') as total_p
        FROM kelas k
        LEFT JOIN users u ON k.wali_guru_id = u.id
        ORDER BY k.nama_kelas ASC";
$data = query($sql);
?>
<div class="card">
    <div class="btn-print-hide" style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Laporan Rekapitulasi Kelas</h2>
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak</button>
    </div>

    <div class="header-print" style="display:none; margin-bottom: 30px;">
        <div style="border-bottom: 3px solid #333; padding-bottom: 10px; margin-bottom: 20px;">
            <div style="text-align:center;">
                <h2 style="margin:0; font-size:24px; text-transform:uppercase; letter-spacing:2px;">REKAPITULASI DATA KELAS</h2>
                <p style="margin:5px 0 0 0; font-size:14px; color:#555;">SMK NEGERI 1 MARABAHAN</p>
            </div>
            <div style="display:flex; justify-content:space-between; margin-top:10px; font-size:12px;">
                <div>Total Kelas: <?= count($data) ?></div>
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
                    <th>Nama Kelas</th>
                    <th>Wali Kelas</th>
                    <th style="text-align:center;">L</th>
                    <th style="text-align:center;">P</th>
                    <th style="text-align:center; border-top-right-radius: 12px;">Total Siswa</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; $tot_l=0; $tot_p=0; $tot_all=0; foreach($data as $d): ?>
                <tr>
                    <td style="text-align:center;"><?= $no++ ?></td>
                    <td style="font-weight:600;"><?= $d['nama_kelas'] ?></td>
                    <td><?= $d['wali_kelas'] ?? '<span class="badge badge-secondary">-</span>' ?></td>
                    <td style="text-align:center;"><?= $d['total_l'] ?></td>
                    <td style="text-align:center;"><?= $d['total_p'] ?></td>
                    <td style="text-align:center;"><span class="badge badge-info"><?= $d['total_siswa'] ?></span></td>
                </tr>
                <?php 
                    $tot_l += $d['total_l'];
                    $tot_p += $d['total_p'];
                    $tot_all += $d['total_siswa'];
                endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background:#e9ecef; font-weight:bold;">
                    <td colspan="3" style="text-align:center;">TOTAL KESELURUHAN</td>
                    <td style="text-align:center; color:blue;"><?= $tot_l ?></td>
                    <td style="text-align:center; color:hotpink;"><?= $tot_p ?></td>
                    <td style="text-align:center; color:green;"><?= $tot_all ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <div class="footer-print" style="margin-top: 30px; display:none;">
        <div class="sign-box">
            <p>Waka Kurikulum,</p>
            <div class="sign-line"></div>
        </div>
        <div class="sign-box">
            <p>Kepala Sekolah,</p>
            <div class="sign-line"></div>
        </div>
    </div>
</div>
