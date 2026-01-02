<?php
class CriteriaController
{
    private $criteriaModel;
    
    public function __construct()
    {
        $this->criteriaModel = new CriteriaModel();
    }
    
    public function index()
    {
        $criteria = $this->criteriaModel->getAll();
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach ($_POST as $key => $value) {
                if (strpos($key, 'nama_') === 0) {
                    $id = str_replace('nama_', '', $key);
                    $data = ['nama' => trim($value)];
                    
                    if (empty($data['nama'])) {
                        $error = 'Nama kriteria tidak boleh kosong!';
                        break;
                    }
                    
                    $this->criteriaModel->update($id, $data);
                }
            }
            
            if (!$error) {
                $success = 'Data kriteria berhasil diperbarui!';
                $criteria = $this->criteriaModel->getAll(); // Refresh data
            }
        }
        
        include 'Includes/header.php';
        include 'Views/criteria/index.php';
        include 'Includes/footer.php';
    }
}