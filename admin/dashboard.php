<?php
require_once '../config/config.php';
require_once '../controllers/AdminController.php';

requireLogin();

$adminController = new AdminController();
$adminController->dashboard();
?>