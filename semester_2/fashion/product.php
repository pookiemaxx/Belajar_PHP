<?php

$id = $_GET['id'];

$recent = [];

if(isset($_COOKIE['recent'])){

$recent = explode(",",$_COOKIE['recent']);

}

if(($key = array_search($id,$recent)) !== false){

unset($recent[$key]);

}

array_unshift($recent,$id);

$recent = array_slice($recent,0,5);

setcookie("recent",implode(",",$recent),time()+60*60*24*30);

?>

<!DOCTYPE html>

<html>

<head>

<title>Produk</title>

</head>

<body>

<h2>Detail Produk <?= $id ?></h2>

<p>Ini adalah halaman produk <?= $id ?></p>

<a href="index.php">Kembali</a>

</body>

</html>