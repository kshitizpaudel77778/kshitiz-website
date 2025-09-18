<?php
// Use absolute paths to avoid "file not found" errors
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Blog.php';
require_once __DIR__ . '/../models/Portfolio.php';
require_once __DIR__ . '/../models/Download.php';
require_once __DIR__ . '/../models/Contact.php';

class AdminController {
    private $userModel;
    private $blogModel;
    private $portfolioModel;
    private $downloadModel;
    private $contactModel;

    public function __construct() {
        $this->userModel = new User();
        $this->blogModel = new Blog();
        $this->portfolioModel = new Portfolio();
        $this->downloadModel = new Download();
        $this->contactModel = new Contact();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->authenticate($username, $password);
            
            if ($user) {
                session_start(); // make sure session is started
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                header('Location: /admin/dashboard.php');
                exit;
            } else {
                $error = 'Invalid credentials';
            }
        }

        include __DIR__ . '/../views/admin/login.php';
    }

    public function logout() {
        session_start(); // make sure session is started
        session_destroy();
        header('Location: /admin/');
        exit;
    }

    public function dashboard() {
        requireLogin(); // make sure this function is accessible
        
        // Get statistics
        $stats = [
            'total_posts' => count($this->blogModel->findAll()),
            'published_posts' => count($this->blogModel->getPublishedPosts()),
            'total_projects' => count($this->portfolioModel->findAll()),
            'total_downloads' => count($this->downloadModel->findAll()),
            'unread_messages' => $this->contactModel->getUnreadCount()
        ];

        include __DIR__ . '/../views/admin/dashboard.php';
    }
}
?>
