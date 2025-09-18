<?php
require_once 'config/config.php';
require_once 'controllers/HomeController.php';

$controller = new HomeController();
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        $controller->index();
        break;
    case 'blog':
        require_once 'controllers/BlogController.php';
        $blogController = new BlogController();
        if (isset($_GET['slug'])) {
            $blogController->single($_GET['slug']);
        } else {
            $blogController->index();
        }
        break;
    case 'portfolio':
        require_once 'controllers/PortfolioController.php';
        $portfolioController = new PortfolioController();
        $portfolioController->index();
        break;
    case 'downloads':
        require_once 'controllers/DownloadController.php';
        $downloadController = new DownloadController();
        $downloadController->index();
        break;
    case 'contact':
        require_once 'controllers/ContactController.php';
        $contactController = new ContactController();
        $contactController->index();
        break;
    default:
        $controller->index();
}
?>