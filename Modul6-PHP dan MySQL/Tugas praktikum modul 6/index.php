<?php
// Memanggil file koneksi
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Data Produk - Toko Online</title>
</head>
<body>
    <h2>Daftar Produk Toko Online</h2>
    <a href="tambah.php"> + Tambah Produk Baru</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr bgcolor="#f2f2f2">
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Harga (Rp)</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query untuk mengambil semua data produk, diurutkan dari yang terbaru
            $sql = "SELECT * FROM produk ORDER BY id_produk DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["id_produk"] . "</td>";
                    echo "<td>" . $row["nama_produk"] . "</td>";
                    // Memformat angka harga agar memiliki titik sebagai pemisah ribuan
                    echo "<td>Rp " . number_format($row["harga"], 0, ',', '.') . "</td>";
                    echo "<td>" . $row["stok"] . " unit</td>";
                    echo "<td>
                            <a href='edit.php?id=" . $row["id_produk"] . "'>Edit</a> | 
                            <a href='hapus.php?id=" . $row["id_produk"] . "' onclick='return confirm(\"Apakah Anda yakin ingin menghapus produk ini?\")'>Hapus</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' align='center'>Belum ada data produk di dalam toko.</td></tr>";
            }

            $conn->close();
            ?>
        </tbody>
    </table>
</body>
</html>