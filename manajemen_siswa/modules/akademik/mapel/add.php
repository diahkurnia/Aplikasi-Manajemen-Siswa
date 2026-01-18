<?php
// modules/akademik/mapel/add.php
check_admin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    
    // Check Code
    $check = query_single("SELECT id FROM mata_pelajaran WHERE kode = '$kode'");
    if ($check) {
        $error = "Kode Mapel sudah digunakan!";
    } else {
        $stmt = $conn->prepare("INSERT INTO mata_pelajaran (kode, nama) VALUES (?, ?)");
        $stmt->bind_param("ss", $kode, $nama);
        if ($stmt->execute()) {
            flash_message('success', 'Mata Pelajaran berhasil ditambahkan!');
            redirect('index.php?page=mapel');
        } else {
            $error = "Gagal menyimpan data.";
        }
    }
}
?>
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Tambah Mapel</h2>
        <a href="index.php?page=mapel" class="btn" style="background:#eee; color:#333;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label>Kode Mapel</label>
            <input type="text" name="kode" class="form-control" placeholder="Contoh: MAT, BIO, FIS" required>
        </div>
        <div class="form-group">
            <label>Nama Mata Pelajaran</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
