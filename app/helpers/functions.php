<?php
/**
 * Global Helper Functions
 */

// --- AUTO-MIGRATION BLOCK (Temporary Fix for Missing Column) ---
// Note: runs after function definitions to avoid calling isLoggedIn() before it's defined.
function _runAutoMigrations() {
    if (!isLoggedIn()) {
        require_once dirname(__DIR__) . '/../config/database.php';
        try {
            $db = Database::getInstance()->getConnection();
            $check = $db->query("SHOW COLUMNS FROM users LIKE 'username'");
            if ($check && $check->num_rows == 0) {
                $db->query("ALTER TABLE users ADD COLUMN username VARCHAR(50) NOT NULL UNIQUE AFTER id");
                $db->query("UPDATE users SET username = 'admin' WHERE email = 'admin@reyal.com'");
            }
        } catch (Exception $e) {
            // Silently fail to avoid crashing the whole app
        }
    }
}
// ----------------------------------------------------------------

/**
 * Sanitize output
 */
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to a page
 */
function redirect($path) {
    header('Location: ' . URLROOT . '/' . ltrim($path, '/'));
    exit;
}

/**
 * Generate CSRF Token
 */
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF Token
 */
function verify_csrf($token) {
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(419);
        die("CSRF Token Mismatch");
    }
}

/**
 * Set Flash Message
 */
function flash($name = '', $message = '', $class = 'alert alert-success') {
    if (!empty($name)) {
        if (!empty($message) && empty($_SESSION[$name])) {
            $_SESSION[$name] = $message;
            $_SESSION[$name . '_class'] = $class;
        } elseif (empty($message) && !empty($_SESSION[$name])) {
            $class = !empty($_SESSION[$name . '_class']) ? $_SESSION[$name . '_class'] : '';
            echo '<div class="' . $class . '" id="msg-flash">' . $_SESSION[$name] . '</div>';
            unset($_SESSION[$name]);
            unset($_SESSION[$name . '_class']);
        }
    }
}

/**
 * Silently refresh permissions if the role's permissions were updated after the session was created.
 * Called automatically on every page load once the user is logged in.
 */
function refreshPermissionsIfStale() {
    if (!isset($_SESSION['user_id'])) {
        return;
    }
    try {
        $db = Database::getInstance()->getConnection();

        // Fetch current role identity and its latest permission version
        $stmt = $db->prepare("SELECT u.role_id, r.slug as role_slug, r.permissions_updated_at 
                            FROM users u 
                            JOIN roles r ON u.role_id = r.id 
                            WHERE u.id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        if (!$row) return;

        $dbRoleId   = (int)$row['role_id'];
        $dbUpdated  = isset($row['permissions_updated_at']) ? strtotime($row['permissions_updated_at']) : 0;
        
        $sessRoleId = (int)($_SESSION['role_id'] ?? 0);
        $sessStored = $_SESSION['permissions_role_version'] ?? 0;

        // Force refresh if the user's Role ID changed OR if role permissions were bumped
        if ($dbRoleId !== $sessRoleId || $dbUpdated > $sessStored) {
            require_once dirname(__DIR__) . '/models/Model.php';
            require_once dirname(__DIR__) . '/models/User.php';
            $userModel = new User();
            
            $freshUser = $userModel->findById($_SESSION['user_id']);
            
            $_SESSION['role_id']     = $dbRoleId;
            $_SESSION['user_role']   = $row['role_slug'];
            $_SESSION['user_image']  = $freshUser['image'] ?? null;
            $_SESSION['permissions'] = $userModel->getPermissions($dbRoleId);
            $_SESSION['permissions_role_version'] = ($dbUpdated > 0) ? $dbUpdated : time();
        }
    } catch (Exception $e) {
        // Silently fail — never break the page over a permission refresh
    }
}

/**
 * Check if user is logged in (also triggers live permission refresh)
 */
function isLoggedIn() {
    $loggedIn = isset($_SESSION['user_id']);
    if ($loggedIn) {
        refreshPermissionsIfStale();
        
        // Auto-load user image into session if missing (e.g. after code update)
        if (!isset($_SESSION['user_image'])) {
            try {
                if (!class_exists('Model')) require_once dirname(__DIR__) . '/models/Model.php';
                if (!class_exists('User')) require_once dirname(__DIR__) . '/models/User.php';
                $userModel = new User();
                $u = $userModel->findById($_SESSION['user_id']);
                $_SESSION['user_image'] = $u['image'] ?? null;
            } catch (Exception $e) {}
        }
    }
    return $loggedIn;
}

/**
 * Session Sanitization for Login History
 */
function getIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}
/**
 * Check if current user has a specific permission
 */
function hasPermission($permission) {
    if (!isset($_SESSION['permissions'])) {
        return false;
    }
    // Super Admins/Admins have all permissions
    if (isset($_SESSION['user_role']) && (stripos($_SESSION['user_role'], 'admin') !== false)) {
        return true;
    }
    return in_array($permission, $_SESSION['permissions']);
}

/**
 * Require a permission or abort
 */
function requirePermission($permission) {
    if (!hasPermission($permission)) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Unauthorized: Missing capability (' . $permission . ')']);
            exit;
        } else {
            redirect('auth/restricted');
        }
    }
}
/**
 * Global helper to fetch system settings from the database
 */
function getSetting($key, $default = null) {
    static $settings = null;
    if ($settings === null) {
        try {
            // Check if Model and Setting classes are already loaded
            if (!class_exists('Model')) {
                require_once dirname(__DIR__) . '/models/Model.php';
            }
            if (!class_exists('Setting')) {
                require_once dirname(__DIR__) . '/models/Setting.php';
            }
            
            $settingModel = new Setting();
            $settings = $settingModel->getAll();
        } catch (Exception $e) {
            $settings = [];
        }
    }
    return $settings[$key] ?? $default;
}
/**
 * Global helper to fetch current user's profile image from session, 
 * with automatic fallback to UI-Avatars if no image is set.
 */
function getUserImage() {
    $name = $_SESSION['user_name'] ?? 'User';
    $default = "https://ui-avatars.com/api/?name=" . urlencode($name) . "&background=0EA5E9&color=fff";
    
    if (!empty($_SESSION['user_image'])) {
        return URLROOT . '/' . $_SESSION['user_image'];
    }
    
    return $default;
}
