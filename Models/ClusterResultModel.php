 models/ClusterResultModel.php
<?php
class ClusterResultModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function saveResults($results, $runAt) {
        $this->pdo->exec("DELETE FROM cluster_results");
        foreach ($results as $teacherId => $cluster) {
            $stmt = $this->pdo->prepare("INSERT INTO cluster_results (teacher_id, cluster, run_at) VALUES (?, ?, ?)");
            $stmt->execute([$teacherId, $cluster, $runAt]);
        }
    }

    public function getLatestResults() {
        $stmt = $this->pdo->query("SELECT * FROM cluster_results ORDER BY run_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLastRunTime() {
        $stmt = $this->pdo->query("SELECT MAX(run_at) FROM cluster_results");
        return $stmt->fetchColumn();
    }

    public function getSummary() {
        $lastRun = $this->getLastRunTime();
        if (!$lastRun) return null;
        $stmt = $this->pdo->prepare("SELECT cluster, COUNT(*) as count FROM cluster_results WHERE run_at = ? GROUP BY cluster");
        $stmt->execute([$lastRun]);
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
?>