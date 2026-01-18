<?php
// modules/akademik/jadwal/index.php
check_admin();

// Filter by Class
$kelas_id = isset($_GET['kelas_id']) ? $_GET['kelas_id'] : '';
$list_kelas = query("SELECT * FROM kelas ORDER BY nama_kelas ASC");

$jadwal = [];
if (!empty($kelas_id)) {
    $sql = "SELECT j.*, k.nama_kelas, m.nama as mapel, u.name as guru, jp.jam_mulai, jp.jam_selesai 
            FROM jadwal_kelas j 
            JOIN kelas k ON j.kelas_id = k.id 
            JOIN mata_pelajaran m ON j.mata_pelajaran_id = m.id 
            JOIN users u ON j.guru_id = u.id 
            JOIN jam_pelajaran jp ON j.jam_pelajaran_id = jp.id 
            WHERE j.kelas_id = '$kelas_id' 
            ORDER BY FIELD(j.hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), jp.jam_mulai ASC";
    $jadwal = query($sql);
}
?>
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2>Jadwal Pelajaran</h2>
        <a href="index.php?page=jadwal_add" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Jadwal</a>
    </div>
    
    <form action="" method="GET" style="margin-bottom: 20px;">
        <input type="hidden" name="page" value="jadwal">
        <div style="display:flex; gap: 10px;">
            <select name="kelas_id" class="form-control" style="max-width: 200px;" onchange="this.form.submit()">
                <option value="">-- Pilih Kelas --</option>
                <?php foreach($list_kelas as $k): ?>
                    <option value="<?= $k['id'] ?>" <?= $kelas_id == $k['id'] ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">Tampilkan</button>
        </div>
    </form>
    
    <?= flash_message('success') ?>
    
    <?php if(!empty($kelas_id)): ?>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($jadwal)): ?>
                    <tr><td colspan="5" class="text-center">Belum ada jadwal untuk kelas ini.</td></tr>
                <?php endif; ?>
                <?php foreach($jadwal as $j): ?>
                <tr>
                    <td><span class="badge badge-secondary"><?= $j['hari'] ?></span></td>
                    <td style="font-weight:600;"><?= date('H:i', strtotime($j['jam_mulai'])) ?> - <?= date('H:i', strtotime($j['jam_selesai'])) ?></td>
                    <td><?= $j['mapel'] ?></td>
                    <td><?= $j['guru'] ?></td>
                    <td>
                        <a href="index.php?page=jadwal_edit&id=<?= $j['id'] ?>" class="btn btn-edit btn-icon"><i class="fas fa-edit"></i></a>
                        <a href="index.php?page=jadwal_delete&id=<?= $j['id'] ?>&kelas_id=<?= $kelas_id ?>" class="btn btn-delete btn-icon" onclick="return confirm('Hapus jadwal ini?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <p class="text-center text-muted">Silakan pilih kelas terlebih dahulu.</p>
    <?php endif; ?>
</div>
