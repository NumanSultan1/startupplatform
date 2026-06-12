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
    $roleId = intval($_POST['role_id']);
    $startupId = intval($_POST['startup_id']);

    // Check if already applied using Prepared Statement
    $stmt = $conn->prepare("SELECT id FROM applications WHERE user_id = ? AND startup_role_id = ?");
    $stmt->bind_param("ii", $userId, $roleId);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Already applied to this role.']);
        exit();
    }
    $stmt->close();

    // Insert application
    $stmt = $conn->prepare("INSERT INTO applications (user_id, startup_id, startup_role_id, status) VALUES (?, ?, ?, 'Under Review')");
    $stmt->bind_param("iii", $userId, $startupId, $roleId);
    
    if ($stmt->execute()) {
        $stmt->close();
        
        // Fetch startup owner (founder_id)
        $stmtFounder = $conn->prepare("SELECT founder_id, name FROM startups WHERE id = ?");
        $stmtFounder->bind_param("i", $startupId);
        $stmtFounder->execute();
        $startupData = $stmtFounder->get_result()->fetch_assoc();
        $stmtFounder->close();
        
        $founderId = $startupData['founder_id'] ?? null;
        $startupName = $startupData['name'] ?? 'your startup';

        // Create notification for applicant
        $msg = "Your application to " . $startupName . " was submitted successfully.";
        $stmtNotif = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'primary')");
        $stmtNotif->bind_param("is", $userId, $msg);
        $stmtNotif->execute();
        $stmtNotif->close();

        // Create notification for startup founder
        if ($founderId && intval($founderId) !== intval($userId)) {
            $founderMsg = "A new candidate has applied to your startup (" . $startupName . "). Review them in Manage Talent.";
            $stmtFounderNotif = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'primary')");
            $stmtFounderNotif->bind_param("is", $founderId, $founderMsg);
            $stmtFounderNotif->execute();
            $stmtFounderNotif->close();
        }
        
        echo json_encode(['success' => true, 'message' => 'Application submitted!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error.']);
    }
    exit();
}
