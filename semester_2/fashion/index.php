<?php
$theme = $_COOKIE['theme'] ?? 'light';
$lang  = $_COOKIE['lang'] ?? 'id';

$text = [
    "id" => [
        "title" => "Fashion Store",
        "mode" => "Mode Tampilan",
        "language" => "Bahasa",
        "save" => "Simpan Preferensi",
        "products" => "Daftar Produk",
        "recent" => "Produk Terakhir Dilihat",
        "no_recent" => "Belum ada produk yang dilihat.",
        "product" => "Produk"
    ],

    "en" => [
        "title" => "Fashion Store",
        "mode" => "Display Mode",
        "language" => "Language",
        "save" => "Save Preferences",
        "products" => "Product List",
        "recent" => "Recently Viewed",
        "no_recent" => "No viewed products yet.",
        "product" => "Product"
    ]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $text[$lang]['title']; ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="<?= $theme ?>">

<h2><?= $text[$lang]['title']; ?></h2>

<form action="save_pref.php" method="POST">

<label><?= $text[$lang]['mode']; ?></label>
<select name="theme">
    <option value="light" <?= $theme=="light"?"selected":"" ?>>Light</option>
    <option value="dark" <?= $theme=="dark"?"selected":"" ?>>Dark</option>
</select>

<br><br>

<label><?= $text[$lang]['language']; ?></label>
<select name="lang">
    <option value="id" <?= $lang=="id"?"selected":"" ?>>Indonesia</option>
    <option value="en" <?= $lang=="en"?"selected":"" ?>>English</option>
</select>

<br><br>

<button type="submit"><?= $text[$lang]['save']; ?></button>

</form>

<hr>

<h3><?= $text[$lang]['products']; ?></h3>

<ul>
    <li><a href="product.php?id=101"><?= $text[$lang]['product']; ?> 101</a></li>
    <li><a href="product.php?id=102"><?= $text[$lang]['product']; ?> 102</a></li>
    <li><a href="product.php?id=103"><?= $text[$lang]['product']; ?> 103</a></li>
</ul>

<hr>

<h3><?= $text[$lang]['recent']; ?></h3>

<?php

if(isset($_COOKIE['recent'])){

    $data = explode(",", $_COOKIE['recent']);

    echo "<ul>";

    foreach($data as $id){
        echo "<li>".$text[$lang]['product']." ".$id."</li>";
    }

    echo "</ul>";

}else{

    echo $text[$lang]['no_recent'];

}

?>

</body>
</html>