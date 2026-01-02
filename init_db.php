<?php
require_once 'config.php';

try {
    // Hapus tabel jika ada (untuk development)
    $pdo->exec("DROP TABLE IF EXISTS cluster_results, evaluations, teachers, criteria, users");
    
    // Buat tabel users
    $pdo->exec("CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'kepala_sekolah') DEFAULT 'admin',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Buat tabel teachers
    $pdo->exec("CREATE TABLE teachers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        nip VARCHAR(20) UNIQUE NOT NULL,
        jabatan VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Buat tabel criteria
    $pdo->exec("CREATE TABLE criteria (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Buat tabel evaluations
    $pdo->exec("CREATE TABLE evaluations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        teacher_id INT NOT NULL,
        criteria_id INT NOT NULL,
        score DECIMAL(8,2) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
        FOREIGN KEY (criteria_id) REFERENCES criteria(id) ON DELETE CASCADE,
        UNIQUE KEY unique_evaluation (teacher_id, criteria_id)
    )");
    
    // Buat tabel cluster_results
    $pdo->exec("CREATE TABLE cluster_results (
        id INT AUTO_INCREMENT PRIMARY KEY,
        teacher_id INT NOT NULL,
        cluster INT NOT NULL,
        label VARCHAR(50) NULL,
        run_at DATETIME NOT NULL,
        metrics JSON NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE
    )");
    
    // Insert user admin
    $password = password_hash('password', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->execute(['admin', $password, 'admin']);
    
    // Insert user kepala sekolah
    $stmt->execute(['kepala', $password, 'kepala_sekolah']);
    
    // Insert 10 kriteria tetap
    $criteria = [
        'Absensi',
        'Kerapihan',
        'Inisiatif',
        'Kerjasama',
        'Kualitas Kerja',
        'Penyesuaian Diri',
        'Pemahaman Terhadap Tugas',
        'Motivasi',
        'Tanggung Jawab',
        'Komunikasi'
    ];
    
    $stmt = $pdo->prepare("INSERT INTO criteria (nama) VALUES (?)");
    foreach ($criteria as $criterion) {
        $stmt->execute([$criterion]);
    }
    
    // Insert data guru contoh
    $teachers = [
        ['Budi Santoso', '198003122005011001', 'Guru Mata Pelajaran'],
        ['Siti Rahayu', '197512032002121002', 'Guru Kelas'],
        ['Agus Wijaya', '198511152010011003', 'Guru Produktif'],
        ['Dewi Lestari', '199002282015022004', 'Guru Bimbingan Konseling'],
        ['Rudi Hartono', '197803102000031005', 'Kepala Program'],
        ['Maya Sari', '198905202012122006', 'Guru Mata Pelajaran'],
        ['Hendra Kurniawan', '199112152018011007', 'Guru Produktif'],
        ['Linda Wati', '198707082009022008', 'Guru Kelas'],
        ['Ahmad Fauzi', '197611252004011009', 'Wakil Kepala Sekolah'],
        ['Rina Anggraeni', '199304102017022010', 'Guru Bimbingan Konseling']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO teachers (nama, nip, jabatan) VALUES (?, ?, ?)");
    foreach ($teachers as $teacher) {
        $stmt->execute($teacher);
    }
    
    // Insert nilai evaluasi acak (50-100) untuk setiap guru dan kriteria
    $teacherIds = $pdo->query("SELECT id FROM teachers")->fetchAll(PDO::FETCH_COLUMN);
    $criteriaIds = $pdo->query("SELECT id FROM criteria")->fetchAll(PDO::FETCH_COLUMN);
    
    $stmt = $pdo->prepare("INSERT INTO evaluations (teacher_id, criteria_id, score) VALUES (?, ?, ?)");
    
    foreach ($teacherIds as $teacherId) {
        foreach ($criteriaIds as $criteriaId) {
            $score = rand(50, 100);
            $stmt->execute([$teacherId, $criteriaId, $score]);
        }
    }
    
    echo "<h1>Database berhasil diinisialisasi!</h1>";
    echo "<h2>User Login:</h2>";
    echo "<p><strong>Admin:</strong> username: admin, password: password</p>";
    echo "<p><strong>Kepala Sekolah:</strong> username: kepala, password: password</p>";
    echo "<a href='index.php' class='btn'>Kembali ke Login</a>";
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}