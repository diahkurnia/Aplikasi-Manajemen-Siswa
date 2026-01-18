<?php
// modules/kelas/delete.php
check_admin();

$id = $_GET['id'];
$conn->query("DELETE FROM kelas WHERE id = '$id'");
flash_message('success', 'Kelas berhasil dihapus.');
redirect('index.php?page=kelas');
?>
