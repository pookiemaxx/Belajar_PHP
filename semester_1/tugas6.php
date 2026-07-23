<?php

$murid1 = [
    "nama" => "Andi",
    "nilai" => 80
];

$murid2 = [
    "nama" => "Budi",
    "nilai" => 93
];

$murid3 = [
    "nama" => "Sarah",
    "nilai" => 75
];

$kkm = 80;


if ($murid1["nilai"] >= $kkm) {
    $murid1["status"] = "Lulus";
} else {
    $murid1["status"] = "Tidak Lulus";
}

if ($murid2["nilai"] >= $kkm) {
    $murid2["status"] = "Lulus";
} else {
    $murid2["status"] = "Tidak Lulus";
}

if ($murid3["nilai"] >= $kkm) {
    $murid3["status"] = "Lulus";
} else {
    $murid3["status"] = "Tidak Lulus";
}

echo "<h2>Nilai Murid XI IPA 2</h2>";


echo "Nama: " . $murid1["nama"] . "<br>";
echo "Nilai: " . $murid1["nilai"] . "<br>";
echo "Status: " . $murid1["status"] . "<br><br>";

echo "Nama: " . $murid2["nama"] . "<br>";
echo "Nilai: " . $murid2["nilai"] . "<br>";
echo "Status: " . $murid2["status"] . "<br><br>";

echo "Nama: " . $murid3["nama"] . "<br>";
echo "Nilai: " . $murid3["nilai"] . "<br>";
echo "Status: " . $murid3["status"] . "<br>";


