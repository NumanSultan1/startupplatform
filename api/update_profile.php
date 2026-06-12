<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];

    // Fetch existing user record to default any missing fields safely
    $stmt = $conn->prepare("SELECT name, location, bio, skills, avatar FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $currentUser = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$currentUser) {
        die("User not found.");
    }

    $name = isset($_POST['name']) ? trim($_POST['name']) : $currentUser['name'];
    $location = isset($_POST['location']) ? trim($_POST['location']) : $currentUser['location'];
    $bio = isset($_POST['bio']) ? trim($_POST['bio']) : $currentUser['bio'];
    $skills = isset($_POST['skills']) ? trim($_POST['skills']) : $currentUser['skills'];
    $avatar = isset($_POST['avatar']) ? $_POST['avatar'] : $currentUser['avatar'];

    if (isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['avatar_file']['tmp_name'];
        $fileName = $_FILES['avatar_file']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        // Allowed extensions and MIME types to prevent RCE
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $fileTmpPath);
        finfo_close($finfo);
        
        if (in_array($fileExtension, $allowedExtensions) && in_array($mimeType, $allowedMimes)) {
            // Generate unique filename
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            
            $uploadFileDir = '../uploads/';
            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0777, true);
            }
            
            $dest_path = $uploadFileDir . $newFileName;
            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $avatar = '/startup-platform/uploads/' . $newFileName;
            }
        } else {
            $_SESSION['error'] = "Invalid file type. Only JPG, JPEG, PNG, GIF, and WEBP images are allowed.";
            header("Location: ../pages/profile.php");
            exit();
        }
    }

    $stmt = $conn->prepare("UPDATE users SET name = ?, location = ?, bio = ?, skills = ?, avatar = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $name, $location, $bio, $skills, $avatar, $userId);
    
    if ($stmt->execute()) {
        $_SESSION['user_name'] = $name;
        header("Location: ../pages/profile.php");
    } else {
        echo "Error updating profile: " . $stmt->error;
    }
    $stmt->close();
    exit();
}
?>
