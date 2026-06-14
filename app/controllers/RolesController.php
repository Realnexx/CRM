<?php

/**
 * Roles & Permissions Controller
 */
require_once 'Controller.php';

class RolesController extends Controller
{
    private $userModel;

    public function __construct()
    {
        if (!isLoggedIn()) {
            redirect('auth/login');
        }
        $this->userModel = $this->model('User');
    }

    /**
     * List all roles (View skeleton)
     */
    public function index()
    {
        $data = [
            'title' => 'Roles & Permissions'
        ];

        ob_start();
        $this->view('roles/index', $data);
        $content = ob_get_clean();

        $this->view('layouts/admin', [
            'title'   => $data['title'],
            'content' => $content,
        ]);
    }

    /**
     * AJAX: List all active roles
     */
    public function list()
    {
        $result = $this->userModel->db->query("SELECT * FROM roles WHERE is_deleted = 0 ORDER BY created_at DESC");
        $roles = $result->fetch_all(MYSQLI_ASSOC);

        // Fetch permissions for each role
        foreach ($roles as &$role) {
            $stmt = $this->userModel->db->prepare("SELECT p.name, p.slug 
                                                 FROM permissions p 
                                                 JOIN role_permissions rp ON p.id = rp.permission_id 
                                                 WHERE rp.role_id = ? 
                                                 LIMIT 5");
            $stmt->bind_param("i", $role['id']);
            $stmt->execute();
            $role['permissions'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
            // Get total count
            $countRes = $this->userModel->db->query("SELECT COUNT(*) as cnt FROM role_permissions WHERE role_id = " . $role['id']);
            $role['permissions_count'] = $countRes->fetch_assoc()['cnt'];
        }

        $this->json(['success' => true, 'roles' => $roles]);
    }

    /**
     * AJAX: Create new role
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($name)) {
            $this->json(['success' => false, 'message' => 'Role name is required']);
            return;
        }

        $stmt = $this->userModel->db->prepare("INSERT INTO roles (name, slug, description, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
        $stmt->bind_param("sss", $name, $slug, $description);

        if ($stmt->execute()) {
            $this->userModel->logActivity('Create Role', 'Roles', "Created new system role: $name ($slug)");
            $this->json(['success' => true, 'message' => 'Role created successfully']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to create role. Error: ' . $this->userModel->db->error]);
        }
    }

    /**
     * AJAX: Get single role
     */
    public function show($id)
    {
        $stmt = $this->userModel->db->prepare("SELECT * FROM roles WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $role = $stmt->get_result()->fetch_assoc();

        if ($role) {
            $this->json(['success' => true, 'role' => $role]);
        } else {
            $this->json(['success' => false, 'message' => 'Role not found']);
        }
    }

    /**
     * AJAX: Update role
     */
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($name)) {
            $this->json(['success' => false, 'message' => 'Role name is required']);
            return;
        }

        $stmt = $this->userModel->db->prepare("UPDATE roles SET name = ?, slug = ?, description = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("sssi", $name, $slug, $description, $id);

        if ($stmt->execute()) {
            $this->userModel->logActivity('Update Role', 'Roles', "Updated system role ID: $id ($name)");
            $this->json(['success' => true, 'message' => 'Role updated successfully']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to update role']);
        }
    }

    /**
     * AJAX: Soft delete role
     */
    public function destroy($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $stmt = $this->userModel->db->prepare("SELECT slug, name FROM roles WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $role = $stmt->get_result()->fetch_assoc();

        if (!$role) {
            $this->json(['success' => false, 'message' => 'Role not found']);
            return;
        }

        $protectedSlugs = ['admin', 'super_admin', 'superadmin'];
        if (in_array(strtolower($role['slug']), $protectedSlugs)) {
            $this->json(['success' => false, 'message' => 'Critical Error: System protection prevents deletion of core ' . $role['name'] . ' role.']);
            return;
        }

        $stmt = $this->userModel->db->prepare("UPDATE roles SET is_deleted = 1, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $this->userModel->logActivity('Soft Delete Role', 'Roles', "Moved role to archives: " . $role['name']);
            $this->json(['success' => true, 'message' => 'Role moved to archives successfully.']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to archive role.']);
        }
    }

    /**
     * AJAX: Get security audit for a role
     */
    public function audit($id)
    {
        $stmt = $this->userModel->db->prepare("SELECT name FROM roles WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $role = $stmt->get_result()->fetch_assoc();

        if (!$role) {
            $this->json(['success' => false, 'message' => 'Role not found']);
            return;
        }

        $roleName = $role['name'];
        $query = "SELECT a.*, u.name as user_name 
                  FROM audit_logs a 
                  LEFT JOIN users u ON a.user_id = u.id 
                  WHERE (a.description LIKE ? OR a.description LIKE ?) 
                  AND a.module = 'Roles'
                  ORDER BY a.created_at DESC LIMIT 20";
        
        $searchTermName = "%$roleName%";
        $searchTermId = "%ID: $id%";
        
        $stmt = $this->userModel->db->prepare($query);
        $stmt->bind_param("ss", $searchTermName, $searchTermId);
        $stmt->execute();
        $logs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $this->json(['success' => true, 'logs' => $logs, 'role_name' => $roleName]);
    }

    /**
     * AJAX: Get role permissions configuration
     */
    public function get_permissions($id)
    {
        // Lazy Initialize Tables if missing
        $this->userModel->db->query("CREATE TABLE IF NOT EXISTS permissions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            slug VARCHAR(100) NOT NULL UNIQUE,
            module VARCHAR(50) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Ensure module column exists and cleanup legacy 'category' column
        $checkMod = $this->userModel->db->query("SHOW COLUMNS FROM permissions LIKE 'module'");
        $checkCat = $this->userModel->db->query("SHOW COLUMNS FROM permissions LIKE 'category'");
        
        if ($checkMod->num_rows === 0) {
            // Module missing, try renaming category or adding fresh
            if ($checkCat->num_rows > 0) {
                $this->userModel->db->query("ALTER TABLE permissions CHANGE COLUMN category module VARCHAR(50) NOT NULL");
            } else {
                $this->userModel->db->query("ALTER TABLE permissions ADD COLUMN module VARCHAR(50) NOT NULL AFTER slug");
            }
        } elseif ($checkCat->num_rows > 0) {
            // Both exist! Consolidate data to module and drop category
            $this->userModel->db->query("UPDATE permissions SET module = category WHERE module = '' OR module IS NULL");
            $this->userModel->db->query("ALTER TABLE permissions DROP COLUMN category");
        }

        $this->userModel->db->query("CREATE TABLE IF NOT EXISTS role_permissions (
            role_id INT NOT NULL,
            permission_id INT NOT NULL,
            PRIMARY KEY (role_id, permission_id)
        )");

        // Sync Core Permissions
        $permissions = [
            ['Users', 'View Users', 'users.view'],
            ['Users', 'Create User', 'users.create'],
            ['Users', 'Edit User', 'users.edit'],
            ['Users', 'Delete User', 'users.delete'],
            ['Users', 'Restore User', 'restore_user'],
            ['Role Management', 'View Roles', 'roles.view'],
            ['Role Management', 'Create Role', 'roles.create'],
            ['Role Management', 'Edit Role', 'roles.edit'],
            ['Role Management', 'Delete Role', 'roles.delete'],
            ['Inventory Management', 'View Products', 'view_products'],
            ['Inventory Management', 'Manage Stock', 'manage_stock'],
            ['Reports', 'View Sales Report', 'view_sales_report'],
            ['Settings', 'Manage Settings', 'settings.manage'],
            ['Settings', 'View General Settings', 'view_general_settings'],
            ['Settings', 'View Branding Settings', 'view_branding_settings'],
            ['Settings', 'View Security and Access', 'view_security_and_access'],
            ['Settings', 'View SMTP and Email', 'view_smtp_and_email'],
            ['Settings', 'View Payment Gateways', 'view_payment_gateways'],
            ['Settings', 'View Integrations', 'view_integrations'],
            ['Settings', 'View Backup and Data', 'view_backup_and_data'],
            ['Settings', 'View System Control', 'view_system_control'],
            ['Settings', 'View Notifications', 'view_notifications'],
        ];

        foreach ($permissions as $p) {
            $stmt = $this->userModel->db->prepare("INSERT INTO permissions (module, name, slug) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE module = VALUES(module), name = VALUES(name)");
            $stmt->bind_param("sss", $p[0], $p[1], $p[2]);
            $stmt->execute();
        }

        // Get all permissions
        $res = $this->userModel->db->query("SELECT * FROM permissions ORDER BY module, name");
        if (!$res) {
            $this->json(['success' => false, 'message' => 'Database Error: ' . $this->userModel->db->error]);
            return;
        }
        $all = $res->fetch_all(MYSQLI_ASSOC);

        // Get assigned permissions for this role
        $stmt = $this->userModel->db->prepare("SELECT permission_id FROM role_permissions WHERE role_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $assigned = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $assignedIds = array_column($assigned, 'permission_id');

        $this->json([
            'success' => true,
            'permissions' => $all,
            'assigned' => $assignedIds
        ]);
    }

    /**
     * AJAX: Update role permissions
     */
    public function update_permissions($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        $permissionIds = $_POST['permissions'] ?? [];
        $this->userModel->db->begin_transaction();

        try {
            $stmt = $this->userModel->db->prepare("DELETE FROM role_permissions WHERE role_id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            if (!empty($permissionIds)) {
                $stmt = $this->userModel->db->prepare("INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?)");
                foreach ($permissionIds as $pid) {
                    $stmt->bind_param("ii", $id, $pid);
                    $stmt->execute();
                }
            }

            // Bump permissions version timestamp on the role so other sessions can detect the change
            $this->userModel->db->query("ALTER TABLE roles ADD COLUMN IF NOT EXISTS permissions_updated_at DATETIME NULL");
            $stmt = $this->userModel->db->prepare("UPDATE roles SET permissions_updated_at = NOW() WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            $this->userModel->logActivity('Update Permissions', 'Roles', "Updated permissions for Role ID: $id");
            $this->userModel->db->commit();

            // ── Immediately refresh the session if the current user's role was just updated ──
            $currentUserRoleId = $_SESSION['role_id'] ?? null;
            $needsReload = false;
            if ((int)$currentUserRoleId === (int)$id) {
                $_SESSION['permissions'] = $this->userModel->getPermissions((int)$id);
                $_SESSION['permissions_role_version'] = time();
                $needsReload = true;
            }

            $this->json(['success' => true, 'message' => 'Permissions updated successfully', 'needs_reload' => $needsReload]);
        } catch (Exception $e) {
            $this->userModel->db->rollback();
            $this->json(['success' => false, 'message' => 'Failed to update permissions: ' . $e->getMessage()]);
        }
    }

    /**
     * AJAX: Create new permission
     */
    public function store_permission()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 405);
        }

        // Schema Integrity Check
        $this->userModel->db->query("CREATE TABLE IF NOT EXISTS permissions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            slug VARCHAR(100) NOT NULL UNIQUE,
            module VARCHAR(50) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        // Schema Integrity & Cleanup
        $checkMod = $this->userModel->db->query("SHOW COLUMNS FROM permissions LIKE 'module'");
        $checkCat = $this->userModel->db->query("SHOW COLUMNS FROM permissions LIKE 'category'");
        
        if ($checkMod->num_rows === 0) {
            if ($checkCat->num_rows > 0) {
                $this->userModel->db->query("ALTER TABLE permissions CHANGE COLUMN category module VARCHAR(50) NOT NULL");
            } else {
                $this->userModel->db->query("ALTER TABLE permissions ADD COLUMN module VARCHAR(50) NOT NULL AFTER slug");
            }
        } elseif ($checkCat->num_rows > 0) {
            $this->userModel->db->query("UPDATE permissions SET module = category WHERE module = '' OR module IS NULL");
            $this->userModel->db->query("ALTER TABLE permissions DROP COLUMN category");
        }

        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $module = trim($_POST['module'] ?? '');

        if (empty($name) || empty($module)) {
            $this->json(['success' => false, 'message' => 'Permission name and module are required']);
            return;
        }

        if (empty($slug)) {
            $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $name));
        }

        $stmt = $this->userModel->db->prepare("INSERT INTO permissions (name, slug, module, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $name, $slug, $module);

        if ($stmt->execute()) {
            $this->userModel->logActivity('Create Permission', 'Permissions', "Added new system capability: $name ($module)");
            $this->json(['success' => true, 'message' => 'Permission added successfully']);
        } else {
            $err = $this->userModel->db->error;
            $msg = 'Failed to add permission.';
            if (strpos($err, 'Duplicate entry') !== false) $msg = 'This capability slug already exists.';
            $this->json(['success' => false, 'message' => $msg . ' (DB Error: ' . $err . ')']);
        }
    }

    /**
     * AJAX: List all permissions
     */
    public function list_permissions()
    {
        $res = $this->userModel->db->query("SELECT * FROM permissions ORDER BY module ASC, name ASC");
        $perms = $res->fetch_all(MYSQLI_ASSOC);
        $this->json(['success' => true, 'permissions' => $perms]);
    }

    /**
     * AJAX: Update permission details
     */
    public function update_permission_detail()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->json(['success' => false, 'message' => 'Invalid method'], 405);
        
        $id = $_POST['id'] ?? null;
        $name = trim($_POST['name'] ?? '');
        $module = trim($_POST['module'] ?? '');
        
        if (!$id || empty($name) || empty($module)) {
            $this->json(['success' => false, 'message' => 'Missing required fields']);
            return;
        }

        $stmt = $this->userModel->db->prepare("UPDATE permissions SET name = ?, module = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $module, $id);
        
        if ($stmt->execute()) {
            $this->userModel->logActivity('Update Permission', 'Permissions', "Updated capability ID $id to $name ($module)");
            $this->json(['success' => true, 'message' => 'Permission updated successfully']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to update permission']);
        }
    }

    /**
     * AJAX: Delete a permission
     */
    public function destroy_permission($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->json(['success' => false, 'message' => 'Invalid method'], 405);

        // Delete mission associations first
        $this->userModel->db->query("DELETE FROM role_permissions WHERE permission_id = " . (int)$id);
        
        $stmt = $this->userModel->db->prepare("DELETE FROM permissions WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $this->userModel->logActivity('Delete Permission', 'Permissions', "Permanently removed capability ID $id");
            $this->json(['success' => true, 'message' => 'Permission deleted permanently']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to delete permission']);
        }
    }
}
