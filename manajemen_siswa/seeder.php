<?php
// seeder.php
require_once 'config/database.php';

echo "Seeding Database...\n";

// 1. Truncate tables to start fresh (optional, but good for testing)
// Disable FK checks
$conn->query("SET FOREIGN_KEY_CHECKS=0");
$tables = ['users', 'kelas', 'siswa', 'mata_pelajaran', 'jam_pelajaran', 'jadwal_kelas', 'poin_kategori', 'poin_pelanggaran', 'poin_prestasi', 'absensi'];
foreach($tables as $t) {
    $conn->query("TRUNCATE TABLE $t");
}
$conn->query("SET FOREIGN_KEY_CHECKS=1");
echo "[OK] Tables cleared.\n";

// 2. Admin
$pass = password_hash('password', PASSWORD_DEFAULT);
$conn->query("INSERT INTO users (name, email, password, role) VALUES ('Admin Utama', 'admin@sekolah.com', '$pass', 'admin')");
echo "[OK] Admin created.\n";

// 3. Guru (5 Guru)
$gurus = [
    ['Budi Santoso', 'budi@sekolah.com'],
    ['Siti Aminah', 'siti@sekolah.com'],
    ['Dewi Lestari', 'dewi@sekolah.com'],
    ['Agus Salim', 'agus@sekolah.com'],
    ['Rina Kurnia', 'rina@sekolah.com']
];
$guru_ids = [];
$pass_guru = password_hash('guru123', PASSWORD_DEFAULT);
foreach($gurus as $g) {
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'guru')");
    $stmt->bind_param("sss", $g[0], $g[1], $pass_guru);
    $stmt->execute();
    $guru_ids[] = $conn->insert_id;
}
echo "[OK] 5 Guru created.\n";

// 4. Kelas (3 Kelas)
$kelas_names = ['X IPA 1', 'XI IPS 1', 'XII BAHASA'];
$kelas_ids = [];
foreach($kelas_names as $index => $k) {
    $wali = $guru_ids[$index % count($guru_ids)];
    $stmt = $conn->prepare("INSERT INTO kelas (nama_kelas, wali_guru_id) VALUES (?, ?)");
    $stmt->bind_param("si", $k, $wali);
    $stmt->execute();
    $kelas_ids[] = $conn->insert_id;
}
echo "[OK] 3 Kelas created.\n";

// 5. Siswa (10 per Kelas)
$first_names = ['Ahmad', 'Budi', 'Chandra', 'Dedi', 'Eka', 'Fajar', 'Gita', 'Hana', 'Indah', 'Joko'];
$last_names = ['Permana', 'Saputra', 'Wijaya', 'Kusuma', 'Pratama', 'Santoso', 'Hidayat', 'Nugroho', 'Wibowo', 'Susilo'];

foreach($kelas_ids as $kid) {
    for($i=0; $i<10; $i++) {
        $name = $first_names[$i] . ' ' . $last_names[rand(0, 9)];
        $nis = '2024' . sprintf('%02d', $kid) . sprintf('%03d', $i+1);
        $jk = ($i % 2 == 0) ? 'L' : 'P';
        $tmpt = 'Jakarta';
        $tgl = '200' . rand(5,9) . '-01-01';
        $alamat = 'Jl. Contoh No. ' . ($i+1);
        
        $stmt = $conn->prepare("INSERT INTO siswa (nis, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, kelas_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssi", $nis, $name, $jk, $tmpt, $tgl, $alamat, $kid);
        $stmt->execute();
    }
}
echo "[OK] 30 Siswa created.\n";

// 6. Mapel
$mapels = [
    ['MAT', 'Matematika'],
    ['BIN', 'Bahasa Indonesia'],
    ['ING', 'Bahasa Inggris'],
    ['IPA', 'Ilmu Pengetahuan Alam'],
    ['IPS', 'Ilmu Pengetahuan Sosial']
];
$mapel_ids = [];
foreach($mapels as $m) {
    $stmt = $conn->prepare("INSERT INTO mata_pelajaran (kode, nama) VALUES (?, ?)");
    $stmt->bind_param("ss", $m[0], $m[1]);
    $stmt->execute();
    $mapel_ids[] = $conn->insert_id;
}
echo "[OK] 5 Mapel created.\n";

// 7. Jam Pelajaran
$jams = [
    ['07:00', '08:30'],
    ['08:30', '10:00'],
    ['10:15', '11:45']
];
$jam_ids = [];
foreach($jams as $j) {
    $stmt = $conn->prepare("INSERT INTO jam_pelajaran (jam_mulai, jam_selesai) VALUES (?, ?)");
    $stmt->bind_param("ss", $j[0], $j[1]);
    $stmt->execute();
    $jam_ids[] = $conn->insert_id;
}
echo "[OK] 3 Slot Jam created.\n";

// 8. Jadwal (Sample for 1st Class)
$hari = 'Senin';
$kid = $kelas_ids[0];
$stmt = $conn->prepare("INSERT INTO jadwal_kelas (kelas_id, mata_pelajaran_id, guru_id, jam_pelajaran_id, hari) VALUES (?, ?, ?, ?, ?)");
// Slot 1
$stmt->bind_param("iiiis", $kid, $mapel_ids[0], $guru_ids[0], $jam_ids[0], $hari);
$stmt->execute();
// Slot 2
$stmt->bind_param("iiiis", $kid, $mapel_ids[1], $guru_ids[1], $jam_ids[1], $hari);
$stmt->execute();
echo "[OK] Sample Jadwal created.\n";

// 9. Poin Kategori
$kats = [
    ['Terlambat', 'pelanggaran'],
    ['Bolos', 'pelanggaran'],
    ['Seragam Tidak Rapi', 'pelanggaran'],
    ['Juara Kelas', 'prestasi'],
    ['Menang Lomba', 'prestasi']
];
foreach($kats as $k) {
    $stmt = $conn->prepare("INSERT INTO poin_kategori (nama, tipe) VALUES (?, ?)");
    $stmt->bind_param("ss", $k[0], $k[1]);
    $stmt->execute();
}
echo "[OK] Poin Kategori created.\n";

echo "Seeding Completed!\n";
?>
