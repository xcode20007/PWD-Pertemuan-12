<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION["user_id"])) {
    header("Location: data.php");
    exit;
}

$galat = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family:Arial, Helvetica, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: inline-block; width: 100px; margin-bottom: 10px; }
        button { margin-top: 16px; padding: 8px 20px; }
        .sukses { background: #e8f5e9; border-left: 5px solid #2e7d32; padding: 10px; width: 320px; }
        .gagal { background: #fdecea; border-left: 5px solid #c0392b; padding: 10px; width: 320px; }
    </style>
</head>
<body>
    <h1>Login</h1>
    <?php if ($status === "logout") { ?>
        <p class="sukses">Anda berhasil logout.</p>
    <?php } elseif ($status === "harus_login") { ?>
        <p class="gagal">Silakan login terlebih dahulu.</p>
    <?php } ?>

    <?php if ($galat !== "") { ?>
        <p class="gagal"><?php echo htmlspecialchars($galat); ?></p>
    <?php } ?>

    <form action="proses_login.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br>

        <button type="submit">Login</button>
    </form>
</body>
</html>