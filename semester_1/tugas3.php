<?php   

$buah = "durian";
$hargaBuah = 20000;
$jumlahBeli = 6;


$a = 1;
$totalHarga = 0;

while ($a <= $jumlahBeli) {
    $totalHarga += $hargaBuah;
    $a++;
}

echo "Total harga untuk membeli " . $jumlahBeli . " buah " . $buah . " adalah Rp " . $totalHarga . "<br>";