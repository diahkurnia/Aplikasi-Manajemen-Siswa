<?php
// modules/poin/index.php
check_login();
// Fetch recent history
$sql = "SELECT p.*, s.nama as nama_siswa, s.nis, k.nama as nama_kategori, k.tipe 
        FROM poin_pelanggaran p 
        JOIN siswa s ON p.siswa_id = s.id 
        JOIN poin_kategori k ON p.kategori_id = k.id 
        ORDER BY p.created_at DESC LIMIT 50";
$pelanggaran = query($sql);

$sql2 = "SELECT p.*, s.nama as nama_siswa, s.nis, k.nama as nama_kategori, k.tipe 
        FROM poin_prestasi p 
        JOIN siswa s ON p.siswa_id = s.id 
        JOIN poin_kategori k ON p.kategori_id = k.id 
        ORDER BY p.created_at DESC LIMIT 50";
$prestasi = query($sql2);
?>
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Catatan Poin & Pelanggaran</h2>
        <div>
            <a href="index.php?page=poin_kategori" class="btn" style="background:#34495e; color:white;"><i class="fas fa-list"></i> Kategori</a>
            <a href="index.php?page=poin_add" class="btn btn-primary"><i class="fas fa-plus"></i> Catat Poin</a>
        </div>
    </div>
    
    <?= flash_message('success') ?>
    
    <h3>Pelanggaran Terbaru</h3>
    <div class="table-responsive mb-3">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Siswa</th>
                    <th>Pelanggaran</th>
                    <th>Poin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($pelanggaran)): ?>
                    <tr><td colspan="5" class="text-center">Belum ada data pelanggaran.</td></tr>
                <?php endif; ?>
                <?php foreach($pelanggaran as $p): ?>
                <tr>
                    <td><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
                    <td style="font-weight:600;"><?= $p['nama_siswa'] ?> <span style="font-weight:normal; font-size:0.8em; color:#777;">(<?= $p['nis'] ?>)</span></td>
                    <td><?= $p['nama_kategori'] ?></td>
                    <td><span class="badge badge-danger"><?= $p['poin'] ?></span></td>
                    <td>
                        <a href="index.php?page=poin_delete&type=pelanggaran&id=<?= $p['id'] ?>" class="btn btn-delete btn-icon" onclick="return confirm('Hapus data ini?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h3>Prestasi Terbaru</h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Siswa</th>
                    <th>Prestasi</th>
                    <th>Poin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($prestasi)): ?>
                    <tr><td colspan="5" class="text-center">Belum ada data prestasi.</td></tr>
                <?php endif; ?>
                <?php foreach($prestasi as $p): ?>
                <tr>
                    <td><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
                    <td style="font-weight:600;"><?= $p['nama_siswa'] ?> <span style="font-weight:normal; font-size:0.8em; color:#777;">(<?= $p['nis'] ?>)</span></td>
                    <td><?= $p['nama_kategori'] ?></td>
                    <td><span class="badge badge-success">+<?= $p['poin'] ?></span></td>
                    <td>
                        <a href="index.php?page=poin_delete&type=prestasi&id=<?= $p['id'] ?>" class="btn btn-delete btn-icon" onclick="return confirm('Hapus data ini?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
