<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);

    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if ($check->num_rows === 0) {
        echo "<script>alert('Email not found!'); window.location.href='../assets/forgot_password.html';</script>";
        exit;
    }

    $user = $check->fetch_assoc();
    $userId = $user['id'];
    $token = bin2hex(random_bytes(50));
    $expiry = date("Y-m-d H:i:s", strtotime('+1 hour'));

    $conn->query("INSERT INTO password_resets (user_id, token, expires_at) VALUES ('$userId', '$token', '$expiry')");

    $base = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
    $resetLink = $base . '/blood/php/reset_password.php?token=' . urlencode($token);

    $subject = "Password Reset Request";
    $message = "Hello,\n\nWe received a password reset request. Click the link below to reset your password:\n$resetLink\n\nThis link expires in 1 hour.";
    $headers = "From: no-reply@bloodbank.com";

    if (mail($email, $subject, $message, $headers)) {
        echo "<script>alert('Password reset link sent to your email.'); window.location.href='../assets/login.php';</script>";
    } else {
        echo "<script>alert('Failed to send email. Try again later.'); window.location.href='../assets/forgot_password.html';</script>";
    }
}
?>
