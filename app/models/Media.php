<?php
/**
 * Media Model
 */

require_once __DIR__ . '/Model.php';

class Media extends Model {
    protected $table = 'media';
    
    /**
     * Get media by module
     */
    public function getByModule($module, $page = 1, $perPage = 12) {
        return $this->paginate($page, $perPage, 'module = ?', [$module], 'created_at', 'DESC');
    }
}
