<?php

$NamaBuah = "Apel";
$jumlahBeli = 3;
$harga = 0;

switch ($NamaBuah) {
    case "Apel":
        $harga = 5000;
        break;
    case "jeruk":
        $harga = 7000;
        break;
    case "mangga":
        $harga = 6000;
        break;
    default:
        $harga = 0;
        break;
}

$total = $harga * $jumlahBeli;

echo "Nama buah: " . $NamaBuah . "<br>";
echo "Jumlah Beli: " . $jumlahBeli . "<br>";
echo "Total Harga: Rp " . $total . "<br>";