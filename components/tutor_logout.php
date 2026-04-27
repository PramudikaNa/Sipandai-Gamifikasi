<?php
session_start();
session_unset();
session_destroy();

// redirect ke home (guest view)
header('Location: /sipandai/tutor/login');
exit();
?>