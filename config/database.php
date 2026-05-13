<?php
// Konfigurasi database bawaan XAMPP
$host = "localhost";
$username = "root";      // Username default XAMPP
$password = "";          // Password default XAMPP (kosongkan saja)
$database = "tugas_1_db"; // Nama database yang kita buat di CMD tadi

// Membuat koneksi ke database menggunakan PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Membuat koneksi ke database menggunakan mysqli (untuk backward compatibility)
$koneksi = mysqli_connect($host, $username, $password, $database);

// Mengecek apakah koneksi berhasil
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
