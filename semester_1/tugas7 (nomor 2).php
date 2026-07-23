<?php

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


echo "<h2> nilai XI RPL </h2>";
echo "<hr>";

echo "nama = " . $murid1["nama"] .  "<br>";
echo "nilai = " . $murid1["nilai"] . "<br>";
echo "status = " . $murid1["status"] . "<br><br>";

echo "nama = " . $murid2["nama"] . "<br>";
echo "nilai = " . $murid2["nilai"] . "<br>";
echo "status = " . $murid2["status"] . "<br><br>";