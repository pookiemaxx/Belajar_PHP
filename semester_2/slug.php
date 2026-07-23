<?php
$title = "Le4k P3t3r D3ng4n Mony3t Hut4n b4rb4r 3gp";

echo "Judul Asli: " . $title;
echo "<br><br>";

$arrayKata = explode(" ", $title);

echo "<b>Hasil explode():</b><br>";
print_r($arrayKata);

echo "<br><br>";

$arrayKecil = array_map('strtolower', $arrayKata);

echo "<b>Setelah strtolower():</b><br>";
print_r($arrayKecil);

echo "<br><br>";

$slug = implode("-", $arrayKecil);

echo "<b>Hasil implode():</b><br>";
echo $slug;