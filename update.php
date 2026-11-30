<?php

require_once("koneksi.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST" || empty($_POST["id"])) {
    header("Location: data.php");
    exit;
}

$id            = (int) $_POST["id"];
$no_anggota    = trim($_POST["no_anggota"]);
$nama_lengkap  = trim($_POST["nama_lengkap"]);
$email         = trim($_POST["email"]);
$no_hp         = trim($_POST["no_hp"]);
$jenis_anggota = trim($_POST["jenis_anggota"]);
$alamat        = trim($_POST["alamat"]);

$sql = "UPDATE anggota SET no_anggota = ?, nama_lengkap = ?, email = ?, no_hp = ?, jenis_anggota = ?, alamat = ? WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssssssi", $no_anggota, $nama_lengkap, $email, $no_hp, $jenis_anggota, $alamat, $id);
    $ok = mysqli_stmt_execute($stmt);
} else {
    $ok = false;
}

if ($ok) {
    header("Location: data.php?status=update_sukses");
    exit;
} else {
    header("Location: data.php?status=update_gagal");
    exit;
}
?>
