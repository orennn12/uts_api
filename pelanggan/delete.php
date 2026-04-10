<?php
require_once('./orm/PelangganORM.php');

$id = isset($_GET['id_pelanggan']) ? $_GET['id_pelanggan'] : null;

$pelanggan = PelangganORM::findOne($id);
$pelanggan->delete($id);
echo "<script>alert('Data berhasil dihapus'); window.location.href='?page=pelanggan';</script>";

?>