<?php
require_once 'models/Portfolio.php';

class PortfolioController {
    private $portfolioModel;

    public function __construct() {
        $this->portfolioModel = new Portfolio();
    }

    public function index() {
        $category = $_GET['category'] ?? null;
        
        if ($category) {
            $projects = $this->portfolioModel->getByCategory($category);
        } else {
            $projects = $this->portfolioModel->getActiveProjects();
        }
        
        $categories = $this->portfolioModel->getCategories();
        
        $pageTitle = "Portfolio - Kshitiz Paudel";
        $pageDescription = "Showcase of my web development and technical projects.";
        
        include 'views/portfolio/index.php';
    }
}
?>