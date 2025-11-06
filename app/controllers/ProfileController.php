<?php
/**
 * Profile Controller
 */

require_once APP_PATH . '/models/Post.php';

class ProfileController {
    private $postModel;
    
    public function __construct() {
        $this->postModel = new Post();
    }
    
    public function index() {
        // Get profile page
        $page = $this->postModel->findBySlug('profil-sekolah');
        
        if (!$page) {
            // Create default profile page if not exists
            $page = [
                'title' => 'Profil Sekolah',
                'content' => '<h3>Sejarah</h3><p>Sekolah kami didirikan pada tahun 1985 dengan visi menjadi lembaga pendidikan terdepan yang menghasilkan generasi unggul dan berakhlak mulia.</p><h3>Visi</h3><p>Menjadi sekolah unggulan yang menghasilkan lulusan berkualitas, berakhlak mulia, dan berwawasan global.</p><h3>Misi</h3><ul><li>Menyelenggarakan pendidikan berkualitas</li><li>Mengembangkan potensi siswa secara optimal</li><li>Membentuk karakter siswa yang berakhlak mulia</li></ul>',
                'cover_path' => null
            ];
        }
        
        // Load view
        $pageTitle = $page['title'];
        require_once APP_PATH . '/views/profile/index.php';
    }
}
