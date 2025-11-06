<?php
/**
 * Announcement Controller
 */

require_once APP_PATH . '/models/Post.php';

class AnnouncementController {
    private $postModel;
    
    public function __construct() {
        $this->postModel = new Post();
    }
    
    public function index() {
        $page = intval(get('page', 1));
        $result = $this->postModel->getByType('announcement', $page);
        
        $announcements = $result['data'];
        $pagination = $result['pagination'];
        $pagination['base_url'] = url('announcements?');
        
        // Load view
        $pageTitle = 'Pengumuman';
        require_once APP_PATH . '/views/announcements/index.php';
    }
    
    public function show($slug) {
        $post = $this->postModel->findBySlug($slug);
        
        if (!$post || $post['type'] !== 'announcement' || $post['status'] !== 'publish') {
            http_response_code(404);
            require_once APP_PATH . '/views/errors/404.php';
            return;
        }
        
        // Load view
        $pageTitle = $post['title'];
        require_once APP_PATH . '/views/announcements/show.php';
    }
}
