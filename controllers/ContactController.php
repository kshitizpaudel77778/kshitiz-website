<?php
require_once 'models/Contact.php';

class ContactController {
    private $contactModel;

    public function __construct() {
        $this->contactModel = new Contact();
    }

    public function index() {
        $message = '';
        $messageType = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->contactModel->sendMessage($_POST);
                $message = 'Thank you for your message! I\'ll get back to you soon.';
                $messageType = 'success';
            } catch (Exception $e) {
                $message = 'Error: ' . $e->getMessage();
                $messageType = 'error';
            }
        }

        $pageTitle = "Contact - Kshitiz Paudel";
        $pageDescription = "Get in touch for web development projects or technical support.";
        
        include 'views/contact/index.php';
    }
}
?>