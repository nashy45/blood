<?php
// index.php - simple router
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: assets/dashboard.php');
} else {
    header('Location: assets/login.php');
}
exit;
