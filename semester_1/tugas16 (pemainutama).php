<?php

require_once 'tugas16 (pemain).php';

$pemain1 = new pemain("yashhh kinggg", 20);
$pemain2 = new pemain("yesss come onn sirrr", 15);

echo $pemain1->get_info() . "<br>";
echo $pemain2->get_info() . "<br>";

$pemain1->setSuara("ahhhh");
echo $pemain1->get_info() . "<br>";
