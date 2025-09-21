<?php
// php/contact.php - handle contact us form submissions
session_start();
require_once __DIR__ . '/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../assets/dashboard.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    header('Location: ../assets/dashboard.php?contact=error');
    exit;
}

// Create table if not exists (lightweight safety)
$conn->query("CREATE TABLE IF NOT EXISTS contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

$stmt = $conn->prepare('INSERT INTO contact_messages (user_id, name, email, message) VALUES (?, ?, ?, ?)');
if ($stmt) {
    $stmt->bind_param('isss', $userId, $name, $email, $message);
    if ($stmt->execute()) {
        $stmt->close();
        header('Location: ../assets/dashboard.php?contact=sent');
        exit;
    }
    $stmt->close();
}

header('Location: ../assets/dashboard.php?contact=error');
exit;
