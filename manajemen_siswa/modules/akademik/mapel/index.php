<?php
// modules/akademik/mapel/index.php
check_admin();
$mapel = query("SELECT * FROM mata_pelajaran ORDER BY nama ASC");
?>
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Mata Pelajaran</h2>
        <a href="index.php?page=mapel_add" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Mapel</a>
    </div>
    
    <?= flash_message('success') ?>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Mata Pelajaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($mapel as $m): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><span class="badge badge-info"><?= $m['kode'] ?></span></td>
                    <td style="font-weight:600;"><?= $m['nama'] ?></td>
                    <td>
                        <a href="index.php?page=mapel_edit&id=<?= $m['id'] ?>" class="btn btn-edit btn-icon"><i class="fas fa-edit"></i></a>
                        <a href="index.php?page=mapel_delete&id=<?= $m['id'] ?>" class="btn btn-delete btn-icon" onclick="return confirm('Hapus mapel ini?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
