 controllers/AuthController.php
<?php
require_once 'models/UserModel.php';

class AuthController {
    private $userModel;

    public function __construct() {
        global $pdo;
        $this->userModel = new UserModel($pdo);
    }

    public function login() {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $user = $this->userModel->findByUsername($username);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: index.php?page=dashboard');
        } else {
            $_SESSION['error'] = 'Username atau password salah.';
            header('Location: index.php?page=login');
        }
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?page=login');
    }
}
?>