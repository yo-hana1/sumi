<?php
// config.php
class DatabaseConfig {
    const DB_HOST = 'localhost';
    const DB_NAME = 'sumi_db';
    const DB_USER = 'root';
    const DB_PASS = '';
    const DB_CHARSET = 'utf8mb4';
}

class Database {
    private $pdo;
    private $error;

    public function __construct() {
        $dsn = "mysql:host=" . DatabaseConfig::DB_HOST . ";dbname=" . DatabaseConfig::DB_NAME . ";charset=" . DatabaseConfig::DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->pdo = new PDO($dsn, DatabaseConfig::DB_USER, DatabaseConfig::DB_PASS, $options);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            error_log("Database Connection Error: " . $this->error);
        }
    }

    public function getConnection() {
        return $this->pdo;
    }

    public function getError() {
        return $this->error;
    }
}

function saveSUMIResponse($answers, $general_answers) {
    $db = new Database();
    $pdo = $db->getConnection();
    
    if (!$pdo) {
        return false;
    }

    try {
        $pdo->beginTransaction();

        // Simpan data responden
        $stmt = $pdo->prepare("
            INSERT INTO respondents (password_hash, software_use, importance, skills, best_aspect, improvement) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        $password_hash = password_hash($general_answers['password'], PASSWORD_DEFAULT);
        $stmt->execute([
            $password_hash,
            $general_answers['software_use'],
            $general_answers['importance'],
            $general_answers['skills'],
            $general_answers['best_aspect'],
            $general_answers['improvement']
        ]);

        $respondent_id = $pdo->lastInsertId();

        // Simpan jawaban SUMI
        $stmt = $pdo->prepare("
            INSERT INTO sumi_answers (respondent_id, question_number, answer) 
            VALUES (?, ?, ?)
        ");

        foreach ($answers as $question_number => $answer) {
            if ($answer !== 'not_answered') {
                $stmt->execute([$respondent_id, $question_number, $answer]);
            }
        }

        $pdo->commit();
        return $respondent_id;

    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error saving SUMI response: " . $e->getMessage());
        return false;
    }
}

function getSUMIStatistics() {
    $db = new Database();
    $pdo = $db->getConnection();
    
    if (!$pdo) {
        return false;
    }

    $stats = [
        'total_respondents' => 0,
        'answers_summary' => [
            'agree' => 0,
            'undecided' => 0,
            'disagree' => 0
        ],
        'question_stats' => []
    ];

    try {
        // Total responden
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM respondents");
        $stats['total_respondents'] = $stmt->fetch()['total'];

        // Summary jawaban
        $stmt = $pdo->query("
            SELECT answer, COUNT(*) as count 
            FROM sumi_answers 
            GROUP BY answer
        ");
        
        while ($row = $stmt->fetch()) {
            $stats['answers_summary'][$row['answer']] = $row['count'];
        }

        // Statistik per pertanyaan
        for ($i = 1; $i <= 50; $i++) {
            $stmt = $pdo->prepare("
                SELECT answer, COUNT(*) as count 
                FROM sumi_answers 
                WHERE question_number = ? 
                GROUP BY answer
            ");
            $stmt->execute([$i]);
            
            $question_stats = ['agree' => 0, 'undecided' => 0, 'disagree' => 0];
            while ($row = $stmt->fetch()) {
                $question_stats[$row['answer']] = $row['count'];
            }
            
            $stats['question_stats'][$i] = $question_stats;
        }

        return $stats;

    } catch (PDOException $e) {
        error_log("Error getting SUMI statistics: " . $e->getMessage());
        return false;
    }
}
?>