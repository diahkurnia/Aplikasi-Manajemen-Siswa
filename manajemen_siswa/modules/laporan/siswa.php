<?php
// modules/laporan/siswa.php
check_login();

// Filter Class
$box_kelas = query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
$kelas_id = isset($_GET['kelas_id']) ? $_GET['kelas_id'] : '';
$where = "";
$label_kelas = "Semua Kelas";

if(!empty($kelas_id)) {
    $where = "WHERE s.kelas_id = '$kelas_id'";
    $data_kelas = query_single("SELECT nama_kelas FROM kelas WHERE id='$kelas_id'");
    $label_kelas = $data_kelas['nama_kelas'];
}

$sql = "SELECT s.*, k.nama_kelas 
        FROM siswa s 
        LEFT JOIN kelas k ON s.kelas_id = k.id 
        $where 
        ORDER BY k.nama_kelas ASC, s.nama ASC";
$siswa = query($sql);
?>
<div class="card">
    <div class="btn-print-hide" style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Laporan Data Siswa</h2>
        <div>
            <form action="" method="GET" style="display:inline-block; margin-right:10px;">
                <input type="hidden" name="page" value="laporan_siswa">
                <select name="kelas_id" onchange="this.form.submit()" class="form-control" style="display:inline-block; width:auto;">
                    <option value="">-- Semua Kelas --</option>
                    <?php foreach($box_kelas as $bk): ?>
                    <option value="<?= $bk['id'] ?>" <?= $kelas_id == $bk['id'] ? 'selected' : '' ?>><?= $bk['nama_kelas'] ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
            <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak</button>
        </div>
    </div>

    <div class="header-print" style="display:none; margin-bottom: 30px;">
        <div style="border-bottom: 3px solid #333; padding-bottom: 10px; margin-bottom: 20px;">
            <div style="text-align:center;">
                <h2 style="margin:0; font-size:24px; text-transform:uppercase; letter-spacing:2px;">LAPORAN DATA SISWA</h2>
                <p style="margin:5px 0 0 0; font-size:14px; color:#555;">SMK NEGERI 1 MARABAHAN</p>
            </div>
            <div style="display:flex; justify-content:space-between; margin-top:10px; font-size:12px;">
                <div>Kelas: <?= $label_kelas ?></div>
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
                    <th width="10%">NIS</th>
                    <th>Nama Lengkap</th>
                    <th>Kelas</th>
                    <th width="5%" style="text-align:center;">L/P</th>
                    <th>Tempat, Tanggal Lahir</th>
                    <th style="border-top-right-radius: 12px;">Alamat</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($siswa)): ?>
                <tr>
                    <td colspan="7" class="text-center" style="padding:20px;">Tidak ada data siswa.</td>
                </tr>
                <?php else: ?>
                    <?php $no=1; foreach($siswa as $s): ?>
                    <tr>
                        <td style="text-align:center;"><?= $no++ ?></td>
                        <td><span class="badge badge-secondary"><?= $s['nis'] ?></span></td>
                        <td style="font-weight:600;"><?= $s['nama'] ?></td>
                        <td><?= $s['nama_kelas'] ?></td>
                        <td style="text-align:center;"><?= $s['jenis_kelamin'] ?></td>
                        <td><?= $s['tempat_lahir'] ?>, <?= date('d/m/Y', strtotime($s['tanggal_lahir'])) ?></td>
                        <td><?= $s['alamat'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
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
</div>
