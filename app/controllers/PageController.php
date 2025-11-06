<?php
/**
 * Page Controller (for static pages)
 */

require_once APP_PATH . '/models/Post.php';

class PageController {
    private $postModel;
    
    public function __construct() {
        $this->postModel = new Post();
    }
    
    public function show($slug) {
        $page = $this->postModel->findBySlug($slug);
        
        if (!$page || $page['type'] !== 'page' || $page['status'] !== 'publish') {
            http_response_code(404);
            require_once APP_PATH . '/views/errors/404.php';
            return;
        }
        
        // Load view
        $pageTitle = $page['title'];
        require_once APP_PATH . '/views/page/show.php';
    }
}
