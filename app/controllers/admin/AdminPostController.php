<?php
/**
 * Admin Post Controller (News, Announcements, Pages)
 */

require_once APP_PATH . '/models/Post.php';
require_once APP_PATH . '/models/Category.php';
require_once APP_PATH . '/models/Tag.php';

class AdminPostController {
    private $postModel;
    private $categoryModel;
    private $tagModel;
    private $type;
    
    public function __construct() {
        requireLogin();
        
        $this->postModel = new Post();
        $this->categoryModel = new Category();
        $this->tagModel = new Tag();
        
        // Determine post type from route
        $route = get('route', 'posts');
        if (strpos($route, 'news') !== false) {
            $this->type = 'news';
        } elseif (strpos($route, 'announcement') !== false) {
            $this->type = 'announcement';
        } elseif (strpos($route, 'page') !== false) {
            $this->type = 'page';
        } else {
            $this->type = get('type', 'news');
        }
    }
    
    public function index() {
        $page = intval(get('page', 1));
        $search = get('search');
        
        $where = "type = ?";
        $params = [$this->type];
        
        if ($search) {
            $where .= " AND (title LIKE ? OR content LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $result = $this->postModel->paginate($page, ADMIN_ITEMS_PER_PAGE, $where, $params, 'created_at', 'DESC');
        
        $posts = $result['data'];
        $pagination = $result['pagination'];
        $pagination['base_url'] = adminUrl($this->type . '?');
        
        // Load view
        $pageTitle = $this->getTypeLabel() . ' - List';
        require_once APP_PATH . '/views/admin/posts/index.php';
    }
    
    public function create() {
        if (isPost()) {
            // Verify CSRF
            if (!verifyCsrfToken(post('csrf_token'))) {
                setFlash('error', 'Invalid CSRF token');
                redirect(adminUrl($this->type . '?action=create'));
                return;
            }
            
            // Validate input
            $title = cleanInput(post('title'));
            $slug = cleanInput(post('slug')) ?: createSlug($title);
            $excerpt = cleanInput(post('excerpt'));
            $content = post('content'); // Don't clean HTML content
            $status = post('status', 'draft');
            $categoryIds = post('categories', []);
            $tagNames = post('tags', '');
            
            if (empty($title)) {
                setFlash('error', 'Judul wajib diisi');
                redirect(adminUrl($this->type . '?action=create'));
                return;
            }
            
            // Handle cover upload
            $coverPath = null;
            if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
                $upload = uploadImage($_FILES['cover'], $this->type);
                if ($upload['success']) {
                    $coverPath = $upload['path'];
                } else {
                    setFlash('error', $upload['error']);
                    redirect(adminUrl($this->type . '?action=create'));
                    return;
                }
            }
            
            // Insert post
            $data = [
                'title' => $title,
                'slug' => $slug,
                'excerpt' => $excerpt,
                'content' => $content,
                'cover_path' => $coverPath,
                'status' => $status,
                'type' => $this->type,
                'author_id' => $_SESSION['user_id'],
                'published_at' => $status === 'publish' ? date('Y-m-d H:i:s') : null
            ];
            
            $postId = $this->postModel->insert($data);
            
            if ($postId) {
                // Attach categories
                if (!empty($categoryIds)) {
                    $this->postModel->attachCategories($postId, $categoryIds);
                }
                
                // Attach tags
                if (!empty($tagNames)) {
                    $tags = explode(',', $tagNames);
                    $tagIds = [];
                    foreach ($tags as $tagName) {
                        $tagName = trim($tagName);
                        if (!empty($tagName)) {
                            $tagIds[] = $this->tagModel->getOrCreate($tagName);
                        }
                    }
                    if (!empty($tagIds)) {
                        $this->postModel->attachTags($postId, $tagIds);
                    }
                }
                
                setFlash('success', $this->getTypeLabel() . ' berhasil ditambahkan');
                redirect(adminUrl($this->type));
            } else {
                setFlash('error', 'Gagal menambahkan ' . $this->getTypeLabel());
            }
        }
        
        // Get categories
        $categories = $this->categoryModel->getByType('news');
        
        // Load view
        $pageTitle = 'Tambah ' . $this->getTypeLabel();
        require_once APP_PATH . '/views/admin/posts/create.php';
    }
    
    public function edit($id) {
        $post = $this->postModel->find($id);
        
        if (!$post || $post['type'] !== $this->type) {
            setFlash('error', $this->getTypeLabel() . ' tidak ditemukan');
            redirect(adminUrl($this->type));
            return;
        }
        
        if (isPost()) {
            // Verify CSRF
            if (!verifyCsrfToken(post('csrf_token'))) {
                setFlash('error', 'Invalid CSRF token');
                redirect(adminUrl($this->type . '?action=edit&id=' . $id));
                return;
            }
            
            // Validate input
            $title = cleanInput(post('title'));
            $slug = cleanInput(post('slug')) ?: createSlug($title);
            $excerpt = cleanInput(post('excerpt'));
            $content = post('content');
            $status = post('status', 'draft');
            $categoryIds = post('categories', []);
            $tagNames = post('tags', '');
            
            if (empty($title)) {
                setFlash('error', 'Judul wajib diisi');
                redirect(adminUrl($this->type . '?action=edit&id=' . $id));
                return;
            }
            
            // Handle cover upload
            $coverPath = $post['cover_path'];
            if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
                // Delete old cover
                if ($coverPath) {
                    deleteUploadedFile($coverPath);
                }
                
                $upload = uploadImage($_FILES['cover'], $this->type);
                if ($upload['success']) {
                    $coverPath = $upload['path'];
                } else {
                    setFlash('error', $upload['error']);
                    redirect(adminUrl($this->type . '?action=edit&id=' . $id));
                    return;
                }
            }
            
            // Update post
            $data = [
                'title' => $title,
                'slug' => $slug,
                'excerpt' => $excerpt,
                'content' => $content,
                'cover_path' => $coverPath,
                'status' => $status,
                'published_at' => $status === 'publish' && !$post['published_at'] ? date('Y-m-d H:i:s') : $post['published_at']
            ];
            
            $result = $this->postModel->update($id, $data);
            
            if ($result) {
                // Update categories
                $this->postModel->attachCategories($id, $categoryIds);
                
                // Update tags
                if (!empty($tagNames)) {
                    $tags = explode(',', $tagNames);
                    $tagIds = [];
                    foreach ($tags as $tagName) {
                        $tagName = trim($tagName);
                        if (!empty($tagName)) {
                            $tagIds[] = $this->tagModel->getOrCreate($tagName);
                        }
                    }
                    $this->postModel->attachTags($id, $tagIds);
                } else {
                    $this->postModel->attachTags($id, []);
                }
                
                setFlash('success', $this->getTypeLabel() . ' berhasil diupdate');
                redirect(adminUrl($this->type));
            } else {
                setFlash('error', 'Gagal mengupdate ' . $this->getTypeLabel());
            }
        }
        
        // Get categories
        $categories = $this->categoryModel->getByType('news');
        $postCategories = $this->postModel->getCategories($id);
        $postCategoryIds = array_column($postCategories, 'id');
        
        // Get tags
        $postTags = $this->postModel->getTags($id);
        $postTagNames = implode(', ', array_column($postTags, 'name'));
        
        // Load view
        $pageTitle = 'Edit ' . $this->getTypeLabel();
        require_once APP_PATH . '/views/admin/posts/edit.php';
    }
    
    public function delete($id) {
        requireAdmin();
        
        $post = $this->postModel->find($id);
        
        if (!$post || $post['type'] !== $this->type) {
            setFlash('error', $this->getTypeLabel() . ' tidak ditemukan');
            redirect(adminUrl($this->type));
            return;
        }
        
        // Delete cover image
        if ($post['cover_path']) {
            deleteUploadedFile($post['cover_path']);
        }
        
        // Delete post
        $result = $this->postModel->delete($id);
        
        if ($result) {
            setFlash('success', $this->getTypeLabel() . ' berhasil dihapus');
        } else {
            setFlash('error', 'Gagal menghapus ' . $this->getTypeLabel());
        }
        
        redirect(adminUrl($this->type));
    }
    
    private function getTypeLabel() {
        $labels = [
            'news' => 'Berita',
            'announcement' => 'Pengumuman',
            'page' => 'Halaman'
        ];
        return $labels[$this->type] ?? 'Post';
    }
}
