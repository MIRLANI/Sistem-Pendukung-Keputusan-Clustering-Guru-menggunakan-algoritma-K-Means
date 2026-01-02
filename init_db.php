 init_db.php
<?php
require_once 'config.php';

try {
     Create tables
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS teachers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        nip VARCHAR(20) UNIQUE NOT NULL,
        jabatan VARCHAR(50) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS criteria (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS evaluations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        teacher_id INT NOT NULL,
        criteria_id INT NOT NULL,
        score DECIMAL(8,2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (teacher_id) REFERENCES teachers(id),
        FOREIGN KEY (criteria_id) REFERENCES criteria(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS cluster_results (
        id INT AUTO_INCREMENT PRIMARY KEY,
        teacher_id INT NOT NULL,
        cluster INT NOT NULL,
        run_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (teacher_id) REFERENCES teachers(id)
    )");

     Insert initial data
     Admin user
    $hashedPassword = password_hash('password', PASSWORD_DEFAULT);
    $pdo->exec("INSERT IGNORE INTO users (username, password) VALUES ('admin', '$hashedPassword')");

     Criteria
    $criteria = [
        'Absensi', 'Kerapihan', 'Inisiatif', 'Kerjasama', 'Kualitas Kerja',
        'Penyesuaian Diri', 'Pemahaman Terhadap Tugas', 'Motivasi', 'Tanggung Jawab', 'Komunikasi'
    ];
    foreach ($criteria as $nama) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO criteria (nama) VALUES (?)");
        $stmt->execute([$nama]);
    }

     Sample teachers
    $teachers = [
        ['Nama Guru 1', 'NIP001', 'Guru Matematika'],
        ['Nama Guru 2', 'NIP002', 'Guru Bahasa'],
        ['Nama Guru 3', 'NIP003', 'Guru IPA'],
        ['Nama Guru 4', 'NIP004', 'Guru IPS'],
        ['Nama Guru 5', 'NIP005', 'Guru Seni'],
        ['Nama Guru 6', 'NIP006', 'Guru Olahraga'],
        ['Nama Guru 7', 'NIP007', 'Guru Agama'],
        ['Nama Guru 8', 'NIP008', 'Guru Komputer'],
        ['Nama Guru 9', 'NIP009', 'Guru Ekonomi'],
        ['Nama Guru 10', 'NIP010', 'Guru Sejarah']
    ];
    foreach ($teachers as $teacher) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO teachers (nama, nip, jabatan) VALUES (?, ?, ?)");
        $stmt->execute($teacher);
    }

     Sample evaluations
    $criteriaIds = $pdo->query("SELECT id FROM criteria")->fetchAll(PDO::FETCH_COLUMN);
    $teacherIds = $pdo->query("SELECT id FROM teachers")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($teacherIds as $teacherId) {
        foreach ($criteriaIds as $criteriaId) {
            $score = rand(50, 100) + (rand(0, 99)/100);
            $stmt = $pdo->prepare("INSERT IGNORE INTO evaluations (teacher_id, criteria_id, score) VALUES (?, ?, ?)");
            $stmt->execute([$teacherId, $criteriaId, $score]);
        }
    }

    echo "Database berhasil diinisialisasi.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>