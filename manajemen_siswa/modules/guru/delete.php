<?php
// modules/guru/delete.php
check_admin();

$id = $_GET['id'];
$conn->query("DELETE FROM users WHERE id = '$id' AND role = 'guru'");
flash_message('success', 'Guru berhasil dihapus.');
redirect('index.php?page=guru');
?>
