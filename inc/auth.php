<?php
// inc/auth.php
if (session_status() === PHP_SESSION_NONE) session_start();

// define safely so redeclare never happens
if (!function_exists('current_user')) {
    function current_user() {
        return $_SESSION['user'] ?? null;
    }
}
if (!function_exists('require_login')) {
    function require_login() {
        if (empty($_SESSION['user'])) {
            header('Location: /car_rental/login.php');
            exit;
        }
    }
}
if (!function_exists('require_admin')) {
    function require_admin() {
        if (empty($_SESSION['user']) || empty($_SESSION['user']['is_admin'])) {
            header('Location: /car_rental/login.php');
            exit;
        }
    }
}
