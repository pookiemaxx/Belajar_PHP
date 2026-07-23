<?php

$a = 100;
$b = 175;

function perhitungan() {
    global $a,$b;
    $c = $a + $b;
    return $c;
}

echo "Hasil dari penjumlahan " . $a . " + " . $b . " adalah : " . perhitungan();