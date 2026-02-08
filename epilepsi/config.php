<?php
// config.php - Konfigurasi Database untuk Sistem Pakar Epilepsi

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sistempakarepilepsi');

// Membuat koneksi database
function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Cek koneksi
    if ($conn->connect_error) {
        die("Koneksi database gagal: " . $conn->connect_error);
    }
    
    // Set charset
    $conn->set_charset("utf8mb4");
    
    return $conn;
}

// Fungsi untuk menutup koneksi
function closeConnection($conn) {
    if ($conn) {
        $conn->close();
    }
}

// Fungsi untuk escape string (mencegah SQL injection)
function escapeString($conn, $string) {
    return $conn->real_escape_string($string);
}
?>