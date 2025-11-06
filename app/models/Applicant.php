<?php
/**
 * Applicant Model (PPDB)
 */

require_once __DIR__ . '/Model.php';

class Applicant extends Model {
    protected $table = 'applicants';
    
    /**
     * Get applicants by status
     */
    public function getByStatus($status, $page = 1, $perPage = ADMIN_ITEMS_PER_PAGE) {
        return $this->paginate($page, $perPage, 'status = ?', [$status], 'created_at', 'DESC');
    }
    
    /**
     * Export to CSV
     */
    public function exportToCSV($status = null) {
        $sql = "SELECT * FROM {$this->table}";
        if ($status) {
            $sql .= " WHERE status = '$status'";
        }
        $sql .= " ORDER BY created_at DESC";
        
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
