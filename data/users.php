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

return [

    'student1@example.com' => [
        'name' => 'Student One',
        'password' => password_hash(
            'Court123!',
            PASSWORD_DEFAULT
        )
    ],

    'student2@example.com' => [
        'name' => 'Student Two',
        'password' => password_hash(
            'Book123!',
            PASSWORD_DEFAULT
        )
    ],

    'student3@example.com' => [
        'name' => 'Student Three',
        'password' => password_hash(
            'Sport123!',
            PASSWORD_DEFAULT
        )
    ]

];
