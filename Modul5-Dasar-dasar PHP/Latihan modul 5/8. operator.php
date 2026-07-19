<?php
$umur = 18; 
$sudah_punya_sim = true; // Mengubah nilai false menjadi true

if ($umur >= 17 && $sudah_punya_sim) {
    echo "Anda boleh mengemudi.";
} else {
    echo "Anda tidak boleh mengemudi.";
}
?>