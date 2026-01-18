<?php
// modules/guru/index.php
check_admin();
$teachers = query("SELECT * FROM users WHERE role = 'guru' ORDER BY name ASC");
?>
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Data Guru</h2>
        <a href="index.php?page=guru_add" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Guru</a>
    </div>
    
    <?= flash_message('success') ?>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($teachers as $g): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td style="font-weight:600;"><?= $g['name'] ?></td>
                    <td><?= $g['email'] ?></td>
                    <td>
                        <?php if($g['status']): ?>
                            <span class="badge badge-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Non-Aktif</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="index.php?page=guru_edit&id=<?= $g['id'] ?>" class="btn btn-edit btn-icon"><i class="fas fa-edit"></i></a>
                        <a href="index.php?page=guru_delete&id=<?= $g['id'] ?>" class="btn btn-delete btn-icon" onclick="return confirm('Hapus guru ini?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
