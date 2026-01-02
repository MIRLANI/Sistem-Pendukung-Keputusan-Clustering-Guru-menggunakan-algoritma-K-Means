 models/EvaluationModel.php
<?php
class EvaluationModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getScores($teacherId) {
        $stmt = $this->pdo->prepare("SELECT criteria_id, score FROM evaluations WHERE teacher_id = ?");
        $stmt->execute([$teacherId]);
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function updateScores($teacherId, $scores) {
        foreach ($scores as $criteriaId => $score) {
            $stmt = $this->pdo->prepare("REPLACE INTO evaluations (teacher_id, criteria_id, score) VALUES (?, ?, ?)");
            $stmt->execute([$teacherId, $criteriaId, $score]);
        }
    }

    public function getAllData() {
        $criteria = (new CriteriaModel($this->pdo))->all();
        $teachers = (new TeacherModel($this->pdo))->all();
        $data = [];
        foreach ($teachers as $teacher) {
            $scores = $this->getScores($teacher['id']);
            $point = [];
            foreach ($criteria as $crit) {
                $point[] = isset($scores[$crit['id']]) ? $scores[$crit['id']] : 0;
            }
            $data[$teacher['id']] = $point;
        }
        return $data;
    }
}
?>