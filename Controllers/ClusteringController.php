 controllers/ClusteringController.php
<?php
require_once 'models/EvaluationModel.php';
require_once 'models/ClusterResultModel.php';
require_once 'services/KMeansService.php';

class ClusteringController {
    public function run() {
        global $pdo;
        $evaluationModel = new EvaluationModel($pdo);
        $data = $evaluationModel->getAllData();
        if (count($data) < 3) {
            $_SESSION['error'] = 'Data guru tidak cukup untuk clustering.';
            header('Location: index.php?page=dashboard');
            return;
        }

        $kmeans = new KMeansService(3, $data);
        $results = $kmeans->run();

         Label clusters based on average score
        $centroids = $kmeans->getCentroids();
        $averages = [];
        foreach ($centroids as $cluster => $centroid) {
            $averages[$cluster] = array_sum($centroid) / count($centroid);
        }
        arsort($averages);
        $labels = array_keys($averages);
        $mappedResults = [];
        foreach ($results as $teacherId => $cluster) {
            if ($labels[0] == $cluster) $mappedResults[$teacherId] = 1;  Terbaik
            elseif ($labels[1] == $cluster) $mappedResults[$teacherId] = 2;  Baik
            else $mappedResults[$teacherId] = 3;  Perlu Bimbingan
        }

        $clusterModel = new ClusterResultModel($pdo);
        $runAt = date('Y-m-d H:i:s');
        $clusterModel->saveResults($mappedResults, $runAt);

        $_SESSION['success'] = 'Clustering berhasil dijalankan.';
        header('Location: index.php?page=clustering/result');
    }

    public function result() {
        global $pdo;
        $clusterModel = new ClusterResultModel($pdo);
        $results = $clusterModel->getLatestResults();
        $lastRun = $clusterModel->getLastRunTime();

        $teacherModel = new TeacherModel($pdo);
        $grouped = [1 => [], 2 => [], 3 => []];
        foreach ($results as $result) {
            $teacher = $teacherModel->find($result['teacher_id']);
            $grouped[$result['cluster']][] = $teacher;
        }

        include 'views/clustering/result.php';
    }
}
?>