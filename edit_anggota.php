<?php
// edit_anggota.php - Formulir untuk mengedit data anggota perpustakaan

require_once "koneksi.php";
/** @var mysqli $koneksi */


$id = $_GET["id"] ?? null;
$sql = "SELECT * FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    die("Data anggota tidak ditemukan.");
}

$data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body { font-family:Arial, Helvetica, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: inline-block; width: 150px; margin-bottom: 10px; }
        input[type="text"], input[type="email"], select, textarea { width: 300px; padding: 5px; }
        button { margin-top: 10px; padding: 8px 16px; }
    </style>
</head>

<body>
    <h1>Edit Data Anggota</h1>
    <form action="update.php" method="POST">
        <input type="hidden" name="id">
        <label for="no_anggota">No Anggota:</label>
        <input type="text" name="no_anggota" id="no_anggota" value="<?= htmlspecialchars($data["no_anggota"]) ?>" required>
        <br>

        <label for="nama_lengkap">Nama Lengkap:</label>
        <input type="text" name="nama_lengkap" id="nama_lengkap" value="<?= htmlspecialchars($data["nama_lengkap"]) ?>" required>
        <br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="<?= htmlspecialchars($data["email"]) ?>" required>
        <br>

        <label for="no_hp">No HP:</label>
        <input type="text" name="no_hp" id="no_hp" value="<?= htmlspecialchars($data["no_hp"]) ?>" required>
        <br>

        <label for="jenis_anggota">Jenis Anggota:</label>
        <select name="jenis_anggota" id="jenis_anggota" required>
            <option value="Mahasiswa" <?= $data["jenis_anggota"] === "Mahasiswa" ? "selected" : "" ?>>Mahasiswa</option>
            <option value="Dosen" <?= $data["jenis_anggota"] === "Dosen" ? "selected" : "" ?>>Dosen</option>
            <option value="Tenaga Kependidikan" <?= $data["jenis_anggota"] === "Tenaga Kependidikan" ? "selected" : "" ?>>Tenaga Kependidikan</option>
        </select>
        <br>

        <label for="alamat">Alamat:</label>
        <textarea name="alamat" id="alamat" required><?= htmlspecialchars($data["alamat"]) ?></textarea>
        <br>

        <button type="submit">Update</button>

        <a href="data.php">Lihat Data</a>
    </form>
</body>

</html>