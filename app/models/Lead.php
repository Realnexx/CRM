<?php
/**
 * Lead Model
 */
require_once 'Model.php';

class Lead extends Model {
    
    /**
     * Get all leads
     */
    public function getAll() {
        $result = $this->db->query("SELECT * FROM leads ORDER BY created_at DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Find lead by ID
     */
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM leads WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Create new lead
     */
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO leads (name, email, phone, source, status, notes) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", 
            $data['name'], 
            $data['email'], 
            $data['phone'], 
            $data['source'], 
            $data['status'], 
            $data['notes']
        );
        return $stmt->execute();
    }
}
