<?php
/**
 * Client Model
 */
require_once 'Model.php';

class Client extends Model {
    
    /**
     * Get all clients
     */
    public function getAll() {
        $result = $this->db->query("SELECT * FROM clients ORDER BY created_at DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Find client by ID
     */
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM clients WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Create new client
     */
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO clients (company_name, contact_person, email, phone, website, address, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", 
            $data['company_name'], 
            $data['contact_person'], 
            $data['email'], 
            $data['phone'], 
            $data['website'], 
            $data['address'], 
            $data['notes'], 
            $data['status']
        );
        return $stmt->execute();
    }
}
