<?php

/**
 * User Model
 */
require_once 'Model.php';

class User extends Model
{
    /**
     * Find user by email
     */
    public function findByEmail($email)
    {
        $stmt = $this->db->prepare("SELECT u.*, r.slug as role_slug, r.name as role_name 
                                  FROM users u 
                                  LEFT JOIN roles r ON u.role_id = r.id 
                                  WHERE u.email = ? AND u.is_deleted = 0");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Find user by username
     */
    public function findByUsername($username)
    {
        $stmt = $this->db->prepare("SELECT u.*, r.slug as role_slug, r.name as role_name 
                                  FROM users u 
                                  LEFT JOIN roles r ON u.role_id = r.id 
                                  WHERE u.username = ? AND u.is_deleted = 0");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Find user by ID
     */
    public function findById($id)
    {
        $stmt = $this->db->prepare("SELECT u.*, r.slug as role_slug, r.name as role_name 
                                  FROM users u 
                                  LEFT JOIN roles r ON u.role_id = r.id 
                                  WHERE u.id = ? AND u.is_deleted = 0");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Get all users with role info
     */
    public function getAll()
    {
        $result = $this->db->query("SELECT u.*, r.name as role_name, r.slug as role_slug 
                                    FROM users u 
                                    LEFT JOIN roles r ON u.role_id = r.id 
                                    ORDER BY u.created_at DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get all roles
     */
    public function getAllRoles()
    {
        $result = $this->db->query("SELECT * FROM roles ORDER BY name ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Create new user
     */
    public function create($data)
    {
        $hashed = password_hash($data['password'], PASSWORD_DEFAULT);
        $fullName = $this->formatFullName($data);

        $stmt = $this->db->prepare("INSERT INTO users (role_id, unique_id, username, first_name, middle_name, last_name, ext_name, name, email, image, password, phone, status, created_at, updated_at) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
        
        if (!$stmt) {
            error_log("Prepare failed: " . $this->db->error);
            return false;
        }

        $stmt->bind_param(
            "issssssssssss",
            $data['role_id'],
            $data['unique_id'],
            $data['username'],
            $data['first_name'],
            $data['middle_name'],
            $data['last_name'],
            $data['ext_name'],
            $fullName,
            $data['email'],
            $data['image'],
            $hashed,
            $data['phone'],
            $data['status']
        );
        if ($stmt->execute()) {
            return $this->db->insert_id;
        }
        return false;
    }

    /**
     * Update user
     */
    public function update($id, $data)
    {
        $fullName = $this->formatFullName($data);
        
        if (!empty($data['password'])) {
            $hashed = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("UPDATE users SET role_id=?, unique_id=?, username=?, first_name=?, middle_name=?, last_name=?, ext_name=?, name=?, email=?, image=?, password=?, phone=?, status=?, updated_at=NOW() WHERE id=?");
            
            if (!$stmt) {
                error_log("Prepare failed: " . $this->db->error);
                return false;
            }

            $stmt->bind_param("issssssssssssi",
                $data['role_id'],
                $data['unique_id'],
                $data['username'],
                $data['first_name'],
                $data['middle_name'],
                $data['last_name'],
                $data['ext_name'],
                $fullName,
                $data['email'],
                $data['image'],
                $hashed,
                $data['phone'],
                $data['status'],
                $id
            );
        } else {
            $stmt = $this->db->prepare("UPDATE users SET role_id=?, unique_id=?, username=?, first_name=?, middle_name=?, last_name=?, ext_name=?, name=?, email=?, image=?, phone=?, status=?, updated_at=NOW() WHERE id=?");
            
            if (!$stmt) {
                error_log("Prepare failed: " . $this->db->error);
                return false;
            }

            $stmt->bind_param("isssssssssssi",
                $data['role_id'],
                $data['unique_id'],
                $data['username'],
                $data['first_name'],
                $data['middle_name'],
                $data['last_name'],
                $data['ext_name'],
                $fullName,
                $data['email'],
                $data['image'],
                $data['phone'],
                $data['status'],
                $id
            );
        }

        return $stmt->execute();
    }

    public static function formatFullName($data)
    {
        $name = trim($data['first_name']);
        if (!empty($data['middle_name'])) {
            $initial = substr(trim($data['middle_name']), 0, 1);
            $name .= ' ' . strtoupper($initial) . '.';
        }
        $name .= ' ' . trim($data['last_name']);
        if (!empty($data['ext_name'])) $name .= ' ' . trim($data['ext_name']);
        return $name;
    }

    /**
     * Delete user
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("UPDATE users SET is_deleted = 1, status = 'Inactive', is_active = 0 WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /**
     * Update last login
     */
    public function updateLoginInfo($id, $ip)
    {
        $stmt = $this->db->prepare("UPDATE users SET last_login = NOW(), last_ip = ?, is_active = 1 WHERE id = ?");
        $stmt->bind_param("si", $ip, $id);
        return $stmt->execute();
    }

    /**
     * Increment Login Attempts
     */
    public function incrementLoginAttempts($id, $attempts) {
        $stmt = $this->db->prepare("UPDATE users SET login_attempts = ? WHERE id = ?");
        $stmt->bind_param("ii", $attempts, $id);
        return $stmt->execute();
    }

    /**
     * Set Lockout
     */
    public function setLockout($id, $attempts, $lockoutUntil) {
        $stmt = $this->db->prepare("UPDATE users SET login_attempts = ?, lockout_until = ? WHERE id = ?");
        $stmt->bind_param("isi", $attempts, $lockoutUntil, $id);
        return $stmt->execute();
    }

    /**
     * Reset Login Attempts
     */
    public function resetLoginAttempts($id) {
        $stmt = $this->db->prepare("UPDATE users SET login_attempts = 0, lockout_until = NULL WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /**
     * Clear active status on logout
     */
    public function statusLogout($id)
    {
        $stmt = $this->db->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /**
     * Get user permissions
     */
    public function getPermissions($role_id)
    {
        if (!$role_id) return [];

        $stmt = $this->db->prepare("SELECT p.slug 
                                  FROM permissions p 
                                  JOIN role_permissions rp ON p.id = rp.permission_id 
                                  WHERE rp.role_id = ?");
        $stmt->bind_param("i", $role_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $permissions = [];
        while ($row = $result->fetch_assoc()) {
            $permissions[] = $row['slug'];
        }
        return $permissions;
    }

    /**
     * Count users by status
     */
    public function countByStatus($status)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) as cnt FROM users WHERE status = ? AND is_deleted = 0");
        $stmt->bind_param("s", $status);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row['cnt'] ?? 0;
    }

    /**
     * Total count
     */
    public function countAll()
    {
        $result = $this->db->query("SELECT COUNT(*) as cnt FROM users WHERE is_deleted = 0");
        $row = $result->fetch_assoc();
        return $row['cnt'] ?? 0;
    }

    /**
     * Count online users
     */
    public function countOnline()
    {
        $result = $this->db->query("SELECT COUNT(*) as cnt FROM users WHERE is_active = 1 AND is_deleted = 0");
        $row = $result->fetch_assoc();
        return $row['cnt'] ?? 0;
    }

    /**
     * Get users for DataTables Server-side
     */
    public function getServerSide($start, $length, $search, $orderColumn, $orderDir)
    {
        $columns = ['u.name', 'u.email', 'r.name', 'u.status', 'u.updated_at'];
        
        $sql = "SELECT u.*, r.name as role_name, r.slug as role_slug 
                FROM users u 
                LEFT JOIN roles r ON u.role_id = r.id
                WHERE u.is_deleted = 0";

        // Searching
        if (!empty($search)) {
            $search = $this->db->real_escape_string($search);
            $sql .= " AND (u.name LIKE '%$search%' 
                     OR u.email LIKE '%$search%' 
                     OR r.name LIKE '%$search%' 
                     OR u.status LIKE '%$search%')";
        }

        // Total filtered count
        $resultCount = $this->db->query($sql);
        $totalFiltered = $resultCount->num_rows;

        // Ordering
        $orderBy = isset($columns[$orderColumn]) ? $columns[$orderColumn] : 'u.created_at';
        $orderDir = strtoupper($orderDir) === 'ASC' ? 'ASC' : 'DESC';
        $sql .= " ORDER BY $orderBy $orderDir";

        // Pagination
        if ($length != -1) {
            $sql .= " LIMIT " . (int)$start . ", " . (int)$length;
        }

        $result = $this->db->query($sql);
        $data = $result->fetch_all(MYSQLI_ASSOC);

        return [
            'data' => $data,
            'totalFiltered' => $totalFiltered
        ];
    }
    /**
     * Get archived users (is_deleted = 1)
     */
    public function getArchived()
    {
        $result = $this->db->query("SELECT u.*, r.name as role_name, r.slug as role_slug 
                                    FROM users u 
                                    LEFT JOIN roles r ON u.role_id = r.id 
                                    WHERE u.is_deleted = 1
                                    ORDER BY u.updated_at DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Restore archived user
     */
    public function restore($id)
    {
        $stmt = $this->db->prepare("UPDATE users SET is_deleted = 0, status = 'Active' WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /**
     * Count archived users
     */
    public function countArchived()
    {
        $result = $this->db->query("SELECT COUNT(*) as cnt FROM users WHERE is_deleted = 1");
        $row = $result->fetch_assoc();
        return $row['cnt'] ?? 0;
    }

    /**
     * Permanent delete (Hard delete)
     */
    public function hardDelete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
