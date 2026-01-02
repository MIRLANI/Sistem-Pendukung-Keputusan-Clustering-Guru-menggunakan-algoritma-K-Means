 models/CriteriaModel.php
<?php
class CriteriaModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function all() {
        $stmt = $this->pdo->query("SELECT * FROM criteria");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM criteria WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $nama) {
        $stmt = $this->pdo->prepare("UPDATE criteria SET nama = ? WHERE id = ?");
        return $stmt->execute([$nama, $id]);
    }

    public function count() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM criteria");
        return $stmt->fetchColumn();
    }
}
?>