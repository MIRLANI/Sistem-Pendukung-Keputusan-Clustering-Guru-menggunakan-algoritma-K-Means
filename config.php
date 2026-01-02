<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'spk_clustering');
define('DB_USER', 'root');
define('DB_PASS', '');

// Konfigurasi Aplikasi
define('APP_NAME', 'Sistem Pendukung Keputusan Clustering Guru');
define('APP_SCHOOL', 'SMKN 8 Buton');

// Koneksi PDO
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Start session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}