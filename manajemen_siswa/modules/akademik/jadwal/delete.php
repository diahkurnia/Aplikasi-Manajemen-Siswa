<?php
// modules/akademik/jadwal/delete.php
check_admin();

$id = $_GET['id'];
$kelas_id = $_GET['kelas_id']; // For redirect back
$conn->query("DELETE FROM jadwal_kelas WHERE id = '$id'");
flash_message('success', 'Jadwal berhasil dihapus.');
redirect("index.php?page=jadwal&kelas_id=$kelas_id");
?>
