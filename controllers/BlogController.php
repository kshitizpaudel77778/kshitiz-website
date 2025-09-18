<?php
require_once 'models/Blog.php';

class BlogController {
    private $blogModel;

    public function __construct() {
        $this->blogModel = new Blog();
    }

    public function index() {
        $page = $_GET['p'] ?? 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;
        
        $posts = $this->blogModel->getPublishedPosts();
        $categories = $this->blogModel->getCategories();
        
        $pageTitle = "Blog - Kshitiz Paudel";
        $pageDescription = "Latest articles, tips, and tutorials on web development and technology.";
        
        include 'views/blog/index.php';
    }

    public function single($slug) {
        $post = $this->blogModel->getBySlug($slug);
        
        if (!$post) {
            header("HTTP/1.0 404 Not Found");
            echo "Post not found";
            return;
        }

        // Increment views
        $this->blogModel->incrementViews($post['id']);
        
        $relatedPosts = $this->blogModel->getPublishedPosts(3);
        
        $pageTitle = $post['title'] . " - Kshitiz Paudel";
        $pageDescription = $post['excerpt'] ?? substr(strip_tags($post['content']), 0, 160);
        
        include 'views/blog/single.php';
    }
}
?>