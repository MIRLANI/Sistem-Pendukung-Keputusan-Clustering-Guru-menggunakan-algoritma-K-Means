 models/TeacherModel.php
<?php
class TeacherModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function all() {
        $stmt = $this->pdo->query("SELECT * FROM teachers");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM teachers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("INSERT INTO teachers (nama, nip, jabatan) VALUES (?, ?, ?)");
        return $stmt->execute([$data['nama'], $data['nip'], $data['jabatan']]);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE teachers SET nama = ?, nip = ?, jabatan = ? WHERE id = ?");
        return $stmt->execute([$data['nama'], $data['nip'], $data['jabatan'], $id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM teachers WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function count() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM teachers");
        return $stmt->fetchColumn();
    }
}
?>