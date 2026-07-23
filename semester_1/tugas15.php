<?php

class luffy {
    public $nama = "Monkey D. Luffy";
    public $kekuatan = "Gomu Gomu no Mi";
    public $nyawa = 100;

    public function serang() {
        echo $this->nama . " menyerang dengan kekuatan " . $this->kekuatan;
    }

    public function cekStatus() {
        return $this->nama . " terkena serangan dan kehilangan 20 nyawa." . "<br>" . " Sisa nyawa: " . ($this->nyawa - 20) . " nyawa.";
    }

}

$luffy1 = new luffy();
$luffy1->serang();
echo "<br>";
echo $luffy1->cekStatus();
