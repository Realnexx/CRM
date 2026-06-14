<?php
/**
 * Invoice Model
 */
require_once 'Model.php';

class Invoice extends Model {
    
    /**
     * Get all invoices with client details
     */
    public function getAllWithClient() {
        $sql = "SELECT i.*, c.company_name as client_name 
                FROM invoices i 
                JOIN clients c ON i.client_id = c.id 
                ORDER BY i.created_at DESC";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
