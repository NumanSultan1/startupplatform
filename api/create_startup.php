<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $name = $_POST['name'];
    $tagline = $_POST['tagline'];
    $description = $_POST['description'];
    $stage = $_POST['stage'];
    $type = $_POST['type'];

    $conn->begin_transaction();

    try {
        $stmt = $conn->prepare("INSERT INTO startups (name, tagline, description, stage, type, founder_id, hiring_progress) VALUES (?, ?, ?, ?, ?, ?, 0)");
        $stmt->bind_param("sssssi", $name, $tagline, $description, $stage, $type, $userId);
        $stmt->execute();
        $startupId = $stmt->insert_id;
        $stmt->close();

        // Insert Roles
        if (isset($_POST['roles'])) {
            $roles = $_POST['roles'];
            $salaries = $_POST['salaries'];
            
            $roleStmt = $conn->prepare("INSERT INTO startup_roles (startup_id, role_name, salary_range, location_type) VALUES (?, ?, ?, 'Remote')");
            
            for ($i = 0; $i < count($roles); $i++) {
                if (!empty($roles[$i])) {
                    $roleName = $roles[$i];
                    $salary = $salaries[$i];
                    $roleStmt->bind_param("iss", $startupId, $roleName, $salary);
                    $roleStmt->execute();
                }
            }
            $roleStmt->close();
        }

        $conn->commit();
        header("Location: ../pages/dashboard.php");
    } catch (Exception $e) {
        $conn->rollback();
        echo "Error creating startup: " . $e->getMessage();
    }
    exit();
}
