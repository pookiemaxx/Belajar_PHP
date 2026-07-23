<?php

$nama = "Budi";

function sapa() {
    global $nama;
    return "Halo, " . $nama . "! Selamat datang di pemrograman PHP.";
}

echo sapa();