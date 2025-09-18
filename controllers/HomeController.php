<?php
require_once 'models/Blog.php';
require_once 'models/Portfolio.php';

class HomeController {
    private $blogModel;
    private $portfolioModel;

    public function __construct() {
        $this->blogModel = new Blog();
        $this->portfolioModel = new Portfolio();
    }

    public function index() {
        // Get latest blog posts and portfolio items for homepage
        $latestPosts = $this->blogModel->getPublishedPosts(3);
        $featuredProjects = $this->portfolioModel->getActiveProjects(6);
        
        $pageTitle = "Kshitiz Paudel - Web Developer & Technical Support";
        $pageDescription = "Turning ideas into clean code and smart solutions. Portfolio and blog of Kshitiz Paudel.";
        
        include 'views/home/index.php';
    }
}
?>