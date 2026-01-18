<?php
// modules/absensi/index.php
check_login();

$kelas_id = isset($_GET['kelas_id']) ? $_GET['kelas_id'] : '';
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');

$list_kelas = query("SELECT * FROM kelas ORDER BY nama_kelas ASC");

$students = [];
$absensi_data = [];

if (!empty($kelas_id)) {
    // Get students in class
    $students = query("SELECT * FROM siswa WHERE kelas_id = '$kelas_id' AND status = 1 ORDER BY nama ASC");
    
    // Get existing attendance
    $existing = query("SELECT * FROM absensi WHERE tanggal = '$tanggal' AND siswa_id IN (SELECT id FROM siswa WHERE kelas_id = '$kelas_id')");
    foreach($existing as $e) {
        $absensi_data[$e['siswa_id']] = $e['status'];
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tgl = $_POST['tanggal'];
    $kls = $_POST['kelas_id'];
    $status_list = $_POST['status']; // Array [siswa_id] => status

    $conn->begin_transaction();
    try {
        // Delete existing for this class & date to prevent duplicates (simple replace strategy)
        // Ideally should update, but delete-insert is easier for bulk text
        // Optimization: Only delete if exists. 
        // Better: Loop and Insert ON DUPLICATE KEY UPDATE or Check one by one.
        // Let's use Check one by one or Delete All for that Class+Date.
        
        // Safety: Only delete for students in this class
        $ids = implode(",", array_keys($status_list));
        if(!empty($ids)){
             $conn->query("DELETE FROM absensi WHERE tanggal = '$tgl' AND siswa_id IN ($ids)");
             
             $stmt = $conn->prepare("INSERT INTO absensi (siswa_id, tanggal, status) VALUES (?, ?, ?)");
             foreach($status_list as $sid => $st) {
                 $stmt->bind_param("iss", $sid, $tgl, $st);
                 $stmt->execute();
             }
        }
        
        $conn->commit();
        flash_message('success', 'Data absensi berhasil disimpan!');
        // Redirect to same page
        echo "<script>window.location.href='index.php?page=absensi&kelas_id=$kls&tanggal=$tgl';</script>";
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        flash_message('error', 'Gagal menyimpan: ' . $e->getMessage());
    }
}
?>
<div class="card">
    <h2>Absensi Siswa</h2>
    
    <form action="" method="GET" class="mb-3">
        <input type="hidden" name="page" value="absensi">
        <div class="row" style="display:flex; gap: 10px; align-items:flex-end;">
            <div class="form-group" style="margin-bottom:0;">
                <label>Pilih Kelas</label>
                <select name="kelas_id" class="form-control" onchange="this.form.submit()">
                    <option value="">-- Pilih --</option>
                    <?php foreach($list_kelas as $k): ?>
                        <option value="<?= $k['id'] ?>" <?= $kelas_id == $k['id'] ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>" onchange="this.form.submit()">
            </div>
        </div>
    </form>
    
    <?= flash_message('success') ?>
    
    <?php if(!empty($kelas_id) && !empty($students)): ?>
    <form action="" method="POST">
        <input type="hidden" name="kelas_id" value="<?= $kelas_id ?>">
        <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
        
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th class="text-center">Hadir</th>
                        <th class="text-center">Izin</th>
                        <th class="text-center">Sakit</th>
                        <th class="text-center">Alpha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($students as $s): 
                        $current_status = isset($absensi_data[$s['id']]) ? $absensi_data[$s['id']] : 'Hadir'; // Default Hadir
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><span class="badge badge-secondary"><?= $s['nis'] ?></span></td>
                        <td style="font-weight:600;"><?= $s['nama'] ?></td>
                        <td class="text-center">
                            <input type="radio" name="status[<?= $s['id'] ?>]" value="Hadir" <?= $current_status == 'Hadir' ? 'checked' : '' ?>>
                        </td>
                        <td class="text-center">
                            <input type="radio" name="status[<?= $s['id'] ?>]" value="Izin" <?= $current_status == 'Izin' ? 'checked' : '' ?>>
                        </td>
                        <td class="text-center">
                            <input type="radio" name="status[<?= $s['id'] ?>]" value="Sakit" <?= $current_status == 'Sakit' ? 'checked' : '' ?>>
                        </td>
                        <td class="text-center">
                            <input type="radio" name="status[<?= $s['id'] ?>]" value="Alpha" <?= $current_status == 'Alpha' ? 'checked' : '' ?>>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 text-center">
            <button type="submit" class="btn btn-primary" style="min-width: 200px;">SIMPAN ABSENSI</button>
        </div>
    </form>
    <?php elseif(!empty($kelas_id)): ?>
        <p class="text-center text-muted">Tidak ada siswa di kelas ini.</p>
    <?php endif; ?>
</div>
