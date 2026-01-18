<?php
// add_violations.php
require_once 'config/database.php';

// Helper locally
function query_single($sql) {
    global $conn;
    $result = $conn->query($sql);
    if($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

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

echo "<pre>";
echo "<h3>Adding 10 Violation Records...</h3>";

// 1. Get Violation Categories
$categories = query("SELECT id, nama, tipe FROM poin_kategori WHERE tipe = 'pelanggaran'");
if (empty($categories)) {
    // If no categories, create some default ones
    $defaults = ['Terlambat', 'Bolos', 'Seragam Tidak Rapi', 'Merokok', 'Berkelahi'];
    foreach ($defaults as $cat) {
        $conn->query("INSERT INTO poin_kategori (nama, tipe) VALUES ('$cat', 'pelanggaran')");
    }
    $categories = query("SELECT id, nama, tipe FROM poin_kategori WHERE tipe = 'pelanggaran'");
    echo "[INFO] Created default violation categories.<br>";
}

// 2. Get Students
$students = query("SELECT id, nama FROM siswa ORDER BY RAND() LIMIT 10");

if (empty($students)) {
    die("[ERROR] No students found. Please add students first.");
}

// 3. Insert Violations
$count = 0;
foreach($students as $student) {
    if ($count >= 10) break;

    $cat = $categories[rand(0, count($categories) - 1)];
    $poin = rand(5, 20); // Random points
    $desc = "Pelanggaran ditambahkan otomatis: " . $cat['nama'];
    
    $stmt = $conn->prepare("INSERT INTO poin_pelanggaran (siswa_id, kategori_id, poin, keterangan, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("iiis", $student['id'], $cat['id'], $poin, $desc);
    
    if ($stmt->execute()) {
        echo "[OK] Added violation for <b>{$student['nama']}</b>: {$cat['nama']} ($poin Poin)<br>";
        $count++;
    } else {
        echo "[ERROR] Failed to add violation for {$student['nama']}: " . $conn->error . "<br>";
    }
}

echo "<h3>Successfully added $count violation records!</h3>";
echo "</pre>";
?>
