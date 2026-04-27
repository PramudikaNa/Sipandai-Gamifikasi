<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// cek login
if(!isset($_SESSION['user_id'])){
    header('Location: login');
    exit();
}

// ===== AUTO LOGOUT 5 MENIT =====
$timeout_duration = 600; // 10 menit dalam detik

if (isset($_SESSION['LAST_ACTIVITY']) && 
   (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
    
    session_unset();
    session_destroy();
    header("Location: login?timeout=1");
    exit();
}

// update waktu aktivitas terakhir
$_SESSION['LAST_ACTIVITY'] = time();

// set variabel user_id global
$user_id = $_SESSION['user_id'];
?>