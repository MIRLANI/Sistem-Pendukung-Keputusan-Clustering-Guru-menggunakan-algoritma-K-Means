<?php
class ClusterResultModel
{
    private $pdo;
    
    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    public function saveResults($results, $runAt, $metrics = null)
    {
        // Hapus hasil sebelumnya
        $this->pdo->exec("DELETE FROM cluster_results");
        
        $stmt = $this->pdo->prepare("
            INSERT INTO cluster_results (teacher_id, cluster, label, run_at, metrics) 
            VALUES (?, ?, ?, ?, ?)
        ");
        
        foreach ($results as $teacherId => $clusterInfo) {
            $metricsJson = $metrics ? json_encode([
                'inertia' => $metrics['inertia'] ?? null,
                'silhouette_score' => $metrics['silhouette_score'] ?? null,
                'davies_bouldin_index' => $metrics['davies_bouldin_index'] ?? null,
                'iterations' => $metrics['iterations'] ?? null
            ]) : null;
            
            $stmt->execute([
                $teacherId, 
                $clusterInfo['cluster'],
                $clusterInfo['label'],
                $runAt,
                $metricsJson
            ]);
        }
        
        return true;
    }
    
    public function getLatestResults()
    {
        $stmt = $this->pdo->query("
            SELECT cr.*, t.nama, t.nip, t.jabatan
            FROM cluster_results cr
            JOIN teachers t ON cr.teacher_id = t.id
            WHERE cr.run_at = (SELECT MAX(run_at) FROM cluster_results)
            ORDER BY cr.cluster, t.nama
        ");
        return $stmt->fetchAll();
    }
    
    public function getClusterSummary()
    {
        $stmt = $this->pdo->query("
            SELECT 
                cr.cluster,
                cr.label,
                COUNT(*) as jumlah_guru,
                AVG(e.score) as rata_rata_skor,
                MIN(e.score) as skor_terendah,
                MAX(e.score) as skor_tertinggi,
                STD(e.score) as standar_deviasi
            FROM cluster_results cr
            JOIN evaluations e ON cr.teacher_id = e.teacher_id
            WHERE cr.run_at = (SELECT MAX(run_at) FROM cluster_results)
            GROUP BY cr.cluster, cr.label
            ORDER BY rata_rata_skor DESC
        ");
        return $stmt->fetchAll();
    }
    
    public function getLastRunDate()
    {
        $stmt = $this->pdo->query("SELECT MAX(run_at) as last_run FROM cluster_results");
        $result = $stmt->fetch();
        return $result['last_run'] ?? null;
    }
    
    public function getLastClusteringMetrics()
    {
        $stmt = $this->pdo->query("
            SELECT metrics FROM cluster_results 
            WHERE run_at = (SELECT MAX(run_at) FROM cluster_results)
            LIMIT 1
        ");
        $result = $stmt->fetch();
        
        if ($result && $result['metrics']) {
            return json_decode($result['metrics'], true);
        }
        
        return null;
    }
    
    public function hasResults()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) as count FROM cluster_results");
        return $stmt->fetch()['count'] > 0;
    }
}