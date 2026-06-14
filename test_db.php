<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'config/database.php';

$output = "Starting...\n";
try {
    $db = Database::getInstance()->getConnection();
    $output .= "Connected to DB\n";
    
    // Attempt the alter
    $q1 = $db->query("ALTER TABLE users ADD COLUMN username VARCHAR(50) NOT NULL UNIQUE AFTER id");
    if($q1) $output .= "Column ADDED\n";
    else $output .= "Error ADDING column: " . $db->error . "\n";

    $q2 = $db->query("UPDATE users SET username = 'admin' WHERE email = 'admin@reyal.com'");
    if($q2) $output .= "Admin username SET\n";
} catch (Exception $e) {
    $output .= "Exception: " . $e->getMessage() . "\n";
}

file_put_contents('db_result.txt', $output);
echo "Done";
