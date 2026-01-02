<?php
class CriteriaModel
{
    private $pdo;
    
    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM criteria ORDER BY id");
        return $stmt->fetchAll();
    }
    
    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM criteria WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("UPDATE criteria SET nama = ? WHERE id = ?");
        return $stmt->execute([$data['nama'], $id]);
    }
    
    public function count()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) as count FROM criteria");
        return $stmt->fetch()['count'];
    }
}