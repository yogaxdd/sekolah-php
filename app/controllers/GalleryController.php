<?php
/**
 * Gallery Controller
 */

require_once APP_PATH . '/models/Media.php';

class GalleryController {
    private $mediaModel;
    
    public function __construct() {
        $this->mediaModel = new Media();
    }
    
    public function index() {
        $page = intval(get('page', 1));
        $result = $this->mediaModel->getByModule('gallery', $page, 12);
        
        $media = $result['data'];
        $pagination = $result['pagination'];
        $pagination['base_url'] = url('gallery?');
        
        // Load view
        $pageTitle = 'Galeri';
        require_once APP_PATH . '/views/gallery/index.php';
    }
}
