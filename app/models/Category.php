<?php
/**
 * Category Model
 */

require_once __DIR__ . '/Model.php';

class Category extends Model {
    protected $table = 'categories';
    
    /**
     * Get categories by type
     */
    public function getByType($type) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE type = ? ORDER BY name ASC");
        $stmt->bind_param('s', $type);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Find by slug
     */
    public function findBySlug($slug, $type) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE slug = ? AND type = ?");
        $stmt->bind_param('ss', $slug, $type);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
