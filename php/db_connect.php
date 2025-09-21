<?php
// Database connection script for Blood Bank Management System

$host = 'localhost';
$db   = 'blood_bank';
$user = 'root'; // Change if your MySQL username is different
$pass = 'NewPassword123!';    // Change if your MySQL password is set

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
?>