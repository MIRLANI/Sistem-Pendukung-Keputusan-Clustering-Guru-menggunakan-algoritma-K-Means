 index.php
<?php
session_start();
require_once 'config.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'login';

if (!isset($_SESSION['user_id']) && $page !== 'login' && $page !== 'auth/login') {
    header('Location: index.php?page=login');
    exit;
}

switch ($page) {
    case 'login':
        include 'views/login.php';
        break;
    case 'auth/login':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
        break;
    case 'logout':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;
    case 'dashboard':
        require_once 'controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;
    case 'teachers':
        require_once 'controllers/TeacherController.php';
        $controller = new TeacherController();
        $controller->index();
        break;
    case 'teachers/create':
        require_once 'controllers/TeacherController.php';
        $controller = new TeacherController();
        $controller->create();
        break;
    case 'teachers/store':
        require_once 'controllers/TeacherController.php';
        $controller = new TeacherController();
        $controller->store();
        break;
    case 'teachers/edit':
        require_once 'controllers/TeacherController.php';
        $controller = new TeacherController();
        $controller->edit($_GET['id']);
        break;
    case 'teachers/update':
        require_once 'controllers/TeacherController.php';
        $controller = new TeacherController();
        $controller->update($_GET['id']);
        break;
    case 'teachers/delete':
        require_once 'controllers/TeacherController.php';
        $controller = new TeacherController();
        $controller->delete($_GET['id']);
        break;
    case 'teachers/score':
        require_once 'controllers/TeacherController.php';
        $controller = new TeacherController();
        $controller->score($_GET['id']);
        break;
    case 'teachers/update_scores':
        require_once 'controllers/TeacherController.php';
        $controller = new TeacherController();
        $controller->updateScores($_GET['id']);
        break;
    case 'criteria':
        require_once 'controllers/CriteriaController.php';
        $controller = new CriteriaController();
        $controller->index();
        break;
    case 'criteria/edit':
        require_once 'controllers/CriteriaController.php';
        $controller = new CriteriaController();
        $controller->edit($_GET['id']);
        break;
    case 'criteria/update':
        require_once 'controllers/CriteriaController.php';
        $controller = new CriteriaController();
        $controller->update($_GET['id']);
        break;
    case 'clustering/run':
        require_once 'controllers/ClusteringController.php';
        $controller = new ClusteringController();
        $controller->run();
        break;
    case 'clustering/result':
        require_once 'controllers/ClusteringController.php';
        $controller = new ClusteringController();
        $controller->result();
        break;
    default:
        echo "Halaman tidak ditemukan.";
}
?>