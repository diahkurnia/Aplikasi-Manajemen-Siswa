<?php
require_once 'config/database.php';
$result = $conn->query("SELECT * FROM poin_kategori");
if ($result->num_rows > 0) {
    echo "Count: " . $result->num_rows . "\n";
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id'] . " - " . $row['nama'] . "\n";
    }
} else {
    echo "TABLE IS EMPTY";
}
?>
