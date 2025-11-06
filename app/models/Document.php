<?php
/**
 * Document Model
 */

require_once __DIR__ . '/Model.php';

class Document extends Model {
    protected $table = 'documents';
    
    /**
     * Get documents with category
     */
    public function getWithCategory($page = 1, $perPage = ITEMS_PER_PAGE) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT d.*, c.name as category_name 
                FROM {$this->table} d 
                LEFT JOIN categories c ON d.category_id = c.id 
                ORDER BY d.created_at DESC 
                LIMIT ?, ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ii', $offset, $perPage);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Increment download count
     */
    public function incrementDownloads($id) {
        $sql = "UPDATE {$this->table} SET downloads_count = downloads_count + 1 WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
}
