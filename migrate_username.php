<?php
require_once 'config/database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // Check if column exists
    $result = $db->query("SHOW COLUMNS FROM users LIKE 'username'");
    if ($result->num_rows == 0) {
        echo "Adding username column...\n";
        $db->query("ALTER TABLE users ADD COLUMN username VARCHAR(50) NOT NULL UNIQUE AFTER id");
        $db->query("UPDATE users SET username = 'admin' WHERE email = 'admin@reyal.com'");
        echo "Column added successfully and admin username set to 'admin'.\n";
    } else {
        echo "Column 'username' already exists.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
