<?php

class Ewallet extends Pembayaran {
    private $nomorHp;

    public function __construct($total, $noHp) {
        parent::__construct($total);
        $this->nomorHp = $noHp;
    }

    public function prosesTransaksi() {
        echo "Menghubungkan ke sperma dengan jalur serviks: " . $this->nomorHp . "<br>";
        echo "Status: sel telur berhasil di buahi sebesar Rp " . number_format($this->totalBayar,0,',','.') . "<br>";
    }
}