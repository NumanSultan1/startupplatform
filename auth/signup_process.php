<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];
    $role = $_POST['role'];

    // 1. Email format validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email format. Please enter a valid email address.";
        header("Location: signup.php");
        exit();
    }

    // 2. Check if email already exists beforehand
    $stmtCheck = $conn->prepare("SELECT id FROM users WHERE LOWER(email) = ?");
    $stmtCheck->bind_param("s", $email);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();
    if ($resultCheck->num_rows > 0) {
        $_SESSION['error'] = "An account with this email address is already registered.";
        $stmtCheck->close();
        header("Location: signup.php");
        exit();
    }
    $stmtCheck->close();

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Use lowercase column names for database
    $sql = "INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $email, $hashedPassword, $role);
    
    if ($stmt->execute()) {
        $_SESSION['user_id'] = $stmt->insert_id;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_role'] = $role;
        header("Location: ../pages/dashboard.php");
    } else {
        $_SESSION['error'] = "Registration failed: " . $stmt->error;
        header("Location: signup.php");
    }
    $stmt->close();
    exit();
}
?>
