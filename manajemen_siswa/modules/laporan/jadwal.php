<?php
// modules/laporan/jadwal.php
check_login();
$kelas_id = isset($_GET['kelas_id']) ? $_GET['kelas_id'] : '';
$list_kelas = query("SELECT * FROM kelas ORDER BY nama_kelas ASC");

$jadwal = [];
$kelas_nama = '';
if (!empty($kelas_id)) {
    $kelas_nama = query_single("SELECT nama_kelas FROM kelas WHERE id='$kelas_id'")['nama_kelas'];
    $sql = "SELECT j.*, k.nama_kelas, m.nama as mapel, u.name as guru, jp.jam_mulai, jp.jam_selesai 
            FROM jadwal_kelas j 
            JOIN kelas k ON j.kelas_id = k.id 
            JOIN mata_pelajaran m ON j.mata_pelajaran_id = m.id 
            JOIN users u ON j.guru_id = u.id 
            JOIN jam_pelajaran jp ON j.jam_pelajaran_id = jp.id 
            WHERE j.kelas_id = '$kelas_id' 
            ORDER BY FIELD(j.hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), jp.jam_mulai ASC";
    $jadwal = query($sql);
}
?>
<div class="card">
    <div class="btn-print-hide" style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Laporan Jadwal Pelajaran</h2>
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak</button>
    </div>
    
    <form action="" method="GET" class="mb-3 btn-print-hide">
        <input type="hidden" name="page" value="laporan_jadwal">
        <div class="row" style="display:flex; gap: 10px; align-items:flex-end;">
            <div class="form-group" style="margin-bottom:0;">
                <label>Pilih Kelas</label>
                <select name="kelas_id" class="form-control" onchange="this.form.submit()">
                    <option value="">-- Pilih --</option>
                    <?php foreach($list_kelas as $k): ?>
                        <option value="<?= $k['id'] ?>" <?= $kelas_id == $k['id'] ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Tampilkan</button>
        </div>
    </form>
    
    <?php if(!empty($kelas_id) && !empty($jadwal)): ?>
    <div class="header-print" style="display:none; margin-bottom: 30px;">
        <div style="border-bottom: 3px solid #333; padding-bottom: 10px; margin-bottom: 20px;">
            <div style="text-align:center;">
                <h2 style="margin:0; font-size:24px; text-transform:uppercase; letter-spacing:2px;">JADWAL PELAJARAN</h2>
                <p style="margin:5px 0 0 0; font-size:14px; color:#555;">SMK NEGERI 1 MARABAHAN</p>
            </div>
            <div style="display:flex; justify-content:space-between; margin-top:10px; font-size:12px;">
                <div>Kelas: <?= $kelas_nama ?></div>
                <div>Tahun Ajaran: <?= date('Y') ?></div>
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
                    <th width="15%" style="border-top-left-radius: 12px; text-align: left;">Hari</th>
                    <th width="15%">Jam</th>
                    <th>Mata Pelajaran</th>
                    <th style="border-top-right-radius: 12px;">Guru Pengajar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($jadwal as $j): ?>
                <tr>
                    <td><span class="badge badge-secondary"><?= $j['hari'] ?></span></td>
                    <td style="font-weight:600; text-align:center;"><?= date('H:i', strtotime($j['jam_mulai'])) ?> - <?= date('H:i', strtotime($j['jam_selesai'])) ?></td>
                    <td><?= $j['mapel'] ?></td>
                    <td><?= $j['guru'] ?></td>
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
    
    <?php elseif(!empty($kelas_id)): ?>
        <p class="text-center text-muted">Belum ada jadwal untuk kelas ini.</p>
    <?php endif; ?>
</div>
