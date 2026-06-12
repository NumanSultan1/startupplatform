<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $startupId = intval($_POST['startup_id']);
    
    // Verify owner
    $checkStmt = $conn->prepare("SELECT id FROM startups WHERE id = ? AND founder_id = ?");
    $checkStmt->bind_param("ii", $startupId, $userId);
    $checkStmt->execute();
    if ($checkStmt->get_result()->num_rows === 0) {
        $checkStmt->close();
        die("Permission denied.");
    }
    $checkStmt->close();

    $name = $_POST['name'];
    $tagline = $_POST['tagline'];
    $stage = $_POST['stage'];
    $type = $_POST['type'];
    $location = $_POST['location'];
    $description = $_POST['description'];

    $conn->begin_transaction();

    try {
        // 1. Update startup info
        $updateStmt = $conn->prepare("UPDATE startups SET name = ?, tagline = ?, stage = ?, type = ?, location = ?, description = ? WHERE id = ?");
        $updateStmt->bind_param("ssssssi", $name, $tagline, $stage, $type, $location, $description, $startupId);
        $updateStmt->execute();
        $updateStmt->close();

        // 2. Handle deleted roles
        if (!empty($_POST['deleted_role_ids'])) {
            $deletedIds = array_map('intval', explode(',', $_POST['deleted_role_ids']));
            
            // Delete applications associated with these roles first
            $appDeleteStmt = $conn->prepare("DELETE FROM applications WHERE startup_role_id = ?");
            foreach ($deletedIds as $delId) {
                if ($delId > 0) {
                    $appDeleteStmt->bind_param("i", $delId);
                    $appDeleteStmt->execute();
                }
            }
            $appDeleteStmt->close();

            // Delete roles
            $roleDeleteStmt = $conn->prepare("DELETE FROM startup_roles WHERE id = ? AND startup_id = ?");
            foreach ($deletedIds as $delId) {
                if ($delId > 0) {
                    $roleDeleteStmt->bind_param("ii", $delId, $startupId);
                    $roleDeleteStmt->execute();
                }
            }
            $roleDeleteStmt->close();
        }

        // 3. Handle roles (Create / Update)
        if (isset($_POST['roles'])) {
            $roleIds = $_POST['role_ids'];
            $roles = $_POST['roles'];
            $salaries = $_POST['salaries'];

            $insertStmt = $conn->prepare("INSERT INTO startup_roles (startup_id, role_name, salary_range, location_type) VALUES (?, ?, ?, 'Remote')");
            $editStmt = $conn->prepare("UPDATE startup_roles SET role_name = ?, salary_range = ? WHERE id = ? AND startup_id = ?");

            for ($i = 0; $i < count($roles); $i++) {
                if (empty($roles[$i])) continue;

                $roleName = $roles[$i];
                $salary = $salaries[$i];
                $roleIdVal = $roleIds[$i];

                if ($roleIdVal === 'new') {
                    // Insert new role
                    $insertStmt->bind_param("iss", $startupId, $roleName, $salary);
                    $insertStmt->execute();
                } else {
                    // Update existing role
                    $roleIdInt = intval($roleIdVal);
                    $editStmt->bind_param("ssii", $roleName, $salary, $roleIdInt, $startupId);
                    $editStmt->execute();
                }
            }
            
            $insertStmt->close();
            $editStmt->close();
        }

        $conn->commit();
        header("Location: ../pages/startup-details.php?id=" . $startupId);
    } catch (Exception $e) {
        $conn->rollback();
        die("Error updating startup: " . $e->getMessage());
    }
    exit();
}
?>
