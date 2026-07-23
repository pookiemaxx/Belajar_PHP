<?php

class robot {
    $suara = "ahh";
    $berat = 100;
}

public function get_suara($suara) {
    return $this->suara;
}

public function set_suara($suara) {
    $this->suara = $suara;
}

public function get_berat($berat) {
    return $this->berat;
}

public function set_berat($berat) {
    $this->berat = $berat;
}

$robot1 = new robot();
$robot1->set_suara("hmm");
echo $robot1->get_suara();