<?php
// Pengaturan Database
$host = 'localhost';
$dbname = 'db_masjid_nashruddin';
$username = 'root'; // Default XAMPP
$password = '070778rafx_$1000';     // Default XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Set error mode ke exception agar mudah di-debug
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Jika koneksi gagal
    die("Koneksi Database Gagal: " . $e->getMessage());
}
?>