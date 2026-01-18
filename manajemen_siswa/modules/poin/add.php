<?php
// modules/poin/add.php
check_admin();

$kelas = query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
$kategori = query("SELECT * FROM poin_kategori ORDER BY tipe ASC, nama ASC");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $siswa_id = (int)$_POST['siswa_id'];
    $kategori_id = (int)$_POST['kategori_id'];
    $keterangan = $_POST['keterangan'];
    $poin_val = (int)$_POST['poin'];

    // Get Kategori info
    $kat = query_single("SELECT * FROM poin_kategori WHERE id = '$kategori_id'");
    
    if ($kat) {
        $table = ($kat['tipe'] == 'prestasi') ? 'poin_prestasi' : 'poin_pelanggaran';
        
        $stmt = $conn->prepare("INSERT INTO $table (siswa_id, kategori_id, poin, keterangan) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("iiis", $siswa_id, $kategori_id, $poin_val, $keterangan);
            
            if ($stmt->execute()) {
                flash_message('success', 'Data poin berhasil dicatat!');
                redirect('index.php?page=poin');
            } else {
                $error = "Gagal menyimpan data: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "Database Error: " . $conn->error;
        }
    } else {
        $error = "Kategori tidak ditemukan!";
    }
}
?>
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Catat Poin</h2>
        <a href="index.php?page=poin" class="btn" style="background:#eee; color:#333;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <!-- Select Class first to filter students via JS or just simple select all? Simple select all for now with Searchable Select ideally. but Standard select is safer. -->
        <!-- Logic: User selects Class first -> reload -> select student. Or just list all students (could be heavy). -->
        <!-- Optimization: Group by Class in Optgroup -->
        
        <div class="form-group">
            <label>Siswa</label>
            <select name="siswa_id" class="form-control" required>
                <option value="">-- Pilih Siswa --</option>
                <?php 
                $students = query("SELECT s.id, s.nama, s.nis, k.nama_kelas FROM siswa s LEFT JOIN kelas k ON s.kelas_id = k.id ORDER BY k.nama_kelas, s.nama ASC");
                foreach($students as $s): 
                ?>
                    <option value="<?= $s['id'] ?>"><?= $s['nama_kelas'] ?> - <?= $s['nama'] ?> (<?= $s['nis'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <div style="display:flex; justify-content:space-between;">
                <label>Kategori</label>
                <a href="index.php?page=poin_kategori" target="_blank" style="font-size:12px;">+ Kelola Kategori</a>
            </div>
            <select name="kategori_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <?php if(empty($kategori)): ?>
                    <option value="" disabled>Data Kategori Kosong! Silakan tambah kategori dulu.</option>
                <?php endif; ?>
                <?php foreach($kategori as $k): ?>
                    <option value="<?= $k['id'] ?>">
                        [<?= ucfirst($k['tipe']) ?>] <?= $k['nama'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Jumlah Poin</label>
            <input type="number" name="poin" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Keterangan Tambahan</label>
            <textarea name="keterangan" class="form-control" rows="2"></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
