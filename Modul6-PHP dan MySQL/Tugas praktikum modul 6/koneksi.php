<?php
$host     = "localhost";
$username = "root";       // Sesuaikan dengan username database Anda (default XAMPP: root)
$password = "";           // Sesuaikan jika database memiliki password (default XAMPP: kosong)
$database = "db_toko";    // Nama database yang telah dibuat

// Membuat koneksi MySQLi
$conn = new mysqli($host, $username, $password, $database);

// Memeriksa apakah koneksi berhasil
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>