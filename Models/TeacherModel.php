<?php
class TeacherModel
{
    private $pdo;
    
    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    public function getAll()
    {
        $stmt = $this->pdo->query("
            SELECT t.*, 
                   (SELECT AVG(score) FROM evaluations WHERE teacher_id = t.id) as average_score
            FROM teachers t 
            ORDER BY t.created_at DESC
        ");
        return $stmt->fetchAll();
    }
    
    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM teachers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getByNip($nip, $excludeId = null)
    {
        $sql = "SELECT * FROM teachers WHERE nip = ?";
        $params = [$nip];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }
    
    public function create($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO teachers (nama, nip, jabatan) 
            VALUES (?, ?, ?)
        ");
        return $stmt->execute([$data['nama'], $data['nip'], $data['jabatan']]);
    }
    
    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE teachers 
            SET nama = ?, nip = ?, jabatan = ? 
            WHERE id = ?
        ");
        return $stmt->execute([$data['nama'], $data['nip'], $data['jabatan'], $id]);
    }
    
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM teachers WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function getWithEvaluations()
    {
        $stmt = $this->pdo->query("
            SELECT t.*, 
                   GROUP_CONCAT(CONCAT(e.criteria_id, ':', e.score) ORDER BY e.criteria_id) as evaluations
            FROM teachers t
            LEFT JOIN evaluations e ON t.id = e.teacher_id
            GROUP BY t.id
            HAVING COUNT(e.id) = (SELECT COUNT(*) FROM criteria)
            ORDER BY t.nama
        ");
        
        $teachers = $stmt->fetchAll();
        $result = [];
        
        foreach ($teachers as $teacher) {
            $scores = [];
            if ($teacher['evaluations']) {
                $pairs = explode(',', $teacher['evaluations']);
                foreach ($pairs as $pair) {
                    list($criteriaId, $score) = explode(':', $pair);
                    $scores[] = (float)$score;
                }
            }
            $result[] = [
                'id' => $teacher['id'],
                'nama' => $teacher['nama'],
                'nip' => $teacher['nip'],
                'jabatan' => $teacher['jabatan'],
                'scores' => $scores
            ];
        }
        
        return $result;
    }
    
    public function count()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) as count FROM teachers");
        return $stmt->fetch()['count'];
    }
    
    public function getTeacherScores($teacherId)
    {
        $stmt = $this->pdo->prepare("
            SELECT score FROM evaluations 
            WHERE teacher_id = ? 
            ORDER BY criteria_id
        ");
        $stmt->execute([$teacherId]);
        $results = $stmt->fetchAll(PDO::FETCH_COLUMN);
        return array_map('floatval', $results);
    }
}