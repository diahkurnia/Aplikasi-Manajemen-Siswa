<?php
// index.php
require_once 'config/functions.php';
check_login();

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$role = $_SESSION['role'];

// Router logic
$allowed_pages = [
    'dashboard' => 'modules/dashboard.php',
    'siswa' => 'modules/siswa/index.php',
    'siswa_add' => 'modules/siswa/add.php', 
    'siswa_edit' => 'modules/siswa/edit.php',
    'siswa_detail' => 'modules/siswa/detail.php',
    'siswa_delete' => 'modules/siswa/delete.php',
    'kelas' => 'modules/kelas/index.php',
    'guru' => 'modules/guru/index.php',
    'guru_add' => 'modules/guru/add.php',
    'guru_edit' => 'modules/guru/edit.php',
    'guru_delete' => 'modules/guru/delete.php',
    
    'kelas' => 'modules/kelas/index.php',
    'kelas_add' => 'modules/kelas/add.php',
    'kelas_edit' => 'modules/kelas/edit.php',
    'kelas_delete' => 'modules/kelas/delete.php',

    'mapel' => 'modules/akademik/mapel/index.php',
    'mapel_add' => 'modules/akademik/mapel/add.php',
    'mapel_edit' => 'modules/akademik/mapel/edit.php',
    'mapel_delete' => 'modules/akademik/mapel/delete.php',

    'jam' => 'modules/akademik/jam/index.php',
    'jam_add' => 'modules/akademik/jam/add.php',
    'jam_edit' => 'modules/akademik/jam/edit.php',
    'jam_delete' => 'modules/akademik/jam/delete.php',

    'jadwal' => 'modules/akademik/jadwal/index.php',
    'jadwal_add' => 'modules/akademik/jadwal/add.php',
    'jadwal_edit' => 'modules/akademik/jadwal/edit.php',
    'jadwal_delete' => 'modules/akademik/jadwal/delete.php',

    'absensi' => 'modules/absensi/index.php',
    'poin' => 'modules/poin/index.php',
    'poin_add' => 'modules/poin/add.php',
    'poin_kategori' => 'modules/poin/kategori.php',
    'poin_delete' => 'modules/poin/delete.php',
    
    'laporan_absensi' => 'modules/laporan/absensi.php',
    'laporan_siswa' => 'modules/laporan/siswa.php',
    'laporan_poin' => 'modules/laporan/poin.php',
    'laporan_guru' => 'modules/laporan/guru.php',
    'laporan_jadwal' => 'modules/laporan/jadwal.php',
    'laporan_rekap_kelas' => 'modules/laporan/kelas.php',
    'laporan_prestasi' => 'modules/laporan/prestasi.php',
    'settings' => 'modules/settings/index.php',
];

$file_to_include = isset($allowed_pages[$page]) ? $allowed_pages[$page] : 'modules/dashboard.php';

// Verification if file exists, else 404
if (!file_exists($file_to_include)) {
    // Check if it's a direct file or a module index
    if(file_exists($file_to_include)) {
       // ok
    } else {
       $file_to_include = 'modules/404.php';
    }
}

// Get User Data
$user_id = $_SESSION['user_id'];
$user = query_single("SELECT * FROM users WHERE id = '$user_id'");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Siswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Chart.js for Dashboard -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="app-container">
        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-school"></i> SIM SEKOLAH <small></small>
            </div>
            <ul class="nav-links">
                <li><a href="index.php?page=dashboard" class="<?= $page == 'dashboard' ? 'active' : '' ?>"><i class="fas fa-home"></i> Dashboard</a></li>
                
                <?php if($role == 'admin'): ?>
                <li><small style="padding-left: 20px; color: #888; text-transform: uppercase; font-size: 0.7rem; display: block; margin-top: 10px;">Master Data</small></li>
                <li><a href="index.php?page=guru" class="<?= $page == 'guru' ? 'active' : '' ?>"><i class="fas fa-chalkboard-teacher"></i> Data Guru</a></li>
                <li><a href="index.php?page=kelas" class="<?= $page == 'kelas' ? 'active' : '' ?>"><i class="fas fa-door-open"></i> Data Kelas</a></li>
                <li><a href="index.php?page=mapel" class="<?= $page == 'mapel' ? 'active' : '' ?>"><i class="fas fa-book"></i> Mata Pelajaran</a></li>
                <li><a href="index.php?page=jadwal" class="<?= $page == 'jadwal' ? 'active' : '' ?>"><i class="fas fa-calendar-alt"></i> Jadwal Pelajaran</a></li>
                <?php endif; ?>

                <li><small style="padding-left: 20px; color: #888; text-transform: uppercase; font-size: 0.7rem; display: block; margin-top: 10px;">Kesiswaan</small></li>
                <li><a href="index.php?page=siswa" class="<?= strpos($page, 'siswa') !== false ? 'active' : '' ?>"><i class="fas fa-user-graduate"></i> Data Siswa</a></li>
                <li><a href="index.php?page=absensi" class="<?= $page == 'absensi' ? 'active' : '' ?>"><i class="fas fa-user-check"></i> Absensi</a></li>
                <li><a href="index.php?page=poin" class="<?= $page == 'poin' ? 'active' : '' ?>"><i class="fas fa-star"></i> Poin & Pelanggaran</a></li>

                <li><small style="padding-left: 20px; color: #888; text-transform: uppercase; font-size: 0.7rem; display: block; margin-top: 10px;">Laporan</small></li>
                <li><a href="index.php?page=laporan_absensi" class="<?= $page == 'laporan_absensi' ? 'active' : '' ?>"><i class="fas fa-file-alt"></i> Laporan Absensi</a></li>
                <li><a href="index.php?page=laporan_poin" class="<?= $page == 'laporan_poin' ? 'active' : '' ?>"><i class="fas fa-file-invoice"></i> Laporan Poin</a></li>
                <li><a href="index.php?page=laporan_siswa" class="<?= $page == 'laporan_siswa' ? 'active' : '' ?>"><i class="fas fa-users"></i> Laporan Siswa</a></li>
                <li><a href="index.php?page=laporan_guru" class="<?= $page == 'laporan_guru' ? 'active' : '' ?>"><i class="fas fa-chalkboard-teacher"></i> Laporan Guru</a></li>
                <li><a href="index.php?page=laporan_jadwal" class="<?= $page == 'laporan_jadwal' ? 'active' : '' ?>"><i class="fas fa-calendar-week"></i> Laporan Jadwal</a></li>
                <li><a href="index.php?page=laporan_rekap_kelas" class="<?= $page == 'laporan_rekap_kelas' ? 'active' : '' ?>"><i class="fas fa-layer-group"></i> Rekap Kelas</a></li>
                <li><a href="index.php?page=laporan_prestasi" class="<?= $page == 'laporan_prestasi' ? 'active' : '' ?>"><i class="fas fa-trophy"></i> Laporan Prestasi</a></li>

                <li><small style="padding-left: 20px; color: #888; text-transform: uppercase; font-size: 0.7rem; display: block; margin-top: 10px;">Akun</small></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <!-- MAIN CONTENT -->
        <div class="main-content">
            <div class="header">
                <div class="menu-toggle">
                   <h3><?= ucfirst(str_replace('_', ' ', $page)) ?></h3>
                </div>
                <div class="user-info">
                   <i class="fas fa-user-circle"></i> Halo, <?= $user['name'] ?> (<?= ucfirst($role) ?>)
                </div>
            </div>

            <div class="content">
                <?php 
                    if(file_exists($file_to_include)){
                        include $file_to_include; 
                    } else {
                        echo "<div class='card'><h3>404 Halaman Tidak Ditemukan</h3><p>Halaman yang Anda cari ($page) belum tersedia atau sedang dalam pengembangan.</p></div>";
                    }
                ?>
            </div>
        </div>
    </div>
</body>
</html>
