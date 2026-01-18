<?php
// modules/siswa/detail.php
check_login();

$id = $_GET['id'];
$sql = "SELECT s.*, k.nama_kelas 
        FROM siswa s 
        LEFT JOIN kelas k ON s.kelas_id = k.id 
        WHERE s.id = '$id'";
$s = query_single($sql);

if (!$s) {
    echo "Data tidak ditemukan.";
    exit;
}

// Get History (Points/Absensi) logic could be here later
// For now just basic profile
?>
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px; border-bottom:1px solid #eee; padding-bottom:10px;">
        <h2>Profil Siswa</h2>
        <a href="index.php?page=siswa" class="btn" style="background:#eee; color:#333;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="row" style="display:flex;">
        <div style="flex:1; text-align:center;">
             <div style="width: 150px; height: 150px; background: #e0e0e0; border-radius: 50%; margin: 0 auto; display:flex; align-items:center; justify-content:center; color:#888;">
                 <i class="fas fa-user fa-5x"></i>
                 <!-- Placeholder for photo -->
             </div>
             <h3 class="mt-3"><?= $s['nama'] ?></h3>
             <p class="text-muted"><?= $s['nis'] ?></p>
             <p class="badge" style="background: var(--primary-color); color:white; padding: 5px 10px; border-radius:15px; display:inline-block;"><?= $s['nama_kelas'] ?? 'Belum ada kelas' ?></p>
        </div>
        <div style="flex:2; padding-left: 30px;">
            <table class="table-borderless" style="line-height:2;">
                <tr>
                    <td width="30%"><strong>Jenis Kelamin</strong></td>
                    <td>: <?= $s['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                </tr>
                <tr>
                    <td><strong>Tempat, Tgl Lahir</strong></td>
                    <td>: <?= $s['tempat_lahir'] . ', ' . date('d F Y', strtotime($s['tanggal_lahir'])) ?></td>
                </tr>
                <tr>
                    <td><strong>Alamat</strong></td>
                    <td>: <?= $s['alamat'] ?></td>
                </tr>
                <tr>
                    <td><strong>Status</strong></td>
                    <td>: <?= $s['status'] ? 'Aktif' : 'Non-Aktif' ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
