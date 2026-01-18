<?php
// modules/akademik/jam/delete.php
check_admin();

$id = $_GET['id'];
$conn->query("DELETE FROM jam_pelajaran WHERE id = '$id'");
flash_message('success', 'Jam Pelajaran berhasil dihapus.');
redirect('index.php?page=jam');
?>
