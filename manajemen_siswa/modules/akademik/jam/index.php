<?php
// modules/akademik/jam/index.php
check_admin();
$jam = query("SELECT * FROM jam_pelajaran ORDER BY jam_mulai ASC");
?>
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Jam Pelajaran</h2>
        <a href="index.php?page=jam_add" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Jam</a>
    </div>
    
    <?= flash_message('success') ?>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($jam as $j): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('H:i', strtotime($j['jam_mulai'])) ?></td>
                    <td><?= date('H:i', strtotime($j['jam_selesai'])) ?></td>
                    <td>
                        <a href="index.php?page=jam_delete&id=<?= $j['id'] ?>" class="btn btn-danger" style="padding: 5px 10px; font-size:0.8rem;" onclick="return confirm('Hapus jam ini?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
