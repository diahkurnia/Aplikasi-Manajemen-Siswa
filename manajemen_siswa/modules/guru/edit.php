<?php
// modules/guru/edit.php
check_admin();

$id = $_GET['id'];
$guru = query_single("SELECT * FROM users WHERE id = '$id' AND role = 'guru'");

if (!$guru) {
    flash_message('error', 'Data guru tidak ditemukan.');
    redirect('index.php?page=guru');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $status = $_POST['status'];
    $password = $_POST['password'];

    // Update with or without password
    if (!empty($password)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, status=?, password=? WHERE id=?");
        $stmt->bind_param("ssisi", $name, $email, $status, $password_hash, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, status=? WHERE id=?");
        $stmt->bind_param("ssii", $name, $email, $status, $id);
    }

    if ($stmt->execute()) {
        flash_message('success', 'Data guru berhasil diperbarui!');
        redirect('index.php?page=guru');
    } else {
        $error = "Gagal memperbarui data.";
    }
}
?>
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Edit Guru</h2>
        <a href="index.php?page=guru" class="btn" style="background:#eee; color:#333;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" class="form-control" value="<?= $guru['name'] ?>" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= $guru['email'] ?>" required>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="1" <?= $guru['status'] == 1 ? 'selected' : '' ?>>Aktif</option>
                <option value="0" <?= $guru['status'] == 0 ? 'selected' : '' ?>>Non-Aktif</option>
            </select>
        </div>
        <div class="form-group">
            <label>Reset Password (Opsional)</label>
            <input type="text" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
