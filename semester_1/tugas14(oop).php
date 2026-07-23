<?php

class nitro{
    public $merek = "Nitro v15";
    public $warna = "hitam";

}

$laptop_saya = new nitro();
echo "merek laptop saya: " . $laptop_saya->merek;
echo "<br>";
echo "warna laptop saya: " . $laptop_saya->warna;