<?php
// add_more_data.php
require_once 'config/database.php';

echo "Adding More Data (10 Guru & 10 Siswa)...\n";

// 1. Add 10 Teachers
$faker_first = ['Adi', 'Bambang', 'Cici', 'Dodi', 'Euis', 'Feri', 'Ganda', 'Hesti', 'Iwan', 'Jajang', 'Kiki', 'Lulu', 'Maman', 'Nana', 'Oki'];
$faker_last = ['Subagja', 'Waluyo', 'Utami', 'Saputra', 'Wati', 'Irawan', 'Permadi', 'Susanti', 'Gunawan', 'Supriatna', 'Amalia', 'Safitri', 'Hidayat', 'Suryana', 'Pratama'];

$pass_guru = password_hash('guru123', PASSWORD_DEFAULT);
$added_gurus = 0;

for($i=0; $i<10; $i++) {
    $name = $faker_first[rand(0, count($faker_first)-1)] . ' ' . $faker_last[rand(0, count($faker_last)-1)];
    // Unique email override
    $email = strtolower(str_replace(' ', '.', $name)) . rand(100,999) . '@sekolah.com';
    
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'guru')");
    $stmt->bind_param("sss", $name, $email, $pass_guru);
    if($stmt->execute()) {
        $added_gurus++;
    }
}
echo "[OK] $added_gurus Guru added.\n";

// 2. Add 10 Students
// Get existing Classes IDs
$classes = [];
$res = $conn->query("SELECT id FROM kelas");
while($row = $res->fetch_assoc()) {
    $classes[] = $row['id'];
}

if(empty($classes)) {
    echo "[ERROR] No classes found. Cannot add students.\n";
    exit;
}

$added_students = 0;
for($i=0; $i<10; $i++) {
    $name = $faker_first[rand(0, count($faker_first)-1)] . ' ' . $faker_last[rand(0, count($faker_last)-1)];
    $kid = $classes[rand(0, count($classes)-1)];
    
    // Generate NIS (Year + Class ID + Random)
    $nis = date('Y') . sprintf('%02d', $kid) . rand(1000, 9999);
    $jk = (rand(0,1) == 0) ? 'L' : 'P';
    $tempat = 'Bandung';
    $tgl = '200' . rand(5,9) . '-0' . rand(1,9) . '-1' . rand(0,9);
    $alamat = 'Jl. Tambahan No. ' . rand(1, 100);
    
    $stmt = $conn->prepare("INSERT INTO siswa (nis, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, kelas_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssi", $nis, $name, $jk, $tempat, $tgl, $alamat, $kid);
    if($stmt->execute()) {
        $added_students++;
    }
}
echo "[OK] $added_students Siswa added.\n";
?>
