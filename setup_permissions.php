<?php
require_once 'config/database.php';
$db = Database::getInstance()->getConnection();

// Create permissions table
$db->query("CREATE TABLE IF NOT EXISTS permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    category VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Create role_permissions table
$db->query("CREATE TABLE IF NOT EXISTS role_permissions (
    role_id INT NOT NULL,
    permission_id INT NOT NULL,
    PRIMARY KEY (role_id, permission_id)
)");

// Seed initial permissions
$permissions = [
    ['User Management', 'View Users', 'view_users'],
    ['User Management', 'Create User', 'create_user'],
    ['User Management', 'Edit User', 'edit_user'],
    ['User Management', 'Delete User', 'delete_user'],
    ['Role Management', 'View Roles', 'view_roles'],
    ['Role Management', 'Create Role', 'create_role'],
    ['Role Management', 'Edit Role', 'edit_role'],
    ['Role Management', 'Delete Role', 'delete_role'],
    ['Inventory Management', 'View Products', 'view_products'],
    ['Inventory Management', 'Manage Stock', 'manage_stock'],
    ['Reports', 'View Sales Report', 'view_sales_report'],
    ['Settings', 'Manage Settings', 'view_settings']
];

foreach ($permissions as $p) {
    $stmt = $db->prepare("INSERT IGNORE INTO permissions (category, name, slug) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $p[0], $p[1], $p[2]);
    $stmt->execute();
}

echo "Permissions schema initialized and seeded.";
