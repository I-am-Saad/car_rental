<?php
// inc/csrf.php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!function_exists('generate_csrf_token')) {
    function generate_csrf_token() {
        if (empty($_SESSION['csrf_tokens'])) $_SESSION['csrf_tokens'] = [];
        $token = bin2hex(random_bytes(24));
        $_SESSION['csrf_tokens'][$token] = time();
        // prune older tokens
        foreach ($_SESSION['csrf_tokens'] as $t => $ts) {
            if ($ts < time() - 3600) unset($_SESSION['csrf_tokens'][$t]);
        }
        return $token;
    }
}

if (!function_exists('verify_csrf_token')) {
    function verify_csrf_token($token) {
        if (empty($token) || empty($_SESSION['csrf_tokens'][$token])) return false;
        unset($_SESSION['csrf_tokens'][$token]); // single-use
        return true;
    }
}
