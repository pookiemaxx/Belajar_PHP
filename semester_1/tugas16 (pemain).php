<?php
class pemain {
public $suara;
public $berat;

public function __construct() {
    echo "halo pemain...";
}

public function setSuara($suara) {
    $this->suara = $suara;
}

public function get_info() {
    return "suaranya: " . $this->suara; . ", beratnya: " . $this->berat;
}
}
