<?php

class mobil {
    public $merek = "Mercedez Benz";
    public $jenis = "w124";
    public $topSpeed = "180 km/h";
}

$mobil1 = new mobil();
echo "Merek Mobil: " , $mobil1->merek;
echo "<br>";
echo "Type: " , $mobil1->jenis;
echo "<br>";
echo "Top Speed: " , $mobil1->topSpeed;
echo "<br>";
echo var_dump($mobil1);

?>