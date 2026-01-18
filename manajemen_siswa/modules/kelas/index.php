<?php
// modules/kelas/index.php
check_admin();

// Get Kelas with Wali Guru name
$sql = "SELECT k.*, u.name as wali_guru 
        FROM kelas k 
        LEFT JOIN users u ON k.wali_guru_id = u.id 
        ORDER BY k.nama_kelas ASC";
$kelas = query($sql);
?>
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Data Kelas</h2>
        <a href="index.php?page=kelas_add" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Kelas</a>
    </div>
    
    <?= flash_message('success') ?>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kelas</th>
                    <th>Wali Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($kelas as $k): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td style="font-weight:600;"><?= $k['nama_kelas'] ?></td>
                    <td><?= $k['wali_guru'] ?? '<span class="badge badge-secondary">-</span>' ?></td>
                    <td>
                        <a href="index.php?page=kelas_edit&id=<?= $k['id'] ?>" class="btn btn-edit btn-icon"><i class="fas fa-edit"></i></a>
                        <a href="index.php?page=kelas_delete&id=<?= $k['id'] ?>" class="btn btn-delete btn-icon" onclick="return confirm('Hapus kelas ini?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
