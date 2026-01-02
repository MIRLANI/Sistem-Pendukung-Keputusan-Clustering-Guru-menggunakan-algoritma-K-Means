<?php
session_start();

// Konfigurasi
require_once 'config.php';

// Autoload sederhana
spl_autoload_register(function ($class) {
    $directories = ['Models', 'Controllers', 'Services'];
    foreach ($directories as $directory) {
        $file = $directory . '/' . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Routing sederhana
$page = $_GET['page'] ?? 'login';
$action = $_GET['action'] ?? 'index';

// Cek session untuk halaman yang memerlukan login
$public_pages = ['login', 'logout'];
if (!in_array($page, $public_pages) && !isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login');
    exit();
}

// Handle routing
switch ($page) {
    case 'login':
        $controller = new AuthController();
        $controller->login();
        break;
        
    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;
        
    case 'dashboard':
        $controller = new DashboardController();
        $controller->index();
        break;
        
    case 'teachers':
        $controller = new TeacherController();
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'edit':
                $controller->edit($_GET['id'] ?? null);
                break;
            case 'delete':
                $controller->delete($_GET['id'] ?? null);
                break;
            case 'score':
                $controller->score($_GET['id'] ?? null);
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'criteria':
        $controller = new CriteriaController();
        $controller->index();
        break;
        
    case 'clustering':
        $controller = new ClusteringController();
        switch ($action) {
            case 'run':
                $controller->run();
                break;
            case 'analysis':
                $controller->analysis();
                break;
            case 'result':
                $controller->result();
                break;
            case 'export':
                $controller->export();
                break;
            default:
                $controller->index();
        }
        break;
        
    default:
        if (isset($_SESSION['user_id'])) {
            header('Location: index.php?page=dashboard');
        } else {
            header('Location: index.php?page=login');
        }
        exit();
}