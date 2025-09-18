<?php
require_once '../config/config.php';
require_once '../controllers/AdminController.php';

$adminController = new AdminController();

if (isLoggedIn()) {
    redirect('/admin/dashboard.php');
}

$adminController->login();
?>