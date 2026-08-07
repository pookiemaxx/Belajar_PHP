=<?php
$theme = $_POST['theme'];
$lang = $_POST['lang'];

setcookie("theme", $theme, time() + (86400 * 30), "/");
setcookie("lang", $lang, time() + (86400 * 30), "/");

header("Location: index.php");
exit;
?>