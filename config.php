<?php
// config.php: koneksi database dan fungsi sederhana yang dipakai di beberapa halaman.
session_start();

$host = 'localhost';
$dbname = 'katalog_buah';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal. Periksa pengaturan di config.php.');
}

// Mengamankan teks sebelum ditampilkan ke HTML.
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Halaman admin hanya boleh dibuka jika session login tersedia.
function cekAdmin()
{
    if (empty($_SESSION['admin_login'])) {
        header('Location: login.php');
        exit;
    }
}
