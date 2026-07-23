<?php

abstract class Pembayaran {
    protected $totalBayar;


    public function __construct($total) {
        $this->totalBayar = $total;
    }

    public function tampilkanNota() {
        echo "Total memek yang harus dientot: Rp. " . number_Format($this->totalBayar, 0, ',', '.') . "<br>";
    }

    abstract public function prosesTransaksi();
}