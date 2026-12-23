<?php
/*
 * Full Name: [Nurin Rahwani binti Hasran]
 * Student Reg. Number: [18DIT25F1024]
 * Class: [DIT4B]
 * Track & Group: [SW4_G1]
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

ini_set('session.use_strict_mode', '1');

if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}
