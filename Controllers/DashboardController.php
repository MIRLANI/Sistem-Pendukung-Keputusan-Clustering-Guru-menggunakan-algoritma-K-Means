<?php
class DashboardController
{
    private $teacherModel;
    private $criteriaModel;
    private $clusterResultModel;
    
    public function __construct()
    {
        $this->teacherModel = new TeacherModel();
        $this->criteriaModel = new CriteriaModel();
        $this->clusterResultModel = new ClusterResultModel();
    }
    
    public function index()
    {
        $data = [
            'total_teachers' => $this->teacherModel->count(),
            'total_criteria' => $this->criteriaModel->count(),
            'has_results' => $this->clusterResultModel->hasResults(),
            'last_run' => $this->clusterResultModel->getLastRunDate(),
            'cluster_summary' => $this->clusterResultModel->getClusterSummary()
        ];
        
        include 'Includes/header.php';
        include 'Views/dashboard.php';
        include 'Includes/footer.php';
    }
}