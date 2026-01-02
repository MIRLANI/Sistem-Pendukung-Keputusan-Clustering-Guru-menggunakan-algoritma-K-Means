<?php
class DashboardController
{
    private $teacherModel;
    private $criteriaModel;
    private $clusterResultModel;
    private $userModel;
    
    public function __construct()
    {
        $this->teacherModel = new TeacherModel();
        $this->criteriaModel = new CriteriaModel();
        $this->clusterResultModel = new ClusterResultModel();
        $this->userModel = new UserModel();
    }
    
    public function index()
    {
        // Cek role
        $isAdmin = $this->userModel->isAdmin($_SESSION['user_id']);
        $isKepalaSekolah = $this->userModel->isKepalaSekolah($_SESSION['user_id']);
        
        $data = [
            'total_teachers' => $this->teacherModel->count(),
            'total_criteria' => $this->criteriaModel->count(),
            'has_results' => $this->clusterResultModel->hasResults(),
            'last_run' => $this->clusterResultModel->getLastRunDate(),
            'cluster_summary' => $this->clusterResultModel->getClusterSummary(),
            'is_admin' => $isAdmin,
            'is_kepala_sekolah' => $isKepalaSekolah,
            'role_name' => $_SESSION['role_name'] ?? 'Pengguna'
        ];
        
        include 'Includes/header.php';
        include 'Views/dashboard.php';
        include 'Includes/footer.php';
    }
}