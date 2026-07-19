<?php
// Anda dapat mengubah huruf di dalam tanda kutip ini ("S", "L", "XL", dll) untuk melihat hasil yang berbeda
$ukuran_baju = "M"; 

switch ($ukuran_baju) {
    case "S":
        echo "Anda memilih ukuran <strong>Small (Kecil)</strong>. Cocok untuk lingkar dada 88-92 cm.";
        break;
    case "M":
        echo "Anda memilih ukuran <strong>Medium (Sedang)</strong>. Cocok untuk lingkar dada 96-100 cm.";
        break;
    case "L":
        echo "Anda memilih ukuran <strong>Large (Besar)</strong>. Cocok untuk lingkar dada 104-108 cm.";
        break;
    case "XL":
        echo "Anda memilih ukuran <strong>Extra Large (Sangat Besar)</strong>. Cocok untuk lingkar dada 112-116 cm.";
        break;
    default:
        echo "Mohon maaf, ukuran baju yang Anda masukkan tidak terdaftar di sistem kami.";
        break;
}
?>