<?php

// Jangan panggil session_start kalau sudah dipanggil di index.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika belum login → redirect
if(!isset($_SESSION['tutor_id'])){
    header("Location: /sipandai/tutor/login");
    exit();
}

// ===== AUTO LOGOUT 5 MENIT =====
$timeout_duration = 600; // 10 menit

if (isset($_SESSION['LAST_ACTIVITY']) &&
    (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {

    session_unset();
    session_destroy();
    header("Location: /sipandai/tutor/login?timeout=1");
    exit();
}

// Update waktu aktivitas terakhir
$_SESSION['LAST_ACTIVITY'] = time();

// Set variabel tutor_id global
$tutor_id = $_SESSION['tutor_id'];
