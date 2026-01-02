<?php
class CriteriaController
{
    private $criteriaModel;
    private $userModel;
    
    public function __construct()
    {
        $this->criteriaModel = new CriteriaModel();
        $this->userModel = new UserModel();
    }
    
    private function checkAdminAccess()
    {
        if (!$this->userModel->isAdmin($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Anda tidak memiliki akses ke halaman ini!';
            header('Location: index.php?page=dashboard');
            exit();
        }
    }
    
    public function index()
    {
        $this->checkAdminAccess();
        
        $criteria = $this->criteriaModel->getAll();
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach ($_POST as $key => $value) {
                if (strpos($key, 'nama_') === 0) {
                    $id = str_replace('nama_', '', $key);
                    $data = ['nama' => trim($value)];
                    
                    if (empty($data['nama'])) {
                        $error = 'Nama kriteria tidak boleh kosong!';
                        break;
                    }
                    
                    $this->criteriaModel->update($id, $data);
                }
            }
            
            if (!$error) {
                $success = 'Data kriteria berhasil diperbarui!';
                $criteria = $this->criteriaModel->getAll();
            }
        }
        
        include 'Includes/header.php';
        include 'Views/criteria/index.php';
        include 'Includes/footer.php';
    }
}