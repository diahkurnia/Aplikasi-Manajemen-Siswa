<?php
// modules/akademik/mapel/delete.php
check_admin();

$id = $_GET['id'];
$conn->query("DELETE FROM mata_pelajaran WHERE id = '$id'");
flash_message('success', 'Mata Pelajaran berhasil dihapus.');
redirect('index.php?page=mapel');
?>
