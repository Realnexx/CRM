<?php
require_once 'app/config/config.php';
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_error) {
    die('Connect Error: ' . $mysqli->connect_error);
}

$columns = ['first_name', 'middle_name', 'last_name', 'ext_name'];
$result = $mysqli->query("SHOW COLUMNS FROM users");
$existing_columns = [];
while ($row = $result->fetch_assoc()) {
    $existing_columns[] = $row['Field'];
}

echo "Existing columns: " . implode(', ', $existing_columns) . "\n";

$to_add = array_diff($columns, $existing_columns);

if (!empty($to_add)) {
    echo "Adding missing columns: " . implode(', ', $to_add) . "\n";
    $sql = "ALTER TABLE users 
            ADD COLUMN first_name VARCHAR(100) AFTER role_id,
            ADD COLUMN middle_name VARCHAR(100) AFTER first_name,
            ADD COLUMN last_name VARCHAR(100) AFTER middle_name,
            ADD COLUMN ext_name VARCHAR(20) AFTER last_name";
    if ($mysqli->query($sql)) {
        echo "Successfully added columns.\n";
    } else {
        echo "Error: " . $mysqli->error . "\n";
    }
} else {
    echo "All name columns already exist.\n";
}

$mysqli->close();
