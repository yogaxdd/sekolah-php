<?php
/**
 * Sitemap Controller
 */

require_once APP_PATH . '/models/Post.php';

class SitemapController {
    private $postModel;
    
    public function __construct() {
        $this->postModel = new Post();
    }
    
    public function index() {
        header('Content-Type: application/xml; charset=utf-8');
        
        echo '<?xml version="1.0" encoding="UTF-8"?>';
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        
        // Homepage
        echo '<url>';
        echo '<loc>' . url() . '</loc>';
        echo '<changefreq>daily</changefreq>';
        echo '<priority>1.0</priority>';
        echo '</url>';
        
        // Static pages
        $pages = ['news', 'announcements', 'events', 'profile', 'teachers', 'staff', 'gallery', 'documents', 'ppdb', 'contact'];
        foreach ($pages as $page) {
            echo '<url>';
            echo '<loc>' . url($page) . '</loc>';
            echo '<changefreq>weekly</changefreq>';
            echo '<priority>0.8</priority>';
            echo '</url>';
        }
        
        // News
        $news = $this->postModel->query("SELECT slug, updated_at FROM posts WHERE type = 'news' AND status = 'publish' ORDER BY published_at DESC LIMIT 100");
        foreach ($news as $item) {
            echo '<url>';
            echo '<loc>' . url('news/' . $item['slug']) . '</loc>';
            echo '<lastmod>' . date('Y-m-d', strtotime($item['updated_at'])) . '</lastmod>';
            echo '<changefreq>monthly</changefreq>';
            echo '<priority>0.6</priority>';
            echo '</url>';
        }
        
        // Pages
        $staticPages = $this->postModel->query("SELECT slug, updated_at FROM posts WHERE type = 'page' AND status = 'publish'");
        foreach ($staticPages as $item) {
            echo '<url>';
            echo '<loc>' . url('page/' . $item['slug']) . '</loc>';
            echo '<lastmod>' . date('Y-m-d', strtotime($item['updated_at'])) . '</lastmod>';
            echo '<changefreq>monthly</changefreq>';
            echo '<priority>0.7</priority>';
            echo '</url>';
        }
        
        echo '</urlset>';
        exit;
    }
}
