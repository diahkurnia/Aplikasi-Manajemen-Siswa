<?php
// modules/siswa/index.php
check_login();

// Search & Pagination Logic
$keyword = isset($_GET['q']) ? $_GET['q'] : '';
$page_num = isset($_GET['p']) ? (int)$_GET['p'] : 1;
$limit = 20;
$offset = ($page_num - 1) * $limit;

$where = "WHERE 1=1";
if (!empty($keyword)) {
    $where .= " AND (s.nama LIKE '%$keyword%' OR s.nis LIKE '%$keyword%')";
}

// Total Data
$total_sql = "SELECT COUNT(*) as total FROM siswa s $where";
$total_data = query_single($total_sql)['total'];
$total_pages = ceil($total_data / $limit);

// Data Query
$sql = "SELECT s.*, k.nama_kelas 
        FROM siswa s 
        LEFT JOIN kelas k ON s.kelas_id = k.id 
        $where 
        ORDER BY s.kelas_id ASC, s.nama ASC 
        LIMIT $offset, $limit";
$students = query($sql);
?>
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Data Siswa</h2>
        <?php if($_SESSION['role'] == 'admin'): ?>
        <a href="index.php?page=siswa_add" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Siswa</a>
        <?php endif; ?>
    </div>
    
    <div style="margin-bottom: 20px;">
        <form action="" method="GET">
            <input type="hidden" name="page" value="siswa">
            <div style="display:flex;">
                <input type="text" name="q" class="form-control" placeholder="Cari Nama atau NIS..." value="<?= $keyword ?>" style="max-width:300px; margin-right: 10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Cari</button>
            </div>
        </form>
    </div>

    <?= flash_message('success') ?>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>L/P</th>
                    <th>Kelas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($students)): ?>
                    <tr><td colspan="7" class="text-center">Data tidak ditemukan.</td></tr>
                <?php endif; ?>
                <?php $no=$offset+1; foreach($students as $s): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><span class="badge badge-secondary"><?= $s['nis'] ?></span></td>
                    <td style="font-weight:600;"><?= $s['nama'] ?></td>
                    <td><?= $s['jenis_kelamin'] ?></td>
                    <td><span class="badge badge-info"><?= $s['nama_kelas'] ?? 'Belum Masuk Kelas' ?></span></td>
                    <td>
                         <?php if($s['status']): ?>
                            <span class="badge badge-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Keluar</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="index.php?page=siswa_detail&id=<?= $s['id'] ?>" class="btn btn-view btn-icon"><i class="fas fa-eye"></i></a>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                        <a href="index.php?page=siswa_edit&id=<?= $s['id'] ?>" class="btn btn-edit btn-icon"><i class="fas fa-edit"></i></a>
                        <a href="index.php?page=siswa_delete&id=<?= $s['id'] ?>" class="btn btn-delete btn-icon" onclick="return confirm('Hapus siswa ini?')"><i class="fas fa-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if($total_pages > 1): ?>
    <div style="margin-top: 20px; display: flex; gap: 5px;">
        <?php for($i=1; $i<=$total_pages; $i++): ?>
            <a href="index.php?page=siswa&q=<?= $keyword ?>&p=<?= $i ?>" class="btn" style="padding: 5px 10px; background: <?= $i == $page_num ? 'var(--primary-color)' : '#eee' ?>; color: <?= $i == $page_num ? 'white' : '#333' ?>;"><?= $i ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>
