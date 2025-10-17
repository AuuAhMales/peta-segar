<?php
/**
 * koneksi.php
 * Koneksi database untuk Peta Segar
 * Bisa dipakai di Railway atau localhost
 */

// Cek environment variable Railway
$mysql_url = getenv("MYSQL_URL");

if ($mysql_url) {
    // Railway
    $dbparts = parse_url($mysql_url);

    $hostname = $dbparts['host'];
    $username = $dbparts['user'];
    $password = $dbparts['pass'];
    $database = ltrim($dbparts['path'], '/'); // hapus '/'
    $port     = isset($dbparts['port']) ? $dbparts['port'] : 3306;

    $koneksi = new mysqli($hostname, $username, $password, $database, $port);
} else {
    // Lokal (XAMPP / WAMP / Laragon)
    $hostname = "localhost";
    $username = "root";
    $password = "";
    $database = "peta_segar";
    $port     = 3306;

    $koneksi = new mysqli($hostname, $username, $password, $database, $port);
}

// Cek koneksi
if ($koneksi->connect_error) {
    error_log("Koneksi database gagal: " . $koneksi->connect_error);
    die("Database tidak bisa diakses saat ini.");
}

// Set charset UTF-8 untuk mendukung karakter Indonesia
$koneksi->set_charset("utf8mb4");
?>
