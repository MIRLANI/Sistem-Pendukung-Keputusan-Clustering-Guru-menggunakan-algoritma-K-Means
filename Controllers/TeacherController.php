<?php
class TeacherController
{
    private $teacherModel;
    private $criteriaModel;
    private $evaluationModel;
    private $userModel;
    
    public function __construct()
    {
        $this->teacherModel = new TeacherModel();
        $this->criteriaModel = new CriteriaModel();
        $this->evaluationModel = new EvaluationModel();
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
        $isAdmin = $this->userModel->isAdmin($_SESSION['user_id']);
        $teachers = $this->teacherModel->getAll();
        
        include 'Includes/header.php';
        include 'Views/teachers/index.php';
        include 'Includes/footer.php';
    }
    
    public function create()
    {
        $this->checkAdminAccess();
        
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nama' => trim($_POST['nama'] ?? ''),
                'nip' => trim($_POST['nip'] ?? ''),
                'jabatan' => trim($_POST['jabatan'] ?? '')
            ];
            
            // Validasi
            if (empty($data['nama']) || empty($data['nip']) || empty($data['jabatan'])) {
                $error = 'Semua field harus diisi!';
            } elseif ($this->teacherModel->getByNip($data['nip'])) {
                $error = 'NIP sudah terdaftar!';
            } else {
                if ($this->teacherModel->create($data)) {
                    $success = 'Data guru berhasil ditambahkan!';
                    $_POST = [];
                } else {
                    $error = 'Gagal menambahkan data guru!';
                }
            }
        }
        
        include 'Includes/header.php';
        include 'Views/teachers/create.php';
        include 'Includes/footer.php';
    }
    
    public function edit($id = null)
    {
        $this->checkAdminAccess();
        
        if (!$id) {
            header('Location: index.php?page=teachers');
            exit();
        }
        
        $teacher = $this->teacherModel->getById($id);
        if (!$teacher) {
            header('Location: index.php?page=teachers');
            exit();
        }
        
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nama' => trim($_POST['nama'] ?? ''),
                'nip' => trim($_POST['nip'] ?? ''),
                'jabatan' => trim($_POST['jabatan'] ?? '')
            ];
            
            // Validasi
            if (empty($data['nama']) || empty($data['nip']) || empty($data['jabatan'])) {
                $error = 'Semua field harus diisi!';
            } elseif ($this->teacherModel->getByNip($data['nip'], $id)) {
                $error = 'NIP sudah terdaftar oleh guru lain!';
            } else {
                if ($this->teacherModel->update($id, $data)) {
                    $success = 'Data guru berhasil diperbarui!';
                    $teacher = $this->teacherModel->getById($id);
                } else {
                    $error = 'Gagal memperbarui data guru!';
                }
            }
        }
        
        include 'Includes/header.php';
        include 'Views/teachers/edit.php';
        include 'Includes/footer.php';
    }
    
    public function delete($id = null)
    {
        $this->checkAdminAccess();
        
        if (!$id) {
            header('Location: index.php?page=teachers');
            exit();
        }
        
        if ($this->teacherModel->delete($id)) {
            $_SESSION['success'] = 'Data guru berhasil dihapus!';
        } else {
            $_SESSION['error'] = 'Gagal menghapus data guru!';
        }
        
        header('Location: index.php?page=teachers');
        exit();
    }
    
    public function score($id = null)
    {
        $this->checkAdminAccess();
        
        if (!$id) {
            header('Location: index.php?page=teachers');
            exit();
        }
        
        $teacher = $this->teacherModel->getById($id);
        if (!$teacher) {
            header('Location: index.php?page=teachers');
            exit();
        }
        
        $criteria = $this->criteriaModel->getAll();
        $evaluations = $this->evaluationModel->getByTeacher($id);
        
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $allValid = true;
            
            foreach ($criteria as $criterion) {
                $score = $_POST['score_' . $criterion['id']] ?? 0;
                $score = floatval($score);
                
                if ($score < 0 || $score > 100) {
                    $error = 'Nilai harus antara 0-100!';
                    $allValid = false;
                    break;
                }
                
                $this->evaluationModel->save($id, $criterion['id'], $score);
            }
            
            if ($allValid) {
                $success = 'Nilai berhasil disimpan!';
                $evaluations = $this->evaluationModel->getByTeacher($id);
            }
        }
        
        include 'Includes/header.php';
        include 'Views/teachers/score.php';
        include 'Includes/footer.php';
    }
}