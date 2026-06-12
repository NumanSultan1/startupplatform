<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];

    // Select user columns
    $stmt = $conn->prepare("SELECT `id`, `name`, `email`, `password`, `role` FROM `users` WHERE LOWER(`email`) = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $storedHash = $user['password'];

        if (password_verify($password, $storedHash)) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            header("Location: ../pages/dashboard.php");
            exit();
        } else {
            $_SESSION['error'] = "Security Mismatch.";
        }
    } else {
        $_SESSION['error'] = "Account not found.";
    }
    
    $stmt->close();
    header("Location: login.php");
    exit();
}
