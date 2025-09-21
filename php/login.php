<?php
// php/login.php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        header('Location: ../assets/login.php?error=invalid');
        exit;
    }

    $stmt = $conn->prepare('SELECT id, name, role, password FROM users WHERE email = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = (int)$row['id'];
                $_SESSION['role'] = $row['role'];
                $_SESSION['name'] = $row['name'];
                $stmt->close();
                header('Location: ../assets/dashboard.php');
                exit;
            }
        }
        $stmt->close();
    }
    header('Location: ../assets/login.php?error=invalid');
    exit;
}
?>