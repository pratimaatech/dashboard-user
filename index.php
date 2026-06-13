<?php
session_start();

require_once __DIR__ . '/config/auth.php';
requireLogin(); // Redirects to login.php if not authenticated

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/controllers/UserController.php';

$action = isset($_GET['action']) ? trim($_GET['action']) : 'index';


$allowedActions = ['index', 'create', 'edit', 'view'];
if (!in_array($action, $allowedActions, true)) {
    $action = 'index';
} //Automatically:index

$controller = new UserController();

$controller->dispatch($action); 
