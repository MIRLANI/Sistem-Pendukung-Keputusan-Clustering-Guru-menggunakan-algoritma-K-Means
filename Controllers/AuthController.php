<?php
class AuthController
{
    private $userModel;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
    }
    
    public function login()
    {
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $user = $this->userModel->getUserByUsername($username);
            
            if ($user && $this->userModel->verifyPassword($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['role_name'] = $user['role'] == 'admin' ? 'Admin' : 'Kepala Sekolah';
                
                header('Location: index.php?page=dashboard');
                exit();
            } else {
                $error = 'Username atau password salah!';
            }
        }
        
        include 'Views/login.php';
    }
    
    public function logout()
    {
        session_destroy();
        header('Location: index.php?page=login');
        exit();
    }
}