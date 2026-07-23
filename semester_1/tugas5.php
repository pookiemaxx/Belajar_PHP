<?php

$namabuah = ["apel", "mangga", "pisang", "jeruk", "semangka"];

echo "<h3>Bagian A</h3>";
for ($i = 0; $i < count($namabuah); $i++) {
    echo "buah ke-$i adalah " . $namabuah[$i] . "<br>";
}   

echo "<h3>Bagian B</h3>";
foreach ($namabuah as $key => $value) {
    echo "buah ke-$key adalah " . $value . "<br>";
}