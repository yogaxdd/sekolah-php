<?php
/**
 * Post Model (News, Announcements, Pages)
 */

require_once __DIR__ . '/Model.php';

class Post extends Model {
    protected $table = 'posts';
    
    /**
     * Get posts by type with pagination
     */
    public function getByType($type, $page = 1, $perPage = ITEMS_PER_PAGE, $status = 'publish') {
        $where = "type = ? AND status = ?";
        $params = [$type, $status];
        return $this->paginate($page, $perPage, $where, $params, 'published_at', 'DESC');
    }
    
    /**
     * Get post by slug
     */
    public function findBySlug($slug) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE slug = ?");
        $stmt->bind_param('s', $slug);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    /**
     * Get posts with author info
     */
    public function getWithAuthor($type, $page = 1, $perPage = ITEMS_PER_PAGE) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT p.*, u.name as author_name 
                FROM {$this->table} p 
                LEFT JOIN users u ON p.author_id = u.id 
                WHERE p.type = ? AND p.status = 'publish' 
                ORDER BY p.published_at DESC 
                LIMIT ?, ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('sii', $type, $offset, $perPage);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get posts by category
     */
    public function getByCategory($categoryId, $page = 1, $perPage = ITEMS_PER_PAGE) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT p.* 
                FROM {$this->table} p 
                INNER JOIN post_category pc ON p.id = pc.post_id 
                WHERE pc.category_id = ? AND p.status = 'publish' 
                ORDER BY p.published_at DESC 
                LIMIT ?, ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('iii', $categoryId, $offset, $perPage);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get posts by tag
     */
    public function getByTag($tagId, $page = 1, $perPage = ITEMS_PER_PAGE) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT p.* 
                FROM {$this->table} p 
                INNER JOIN post_tag pt ON p.id = pt.post_id 
                WHERE pt.tag_id = ? AND p.status = 'publish' 
                ORDER BY p.published_at DESC 
                LIMIT ?, ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('iii', $tagId, $offset, $perPage);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Search posts
     */
    public function search($keyword, $type = 'news', $page = 1, $perPage = ITEMS_PER_PAGE) {
        $offset = ($page - 1) * $perPage;
        $searchTerm = "%$keyword%";
        
        $sql = "SELECT * FROM {$this->table} 
                WHERE (title LIKE ? OR content LIKE ?) 
                AND type = ? AND status = 'publish' 
                ORDER BY published_at DESC 
                LIMIT ?, ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('sssii', $searchTerm, $searchTerm, $type, $offset, $perPage);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get recent posts
     */
    public function getRecent($type = 'news', $limit = 5) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE type = ? AND status = 'publish' 
                ORDER BY published_at DESC 
                LIMIT ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('si', $type, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get categories for a post
     */
    public function getCategories($postId) {
        $sql = "SELECT c.* 
                FROM categories c 
                INNER JOIN post_category pc ON c.id = pc.category_id 
                WHERE pc.post_id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $postId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Get tags for a post
     */
    public function getTags($postId) {
        $sql = "SELECT t.* 
                FROM tags t 
                INNER JOIN post_tag pt ON t.id = pt.tag_id 
                WHERE pt.post_id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $postId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Attach categories to post
     */
    public function attachCategories($postId, $categoryIds) {
        // Delete existing
        $stmt = $this->conn->prepare("DELETE FROM post_category WHERE post_id = ?");
        $stmt->bind_param('i', $postId);
        $stmt->execute();
        
        // Insert new
        if (!empty($categoryIds)) {
            $stmt = $this->conn->prepare("INSERT INTO post_category (post_id, category_id) VALUES (?, ?)");
            foreach ($categoryIds as $categoryId) {
                $stmt->bind_param('ii', $postId, $categoryId);
                $stmt->execute();
            }
        }
    }
    
    /**
     * Attach tags to post
     */
    public function attachTags($postId, $tagIds) {
        // Delete existing
        $stmt = $this->conn->prepare("DELETE FROM post_tag WHERE post_id = ?");
        $stmt->bind_param('i', $postId);
        $stmt->execute();
        
        // Insert new
        if (!empty($tagIds)) {
            $stmt = $this->conn->prepare("INSERT INTO post_tag (post_id, tag_id) VALUES (?, ?)");
            foreach ($tagIds as $tagId) {
                $stmt->bind_param('ii', $postId, $tagId);
                $stmt->execute();
            }
        }
    }
}
