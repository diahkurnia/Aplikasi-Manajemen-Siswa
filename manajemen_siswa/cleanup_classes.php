<?php
// cleanup_classes.php
require_once 'config/database.php';

// Helper locally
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
echo "<h3>Cleaning Up Empty Classes...</h3>";

// 1. Find Classes with NO Students
$sql_empty = "SELECT k.id, k.nama_kelas 
              FROM kelas k 
              LEFT JOIN siswa s ON k.id = s.kelas_id 
              WHERE s.id IS NULL";

$empty_classes = query($sql_empty);

if(empty($empty_classes)) {
    echo "No empty classes found. All classes have students.<br>";
} else {
    $count = count($empty_classes);
    echo "Found $count empty classes.<br>";
    
    foreach($empty_classes as $k) {
        $id = $k['id'];
        $name = $k['nama_kelas'];
        
        // 2. Delete Schedules first (Foreign Key constraint)
        $conn->query("DELETE FROM jadwal_kelas WHERE kelas_id = '$id'");
        
        // 3. Delete Class
        if($conn->query("DELETE FROM kelas WHERE id = '$id'")) {
            echo "[DELETED] $name (and its schedules removed)<br>";
        } else {
            echo "[ERROR] Failed to delete $name: " . $conn->error . "<br>";
        }
    }
}

echo "<h3>Cleanup Complete!</h3>";
echo "</pre>";
?>
