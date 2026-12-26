<?php
// Maintenance script: command line only. It must never be reachable from a browser.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden');
}
require_once __DIR__ . '/../config/db.php';

echo "<h2>Collaborator - System Expansion</h2>";

// 1. Create Applications Table if missing
$check1 = mysqli_query($conn, "SHOW TABLES LIKE 'applications'");
if (mysqli_num_rows($check1) == 0) {
    echo "<li>Creating 'applications' table...</li>";
    $sql = "CREATE TABLE applications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        startup_id INT,
        status VARCHAR(50) DEFAULT 'Under Review',
        applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    mysqli_query($conn, $sql);
    echo "<li style='color:green'>✅ Success!</li>";
}

// 2. Create Notifications Table if missing
$check2 = mysqli_query($conn, "SHOW TABLES LIKE 'notifications'");
if (mysqli_num_rows($check2) == 0) {
    echo "<li>Creating 'notifications' table...</li>";
    $sql = "CREATE TABLE notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        message TEXT,
        type VARCHAR(20) DEFAULT 'info',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    mysqli_query($conn, $sql);
    echo "<li style='color:green'>✅ Success!</li>";
}

echo "<hr><p><b>Expansion Complete.</b> Your dashboard is now ready for full operation.</p>";
echo "<p><a href='pages/dashboard.php'>Go to Dashboard</a></p>";
?>
