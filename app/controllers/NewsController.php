<?php
/**
 * News Controller
 */

require_once APP_PATH . '/models/Post.php';
require_once APP_PATH . '/models/Category.php';
require_once APP_PATH . '/models/Tag.php';

class NewsController {
    private $postModel;
    private $categoryModel;
    private $tagModel;
    
    public function __construct() {
        $this->postModel = new Post();
        $this->categoryModel = new Category();
        $this->tagModel = new Tag();
    }
    
    public function index() {
        $page = intval(get('page', 1));
        $categorySlug = get('category');
        $tagSlug = get('tag');
        $search = get('search');
        
        if ($search) {
            // Search
            $result = $this->postModel->search($search, 'news', $page);
            $posts = $result;
            $total = count($result);
            $pagination = paginate($total, $page, ITEMS_PER_PAGE, url('news?search=' . urlencode($search)));
        } elseif ($categorySlug) {
            // Filter by category
            $category = $this->categoryModel->findBySlug($categorySlug, 'news');
            if ($category) {
                $posts = $this->postModel->getByCategory($category['id'], $page);
                $total = $this->postModel->count("id IN (SELECT post_id FROM post_category WHERE category_id = ?)", [$category['id']]);
                $pagination = paginate($total, $page, ITEMS_PER_PAGE, url('news?category=' . $categorySlug));
            } else {
                $posts = [];
                $pagination = paginate(0, $page, ITEMS_PER_PAGE);
            }
        } elseif ($tagSlug) {
            // Filter by tag
            $tag = $this->tagModel->findBySlug($tagSlug);
            if ($tag) {
                $posts = $this->postModel->getByTag($tag['id'], $page);
                $total = $this->postModel->count("id IN (SELECT post_id FROM post_tag WHERE tag_id = ?)", [$tag['id']]);
                $pagination = paginate($total, $page, ITEMS_PER_PAGE, url('news?tag=' . $tagSlug));
            } else {
                $posts = [];
                $pagination = paginate(0, $page, ITEMS_PER_PAGE);
            }
        } else {
            // All news
            $result = $this->postModel->getByType('news', $page);
            $posts = $result['data'];
            $pagination = $result['pagination'];
            $pagination['base_url'] = url('news?');
        }
        
        // Get categories for sidebar
        $categories = $this->categoryModel->getByType('news');
        
        // Load view
        $pageTitle = 'Berita';
        require_once APP_PATH . '/views/news/index.php';
    }
    
    public function show($slug) {
        $post = $this->postModel->findBySlug($slug);
        
        if (!$post || $post['type'] !== 'news' || $post['status'] !== 'publish') {
            http_response_code(404);
            require_once APP_PATH . '/views/errors/404.php';
            return;
        }
        
        // Get categories and tags
        $categories = $this->postModel->getCategories($post['id']);
        $tags = $this->postModel->getTags($post['id']);
        
        // Get related news
        $relatedNews = $this->postModel->getRecent('news', 4);
        
        // Load view
        $pageTitle = $post['title'];
        require_once APP_PATH . '/views/news/show.php';
    }
}
