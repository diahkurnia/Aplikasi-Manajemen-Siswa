<?php
// modules/siswa/delete.php
check_admin();

$id = $_GET['id'];
$conn->query("DELETE FROM siswa WHERE id = '$id'");
flash_message('success', 'Siswa berhasil dihapus.');
redirect('index.php?page=siswa');
?>
