<?php
// modules/kelas/edit.php
check_admin();

$id = $_GET['id'];
$kelas = query_single("SELECT * FROM kelas WHERE id = '$id'");
$gurus = query("SELECT * FROM users WHERE role = 'guru' AND status = 1");

if (!$kelas) {
    flash_message('error', 'Data kelas tidak ditemukan.');
    redirect('index.php?page=kelas');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kelas = $_POST['nama_kelas'];
    $wali_guru_id = !empty($_POST['wali_guru_id']) ? $_POST['wali_guru_id'] : NULL;
    
    $stmt = $conn->prepare("UPDATE kelas SET nama_kelas=?, wali_guru_id=? WHERE id=?");
    $stmt->bind_param("sii", $nama_kelas, $wali_guru_id, $id);
    
    if ($stmt->execute()) {
        flash_message('success', 'Kelas berhasil diperbarui!');
        redirect('index.php?page=kelas');
    } else {
        $error = "Gagal menyimpan data.";
    }
}
?>
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Edit Kelas</h2>
        <a href="index.php?page=kelas" class="btn" style="background:#eee; color:#333;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label>Nama Kelas</label>
            <input type="text" name="nama_kelas" class="form-control" value="<?= $kelas['nama_kelas'] ?>" required>
        </div>
        <div class="form-group">
            <label>Wali Kelas</label>
            <select name="wali_guru_id" class="form-control">
                <option value="">-- Pilih Wali Kelas --</option>
                <?php foreach($gurus as $g): ?>
                    <option value="<?= $g['id'] ?>" <?= $kelas['wali_guru_id'] == $g['id'] ? 'selected' : '' ?>><?= $g['name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
