 controllers/TeacherController.php
<?php
require_once 'models/TeacherModel.php';
require_once 'models/CriteriaModel.php';
require_once 'models/EvaluationModel.php';

class TeacherController {
    private $teacherModel;
    private $criteriaModel;
    private $evaluationModel;

    public function __construct() {
        global $pdo;
        $this->teacherModel = new TeacherModel($pdo);
        $this->criteriaModel = new CriteriaModel($pdo);
        $this->evaluationModel = new EvaluationModel($pdo);
    }

    public function index() {
        $teachers = $this->teacherModel->all();
        include 'views/teachers/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
        } else {
            include 'views/teachers/create.php';
        }
    }

    public function store() {
        $data = $_POST;
        if (empty($data['nama']) || empty($data['nip']) || empty($data['jabatan'])) {
            $_SESSION['error'] = 'Semua field wajib diisi.';
        } elseif ($this->teacherModel->create($data)) {
            $_SESSION['success'] = 'Guru berhasil ditambahkan.';
        } else {
            $_SESSION['error'] = 'Gagal menambahkan guru. NIP mungkin sudah ada.';
        }
        header('Location: index.php?page=teachers');
    }

    public function edit($id) {
        $teacher = $this->teacherModel->find($id);
        include 'views/teachers/edit.php';
    }

    public function update($id) {
        $data = $_POST;
        if (empty($data['nama']) || empty($data['nip']) || empty($data['jabatan'])) {
            $_SESSION['error'] = 'Semua field wajib diisi.';
        } elseif ($this->teacherModel->update($id, $data)) {
            $_SESSION['success'] = 'Guru berhasil diupdate.';
        } else {
            $_SESSION['error'] = 'Gagal mengupdate guru. NIP mungkin sudah ada.';
        }
        header('Location: index.php?page=teachers');
    }

    public function delete($id) {
        if ($this->teacherModel->delete($id)) {
            $_SESSION['success'] = 'Guru berhasil dihapus.';
        } else {
            $_SESSION['error'] = 'Gagal menghapus guru.';
        }
        header('Location: index.php?page=teachers');
    }

    public function score($id) {
        $teacher = $this->teacherModel->find($id);
        $criteria = $this->criteriaModel->all();
        $scores = $this->evaluationModel->getScores($id);
        include 'views/teachers/score.php';
    }

    public function updateScores($id) {
        $scores = $_POST['scores'];
        foreach ($scores as &$score) {
            $score = floatval($score);
            if ($score < 0 || $score > 100) {
                $_SESSION['error'] = 'Skor harus antara 0-100.';
                header("Location: index.php?page=teachers/score&id=$id");
                return;
            }
        }
        $this->evaluationModel->updateScores($id, $scores);
        $_SESSION['success'] = 'Skor berhasil diupdate.';
        header('Location: index.php?page=teachers');
    }
}
?>