<?php
class ClusteringController
{

    

    private $teacherModel;
    private $evaluationModel;
    private $clusterResultModel;
    private $kmeansService;
    private $elbowMethodService;

    public function __construct()
    {
        $this->teacherModel = new TeacherModel();
        $this->evaluationModel = new EvaluationModel();
        $this->clusterResultModel = new ClusterResultModel();

        // Konfigurasi K-Means yang lebih canggih
        $this->kmeansService = new KMeansService([
            'max_iterations' => 300,
            'tolerance' => 0.0001,
            'distance_metric' => 'euclidean', // Bisa diubah ke 'cosine' untuk data dengan skala berbeda
            'initialization' => 'kmeans++'
        ]);

        $this->elbowMethodService = new ElbowMethodService();
    }

    public function run()
    {
        // Ambil data untuk clustering
        $teachers = $this->teacherModel->getWithEvaluations();

        if (count($teachers) < 3) {
            $_SESSION['error'] = 'Minimal diperlukan 3 guru untuk melakukan clustering!';
            header('Location: index.php?page=dashboard');
            exit();
        }

        // Tentukan K optimal menggunakan Elbow Method
        $data = [];
        $teacherIds = [];

        foreach ($teachers as $teacher) {
            $data[] = $teacher['scores'];
            $teacherIds[] = $teacher['id'];
        }

        // Gunakan K optimal atau tetap K=3
        $k = 3;

        // Opsional: Aktifkan pencarian K optimal
        $useOptimalK = false; // Set true untuk mengaktifkan

        if ($useOptimalK && count($teachers) >= 5) {
            $optimalKResult = $this->elbowMethodService->findOptimalK($data, min(8, count($teachers)));
            $k = $optimalKResult['optimal_k'];
            $_SESSION['clustering_info'] = [
                'optimal_k' => $k,
                'elbow_analysis' => $optimalKResult
            ];
        }

        // Jalankan K-Means dengan konfigurasi canggih
        $result = $this->kmeansService->cluster($data, $k);

        // Beri label cluster berdasarkan rata-rata skor centroid
        $labeledClusters = $this->labelClustersByQuality($result['centroids'], $result['assignments']);

        // Simpan hasil dengan informasi tambahan
        $results = [];
        foreach ($result['assignments'] as $index => $cluster) {
            $results[$teacherIds[$index]] = [
                'cluster' => $cluster + 1, // Ubah ke 1-based
                'label' => $labeledClusters[$cluster] ?? 'Cluster ' . ($cluster + 1)
            ];
        }

        $runAt = date('Y-m-d H:i:s');
        $this->clusterResultModel->saveResults($results, $runAt, $result);

        $_SESSION['success'] = "Clustering berhasil dijalankan dengan $k cluster!";
        $_SESSION['clustering_metrics'] = [
            'inertia' => $result['inertia'],
            'silhouette_score' => $result['silhouette_score'],
            'davies_bouldin_index' => $result['davies_bouldin_index'],
            'iterations' => $result['iterations']
        ];

        header('Location: index.php?page=clustering&action=result');
        exit();
    }

    public function result()
    {
        $results = $this->clusterResultModel->getLatestResults();
        $summary = $this->clusterResultModel->getClusterSummary();
        $lastRun = $this->clusterResultModel->getLastRunDate();
        $metrics = $this->clusterResultModel->getLastClusteringMetrics();

        // Tentukan label cluster
        $clusterLabels = [];
        foreach ($summary as $cluster) {
            $label = $this->getClusterLabel($cluster['cluster'], $cluster['rata_rata_skor']);
            $clusterLabels[$cluster['cluster']] = $label;
        }

        // Urutkan cluster berdasarkan kualitas
        uasort($clusterLabels, function ($a, $b) {
            $order = ['Sangat Baik' => 1, 'Baik' => 2, 'Cukup' => 3, 'Perlu Perbaikan' => 4, 'Perlu Bimbingan Intensif' => 5];
            return ($order[$a['label']] ?? 6) <=> ($order[$b['label']] ?? 6);
        });

        include 'Includes/header.php';
        include 'Views/clustering/result.php';
        include 'Includes/footer.php';
    }

    public function analysis()
    {
        // Halaman untuk analisis clustering
        $teachers = $this->teacherModel->getWithEvaluations();

        if (count($teachers) < 3) {
            $_SESSION['error'] = 'Data tidak cukup untuk analisis!';
            header('Location: index.php?page=dashboard');
            exit();
        }

        $data = [];
        foreach ($teachers as $teacher) {
            $data[] = $teacher['scores'];
        }

        // Analisis K optimal
        $optimalKResult = $this->elbowMethodService->findOptimalK($data, min(10, count($teachers)));

        include 'Includes/header.php';
        include 'Views/clustering/analysis.php';
        include 'Includes/footer.php';
    }

    private function labelClustersByQuality($centroids, $assignments)
    {
        // Hitung rata-rata skor untuk setiap centroid
        $centroidAverages = [];
        foreach ($centroids as $index => $centroid) {
            $centroidAverages[$index] = array_sum($centroid) / count($centroid);
        }

        // Urutkan centroid berdasarkan rata-rata (descending)
        arsort($centroidAverages);

        // Beri label berdasarkan ranking untuk 3 cluster
        $labels = [];
        $rank = 0;
        foreach ($centroidAverages as $centroidIndex => $average) {
            if ($rank == 0) {
                $labels[$centroidIndex] = 'Terbaik';
            } elseif ($rank == 1) {
                $labels[$centroidIndex] = 'Baik';
            } else {
                $labels[$centroidIndex] = 'Perlu Bimbingan';
            }
            $rank++;
        }

        return $labels;
    }

    private function getClusterLabel($clusterNumber, $averageScore)
    {
        if ($averageScore >= 80) {
            return ['label' => 'Sangat Baik', 'color' => 'bg-emerald-100', 'textColor' => 'text-emerald-800'];
        } elseif ($averageScore >= 70) {
            return ['label' => 'Baik', 'color' => 'bg-green-100', 'textColor' => 'text-green-800'];
        } elseif ($averageScore >= 60) {
            return ['label' => 'Cukup', 'color' => 'bg-yellow-100', 'textColor' => 'text-yellow-800'];
        } elseif ($averageScore >= 50) {
            return ['label' => 'Perlu Perbaikan', 'color' => 'bg-orange-100', 'textColor' => 'text-orange-800'];
        } else {
            return ['label' => 'Perlu Bimbingan Intensif', 'color' => 'bg-red-100', 'textColor' => 'text-red-800'];
        }
    }


    // Tambahkan di class ClusteringController
    private function getTeacherScores($teacherId)
    {
        // Method untuk mendapatkan skor guru
        $evaluations = $this->evaluationModel->getByTeacher($teacherId);
        $scores = [];
        foreach ($evaluations as $eval) {
            $scores[] = (float)$eval['score'];
        }
        return $scores;
    }

    // Tambahkan method runOptimized
    public function runOptimized()
    {
        // Ambil data untuk clustering
        $teachers = $this->teacherModel->getWithEvaluations();

        if (count($teachers) < 3) {
            $_SESSION['error'] = 'Minimal diperlukan 3 guru untuk melakukan clustering!';
            header('Location: index.php?page=dashboard');
            exit();
        }

        // Tentukan K optimal
        $data = [];
        $teacherIds = [];

        foreach ($teachers as $teacher) {
            $data[] = $teacher['scores'];
            $teacherIds[] = $teacher['id'];
        }

        // Gunakan Elbow Method untuk menentukan K optimal
        $optimalKResult = $this->elbowMethodService->findOptimalK($data, min(8, count($teachers)));
        $k = $optimalKResult['optimal_k'];

        // Jalankan clustering dengan K optimal
        $result = $this->kmeansService->cluster($data, $k);

        // Beri label cluster
        $labeledClusters = $this->labelClustersByQuality($result['centroids'], $result['assignments']);

        // Simpan hasil
        $results = [];
        foreach ($result['assignments'] as $index => $cluster) {
            $results[$teacherIds[$index]] = [
                'cluster' => $cluster + 1,
                'label' => $labeledClusters[$cluster] ?? 'Cluster ' . ($cluster + 1)
            ];
        }

        $runAt = date('Y-m-d H:i:s');
        $this->clusterResultModel->saveResults($results, $runAt, $result);

        $_SESSION['success'] = "Clustering berhasil dijalankan dengan K optimal = $k cluster!";
        $_SESSION['clustering_metrics'] = [
            'inertia' => $result['inertia'],
            'silhouette_score' => $result['silhouette_score'],
            'davies_bouldin_index' => $result['davies_bouldin_index'],
            'iterations' => $result['iterations']
        ];

        header('Location: index.php?page=clustering&action=result');
        exit();
    }
}
