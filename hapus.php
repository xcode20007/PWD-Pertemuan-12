<?php
// hapus.php - Memproses penghapusan data anggota perpustakaan

require_once("koneksi.php");

if (!isset($_POST["id"]) || empty($_POST["id"])) {
    header("Location: data.php");
    exit;
}

$id = $_POST["id"];

/** @var mysqli $koneksi */
$sql = "DELETE FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: data.php?status=hapus_sukses");
    exit;
} else {
    header("Location: data.php?status=hapus_gagal");
    exit;
}
?>
