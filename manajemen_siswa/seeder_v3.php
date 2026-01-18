<?php
// seeder_v3.php
// FORCE INCLUDE CONFIG
if(!file_exists('config/database.php')) {
    die("Config file not found!");
}
require_once 'config/database.php';

// DEFINE HELPERS LOCALLY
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
echo "<h3>Massive Data Seeding V3...</h3>";

// 1. Add 10 Classes
$grade_levels = ['X', 'XI', 'XII'];
$majors = ['IPA', 'IPS', 'BAHASA', 'TEKNIK'];
$alphabets = ['A', 'B', 'C', 'D'];

$new_classes = [];
for($i=0; $i<10; $i++) {
    $name = $grade_levels[rand(0,2)] . ' ' . $majors[rand(0,3)] . ' ' . $alphabets[rand(0,3)] . ' ' . rand(1,5);
    // Unique check
    $check = query_single("SELECT id FROM kelas WHERE nama_kelas = '$name'");
    if(!$check) {
        // Assign random teacher as homeroom
        $guru = query_single("SELECT id FROM users WHERE role='guru' ORDER BY RAND() LIMIT 1");
        $guru_id = $guru ? $guru['id'] : 'NULL';
        $guru_val = ($guru_id === 'NULL') ? "NULL" : "'$guru_id'";
        
        $conn->query("INSERT INTO kelas (nama_kelas, wali_guru_id) VALUES ('$name', $guru_val)");
        $new_classes[] = $conn->insert_id;
        echo "[OK] Added Class: $name<br>";
    }
}

// 2. Add 10 Subjects
$subjects_pool = [
    'FIS' => 'Fisika', 'KIM' => 'Kimia', 'BIO' => 'Biologi', 
    'EKO' => 'Ekonomi', 'GEO' => 'Geografi', 'SOS' => 'Sosiologi',
    'SEJ' => 'Sejarah', 'PKN' => 'Pendidikan Kewarganegaraan', 
    'AGM' => 'Pendidikan Agama', 'SBK' => 'Seni Budaya',
    'PJOK' => 'Pendidikan Jasmani', 'TIK' => 'Informatika',
    'MAND' => 'Bahasa Mandarin', 'ARB' => 'Bahasa Arab'
];

$count_mapel = 0;
foreach($subjects_pool as $code => $name) {
    if($count_mapel >= 10) break;
    // Check by name or code to avoid dupes
    $check = query_single("SELECT id FROM mata_pelajaran WHERE kode = '$code'");
    
    if(!$check) {
        $conn->query("INSERT INTO mata_pelajaran (kode, nama) VALUES ('$code', '$name')");
        $count_mapel++;
        echo "[OK] Added Subject: $name<br>";
    }
}

// 3. Generate Schedules (Jadwal)
// For existing classes + new classes
$all_classes = query("SELECT id FROM kelas");
$all_mapels = query("SELECT id FROM mata_pelajaran");
$all_gurus = query("SELECT id FROM users WHERE role='guru'");
$all_jams = query("SELECT id FROM jam_pelajaran");
$days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

$added_jadwal = 0;
if(!empty($all_classes) && !empty($all_mapels) && !empty($all_gurus) && !empty($all_jams)) {
    foreach($all_classes as $k) {
        // Attempt to add 5 schedules per class
        for($x=0; $x<5; $x++) {
            $m_id = $all_mapels[rand(0, count($all_mapels)-1)]['id'];
            $g_id = $all_gurus[rand(0, count($all_gurus)-1)]['id'];
            $j_id = $all_jams[rand(0, count($all_jams)-1)]['id'];
            $day = $days[rand(0, 4)];
            
            // Check Conflict
            $conflict = query_single("SELECT id FROM jadwal_kelas 
                WHERE hari='$day' AND jam_pelajaran_id='$j_id' 
                AND (kelas_id='{$k['id']}' OR guru_id='$g_id')");
                
            if(!$conflict) {
                $conn->query("INSERT INTO jadwal_kelas (kelas_id, mata_pelajaran_id, guru_id, jam_pelajaran_id, hari) 
                    VALUES ('{$k['id']}', '$m_id', '$g_id', '$j_id', '$day')");
                $added_jadwal++;
            }
        }
    }
}
echo "[OK] Added $added_jadwal Schedules.<br>";

// 4. Absensi (Past 7 days)
$students = query("SELECT id FROM siswa");
$statuses = ['Hadir', 'Hadir', 'Hadir', 'Hadir', 'Izin', 'Sakit', 'Alpha']; // Weighted random
$dates = [];
for($i=0; $i<7; $i++) $dates[] = date('Y-m-d', strtotime("-$i days"));

$added_absensi = 0;
if(!empty($students)) {
    foreach($dates as $d) {
        foreach($students as $s) {
            // 30% chance to have absence record
            if(rand(1, 100) <= 30) {
                $check = query_single("SELECT id FROM absensi WHERE siswa_id='{$s['id']}' AND tanggal='$d'");
                if(!$check) {
                    $status = $statuses[rand(0, count($statuses)-1)];
                    $conn->query("INSERT INTO absensi (siswa_id, tanggal, status) VALUES ('{$s['id']}', '$d', '$status')");
                    $added_absensi++;
                }
            }
        }
    }
}
echo "[OK] Added $added_absensi details Absensi.<br>";

// 5. Points
$cats = query("SELECT id, tipe FROM poin_kategori");
$added_points = 0;

if(!empty($students) && !empty($cats)) {
    for($i=0; $i<25; $i++) {
        $s_id = $students[rand(0, count($students)-1)]['id'];
        $c = $cats[rand(0, count($cats)-1)];
        $poin = rand(5, 50);
        $ket = "Auto generated by seeder V3";
        
        $table = ($c['tipe'] == 'prestasi') ? 'poin_prestasi' : 'poin_pelanggaran';
        $conn->query("INSERT INTO $table (siswa_id, kategori_id, poin, keterangan, created_at) 
            VALUES ('$s_id', '{$c['id']}', '$poin', '$ket', NOW())");
        $added_points++;
    }
}
echo "[OK] Added $added_points Points records.<br>";

echo "<h3>Seeding Complete!</h3>";
echo "</pre>";
?>
