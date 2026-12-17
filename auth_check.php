<?php
/**
 * Memastikan user sudah login dan memiliki level akses yang sesuai.
 *
 * @param string $required_level Level yang diizinkan mengakses halaman.
 * @return void
 */
function require_level(string $required_level): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['username']) || empty($_SESSION['level'])) {
        header("Location: index.php?pesan=belum_login");
        exit;
    }

    if ($_SESSION['level'] !== $required_level) {
        $redirectMap = [
            'admin'    => 'halaman_admin.php',
            'pegawai'  => 'halaman_pegawai.php',
            'pengurus' => 'halaman_pengurus.php',
        ];
        $target = $redirectMap[$_SESSION['level']] ?? 'index.php?pesan=gagal';
        header("Location: " . $target);
        exit;
    }
}
