<?php
require_once __DIR__ . '/../config/db.php';

/**
 * Get count of users
 */
function get_founders_count($conn) {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM users");
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row['count'] ?? 0;
}

/**
 * Get count of startups
 */
function get_startups_count($conn) {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM startups");
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row['count'] ?? 0;
}

/**
 * Get user by ID
 */
function get_user_by_id($conn, $user_id) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $user;
}

/**
 * Get startups
 */
function get_startups($conn, $limit = 5, $exclude_founder_id = null) {
    if ($exclude_founder_id) {
        $stmt = $conn->prepare("SELECT s.*, s.name as name, s.type as type, s.stage as stage, u.name as founder_name 
                                FROM startups s 
                                JOIN users u ON s.founder_id = u.id 
                                WHERE s.founder_id != ? LIMIT ?");
        $stmt->bind_param("ii", $exclude_founder_id, $limit);
    } else {
        $stmt = $conn->prepare("SELECT s.*, s.name as name, s.type as type, s.stage as stage, u.name as founder_name 
                                FROM startups s 
                                JOIN users u ON s.founder_id = u.id LIMIT ?");
        $stmt->bind_param("i", $limit);
    }
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $results;
}

/**
 * Get owned startups
 */
function get_owned_startups($conn, $user_id) {
    $stmt = $conn->prepare("SELECT *, name as name, type as type, stage as stage FROM startups WHERE founder_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $results;
}

/**
 * Get applications for a user
 */
function get_user_applications($conn, $user_id) {
    $stmt = $conn->prepare("
        SELECT a.*, s.name as startup_name, r.role_name 
        FROM applications a 
        JOIN startups s ON a.startup_id = s.id 
        LEFT JOIN startup_roles r ON a.startup_role_id = r.id 
        WHERE a.user_id = ?
        ORDER BY a.applied_at DESC
    ");
    if (!$stmt) return [];
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $results;
}

/**
 * Get notifications for a user
 */
function get_user_notifications($conn, $user_id) {
    $stmt = $conn->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
    if (!$stmt) return [];
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $results;
}

/**
 * Get startups joined by a user
 */
function get_joined_projects($conn, $user_id) {
    $stmt = $conn->prepare("
        SELECT s.*, s.name as name, u.name as founder_name 
        FROM startups s
        JOIN applications a ON s.id = a.startup_id
        JOIN users u ON s.founder_id = u.id
        WHERE a.user_id = ? AND a.status = 'Accepted'
    ");
    if (!$stmt) return [];
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $results;
}

/**
 * Get roles for a startup
 */
function get_startup_roles($conn, $startup_id) {
    $stmt = $conn->prepare("SELECT * FROM startup_roles WHERE startup_id = ?");
    if (!$stmt) return [];
    $stmt->bind_param("i", $startup_id);
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $results;
}

/**
 * Get avatar URL dynamically resolved based on baseUrl
 */
function get_avatar_url($avatar, $baseUrl) {
    if (empty($avatar)) {
        return '';
    }
    if (strpos($avatar, 'http://') === 0 || strpos($avatar, 'https://') === 0) {
        return $avatar;
    }
    $cleanPath = ltrim($avatar, '/');
    if (strpos($cleanPath, 'startup-platform/') === 0) {
        $cleanPath = substr($cleanPath, 17);
    }
    return $baseUrl . '/' . $cleanPath;
}

/**
 * Check if a user's profile role matches a startup hiring role
 */
function is_role_matched($userRole, $roleName) {
    if (empty($userRole) || empty($roleName)) {
        return false;
    }
    $userRole = strtolower(trim($userRole));
    $roleName = strtolower(trim($roleName));

    if (strpos($roleName, $userRole) !== false || strpos($userRole, $roleName) !== false) {
        return true;
    }

    if ($userRole === 'developer' || $userRole === 'engineer') {
        $keywords = ['dev', 'developer', 'engineer', 'programmer', 'coder', 'backend', 'frontend', 'fullstack', 'ios', 'android', 'react', 'node', 'python', 'software'];
        foreach ($keywords as $kw) {
            if (strpos($roleName, $kw) !== false) {
                return true;
            }
        }
    }
    if ($userRole === 'designer') {
        $keywords = ['design', 'designer', 'ui', 'ux', 'graphic', 'illustrator', 'product design', 'artist', 'creative'];
        foreach ($keywords as $kw) {
            if (strpos($roleName, $kw) !== false) {
                return true;
            }
        }
    }
    if ($userRole === 'product manager' || $userRole === 'pm') {
        $keywords = ['product', 'manager', 'pm', 'owner', 'director'];
        foreach ($keywords as $kw) {
            if (strpos($roleName, $kw) !== false) {
                return true;
            }
        }
    }

    return false;
}

/**
 * Get accepted startup team members
 */
function get_startup_team($conn, $startup_id) {
    $stmt = $conn->prepare("
        SELECT u.id, u.name, u.avatar, u.role 
        FROM applications a 
        JOIN users u ON a.user_id = u.id 
        WHERE a.startup_id = ? AND a.status = 'Accepted'
    ");
    if (!$stmt) return [];
    $stmt->bind_param("i", $startup_id);
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $results;
}

/**
 * Get dynamic hiring progress percentage based on filled roles
 */
function get_startup_hiring_progress($conn, $startup_id) {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM startup_roles WHERE startup_id = ?");
    if (!$stmt) return 0;
    $stmt->bind_param("i", $startup_id);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'] ?? 0;
    $stmt->close();

    if ($total == 0) {
        return 0;
    }

    $stmt = $conn->prepare("SELECT COUNT(*) as filled FROM applications WHERE startup_id = ? AND status = 'Accepted'");
    if (!$stmt) return 0;
    $stmt->bind_param("i", $startup_id);
    $stmt->execute();
    $filled = $stmt->get_result()->fetch_assoc()['filled'] ?? 0;
    $stmt->close();

    return min(100, intval(($filled / $total) * 100));
}
?>
