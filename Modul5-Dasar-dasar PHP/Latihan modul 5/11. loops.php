<?php
// 1. Membuat array yang berisi daftar metode pembayaran digital
$metode_pembayaran = ["QRIS", "OVO", "DANA", "Transfer Bank"];

echo "Metode Pembayaran yang Tersedia:<br>";
echo "<ul>"; // Membuka tag list HTML agar tampilan lebih rapi

// 2. Menggunakan perulangan foreach untuk mengekstrak setiap elemen
foreach ($metode_pembayaran as $pembayaran) {
    echo "<li>$pembayaran</li>";
}

echo "</ul>"; // Menutup tag list HTML
?>