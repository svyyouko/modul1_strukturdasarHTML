<?php
include 'koneksi.php';

// Cek apakah ada data yang dikirimkan melalui metode POST (form disubmit)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_produk = $_POST['nama_produk'];
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];

    // Query untuk menyimpan data baru ke kolom tabel produk
    $sql = "INSERT INTO produk (nama_produk, harga, stok) VALUES ('$nama_produk', '$harga', '$stok')";

    if ($conn->query($sql) === TRUE) {
        // Pengalihan halaman (Redirect) kembali ke index.php jika sukses
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk Baru</title>
</head>
<body>
    <h2>Form Tambah Produk Baru</h2>
    <form action="tambah.php" method="post">
        <label>Nama Produk:</label><br>
        <input type="text" name="nama_produk" required placeholder="Contoh: Sepatu Running"><br><br>

        <label>Harga Produk (Rp):</label><br>
        <input type="number" name="harga" required placeholder="Contoh: 250000"><br><br>

        <label>Stok Awal:</label><br>
        <input type="number" name="stok" required placeholder="Contoh: 15"><br><br>

        <input type="submit" value="Simpan Produk">
        <a href="index.php">Batal</a>
    </form>
</body>
</html>