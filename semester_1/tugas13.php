<?php


$hargaProduk = 5000;
$biayaKirim = 2000;
$pajak = 500;

function hitungTotalHarga () {
    global $hargaProduk, $biayaKirim, $pajak;
    $total = $hargaProduk + $biayaKirim + $pajak;
    return $total;
}

echo "Total harga yang harus dibayar : " . hitungTotalHarga();