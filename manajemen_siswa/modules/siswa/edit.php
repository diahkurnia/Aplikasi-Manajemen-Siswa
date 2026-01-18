<?php
// modules/siswa/edit.php
check_admin();

$id = $_GET['id'];
$siswa = query_single("SELECT * FROM siswa WHERE id = '$id'");
$kelas = query("SELECT * FROM kelas ORDER BY nama_kelas ASC");

if (!$siswa) {
    flash_message('error', 'Data siswa tidak ditemukan.');
    redirect('index.php?page=siswa');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = $_POST['nis']; // Assuming NIS can be changed, or readonly
    $nama = $_POST['nama'];
    $jk = $_POST['jenis_kelamin'];
    $tmp_lahir = $_POST['tempat_lahir'];
    $tgl_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $kelas_id = !empty($_POST['kelas_id']) ? $_POST['kelas_id'] : NULL;
    $status = $_POST['status'];
    
    // Validate if NIS changed and exists
    if ($nis != $siswa['nis']) {
         $check = query_single("SELECT id FROM siswa WHERE nis = '$nis'");
         if($check) {
             $error = "NIS sudah terdaftar!";
         }
    }

    if (!isset($error)) {
        $stmt = $conn->prepare("UPDATE siswa SET nis=?, nama=?, jenis_kelamin=?, tempat_lahir=?, tanggal_lahir=?, alamat=?, kelas_id=?, status=? WHERE id=?");
        $stmt->bind_param("ssssssiii", $nis, $nama, $jk, $tmp_lahir, $tgl_lahir, $alamat, $kelas_id, $status, $id);
        
        if ($stmt->execute()) {
            flash_message('success', 'Data siswa berhasil diperbarui!');
            redirect('index.php?page=siswa');
        } else {
            $error = "Gagal menyimpan data.";
        }
    }
}
?>
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Edit Siswa</h2>
        <a href="index.php?page=siswa" class="btn" style="background:#eee; color:#333;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="row" style="display:flex; gap: 20px;">
            <div style="flex:1;">
                <div class="form-group">
                    <label>NIS</label>
                    <input type="number" name="nis" class="form-control" value="<?= $siswa['nis'] ?>" required>
                </div>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= $siswa['nama'] ?>" required>
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control" required>
                        <option value="L" <?= $siswa['jenis_kelamin'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= $siswa['jenis_kelamin'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status Siswa</label>
                    <select name="status" class="form-control" required>
                        <option value="1" <?= $siswa['status'] == 1 ? 'selected' : '' ?>>Aktif</option>
                        <option value="0" <?= $siswa['status'] == 0 ? 'selected' : '' ?>>Keluar/Lulus</option>
                    </select>
                </div>
            </div>
            <div style="flex:1;">
                <div class="form-group">
                    <label>Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" value="<?= $siswa['tempat_lahir'] ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" value="<?= $siswa['tanggal_lahir'] ?>">
                </div>
                <div class="form-group">
                    <label>Kelas</label>
                    <select name="kelas_id" class="form-control">
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach($kelas as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= $siswa['kelas_id'] == $k['id'] ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" rows="3"><?= $siswa['alamat'] ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
