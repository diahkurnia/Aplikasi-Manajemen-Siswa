<?php
// modules/laporan/absensi.php
check_login();

$kelas_id = isset($_GET['kelas_id']) ? $_GET['kelas_id'] : '';
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

$list_kelas = query("SELECT * FROM kelas ORDER BY nama_kelas ASC");

$data = [];
$students = [];
if (!empty($kelas_id)) {
    // Get Students
    $students = query("SELECT * FROM siswa WHERE kelas_id = '$kelas_id' ORDER BY nama ASC");
    
    // Get Attendance for the whole month
    $sql = "SELECT * FROM absensi 
            WHERE siswa_id IN (SELECT id FROM siswa WHERE kelas_id = '$kelas_id') 
            AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun'";
    $raw_absensi = query($sql);
    
    // Map data [siswa_id][tanggal] = status
    foreach($raw_absensi as $ra) {
        $tgl = (int)date('d', strtotime($ra['tanggal']));
        $data[$ra['siswa_id']][$tgl] = substr($ra['status'], 0, 1); // H, I, S, A
    }
}
?>
<div class="card">
    <div class="btn-print-hide" style="position:relative; text-align:center; margin-bottom: 20px;">
        <h2 style="display:inline-block; margin:0;">Laporan Absensi Bulanan</h2>
        <button onclick="window.print()" class="btn btn-primary" style="position:absolute; right:0; top:0;"><i class="fas fa-print"></i> Cetak</button>
    </div>
    
    <form action="" method="GET" class="mb-3 btn-print-hide">
        <input type="hidden" name="page" value="laporan_absensi">
        <div class="row" style="display:flex; gap: 10px; align-items:flex-end;">
            <div class="form-group" style="margin-bottom:0;">
                <label>Kelas</label>
                <select name="kelas_id" class="form-control">
                    <option value="">-- Pilih --</option>
                    <?php foreach($list_kelas as $k): ?>
                        <option value="<?= $k['id'] ?>" <?= $kelas_id == $k['id'] ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label>Bulan</label>
                <select name="bulan" class="form-control">
                    <?php for($i=1;$i<=12;$i++): ?>
                        <option value="<?= $i ?>" <?= $bulan == $i ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$i,10)) ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label>Tahun</label>
                <select name="tahun" class="form-control">
                    <option value="2024" <?= $tahun == '2024' ? 'selected' : '' ?>>2024</option>
                    <option value="2025" <?= $tahun == '2025' ? 'selected' : '' ?>>2025</option>
                    <option value="2026" <?= $tahun == '2026' ? 'selected' : '' ?>>2026</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Tampilkan</button>
        </div>
    </form>
    
    <?php if(!empty($kelas_id) && !empty($students)): ?>

    <div class="header-print" style="display:none; margin-bottom: 30px;">
        <div style="border-bottom: 3px solid #333; padding-bottom: 10px; margin-bottom: 20px;">
            <div style="text-align:center;">
                <h2 style="margin:0; font-size:24px; text-transform:uppercase; letter-spacing:2px;">Laporan Absensi Siswa</h2>
                <p style="margin:5px 0 0 0; font-size:14px; color:#555;">SMK NEGERI 1 MARABAHAN</p>
            </div>
            <div style="display:flex; justify-content:space-between; margin-top:15px; font-size:14px; font-weight:bold;">
                <div>Kelas: <?= query_single("SELECT nama_kelas FROM kelas WHERE id='$kelas_id'")['nama_kelas'] ?></div>
                <div>Periode: <?= date('F Y', mktime(0,0,0,$bulan,10,$tahun)) ?></div>
            </div>
        </div>
    </div>

    <style>
    @media print { 
        @page { size: A4 landscape; margin: 5mm; }
        body { font-family: 'Segoe UI', sans-serif; -webkit-print-color-adjust: exact; width: 100%; }
        .sidebar, .header, .btn-print-hide { display: none !important; }
        .card { box-shadow: none; border: none; padding: 0; margin: 0; width: 100%; }
        .header-print { display: block !important; margin-bottom: 10px; }
        
        /* Table Optimization */
        .table-responsive { width: 100%; overflow: visible; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; table-layout: fixed; }
        
        th { background-color: #f8f9fa !important; color: #333; font-weight: bold; text-align: center; padding: 4px 1px; border: 1px solid #ccc; overflow: hidden; }
        td { border: 1px solid #eee; padding: 2px 1px; text-align: center; color: #444; overflow: hidden; white-space: nowrap; }
        
        tr:nth-child(even) { background-color: #fcfcfc !important; }
        
        /* Highlight Alpha */
        td[style*="background"] { font-weight: bold; color: #721c24; }
        
        /* Signature */
        .footer-print { display: flex !important; justify-content: space-between; margin-top: 20px; page-break-inside: avoid; }
        .sign-box { text-align: center; width: 200px; font-size: 12px; }
        .sign-line { border-bottom: 1px solid #000; margin-top: 40px; width: 100%; display: block; }
    }
    <style>
    /* Screen Preview mimics Print but uses modern style from style.css */
    /* We only keep specific overrides if strictly necessary, otherwise let style.css handle it */
    </style>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th rowspan="2" style="width: 30px; border-top-left-radius: 12px;">No</th>
                    <th rowspan="2" style="text-align:left; padding-left:10px; width: 150px;">Nama Siswa</th>
                    <th colspan="31" class="text-center">Tanggal</th>
                    <th colspan="4" class="text-center" style="border-top-right-radius: 12px;">Total</th>
                </tr>
                <tr>
                    <?php for($d=1;$d<=31;$d++): ?>
                        <th style="font-size: 9px; width: 20px; padding: 5px;"><?= $d ?></th>
                    <?php endfor; ?>
                    <th style="background:rgba(46, 204, 113, 0.2); color:#2ecc71;">H</th>
                    <th style="background:rgba(241, 196, 15, 0.2); color:#f39c12;">I</th>
                    <th style="background:rgba(52, 152, 219, 0.2); color:#3498db;">S</th>
                    <th style="background:rgba(231, 76, 60, 0.2); color:#c0392b;">A</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($students as $s): 
                    $h=0; $i=0; $skt=0; $a=0;
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td style="text-align:left; padding-left:10px; font-weight:600;"><?= $s['nama'] ?></td>
                    <?php for($d=1;$d<=31;$d++): 
                        $state = isset($data[$s['id']][$d]) ? $data[$s['id']][$d] : '';
                        if($state == 'H') $h++;
                        if($state == 'I') $i++;
                        if($state == 'S') $skt++;
                        if($state == 'A') $a++;
                        
                        $bg = '';
                        if($state == 'A') $bg = 'background:#ffebee; color:#c0392b;';
                        if($state == 'I') $bg = 'background:#fff8e1; color:#f39c12;';
                        if($state == 'S') $bg = 'background:#e1f5fe; color:#3498db;';
                        if($state == 'H') $bg = 'color:#2ecc71; font-weight:bold;';
                    ?>
                        <td style="<?= $bg ?> font-size:10px; padding: 4px;"><?= $state ?></td>
                    <?php endfor; ?>
                    <td style="background:rgba(46, 204, 113, 0.1); font-weight:bold; color:#2ecc71;"><?= $h ?></td>
                    <td style="background:rgba(241, 196, 15, 0.1); font-weight:bold; color:#f39c12;"><?= $i ?></td>
                    <td style="background:rgba(52, 152, 219, 0.1); font-weight:bold; color:#3498db;"><?= $skt ?></td>
                    <td style="background:rgba(231, 76, 60, 0.1); font-weight:bold; color:#c0392b;"><?= $a ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="footer-print" style="margin-top: 30px; display:none;">
        <div class="sign-box">
            <p>Wali Kelas,</p>
            <div class="sign-line"></div>
        </div>
        <div class="sign-box">
            <p>Kepala Sekolah,</p>
            <div class="sign-line"></div>
        </div>
    </div>
    
    <?php endif; ?>
</div>
