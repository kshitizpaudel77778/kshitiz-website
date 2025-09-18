<?php
require_once 'models/Download.php';

class DownloadController {
    private $downloadModel;

    public function __construct() {
        $this->downloadModel = new Download();
    }

    public function index() {
        if (isset($_GET['download']) && is_numeric($_GET['download'])) {
            $this->handleDownload($_GET['download']);
            return;
        }

        $downloads = $this->downloadModel->getActiveDownloads();
        
        $pageTitle = "Downloads - Kshitiz Paudel";
        $pageDescription = "Free software, tools, and resources for developers.";
        
        include 'views/downloads/index.php';
    }

    private function handleDownload($id) {
        $download = $this->downloadModel->findById($id);
        
        if (!$download || $download['status'] !== 'active') {
            header("HTTP/1.0 404 Not Found");
            echo "File not found";
            return;
        }

        $filePath = __DIR__ . '/../assets' . $download['file_path'];
        
        if (!file_exists($filePath)) {
            echo "File not found on server";
            return;
        }

        // Increment download count
        $this->downloadModel->incrementDownloadCount($id);

        // Force download
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $download['file_name'] . '"');
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        
        readfile($filePath);
        exit;
    }
}
?>