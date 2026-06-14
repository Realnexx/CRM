<?php
/**
 * Project Model
 */
require_once 'Model.php';

class Project extends Model {
    
    /**
     * Get all projects with client details
     */
    public function getAllWithClient() {
        $sql = "SELECT p.*, c.company_name as client_name 
                FROM projects p 
                JOIN clients c ON p.client_id = c.id 
                ORDER BY p.created_at DESC";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Find project by ID
     */
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM projects WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
