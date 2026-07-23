<?php

$username = "admin";
$password = "12345";

$inputUsername = "admin";
$inputPassword = "12341";

do {
    if ($inputUsername == $username && $inputPassword == $password) {
        echo "Login berhasil! Selamat datang, " . $username . ".<br>";
        break;
    } else {
        echo "Login gagal! Silakan coba lagi.<br>";
        break;
    }
} while (true);