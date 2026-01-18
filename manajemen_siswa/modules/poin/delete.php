<?php
// modules/poin/delete.php
check_admin();

$id = $_GET['id'];
$type = $_GET['type']; // pelanggaran, prestasi, kategori

if ($type == 'pelanggaran') {
    $conn->query("DELETE FROM poin_pelanggaran WHERE id = '$id'");
    flash_message('success', 'Data pelanggaran dihapus.');
    redirect('index.php?page=poin');
} elseif ($type == 'prestasi') {
    $conn->query("DELETE FROM poin_prestasi WHERE id = '$id'");
    flash_message('success', 'Data prestasi dihapus.');
    redirect('index.php?page=poin');
} elseif ($type == 'kategori') {
    $conn->query("DELETE FROM poin_kategori WHERE id = '$id'");
    flash_message('success', 'Kategori dihapus.');
    redirect('index.php?page=poin_kategori');
}
?>
