<?php
require_once 'config/database.php';
$cats = $conn->query("SELECT * FROM poin_kategori");
echo "Total Categories: " . $cats->num_rows . "\n";
while($c = $cats->fetch_assoc()) {
    echo $c['id'] . ": " . $c['nama'] . " (" . $c['tipe'] . ")\n";
}
?>
