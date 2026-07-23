<?php

class robot {
    public $suara = "hadooohhhhhhhhhhhh";
    public $berat = 120;

    public function bersuara () {
        echo "suara robot: " . $this->suara;
    }

    public function berat () {
        echo "berat robot: " . $this->berat . " kg";
    }
}
    $robot1 = new robot();
    $robot1->bersuara();
    echo "<br>";
    echo $robot1->berat();
