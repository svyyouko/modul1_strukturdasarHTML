<?php
// Anda dapat mengubah nilai variabel ini untuk menguji berbagai kondisi
$angka = -5;

if ($angka > 0) {
    echo "Angka $angka adalah bilangan <strong>positif</strong>.";
} elseif ($angka < 0) {
    echo "Angka $angka adalah bilangan <strong>negatif</strong>.";
} else {
    echo "Angka tersebut adalah <strong>nol</strong>.";
}
?>