<?php
// sumi_with_db.php
require_once 'config.php';

// Proses form jika sudah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();
    
    // Kumpulkan semua jawaban
    $answers = array();
    for ($i = 1; $i <= 50; $i++) {
        if (isset($_POST["q$i"])) {
            $answers[$i] = $_POST["q$i"];
        } else {
            $answers[$i] = 'not_answered';
        }
    }
    
    // Kumpulkan jawaban umum
    $general_answers = array(
        'password' => $_POST['password'] ?? '',
        'software_use' => $_POST['software_use'] ?? '',
        'importance' => $_POST['importance'] ?? '',
        'skills' => $_POST['skills'] ?? '',
        'best_aspect' => $_POST['best_aspect'] ?? '',
        'improvement' => $_POST['improvement'] ?? ''
    );
    
    // Simpan ke database
    $respondent_id = saveSUMIResponse($answers, $general_answers);
    
    if ($respondent_id) {
        $_SESSION['sumi_answers'] = $answers;
        $_SESSION['sumi_general'] = $general_answers;
        $_SESSION['respondent_id'] = $respondent_id;
        
        header('Location: ' . $_SERVER['PHP_SELF'] . '?results=1');
        exit;
    } else {
        $error = "Failed to save responses. Please try again.";
    }
}

// Tampilkan hasil jika parameter results ada
if (isset($_GET['results'])) {
    session_start();
    if (isset($_SESSION['sumi_answers'])) {
        displayResults();
    } else {
        displayForm();
    }
} else {
    displayForm();
}

// ... (fungsi displayForm() dan displayResults() tetap sama seperti sebelumnya)
// Hanya tambahkan penanganan error di form jika perlu