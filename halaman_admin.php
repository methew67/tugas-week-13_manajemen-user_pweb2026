<?php
require_once 'auth_check.php';
require_level('admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard_card">
        <span class="badge badge-admin">Level: Admin</span>
        <h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama'], ENT_QUOTES, 'UTF-8'); ?></h1>
        <p>
            Anda telah login dengan username <strong><?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></strong>
            sebagai <strong>Admin</strong>. Anda memiliki akses penuh ke halaman dashboard admin.
        </p>
        <a href="logout.php" class="btn_logout">LOGOUT</a>
    </div>
</body>
</html>
