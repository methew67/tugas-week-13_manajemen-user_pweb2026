<?php
session_start();
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    header("Location: index.php?pesan=gagal");
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT id, nama, username, password, level FROM user WHERE username = ? LIMIT 1");
if (!$stmt) {
    die("Query gagal disiapkan: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

$isValidPassword = false;
if ($data) {
    $storedHash = $data['password'];
    if (password_verify($password, $storedHash)) {
        $isValidPassword = true;
    } elseif (strlen($storedHash) === 64 && hash_equals($storedHash, hash('sha256', $password))) {
        $isValidPassword = true;
    }
}

if (!$isValidPassword) {
    header("Location: index.php?pesan=gagal");
    exit;
}

session_regenerate_id(true);
$_SESSION['id']       = $data['id'];
$_SESSION['nama']     = $data['nama'];
$_SESSION['username'] = $data['username'];
$_SESSION['level']    = $data['level'];

$redirectMap = [
    'admin'    => 'halaman_admin.php',
    'pegawai'  => 'halaman_pegawai.php',
    'pengurus' => 'halaman_pengurus.php',
];

if (isset($redirectMap[$data['level']])) {
    header("Location: " . $redirectMap[$data['level']]);
    exit;
}

session_unset();
session_destroy();
header("Location: index.php?pesan=gagal");
exit;
