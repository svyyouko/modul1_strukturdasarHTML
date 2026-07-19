<?php
// 1. Membuat indexed array daftar nama teman
$daftar_teman = ["Arif", "Artha", "Delvi", "Hesti", "Rahma"];

echo "Daftar Teman Sekelas:<br>";
echo "<ul>";

// 2. Menggunakan foreach untuk menampilkan setiap nama
foreach ($daftar_teman as $nama) {
    echo "<li>$nama</li>";
}

echo "</ul>";
?>