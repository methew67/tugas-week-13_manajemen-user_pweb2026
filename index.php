<?php
session_start();

if (!empty($_SESSION['username']) && !empty($_SESSION['level'])) {
    $redirectMap = [
        'admin'    => 'halaman_admin.php',
        'pegawai'  => 'halaman_pegawai.php',
        'pengurus' => 'halaman_pengurus.php',
    ];
    if (isset($redirectMap[$_SESSION['level']])) {
        header("Location: " . $redirectMap[$_SESSION['level']]);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Multi User Level dengan PHP dan MySQLi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Login Multi User Level</h1>
        <p>Dengan PHP dan MySQLi</p>
    </div>

    <div class="kotak_login">
        <p class="tulisan_login">Silahkan Login</p>

        <?php
        if (isset($_GET['pesan'])) {
            if ($_GET['pesan'] === 'gagal') {
                echo '<div class="alert alert-danger">Username atau Password tidak sesuai!</div>';
            } elseif ($_GET['pesan'] === 'logout') {
                echo '<div class="alert alert-success">Anda telah berhasil logout.</div>';
            } elseif ($_GET['pesan'] === 'belum_login') {
                echo '<div class="alert alert-warning">Silahkan login terlebih dahulu untuk mengakses halaman.</div>';
            }
        }
        ?>

        <form action="cek_login.php" method="post">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" class="form_login" placeholder="Masukkan username..." required autocomplete="username">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form_login" placeholder="Masukkan password..." required autocomplete="current-password">

            <button type="submit" class="tombol_login">LOGIN</button>
        </form>

        <div class="info_akun">
            <strong>Akun Demo (dari database.sql):</strong>
            <ul>
                <li>Admin: <code>admin</code> / <code>admin123</code></li>
                <li>Pegawai: <code>pegawai</code> / <code>pegawai123</code></li>
                <li>Pengurus: <code>pengurus</code> / <code>pengurus123</code></li>
            </ul>
        </div>
    </div>
</body>
</html>
