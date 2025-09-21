<?php
// php/register.php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $passwordRaw = $_POST['password'] ?? '';
    $role = trim($_POST['role'] ?? '');

    if ($name === '' || $email === '' || $passwordRaw === '' || ($role !== 'donor' && $role !== 'recipient')) {
        header("Location: ../assets/register.php?error=invalid_input");
        exit;
    }

    $password = password_hash($passwordRaw, PASSWORD_DEFAULT);

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->close();
            header("Location: ../assets/register.php?error=email_exists");
            exit;
        }
        $stmt->close();
    }

    // Insert user
    $stmt2 = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    if ($stmt2) {
        $stmt2->bind_param('ssss', $name, $email, $password, $role);
        if ($stmt2->execute()) {
            $stmt2->close();
            header("Location: ../assets/login.php?registered=success");
            exit;
        }
        $stmt2->close();
    }
    header("Location: ../assets/register.php?error=server_error");
    exit;
}
?>
