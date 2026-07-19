<?php
// Mendefinisikan fungsi sapa dengan dua parameter
function sapa($nama, $waktu) {
    echo "Selamat $waktu, $nama!";
}

// Memanggil fungsi dengan mengirimkan nilai (argumen)
sapa("Budi", "Pagi");
echo "<br>";
sapa("Siti", "Siang");
?>