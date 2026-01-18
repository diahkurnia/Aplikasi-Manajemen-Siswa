<?php
// modules/poin/kategori.php
check_admin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $tipe = $_POST['tipe'];
    
    $stmt = $conn->prepare("INSERT INTO poin_kategori (nama, tipe) VALUES (?, ?)");
    $stmt->bind_param("ss", $nama, $tipe);
    $stmt->execute();
    flash_message('success', 'Kategori ditambahkan!');
    redirect('index.php?page=poin_kategori');
}

$kategori = query("SELECT * FROM poin_kategori ORDER BY tipe DESC, nama ASC");
?>
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Kategori Poin</h2>
        <a href="index.php?page=poin" class="btn" style="background:#eee; color:#333;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    
    <div class="row" style="display:flex; gap:20px;">
        <div style="flex:1;">
            <h3>Tambah Kategori</h3>
            <form action="" method="POST" class="card" style="box-shadow:none; border:1px solid #ddd;">
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama" class="form-control" required placeholder="Contoh: Terlambat, Juara Lomba">
                </div>
                <div class="form-group">
                    <label>Tipe</label>
                    <select name="tipe" class="form-control">
                        <option value="pelanggaran">Pelanggaran</option>
                        <option value="prestasi">Prestasi</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Tambah</button>
            </form>
        </div>
        
        <div style="flex:2;">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Tipe</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($kategori as $k): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $k['nama'] ?></td>
                            <td>
                                <?php if($k['tipe'] == 'prestasi'): ?>
                                    <span style="color:green; font-weight:bold;">Prestasi</span>
                                <?php else: ?>
                                    <span style="color:red; font-weight:bold;">Pelanggaran</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="index.php?page=poin_delete&type=kategori&id=<?= $k['id'] ?>" class="btn btn-danger" style="padding: 2px 5px; font-size:0.7rem;" onclick="return confirm('Hapus kategori ini?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
