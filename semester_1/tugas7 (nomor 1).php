<?php

$panjang = 10;
$Lebar = 5;

$LuasPersegiPanjang = $panjang * $Lebar;


echo "<h2> 1. Luas Persegi Panjang </h2>";
echo "Panjang = " . $panjang . "<br>";
echo "Lebar = " . $Lebar . "<br>";
echo "L = P x l <br>";
echo "L = " . $panjang . " x " . $Lebar . " = " . $LuasPersegiPanjang . "<br><br>";

$murid1 = [
    "nama" => "andi",
    "nilai" => 83
];

$murid2 = [
    "nama" => "JOKO",
    "nilai" => 93
];
    
$kkm = 80;

if ($murid1["nilai"] >= $kkm) {
    $murid1["status"] = "lulus";
} else {
    $murid1["status"] = "tidak lulus";
}

if ($murid2["nilai"] >= $kkm) {
    $murid2["status"] = "lulus";
} else {
    $murid2["status"] = "tidak lulus";
}


echo "<h2> 2. nilai XI RPL </h2>";
echo "<hr>";

echo "nama = " . $murid1["nama"] .  "<br>";
echo "nilai = " . $murid1["nilai"] . "<br>";
echo "status = " . $murid1["status"] . "<br><br>";

echo "nama = " . $murid2["nama"] . "<br>";
echo "nilai = " . $murid2["nilai"] . "<br>";
echo "status = " . $murid2["status"] . "<br><br>";

echo "<h2> menampilkan angka 1-10 </h2>";
echo "<hr>"
for ($i = 1; $i <= 10; $i++) {
    echo $i . "<br>";

};

