<?php
// modules/akademik/jam/edit.php
check_admin();

$id = $_GET['id'];
$jam = query_single("SELECT * FROM jam_pelajaran WHERE id = '$id'");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    
    $stmt = $conn->prepare("UPDATE jam_pelajaran SET jam_mulai=?, jam_selesai=? WHERE id=?");
    $stmt->bind_param("ssi", $jam_mulai, $jam_selesai, $id);
    if ($stmt->execute()) {
        flash_message('success', 'Jam Pelajaran berhasil diperbarui!');
        redirect('index.php?page=jam');
    } else {
        $error = "Gagal menyimpan data.";
    }
}
?>
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Edit Jam Pelajaran</h2>
        <a href="index.php?page=jam" class="btn" style="background:#eee; color:#333;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label>Jam Mulai</label>
            <input type="time" name="jam_mulai" class="form-control" value="<?= $jam['jam_mulai'] ?>" required>
        </div>
        <div class="form-group">
            <label>Jam Selesai</label>
            <input type="time" name="jam_selesai" class="form-control" value="<?= $jam['jam_selesai'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
