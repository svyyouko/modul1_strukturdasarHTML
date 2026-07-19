<?php
include 'koneksi.php';

// Validasi pengamanan agar tidak terjadi error jika file dibuka tanpa ID
if (!isset($_GET['id'])) {
    die("Error: ID Produk tidak ditemukan untuk dihapus.");
}

// Mengambil nilai ID dari parameter URL (?id=...)
$id = $_GET['id'];

// Query untuk menghapus data secara permanen berdasarkan ID
$sql = "DELETE FROM produk WHERE id_produk=$id";

if ($conn->query($sql) === TRUE) {
    // Kembali ke halaman utama setelah berhasil menghapus
    header("Location: index.php");
    exit();
} else {
    echo "Error deleting record: " . $conn->error;
}

// Menutup koneksi database
$conn->close();
?>