<?php

$hargaBarang = 150000;
$persenPajak = 0.1; 

function hitungTotalHarga($hargaBarang, $persenPajak) {
    $totalPajak = $hargaBarang * $persenPajak;
    $totalHarga = $hargaBarang + ($hargaBarang * $persenPajak);
    return $totalHarga;
}

echo "Total Harga setelah pajak: " . "Rp". hitungTotalHarga($hargaBarang, $persenPajak) . "<br>";
echo "Pajak yang dikenakan: " . "Rp". ($hargaBarang * $persenPajak) . "<br>";
