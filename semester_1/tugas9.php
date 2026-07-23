<?php

$harga = 200000;
$jumlah = 3;

function hitungHarga($harga, $jumlah) {
    $total = $harga * $jumlah * 0.1;
    return $total;
}

$total = hitungHarga($harga, $jumlah);



echo "Total Harga: " . $total . "<br>";


?>