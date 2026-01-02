<?php
class ClusteringController
{
    private $teacherModel;
    private $evaluationModel;
    private $clusterResultModel;
    private $kmeansService;
    private $elbowMethodService;
    private $userModel;
    
    public function __construct()
    {
        $this->teacherModel = new TeacherModel();
        $this->evaluationModel = new EvaluationModel();
        $this->clusterResultModel = new ClusterResultModel();
        $this->userModel = new UserModel();
        
        // Konfigurasi K-Means untuk 3 cluster saja
        $this->kmeansService = new KMeansService([
            'max_iterations' => 300,
            'tolerance' => 0.0001,
            'distance_metric' => 'euclidean',
            'initialization' => 'kmeans++',
            'max_k' => 3
        ]);
        
        $this->elbowMethodService = new ElbowMethodService();
    }
    
    private function checkKepalaSekolahAccess()
    {
        if (!$this->userModel->isKepalaSekolah($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Hanya Kepala Sekolah yang dapat mengakses halaman ini!';
            header('Location: index.php?page=dashboard');
            exit();
        }
    }
    
    private function checkClusteringAccess()
    {
        // Admin hanya bisa menjalankan clustering, kepala sekolah bisa semua
        $isAdmin = $this->userModel->isAdmin($_SESSION['user_id']);
        $isKepalaSekolah = $this->userModel->isKepalaSekolah($_SESSION['user_id']);
        
        if (!$isAdmin && !$isKepalaSekolah) {
            $_SESSION['error'] = 'Anda tidak memiliki akses!';
            header('Location: index.php?page=dashboard');
            exit();
        }
    }
    
    public function index()
    {
        $this->checkKepalaSekolahAccess();
        header('Location: index.php?page=clustering&action=result');
        exit();
    }
    
    public function run()
    {
        $this->checkClusteringAccess();
        
        // Ambil data untuk clustering
        $teachers = $this->teacherModel->getWithEvaluations();
        
        if (count($teachers) < 3) {
            $_SESSION['error'] = 'Minimal diperlukan 3 guru untuk melakukan clustering!';
            header('Location: index.php?page=dashboard');
            exit();
        }
        
        // Ekstrak data skor
        $data = [];
        $teacherIds = [];
        
        foreach ($teachers as $teacher) {
            $data[] = $teacher['scores'];
            $teacherIds[] = $teacher['id'];
        }
        
        // SELALU gunakan K=3
        $k = 3;
        
        // Jalankan K-Means dengan K=3
        $result = $this->kmeansService->cluster($data, $k);
        
        // Simpan hasil
        $results = [];
        foreach ($result['assignments'] as $index => $clusterInfo) {
            $results[$teacherIds[$index]] = [
                'cluster' => $clusterInfo['cluster'] + 1,
                'label' => $clusterInfo['label']
            ];
        }
        
        $runAt = date('Y-m-d H:i:s');
        $this->clusterResultModel->saveResults($results, $runAt, $result);
        
        $_SESSION['success'] = 'Clustering berhasil dijalankan dengan 3 cluster!';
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
        $isKepalaSekolah = $this->userModel->isKepalaSekolah($_SESSION['user_id']);
        
        if (!$isKepalaSekolah) {
            $_SESSION['error'] = 'Hanya Kepala Sekolah yang dapat melihat hasil clustering!';
            header('Location: index.php?page=dashboard');
            exit();
        }
        
        $results = $this->clusterResultModel->getLatestResults();
        $summary = $this->clusterResultModel->getClusterSummary();
        $lastRun = $this->clusterResultModel->getLastRunDate();
        $metrics = $this->clusterResultModel->getLastClusteringMetrics();
        
        // Tentukan label cluster (hanya 3)
        $clusterLabels = [];
        foreach ($summary as $cluster) {
            if ($cluster['cluster'] == 1) {
                $clusterLabels[1] = ['label' => 'Terbaik', 'color' => 'bg-emerald-100', 'textColor' => 'text-emerald-800', 'border' => 'border-emerald-300'];
            } elseif ($cluster['cluster'] == 2) {
                $clusterLabels[2] = ['label' => 'Baik', 'color' => 'bg-green-100', 'textColor' => 'text-green-800', 'border' => 'border-green-300'];
            } elseif ($cluster['cluster'] == 3) {
                $clusterLabels[3] = ['label' => 'Perlu Bimbingan', 'color' => 'bg-red-100', 'textColor' => 'text-red-800', 'border' => 'border-red-300'];
            }
        }
        
        include 'Includes/header.php';
        include 'Views/clustering/result.php';
        include 'Includes/footer.php';
    }
    
    public function analysis()
    {
        $this->checkKepalaSekolahAccess();
        
        $teachers = $this->teacherModel->getWithEvaluations();
        
        if (count($teachers) < 3) {
            $_SESSION['error'] = 'Data tidak cukup untuk analisis! Minimal 3 guru.';
            header('Location: index.php?page=dashboard');
            exit();
        }
        
        $data = [];
        foreach ($teachers as $teacher) {
            $data[] = $teacher['scores'];
        }
        
        // Analisis hanya untuk K=2 dan K=3
        $optimalKResult = $this->elbowMethodService->findOptimalK($data, 3);
        
        include 'Includes/header.php';
        include 'Views/clustering/analysis.php';
        include 'Includes/footer.php';
    }
    
    public function export()
    {
        $this->checkKepalaSekolahAccess();
        
        $results = $this->clusterResultModel->getLatestResults();
        $summary = $this->clusterResultModel->getClusterSummary();
        
        if (empty($results)) {
            $_SESSION['error'] = 'Tidak ada data untuk diekspor!';
            header('Location: index.php?page=clustering&action=result');
            exit();
        }
        
        $format = $_GET['format'] ?? 'pdf';
        
        if ($format === 'excel') {
            $this->exportToExcel($results, $summary);
        } else {
            $this->exportToPDF($results, $summary);
        }
    }
    
    private function exportToExcel($results, $summary)
    {
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="hasil_clustering_' . date('Y-m-d') . '.xls"');
        
        echo "<table border='1'>";
        echo "<tr><th colspan='7' style='background-color: #4CAF50; color: white;'>HASIL CLUSTERING GURU - SMKN 8 BUTON</th></tr>";
        echo "<tr><th colspan='7'>Tanggal: " . date('d/m/Y H:i') . "</th></tr>";
        echo "<tr><th>No</th><th>Nama Guru</th><th>NIP</th><th>Jabatan</th><th>Cluster</th><th>Label</th><th>Rekomendasi</th></tr>";
        
        $counter = 1;
        foreach ($results as $result) {
            echo "<tr>";
            echo "<td>" . $counter++ . "</td>";
            echo "<td>" . htmlspecialchars($result['nama']) . "</td>";
            echo "<td>" . $result['nip'] . "</td>";
            echo "<td>" . htmlspecialchars($result['jabatan']) . "</td>";
            echo "<td>Cluster " . $result['cluster'] . "</td>";
            echo "<td>" . $result['label'] . "</td>";
            echo "<td>";
            if ($result['cluster'] == 1) {
                echo "Program pengembangan lanjutan";
            } elseif ($result['cluster'] == 2) {
                echo "Pelatihan keterampilan khusus";
            } else {
                echo "Program pembinaan khusus";
            }
            echo "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        exit();
    }
    
    private function exportToPDF($results, $summary)
    {
        // Simple HTML to PDF (gunakan library seperti TCPDF untuk produksi)
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="hasil_clustering_' . date('Y-m-d') . '.pdf"');
        
        $html = "<h1>HASIL CLUSTERING GURU - SMKN 8 BUTON</h1>";
        $html .= "<p>Tanggal: " . date('d/m/Y H:i') . "</p>";
        $html .= "<table border='1' cellpadding='5' cellspacing='0'>";
        $html .= "<tr><th>No</th><th>Nama Guru</th><th>NIP</th><th>Cluster</th><th>Label</th></tr>";
        
        $counter = 1;
        foreach ($results as $result) {
            $html .= "<tr>";
            $html .= "<td>" . $counter++ . "</td>";
            $html .= "<td>" . htmlspecialchars($result['nama']) . "</td>";
            $html .= "<td>" . $result['nip'] . "</td>";
            $html .= "<td>Cluster " . $result['cluster'] . "</td>";
            $html .= "<td>" . $result['label'] . "</td>";
            $html .= "</tr>";
        }
        
        $html .= "</table>";
        
        // For now, output HTML (in production, use TCPDF or similar)
        echo $html;
        exit();
    }
}