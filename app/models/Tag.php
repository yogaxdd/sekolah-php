<?php
/**
 * Tag Model
 */

require_once __DIR__ . '/Model.php';

class Tag extends Model {
    protected $table = 'tags';
    
    /**
     * Find by slug
     */
    public function findBySlug($slug) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE slug = ?");
        $stmt->bind_param('s', $slug);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    /**
     * Get or create tag
     */
    public function getOrCreate($name) {
        $slug = createSlug($name);
        $tag = $this->findBySlug($slug);
        
        if ($tag) {
            return $tag['id'];
        }
        
        return $this->insert(['name' => $name, 'slug' => $slug]);
    }
}
