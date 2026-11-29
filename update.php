<?php
// update.php - Memproses pembaruan data anggota perpustakaan

require_once("koneksi.php");

$sql = "UPDATE anggota SET nama = ?, email = ?, telepon = ?, alamat = ?, jenis = ? WHERE id = ?";
/** @var mysqli $koneksi */
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "sssssii", $_POST["nama"], $_POST["email"], $_POST["telepon"], $_POST["alamat"], $_POST["jenis"], $_POST["id"]);

if (mysqli_stmt_execute($stmt)) {
    header("Location: data.php?status=update_sukses");
    exit;
} else {
    header("Location: data.php?status=update_gagal");
    exit;
}
?>