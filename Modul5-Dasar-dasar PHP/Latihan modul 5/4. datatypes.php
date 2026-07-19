<?php
// 1. String (Teks)
$nama_layanan = "Optimasi SEO Website";

// 2. Integer (Bilangan Bulat)
$jumlah_klien = 25;

// 3. Float (Desimal/Pecahan)
$rating_layanan = 4.8;

// 4. Boolean (Benar/Salah)
$status_tersedia = true;

// 5. Array (Kumpulan Data dalam satu variabel)
$fitur_layanan = ["Riset Keyword", "Backlink", "Audit Konten"];

// 6. NULL (Variabel tanpa nilai)
$bonus_tambahan = NULL;

// Menampilkan hasil inspeksi variabel menggunakan var_dump()
echo "Hasil Inspeksi Tipe Data dan Nilai:<br><br>";

var_dump($nama_layanan);
echo "<br>";

var_dump($jumlah_klien);
echo "<br>";

var_dump($rating_layanan);
echo "<br>";

var_dump($status_tersedia);
echo "<br>";

var_dump($fitur_layanan);
echo "<br>";

var_dump($bonus_tambahan);
?>