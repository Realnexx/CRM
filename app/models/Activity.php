<?php
/**
 * Activity Model
 */
require_once 'Model.php';

class Activity extends Model {
    
    /**
     * Get all logs with user info
     */
    public function getAllLogs($limit = 1000) {
        $stmt = $this->db->prepare("SELECT a.*, u.name as user_name, u.image as user_image, u.username as user_handle
                                    FROM audit_logs a 
                                    LEFT JOIN users u ON a.user_id = u.id 
                                    ORDER BY a.created_at DESC 
                                    LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get logs by user ID
     */
    public function getLogsByUser($userId, $limit = 100) {
        $stmt = $this->db->prepare("SELECT * FROM audit_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT ?");
        $stmt->bind_param("ii", $userId, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Stats: Count Total
     */
    public function countTotal() {
        $res = $this->db->query("SELECT COUNT(*) as count FROM audit_logs");
        return $res->fetch_assoc()['count'];
    }

    /**
     * Stats: Count Today
     */
    public function countToday() {
        $res = $this->db->query("SELECT COUNT(*) as count FROM audit_logs WHERE DATE(created_at) = CURDATE()");
        return $res->fetch_assoc()['count'];
    }

    /**
     * Stats: Count Unique Users Today
     */
    public function countActiveUsersToday() {
        $res = $this->db->query("SELECT COUNT(DISTINCT user_id) as count FROM audit_logs WHERE DATE(created_at) = CURDATE() AND user_id IS NOT NULL");
        return $res->fetch_assoc()['count'];
    }

    /**
     * List unique modules for filtering
     */
    public function getUniqueModules() {
        $res = $this->db->query("SELECT DISTINCT module FROM audit_logs WHERE module IS NOT NULL AND module != '' ORDER BY module ASC");
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * List unique users who have logs
     */
    public function getInvolvedUsers() {
        $res = $this->db->query("SELECT DISTINCT u.id, u.name 
                                 FROM audit_logs a 
                                 JOIN users u ON a.user_id = u.id 
                                 ORDER BY u.name ASC");
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get logs for server-side DataTables
     */
    public function getServerSide($start, $length, $search, $orderColumn, $orderDir, $filters = []) {
        $columns = ['id', 'a.created_at', 'u.name', 'a.action', 'a.module', 'a.description', 'a.ip_address'];
        $orderBy = $columns[$orderColumn] ?? 'a.created_at';
        
        $where = " WHERE 1=1";
        $types = "";
        $params = [];

        if (!empty($search)) {
            $searchVal = "%$search%";
            $where .= " AND (u.name LIKE ? OR a.action LIKE ? OR a.module LIKE ? OR a.description LIKE ?)";
            $types .= "ssss";
            array_push($params, $searchVal, $searchVal, $searchVal, $searchVal);
        }

        if (!empty($filters['user_id'])) {
            $where .= " AND a.user_id = ?";
            $types .= "i";
            $params[] = $filters['user_id'];
        }

        if (!empty($filters['module'])) {
            $where .= " AND a.module = ?";
            $types .= "s";
            $params[] = $filters['module'];
        }

        if (!empty($filters['action'])) {
            $where .= " AND a.action LIKE ?";
            $types .= "s";
            $params[] = "%".$filters['action']."%";
        }

        // Total records
        $totalRes = $this->db->query("SELECT COUNT(*) as count FROM audit_logs");
        $totalRecords = $totalRes->fetch_assoc()['count'];

        // Filtered records
        $sqlCount = "SELECT COUNT(*) as count FROM audit_logs a LEFT JOIN users u ON a.user_id = u.id $where";
        $stmtCount = $this->db->prepare($sqlCount);
        if (!empty($params)) {
            $stmtCount->bind_param($types, ...$params);
        }
        $stmtCount->execute();
        $totalFiltered = $stmtCount->get_result()->fetch_assoc()['count'];

        // Data
        $sql = "SELECT a.*, u.name as user_name, u.image as user_image 
                FROM audit_logs a 
                LEFT JOIN users u ON a.user_id = u.id 
                $where 
                ORDER BY $orderBy $orderDir 
                LIMIT ?, ?";
        
        $types .= "ii";
        $params[] = $start;
        $params[] = $length;

        $stmt = $this->db->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        return [
            'totalFiltered' => $totalFiltered,
            'data' => $data
        ];
    }

    /**
     * Bulk Delete Logs
     */
    public function deleteMultiple($ids) {
        if (empty($ids)) return false;
        
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $types = str_repeat('i', count($ids));
        
        $stmt = $this->db->prepare("DELETE FROM audit_logs WHERE id IN ($placeholders)");
        $stmt->bind_param($types, ...$ids);
        return $stmt->execute();
    }
}
