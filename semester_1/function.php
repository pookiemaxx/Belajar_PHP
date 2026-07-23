<?php

function bilanganhai() {
    echo "hai, " ; 
}

function bilanganNama ($nama) {
    echo "hai, " . $nama . '!<br/>';
}

function tambah ($a, $b) {
    $total = $a + $b;
    echo $total;
}

bilanganNama("nak kontol");