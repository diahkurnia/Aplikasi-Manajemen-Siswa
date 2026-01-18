<?php
// seeder_v4.php
// FORCE INCLUDE CONFIG
if(!file_exists('config/database.php')) {
    die("Config file not found!");
}
require_once 'config/database.php';

// HELPER FUNCTIONS
if (!function_exists('query_single')) {
    function query_single($sql) {
        global $conn;
        $result = $conn->query($sql);
        if($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
}
if (!function_exists('query')) {
    function query($sql) {
        global $conn;
        $result = $conn->query($sql);
        $rows = [];
        if($result) {
            while($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }
}

echo "<pre>";
echo "<h3>Massive Data Seeding V4 (With Students)...</h3>";

// DATA POOLS
$first_names = ['Aditya', 'Bayu', 'Citra', 'Dian', 'Eko', 'Fitri', 'Gilang', 'Hani', 'Indra', 'Juli', 'Kiki', 'Lina', 'Miko', 'Nina', 'Oscar', 'Putri', 'Qori', 'Riko', 'Sari', 'Tono'];
$last_names = ['Saputra', 'Wijaya', 'Kusuma', 'Pratama', 'Santoso', 'Hidayat', 'Nugroho', 'Wibowo', 'Susilo', 'Utami', 'Lestari', 'Permata', 'Suryana', 'Budiman', 'Gunawan'];
$cities = ['Jakarta', 'Bandung', 'Surabaya', 'Semarang', 'Yogyakarta', 'Bogor', 'Depok', 'Bekasi'];

$grade_levels = ['X', 'XI', 'XII'];
$majors = ['IPA', 'IPS', 'BAHASA', 'TEKNIK'];
$alphabets = ['A', 'B', 'C', 'D'];

// 1. Create 5 NEW Classes
$new_class_ids = [];
for($i=0; $i<5; $i++) {
    $name = $grade_levels[rand(0,2)] . ' ' . $majors[rand(0,3)] . ' ' . $alphabets[rand(0,3)] . ' ' . rand(10,99); // Random number to ensure uniqueness
    
    // Assign random teacher as homeroom
    $guru = query_single("SELECT id FROM users WHERE role='guru' ORDER BY RAND() LIMIT 1");
    $guru_id = $guru ? $guru['id'] : 'NULL';
    $guru_val = ($guru_id === 'NULL') ? "NULL" : "'$guru_id'";
    
    $conn->query("INSERT INTO kelas (nama_kelas, wali_guru_id) VALUES ('$name', $guru_val)");
    $new_class_id = $conn->insert_id;
    $new_class_ids[] = $new_class_id;
    echo "[OK] Created Class: $name (ID: $new_class_id)<br>";

    // 2. Add 10 Students for this Class RIGHT AWAY
    for($s=0; $s<10; $s++) {
        $fname = $first_names[rand(0, count($first_names)-1)];
        $lname = $last_names[rand(0, count($last_names)-1)];
        $fullname = "$fname $lname";
        
        // NIS: Year + ClassID + Random
        $nis = date('Y') . sprintf('%03d', $new_class_id) . rand(100, 999);
        $jk = (rand(0,1) == 0) ? 'L' : 'P';
        $tmpt = $cities[rand(0, count($cities)-1)];
        $tgl = '200' . rand(5,9) . '-' . sprintf('%02d', rand(1,12)) . '-' . sprintf('%02d', rand(1,28));
        $alamat = "Jl. " . $fname . " No. " . rand(1, 100);
        
        $conn->query("INSERT INTO siswa (nis, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, kelas_id) 
                      VALUES ('$nis', '$fullname', '$jk', '$tmpt', '$tgl', '$alamat', '$new_class_id')");
    }
    echo "--- Added 10 Students to Class $name<br>";

    // 3. Add Schedules for this Class
    $all_mapels = query("SELECT id FROM mata_pelajaran ORDER BY RAND() LIMIT 5");
    $all_gurus = query("SELECT id FROM users WHERE role='guru' ORDER BY RAND() LIMIT 5");
    $all_jams = query("SELECT id FROM jam_pelajaran");
    $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    
    if(!empty($all_mapels) && !empty($all_gurus) && !empty($all_jams)) {
        foreach($all_mapels as $idx => $m) {
            $g_id = $all_gurus[$idx]['id']; // Pair mapel with random guru
            $j_id = $all_jams[rand(0, count($all_jams)-1)]['id'];
            $day = $days[rand(0,4)];
            
            // Check Conflict
            $conflict = query_single("SELECT id FROM jadwal_kelas 
                WHERE hari='$day' AND jam_pelajaran_id='$j_id' 
                AND (kelas_id='$new_class_id' OR guru_id='$g_id')");
                
            if(!$conflict) {
                $conn->query("INSERT INTO jadwal_kelas (kelas_id, mata_pelajaran_id, guru_id, jam_pelajaran_id, hari) 
                    VALUES ('$new_class_id', '{$m['id']}', '$g_id', '$j_id', '$day')");
            }
        }
        echo "--- Added Schedules for Class $name<br>";
    }
}

// 4. Add Violations/Achievements for Random Students (Existing + New)
$students = query("SELECT id FROM siswa ORDER BY RAND() LIMIT 20");
$cats = query("SELECT id, tipe FROM poin_kategori");

if(!empty($students) && !empty($cats)) {
    foreach($students as $s) {
        $c = $cats[rand(0, count($cats)-1)];
        $poin = rand(5, 50);
        $ket = "Data from Seeder V4";
        $table = ($c['tipe'] == 'prestasi') ? 'poin_prestasi' : 'poin_pelanggaran';
        
        $conn->query("INSERT INTO $table (siswa_id, kategori_id, poin, keterangan, created_at) 
            VALUES ('{$s['id']}', '{$c['id']}', '$poin', '$ket', NOW())");
    }
    echo "[OK] Added 20 Random Points Records.<br>";
}

echo "<h3>Seeding V4 Complete! Data Laporan Ready.</h3>";
echo "</pre>";
?>
