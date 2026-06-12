<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $startupId = isset($_POST['startup_id']) ? intval($_POST['startup_id']) : 0;

    // Verify owner
    $checkStmt = $conn->prepare("SELECT id FROM startups WHERE id = ? AND founder_id = ?");
    $checkStmt->bind_param("ii", $startupId, $userId);
    $checkStmt->execute();
    if ($checkStmt->get_result()->num_rows === 0) {
        $checkStmt->close();
        echo json_encode(['success' => false, 'message' => 'Permission denied.']);
        exit();
    }
    $checkStmt->close();

    $conn->begin_transaction();

    try {
        // 1. Delete associated applications
        $appStmt = $conn->prepare("DELETE FROM applications WHERE startup_id = ?");
        $appStmt->bind_param("i", $startupId);
        $appStmt->execute();
        $appStmt->close();

        // 2. Delete associated roles
        $roleStmt = $conn->prepare("DELETE FROM startup_roles WHERE startup_id = ?");
        $roleStmt->bind_param("i", $startupId);
        $roleStmt->execute();
        $roleStmt->close();

        // 3. Delete startup itself
        $startupStmt = $conn->prepare("DELETE FROM startups WHERE id = ?");
        $startupStmt->bind_param("i", $startupId);
        $startupStmt->execute();
        $startupStmt->close();

        $conn->commit();
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
    exit();
}
?>
