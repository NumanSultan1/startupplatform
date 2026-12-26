<?php
// Maintenance script: command line only. It must never be reachable from a browser.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden');
}
require_once __DIR__ . '/../config/db.php';

echo "<h2>Collaborator Database Factory Reset</h2>";

// 1. Disable foreign keys and drop old tables
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
mysqli_query($conn, "DROP TABLE IF EXISTS notifications");
mysqli_query($conn, "DROP TABLE IF EXISTS applications");
mysqli_query($conn, "DROP TABLE IF EXISTS startup_roles");
mysqli_query($conn, "DROP TABLE IF EXISTS startups");
mysqli_query($conn, "DROP TABLE IF EXISTS users");
mysqli_query($conn, "DROP TABLE IF EXISTS startup_team");
mysqli_query($conn, "DROP TABLE IF EXISTS messages");
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

echo "<li>Old tables cleared.</li>";

// 2. Create Users Table with LONG password support
$sql = "CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL,
    bio TEXT,
    location VARCHAR(100),
    skills TEXT,
    avatar VARCHAR(255),
    is_verified TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (mysqli_query($conn, $sql)) {
    echo "<li style='color:green'>✅ Users table recreated with 255-char password support.</li>";
} else {
    echo "<li style='color:red'>❌ Error: " . mysqli_error($conn) . "</li>";
}

// 3. Create Startups Table
mysqli_query($conn, "CREATE TABLE startups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    tagline VARCHAR(255),
    description TEXT,
    stage VARCHAR(50),
    type VARCHAR(50),
    location VARCHAR(100),
    logo VARCHAR(255),
    founder_id INT,
    hiring_progress INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (founder_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// 4. Create Roles Table
mysqli_query($conn, "CREATE TABLE startup_roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    startup_id INT,
    role_name VARCHAR(100),
    salary_range VARCHAR(100),
    location_type VARCHAR(50),
    is_hot TINYINT(1) DEFAULT 0,
    FOREIGN KEY (startup_id) REFERENCES startups(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// 5. Create Applications Table
mysqli_query($conn, "CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    startup_id INT,
    startup_role_id INT,
    status VARCHAR(50) DEFAULT 'Under Review',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (startup_id) REFERENCES startups(id),
    FOREIGN KEY (startup_role_id) REFERENCES startup_roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// 6. Notifications
mysqli_query($conn, "CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    message TEXT,
    type VARCHAR(20) DEFAULT 'info',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// 7. Messages Table
mysqli_query($conn, "CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT,
    receiver_id INT,
    message TEXT,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id),
    FOREIGN KEY (receiver_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

echo "<hr>";
echo "<p>✅ <b>System Reset Complete.</b> All tables are now clean and correctly structured.</p>";
echo "<p><a href='auth/signup.php'>Go to Signup and Create a Fresh Account</a></p>";
?>
