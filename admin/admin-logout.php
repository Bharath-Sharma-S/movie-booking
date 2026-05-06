<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// destroy session
session_unset();
session_destroy();

// ✅ redirect to main landing page
header("Location: ../index.php");
exit();
?>
