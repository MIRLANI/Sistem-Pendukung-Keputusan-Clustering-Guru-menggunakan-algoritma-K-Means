<?php
class EvaluationModel
{
    private $pdo;
    
    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    public function getByTeacher($teacherId)
    {
        $stmt = $this->pdo->prepare("
            SELECT e.*, c.nama as criteria_name 
            FROM evaluations e
            JOIN criteria c ON e.criteria_id = c.id
            WHERE e.teacher_id = ?
            ORDER BY e.criteria_id
        ");
        $stmt->execute([$teacherId]);
        return $stmt->fetchAll();
    }
    
    public function getScore($teacherId, $criteriaId)
    {
        $stmt = $this->pdo->prepare("
            SELECT score FROM evaluations 
            WHERE teacher_id = ? AND criteria_id = ?
        ");
        $stmt->execute([$teacherId, $criteriaId]);
        $result = $stmt->fetch();
        return $result ? $result['score'] : 0;
    }
    
    public function save($teacherId, $criteriaId, $score)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO evaluations (teacher_id, criteria_id, score) 
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE score = ?
        ");
        return $stmt->execute([$teacherId, $criteriaId, $score, $score]);
    }
    
    public function deleteByTeacher($teacherId)
    {
        $stmt = $this->pdo->prepare("DELETE FROM evaluations WHERE teacher_id = ?");
        return $stmt->execute([$teacherId]);
    }
    
    public function getAllScores()
    {
        $stmt = $this->pdo->query("
            SELECT t.id as teacher_id, c.id as criteria_id, 
                   COALESCE(e.score, 0) as score
            FROM teachers t
            CROSS JOIN criteria c
            LEFT JOIN evaluations e ON t.id = e.teacher_id AND c.id = e.criteria_id
            ORDER BY t.id, c.id
        ");
        
        $data = $stmt->fetchAll();
        $result = [];
        
        foreach ($data as $row) {
            $teacherId = $row['teacher_id'];
            if (!isset($result[$teacherId])) {
                $result[$teacherId] = [];
            }
            $result[$teacherId][] = (float)$row['score'];
        }
        
        return array_values($result);
    }
}