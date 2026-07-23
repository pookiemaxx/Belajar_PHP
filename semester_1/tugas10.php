<?php

$nilai=75;
$kehadiran=80;
$sertifikat=false;

if ( $nilai >= 80 && $kehadiran == 75 || $sertifikat) {
    echo "Lulus dengan predikat sangat baik";
} else {
    echo "Tidak lulus";
}