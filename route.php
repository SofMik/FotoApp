<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

require_once 'db.php';
require_once 'controllers/PageController.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/GalleryController.php';
require_once 'controllers/UploadController.php';
require_once 'controllers/CommentController.php';

$action = $_GET['action'] ?? 'home';

$page = new PageController();
$auth = new AuthController();

switch ($action) {
    case 'register':
        $auth->register();
        break;
    case 'login':
        $auth->login();
        break;
    case 'upload_foto':
        $controller = new UploadController();
        $controller->uploadFoto();
        break;
    case 'delete':
        $controller = new UploadController();
        $controller->deleteFoto();
        break;
    case 'add_comment':
        CommentController::add($pdo);
        break;
    case 'delete_comment':
        CommentController::delete($pdo);
        break;
    case 'logout':
        $auth->logout();
        break;
    case 'auth_home':
        if (!isset($_SESSION['username'])) {
            header("Location: route.php?action=home");
            exit;
        }
        $page->render('auth_home');
        break;
    default:
        $page->render($action);
        break;
}
