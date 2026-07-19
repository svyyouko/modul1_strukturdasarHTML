<?php
include 'koneksi.php';

// Validasi keamanan: Pastikan parameter ID tersedia di URL atau form
if (!isset($_GET['id']) && !isset($_POST['id_produk'])) {
    die("Error: ID Produk tidak ditemukan.");
}

// 1. LOGIKA UPDATE DATA (Dijalankan jika tombol 'Update Produk' diklik)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_produk   = $_POST['id_produk'];
    $nama_produk = $_POST['nama_produk'];
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];

    $sql = "UPDATE produk 
            SET nama_produk='$nama_produk', harga='$harga', stok='$stok' 
            WHERE id_produk=$id_produk";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

// 2. LOGIKA MENGAMBIL DATA LAMA (Dijalankan saat halaman pertama kali dibuka via tombol Edit)
$id = $_GET['id'];
$sql_select = "SELECT * FROM produk WHERE id_produk=$id";
$result = $conn->query($sql_select);
$row = $result->fetch_assoc();

// Jika ID yang dimasukkan di URL tidak ada di database
if (!$row) {
    die("Data produk tidak ditemukan di dalam database!");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Produk</title>
</head>
<body>
    <h2>Form Edit Data Produk</h2>
    <form action="edit.php?id=<?php echo $row['id_produk']; ?>" method="post">
        <!-- Input hidden berfungsi membawa ID produk secara tersembunyi untuk proses UPDATE -->
        <input type="hidden" name="id_produk" value="<?php echo $row['id_produk']; ?>">

        <label>Nama Produk:</label><br>
        <input type="text" name="nama_produk" value="<?php echo $row['nama_produk']; ?>" required><br><br>

        <label>Harga Produk (Rp):</label><br>
        <input type="number" name="harga" value="<?php echo $row['harga']; ?>" required><br><br>

        <label>Stok Produk:</label><br>
        <input type="number" name="stok" value="<?php echo $row['stok']; ?>" required><br><br>

        <input type="submit" value="Update Produk">
        <a href="index.php">Batal</a>
    </form>
</body>
</html>