<?php
// modules/akademik/mapel/edit.php
check_admin();

$id = $_GET['id'];
$mapel = query_single("SELECT * FROM mata_pelajaran WHERE id='$id'");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    
    // Check Code unique (except self)
    $check = query_single("SELECT id FROM mata_pelajaran WHERE kode = '$kode' AND id != '$id'");
    if ($check) {
        $error = "Kode Mapel sudah digunakan!";
    } else {
        $stmt = $conn->prepare("UPDATE mata_pelajaran SET kode=?, nama=? WHERE id=?");
        $stmt->bind_param("ssi", $kode, $nama, $id);
        if ($stmt->execute()) {
            flash_message('success', 'Mata Pelajaran berhasil diperbarui!');
            redirect('index.php?page=mapel');
        } else {
            $error = "Gagal menyimpan data.";
        }
    }
}
?>
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Edit Mapel</h2>
        <a href="index.php?page=mapel" class="btn" style="background:#eee; color:#333;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label>Kode Mapel</label>
            <input type="text" name="kode" class="form-control" value="<?= $mapel['kode'] ?>" required>
        </div>
        <div class="form-group">
            <label>Nama Mata Pelajaran</label>
            <input type="text" name="nama" class="form-control" value="<?= $mapel['nama'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
