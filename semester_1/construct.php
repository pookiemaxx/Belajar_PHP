<?php

class robot {
    public $suara;
    public $berat;

    public function __construct() {
        echo "halo robot...";
    }

    public function setSuara($suara) {
        $this->suara = $suara;
    }

    public function getSuara() {
        return $this->suara;
    }
}

