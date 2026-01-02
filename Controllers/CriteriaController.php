 controllers/CriteriaController.php
<?php
require_once 'models/CriteriaModel.php';

class CriteriaController {
    private $criteriaModel;

    public function __construct() {
        global $pdo;
        $this->criteriaModel = new CriteriaModel($pdo);
    }

    public function index() {
        $criteria = $this->criteriaModel->all();
        include 'views/criteria/index.php';
    }

    public function edit($id) {
        $criterion = $this->criteriaModel->find($id);
        include 'views/criteria/edit.php';
    }

    public function update($id) {
        $nama = $_POST['nama'];
        if (empty($nama)) {
            $_SESSION['error'] = 'Nama kriteria wajib diisi.';
        } elseif ($this->criteriaModel->update($id, $nama)) {
            $_SESSION['success'] = 'Kriteria berhasil diupdate.';
        } else {
            $_SESSION['error'] = 'Gagal mengupdate kriteria.';
        }
        header('Location: index.php?page=criteria');
    }
}
?>