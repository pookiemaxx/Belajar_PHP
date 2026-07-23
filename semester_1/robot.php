<?php

require_once 'construct.php';

$robot1 = new robot();
$robot2 = new robot();

$robot1->set_suara("hmm");
$robot1->set_suara("ahhh");
echo "bunyinya ". $robot1->get_suara() . "<br>";

$robot2->set_suara("hmmm");
echo "bunyinya ". $robot2->get_suara() . "<br>";