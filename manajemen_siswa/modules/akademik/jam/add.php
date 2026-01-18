<?php
// modules/akademik/jam/add.php
check_admin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    
    $stmt = $conn->prepare("INSERT INTO jam_pelajaran (jam_mulai, jam_selesai) VALUES (?, ?)");
    $stmt->bind_param("ss", $jam_mulai, $jam_selesai);
    if ($stmt->execute()) {
        flash_message('success', 'Jam Pelajaran berhasil ditambahkan!');
        redirect('index.php?page=jam');
    } else {
        $error = "Gagal menyimpan data.";
    }
}
?>
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Tambah Jam Pelajaran</h2>
        <a href="index.php?page=jam" class="btn" style="background:#eee; color:#333;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label>Jam Mulai</label>
            <input type="time" name="jam_mulai" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Jam Selesai</label>
            <input type="time" name="jam_selesai" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
