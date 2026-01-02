 controllers/DashboardController.php
<?php
require_once 'models/TeacherModel.php';
require_once 'models/CriteriaModel.php';
require_once 'models/ClusterResultModel.php';

class DashboardController {
    public function index() {
        global $pdo;
        $teacherModel = new TeacherModel($pdo);
        $criteriaModel = new CriteriaModel($pdo);
        $clusterModel = new ClusterResultModel($pdo);

        $numTeachers = $teacherModel->count();
        $numCriteria = $criteriaModel->count();
        $summary = $clusterModel->getSummary();
        $lastRun = $clusterModel->getLastRunTime();

        include 'views/dashboard.php';
    }
}
?>