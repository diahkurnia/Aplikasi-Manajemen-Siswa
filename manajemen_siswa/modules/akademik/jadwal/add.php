<?php
// modules/akademik/jadwal/add.php
check_admin();

$kelas = query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
$mapel = query("SELECT * FROM mata_pelajaran ORDER BY nama ASC");
$guru = query("SELECT * FROM users WHERE role = 'guru' ORDER BY name ASC");
$jam = query("SELECT * FROM jam_pelajaran ORDER BY jam_mulai ASC");
$hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kelas_id = (int)$_POST['kelas_id'];
    $mata_pelajaran_id = (int)$_POST['mata_pelajaran_id'];
    $guru_id = (int)$_POST['guru_id'];
    $jam_pelajaran_id = (int)$_POST['jam_pelajaran_id'];
    $hari_val = $_POST['hari'];
    
    // Check conflicts
    $sql_conflict = "SELECT id FROM jadwal_kelas WHERE hari='$hari_val' AND jam_pelajaran_id='$jam_pelajaran_id' AND (kelas_id='$kelas_id' OR guru_id='$guru_id')";
    $conflict = query_single($sql_conflict);
    
    if ($conflict) {
        $error = "Jadwal bentrok! Kelas atau Guru sudah memiliki jadwal di hari dan jam tersebut.";
    } else {
        $stmt = $conn->prepare("INSERT INTO jadwal_kelas (kelas_id, mata_pelajaran_id, guru_id, jam_pelajaran_id, hari) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("iiiis", $kelas_id, $mata_pelajaran_id, $guru_id, $jam_pelajaran_id, $hari_val);
            
            if ($stmt->execute()) {
                flash_message('success', 'Jadwal berhasil ditambahkan!');
                redirect("index.php?page=jadwal&kelas_id=$kelas_id");
            } else {
                $error = "Gagal menyimpan data: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "Database Error: " . $conn->error;
        }
    }
}
?>
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Tambah Jadwal</h2>
        <a href="index.php?page=jadwal" class="btn" style="background:#eee; color:#333;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label>Kelas</label>
            <select name="kelas_id" class="form-control" required>
                <option value="">-- Pilih Kelas --</option>
                <?php foreach($kelas as $k): ?>
                    <option value="<?= $k['id'] ?>"><?= $k['nama_kelas'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Hari</label>
            <select name="hari" class="form-control" required>
                <?php foreach($hari as $h): ?>
                    <option value="<?= $h ?>"><?= $h ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <div style="display:flex; justify-content:space-between;">
                <label>Jam Pelajaran</label>
                <a href="index.php?page=jam" target="_blank" style="font-size:12px;">+ Kelola Jam</a>
            </div>
            <select name="jam_pelajaran_id" class="form-control" required>
                <option value="">-- Pilih Jam --</option>
                <?php if(empty($jam)): ?>
                    <option value="" disabled>Data Jam Kosong! Silakan tambah data jam dulu.</option>
                <?php endif; ?>
                <?php foreach($jam as $j): ?>
                    <option value="<?= $j['id'] ?>"><?= date('H:i', strtotime($j['jam_mulai'])) . ' - ' . date('H:i', strtotime($j['jam_selesai'])) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Mata Pelajaran</label>
            <select name="mata_pelajaran_id" class="form-control" required>
                <?php foreach($mapel as $m): ?>
                    <option value="<?= $m['id'] ?>"><?= $m['kode'] . ' - ' . $m['nama'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Guru Pengajar</label>
            <select name="guru_id" class="form-control" required>
                <?php foreach($guru as $g): ?>
                    <option value="<?= $g['id'] ?>"><?= $g['name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
