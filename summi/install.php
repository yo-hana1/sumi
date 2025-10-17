<?php
// install.php - Hanya dijalankan sekali untuk setup database
require_once 'config.php';

function installDatabase() {
    $db = new Database();
    $pdo = $db->getConnection();
    
    if (!$pdo) {
        die("Database connection failed: " . $db->getError());
    }

    $sql = "
        -- Buat database
        CREATE DATABASE IF NOT EXISTS " . DatabaseConfig::DB_NAME . ";
        USE " . DatabaseConfig::DB_NAME . ";

        -- Tabel untuk menyimpan responden
        CREATE TABLE IF NOT EXISTS respondents (
            id INT AUTO_INCREMENT PRIMARY KEY,
            password_hash VARCHAR(255) NOT NULL,
            software_use TEXT NOT NULL,
            importance ENUM('extremely_important', 'important', 'not_very_important', 'not_important_at_all') NOT NULL,
            skills ENUM('very_experienced_and_technical', 'experienced_but_not_technical', 'can_cope_with_most_software', 'find_most_software_difficult') NOT NULL,
            best_aspect TEXT NOT NULL,
            improvement TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );

        -- Tabel untuk menyimpan jawaban SUMI
        CREATE TABLE IF NOT EXISTS sumi_answers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            respondent_id INT,
            question_number INT NOT NULL,
            answer ENUM('agree', 'undecided', 'disagree') NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (respondent_id) REFERENCES respondents(id) ON DELETE CASCADE,
            INDEX idx_question (question_number),
            INDEX idx_answer (answer)
        );

        -- Tabel untuk analisis hasil
        CREATE TABLE IF NOT EXISTS sumi_analysis (
            id INT AUTO_INCREMENT PRIMARY KEY,
            analysis_date DATE NOT NULL,
            total_respondents INT DEFAULT 0,
            agree_count INT DEFAULT 0,
            undecided_count INT DEFAULT 0,
            disagree_count INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_date (analysis_date)
        );
    ";

    try {
        $pdo->exec($sql);
        echo "Database installed successfully!";
        
        // Buat sample data untuk testing (opsional)
        createSampleData($pdo);
        
    } catch (PDOException $e) {
        die("Installation failed: " . $e->getMessage());
    }
}

function createSampleData($pdo) {
    // Sample respondent
    $password_hash = password_hash('sample123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("
        INSERT INTO respondents (password_hash, software_use, importance, skills, best_aspect, improvement) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $password_hash,
        'Sample software usage description',
        'important',
        'can_cope_with_most_software',
        'User-friendly interface',
        'Better documentation needed'
    ]);
    
    $respondent_id = $pdo->lastInsertId();
    
    // Sample answers
    $stmt = $pdo->prepare("INSERT INTO sumi_answers (respondent_id, question_number, answer) VALUES (?, ?, ?)");
    
    for ($i = 1; $i <= 50; $i++) {
        $answers = ['agree', 'undecided', 'disagree'];
        $random_answer = $answers[array_rand($answers)];
        $stmt->execute([$respondent_id, $i, $random_answer]);
    }
    
    echo "Sample data created successfully!";
}

// Jalankan installer
if (isset($_GET['install']) && $_GET['install'] === 'yes') {
    installDatabase();
} else {
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>SUMI Database Installer</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 50px; }
            .warning { background: #fff3cd; border: 1px solid #ffeaa7; padding: 20px; margin: 20px 0; }
            button { background: #dc3545; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        </style>
    </head>
    <body>
        <h1>SUMI Database Installer</h1>
        <div class='warning'>
            <strong>Warning:</strong> This will create database tables and sample data. 
            Only run this once on a fresh installation.
        </div>
        <p>Click the button below to install the database:</p>
        <button onclick=\"if(confirm('Are you sure you want to install the database?')) window.location.href='?install=yes'\">
            Install Database
        </button>
    </body>
    </html>
    ";
}
?>