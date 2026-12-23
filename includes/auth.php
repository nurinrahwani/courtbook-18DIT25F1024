<?php
/*
 * Full Name: Nurin Rahwani binti Hasran
 * Student Reg. Number: 18DIT25F1024
 * Class: DIT4B
 * Track & Group: SW4_G1
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

// Check session timeout
if (
    isset($_SESSION['logged_in']) &&
    isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity'] > 600)
) {

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {

        $params = session_get_cookie_params();

        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }

    session_destroy();

    header('Location: login.php?status=timeout');
    exit;
}

// Check login status
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {

    header('Location: login.php');
    exit;
}

// Update activity time
$_SESSION['last_activity'] = time();
