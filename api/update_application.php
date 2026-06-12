<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appId = intval($_POST['app_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $founderId = $_SESSION['user_id'];

    // Verify the founder owns the startup for this application
    $stmt = $conn->prepare("
        SELECT a.id, a.user_id, a.startup_role_id 
        FROM applications a 
        JOIN startups s ON a.startup_id = s.id 
        WHERE a.id = ? AND s.founder_id = ?
    ");
    $stmt->bind_param("ii", $appId, $founderId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Permission denied.']);
        exit();
    }
    
    $application = $result->fetch_assoc();
    $applicantId = $application['user_id'];
    $roleId = $application['startup_role_id'];
    $stmt->close();

    if ($status === 'Accepted') {
        // 1. Check if this applicant is already accepted in any role in the system
        $stmtCheckUser = $conn->prepare("SELECT id FROM applications WHERE user_id = ? AND status = 'Accepted'");
        $stmtCheckUser->bind_param("i", $applicantId);
        $stmtCheckUser->execute();
        if ($stmtCheckUser->get_result()->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'This candidate is already accepted in another role.']);
            $stmtCheckUser->close();
            exit();
        }
        $stmtCheckUser->close();

        // 2. Check if this role is already filled by an accepted application
        $stmtCheckRole = $conn->prepare("SELECT id FROM applications WHERE startup_role_id = ? AND status = 'Accepted'");
        $stmtCheckRole->bind_param("i", $roleId);
        $stmtCheckRole->execute();
        if ($stmtCheckRole->get_result()->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'This role is already filled.']);
            $stmtCheckRole->close();
            exit();
        }
        $stmtCheckRole->close();
    }

    // Update the application status
    $updateStmt = $conn->prepare("UPDATE applications SET status = ? WHERE id = ?");
    $updateStmt->bind_param("si", $status, $appId);
    
    if ($updateStmt->execute()) {
        $updateStmt->close();

        if ($status === 'Accepted') {
            // Auto-reject all other applications for the same candidate
            $stmtRejectUser = $conn->prepare("UPDATE applications SET status = 'Rejected' WHERE user_id = ? AND id != ?");
            $stmtRejectUser->bind_param("ii", $applicantId, $appId);
            $stmtRejectUser->execute();
            $stmtRejectUser->close();

            // Auto-reject all other applications for the same role
            $stmtRejectRole = $conn->prepare("UPDATE applications SET status = 'Rejected' WHERE startup_role_id = ? AND id != ?");
            $stmtRejectRole->bind_param("ii", $roleId, $appId);
            $stmtRejectRole->execute();
            $stmtRejectRole->close();
        }

        // Create a notification for the applicant
        $msg = "Your application status has been updated to: " . $status;
        $notifStmt = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'primary')");
        $notifStmt->bind_param("is", $applicantId, $msg);
        $notifStmt->execute();
        $notifStmt->close();
        
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed.']);
    }
    exit();
}
