<?php
/**
 * Base Model
 */
class Model {
    public $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Helper for basic single row fetch
     */
    public function find($table, $id) {
        $stmt = $this->db->prepare("SELECT * FROM $table WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Log an activity to audit_logs
     */
    public function logActivity($action, $module, $description) {
        try {
            $user_id = $_SESSION['user_id'] ?? null;
            $ip = getIP();
            
            // Convert null to 0 or leave as null if DB allows
            $stmt = $this->db->prepare("INSERT INTO audit_logs (user_id, action, module, description, ip_address) VALUES (?, ?, ?, ?, ?)");
            
            if ($stmt) {
                $stmt->bind_param("issss", $user_id, $action, $module, $description, $ip);
                $result = $stmt->execute();
                $stmt->close();
                return $result;
            } else {
                error_log("Failed to prepare audit log statement: " . $this->db->error);
            }
        } catch (Exception $e) {
            error_log("Error logging activity: " . $e->getMessage());
        }
        return false;
    }
}
