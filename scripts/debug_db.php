<?php
// Maintenance script: command line only. It must never be reachable from a browser.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden');
}
require_once __DIR__ . '/../config/db.php';

echo "<h2>Collaborator System Audit</h2>";

// 1. Check PHP Version
echo "<li>PHP Version: <b>" . PHP_VERSION . "</b></li>";
if (version_compare(PHP_VERSION, '7.0.0') < 0) {
    echo "<p style='color:red'>⚠️ WARNING: Your PHP version is very old. This may cause security errors.</p>";
}

// 2. Check Password Hash Support
if (function_exists('password_hash')) {
    echo "<li>Password Hashing: <b style='color:green'>Supported</b></li>";
} else {
    echo "<li>Password Hashing: <b style='color:red'>NOT SUPPORTED</b> (Upgrade PHP!)</li>";
}

// 3. Inspect a User Row
$res = mysqli_query($conn, "SELECT email, password FROM users LIMIT 1");
if ($row = mysqli_fetch_assoc($res)) {
    echo "<li>Sample User Email: <b>" . $row['email'] . "</b></li>";
    echo "<li>Stored Password Length: <b>" . strlen($row['password']) . "</b></li>";
    if (strlen($row['password']) == 0) {
        echo "<p style='color:red'>🚨 CRITICAL: The password column is EMPTY. Data is not saving correctly.</p>";
    }
}

echo "<hr>";
echo "<p><a href='auth/signup.php'>Try Signup Again</a></p>";
?>
