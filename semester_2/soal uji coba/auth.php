<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['users_db'])) {
    $_SESSION['users_db'] = [];
}


function &get_users_db() {
    return $_SESSION['users_db'];
}


if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
    $cookieParts = explode(':', $_COOKIE['remember_me']);
    
    if (count($cookieParts) === 2) {
        $selector = $cookieParts[0];
        $validator = $cookieParts[1];

        $users = &get_users_db();
        foreach ($users as $user) {
            if (isset($user['selector']) && $user['selector'] === $selector) {
                if (isset($user['remember_token']) && hash_equals($user['remember_token'], hash('sha256', $validator))) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    break;
                }
            }
        }
    }
}


function check_auth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}
