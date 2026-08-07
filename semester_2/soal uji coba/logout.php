<?php
// logout.php
require_once 'auth.php';

if (isset($_SESSION['user_id'])) {
    $users = &get_users_db();
    if (isset($users[$_SESSION['user_id']])) {
        $users[$_SESSION['user_id']]['selector'] = null;
        $users[$_SESSION['user_id']]['remember_token'] = null;
    }
}

// Hapus variabel login saja (pertahankan db pengguna temporer di session)
unset($_SESSION['user_id']);
unset($_SESSION['username']);
unset($_SESSION['email']);

// Hapus Cookie Remember Me
if (isset($_COOKIE['remember_me'])) {
    setcookie('remember_me', '', time() - 3600, '/');
}

header("Location: login.php");
exit();