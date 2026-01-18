<?php
// modules/guru/add.php
check_admin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Check email
    $check = query_single("SELECT id FROM users WHERE email = '$email'");
    if ($check) {
        $error = "Email sudah digunakan!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'guru')");
        $stmt->bind_param("sss", $name, $email, $password);
        if ($stmt->execute()) {
            flash_message('success', 'Guru berhasil ditambahkan!');
            redirect('index.php?page=guru');
        } else {
            $error = "Gagal menyimpan data.";
        }
    }
}
?>
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Tambah Guru</h2>
        <a href="index.php?page=guru" class="btn" style="background:#eee; color:#333;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Password Default</label>
            <input type="text" name="password" class="form-control" value="guru123" required>
            <small style="color:red;">Password default disarankan 'guru123'. Guru dapat mengubahnya nanti.</small>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
