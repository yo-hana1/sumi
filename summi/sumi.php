<?php
// sumi.php
session_start();
require_once 'config.php';

// Proses form jika sudah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simpan semua jawaban ke dalam array
    $answers = array();
    for ($i = 1; $i <= 50; $i++) {
        if (isset($_POST["q$i"]) && $_POST["q$i"] !== '') {
            $answers[$i] = $_POST["q$i"];
        } else {
            $answers[$i] = 'not_answered';
        }
    }
    
    // Simpan jawaban umum
    $general_answers = array(
        'password' => $_POST['password'] ?? '',
        'software_use' => $_POST['software_use'] ?? '',
        'importance' => $_POST['importance'] ?? '',
        'skills' => $_POST['skills'] ?? '',
        'best_aspect' => $_POST['best_aspect'] ?? '',
        'improvement' => $_POST['improvement'] ?? ''
    );
    
    // Validasi
    $errors = [];
    if (empty($general_answers['password'])) $errors[] = "Password is required";
    if (empty($general_answers['software_use'])) $errors[] = "Software use description is required";
    
    if (empty($errors)) {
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
    } else {
        $error = implode("<br>", $errors);
    }
}

// Tampilkan hasil jika parameter results ada
if (isset($_GET['results'])) {
    if (isset($_SESSION['sumi_answers'])) {
        displayResults();
    } else {
        displayForm();
    }
} else {
    displayForm();
}

function displayForm() {
    global $error;
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Software Usability Measurement Inventory (SUMI)</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                margin: 0;
                padding: 20px;
                background-color: #f5f5f5;
            }
            .container {
                max-width: 800px;
                margin: 0 auto;
                background-color: white;
                padding: 20px;
                border-radius: 5px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
            }
            h1 {
                color: #333;
                border-bottom: 1px solid #ddd;
                padding-bottom: 10px;
            }
            .note {
                background-color: #f9f9f9;
                padding: 10px;
                border-left: 4px solid #007cba;
                margin-bottom: 20px;
            }
            .question-group {
                margin-bottom: 30px;
                padding: 15px;
                background-color: #f9f9f9;
                border-radius: 5px;
            }
            .question {
                margin-bottom: 15px;
                padding-bottom: 15px;
                border-bottom: 1px solid #eee;
            }
            .options {
                display: flex;
                justify-content: space-between;
                margin-top: 10px;
            }
            .option {
                display: flex;
                flex-direction: column;
                align-items: center;
                flex: 1;
                margin: 0 5px;
            }
            .option input {
                margin-bottom: 5px;
            }
            .option-label {
                margin-top: 5px;
                font-size: 0.9em;
                text-align: center;
            }
            .general-question {
                margin-bottom: 20px;
            }
            textarea, input[type="text"], input[type="password"] {
                width: 100%;
                padding: 8px;
                border: 1px solid #ddd;
                border-radius: 4px;
                resize: vertical;
                box-sizing: border-box;
            }
            button {
                background-color: #007cba;
                color: white;
                border: none;
                padding: 12px 30px;
                border-radius: 4px;
                cursor: pointer;
                font-size: 1em;
                display: block;
                margin: 20px auto;
            }
            button:hover {
                background-color: #005a87;
            }
            .required {
                color: red;
            }
            .section-title {
                background-color: #e3f2fd;
                padding: 10px;
                border-radius: 5px;
                margin-top: 20px;
                margin-bottom: 15px;
            }
            .error {
                background: #ffebee;
                color: #c62828;
                padding: 10px;
                border-radius: 4px;
                margin: 10px 0;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Software Usability Measurement Inventory</h1>
            <h2>SUMI</h2>
            
            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="note">
                <p><strong>NB</strong> The information you provide is kept completely confidential and no information is stored on computer media that could identify you as a person.</p>
            </div>
            
            <p>This questionnaire has 50 statements. Please answer them all. After each statement there are three boxes.</p>
            <ul>
                <li>Check the first box if you generally <strong>AGREE</strong> with the statement.</li>
                <li>Check the middle box if you are <strong>UNDECIDED</strong>, or if the statement has no relevance to your software or to your situation.</li>
                <li>Check the right box if you generally <strong>DISAGREE</strong> with the statement.</li>
            </ul>
            <p>In checking the left or right box you are not necessarily indicating strong agreement or disagreement but just your general feeling most of the time.</p>
            <p>There are also some general questions at the end.</p>
            
            <hr>
            
            <form method="POST" action="">
                <div class="question-group">
                    <h3>Password: <span class="required">*</span></h3>
                    <input type="password" name="password" required>
                </div>
                
                <div class="question-group">
                    <h3>What, in general, do you use this software for? <span class="required">*</span></h3>
                    <textarea name="software_use" rows="3" required></textarea>
                </div>
                
                <?php
                // SEMUA 50 PERTANYAAN LENGKAP
                $questions = [
                    1 => "This software responds too slowly to inputs.",
                    2 => "I would recommend this software to my colleagues.",
                    3 => "The instructions and prompts are helpful.",
                    4 => "This software has at some time stopped unexpectedly.",
                    5 => "Learning to operate this software initially is full of problems.",
                    6 => "I sometimes don't know what to do next with this software.",
                    7 => "I enjoy the time I spend using this software.",
                    8 => "I find that the help information given by this software is not very useful.",
                    9 => "If this software stops it is not easy to restart it.",
                    10 => "It takes too long to learn the software functions.",
                    11 => "I sometimes wonder if I am using the right function.",
                    12 => "Working with this software is satisfying.",
                    13 => "I feel in command of this software when I am using it.",
                    14 => "This software is somewhat cumbersome to use.",
                    15 => "The software is user-friendly.",
                    16 => "The speed of this software is too slow.",
                    17 => "The way that system information is presented is clear and understandable.",
                    18 => "I need to consult the help information or manual too often.",
                    19 => "I think this is a frustrating software to use.",
                    20 => "The software helps to reduce errors in my work.",
                    21 => "I don't feel in control when I'm using this software.",
                    22 => "Correcting mistakes is straightforward with this software.",
                    23 => "I have to use too many key presses/mouse clicks to get what I want.",
                    24 => "I can't remember how to do things from one session to the next.",
                    25 => "The software is fun to use.",
                    26 => "The software gives poor error messages.",
                    27 => "Using this software is a pleasant experience.",
                    28 => "I don't feel that my confidence has increased since I started using this software.",
                    29 => "The software is not consistent in the way it works.",
                    30 => "I find the software too rigid.",
                    31 => "The software does not always work in the way that I expect it to work.",
                    32 => "The software is logical and coherent.",
                    33 => "I find the software awkward to use.",
                    34 => "I feel that the software is efficient for the work I do.",
                    35 => "I don't find the software very interesting.",
                    36 => "The software has too many bugs (faults).",
                    37 => "I feel that the software is well suited to the needs of my work.",
                    38 => "The software is not very helpful.",
                    39 => "I would not like to use this software every day.",
                    40 => "I will never learn to use all that is offered in this software.",
                    41 => "The software hasn't always done what I was expecting.",
                    42 => "The software presents itself in a very attractive way.",
                    43 => "Either the amount or quality of the help information varies across the system.",
                    44 => "It is relatively easy to move from one part of a task to another.",
                    45 => "It is easy to forget how to do things with this software.",
                    46 => "This software occasionally behaves in a way which can't be understood.",
                    47 => "This software is really very awkward.",
                    48 => "It is easy to see at a glance what the options are at each stage.",
                    49 => "Getting data files in and out of the system is not easy.",
                    50 => "I have to look for assistance most times when I use this software."
                ];
                
                // Kelompokkan pertanyaan per 10
                for ($group = 1; $group <= 5; $group++) {
                    $start = ($group - 1) * 10 + 1;
                    $end = $group * 10;
                    
                    echo '<div class="question-group">';
                    echo "<h3 class='section-title'>Statements $start - $end of 50.</h3>";
                    
                    for ($i = $start; $i <= $end; $i++) {
                        echo '<div class="question">';
                        echo "<p><strong>$i.</strong> {$questions[$i]}</p>";
                        echo '<div class="options">';
                        echo '<div class="option"><input type="radio" name="q'.$i.'" value="agree" required> <span class="option-label">Agree</span></div>';
                        echo '<div class="option"><input type="radio" name="q'.$i.'" value="undecided"> <span class="option-label">Undecided</span></div>';
                        echo '<div class="option"><input type="radio" name="q'.$i.'" value="disagree"> <span class="option-label">Disagree</span></div>';
                        echo '</div>';
                        echo '</div>';
                    }
                    
                    echo '</div>';
                }
                ?>
                
                <div class="question-group">
                    <h3 class="section-title">General Questions</h3>
                    
                    <div class="general-question">
                        <p><strong>How important for you is the kind of software you have just been rating? <span class="required">*</span></strong></p>
                        <input type="radio" name="importance" value="extremely_important" required> Extremely important<br>
                        <input type="radio" name="importance" value="important"> Important<br>
                        <input type="radio" name="importance" value="not_very_important"> Not very important<br>
                        <input type="radio" name="importance" value="not_important_at_all"> Not important at all
                    </div>
                    
                    <div class="general-question">
                        <p><strong>How would you rate your software skills and knowledge? <span class="required">*</span></strong></p>
                        <input type="radio" name="skills" value="very_experienced_and_technical" required> Very experienced and technical<br>
                        <input type="radio" name="skills" value="experienced_but_not_technical"> I'm experienced but not technical<br>
                        <input type="radio" name="skills" value="can_cope_with_most_software"> I can cope with most software<br>
                        <input type="radio" name="skills" value="find_most_software_difficult"> I find most software difficult to use
                    </div>
                    
                    <div class="general-question">
                        <p><strong>What do you think is the best aspect of this software, and why? <span class="required">*</span></strong></p>
                        <textarea name="best_aspect" rows="3" required></textarea>
                    </div>
                    
                    <div class="general-question">
                        <p><strong>What do you think needs most improvement, and why? <span class="required">*</span></strong></p>
                        <textarea name="improvement" rows="3" required></textarea>
                    </div>
                </div>
                
                <button type="submit">Send</button>
            </form>
            
            <div style="margin-top: 30px; text-align: center; font-size: 0.9em; color: #666;">
                <p>SUMI EN 4.0</p>
                <p><a href="https://sumi.uxp.ie/en/" target="_blank">https://sumi.uxp.ie/en/</a></p>
            </div>
        </div>
    </body>
    </html>
    <?php
}

function displayResults() {
    $answers = $_SESSION['sumi_answers'];
    $general = $_SESSION['sumi_general'];
    
    // Hitung statistik
    $agree_count = 0;
    $undecided_count = 0;
    $disagree_count = 0;
    $not_answered_count = 0;
    
    foreach ($answers as $answer) {
        if ($answer === 'agree') $agree_count++;
        elseif ($answer === 'undecided') $undecided_count++;
        elseif ($answer === 'disagree') $disagree_count++;
        else $not_answered_count++;
    }
    
    // Hitung persentase
    $total = count($answers);
    $agree_percent = round(($agree_count / $total) * 100, 1);
    $undecided_percent = round(($undecided_count / $total) * 100, 1);
    $disagree_percent = round(($disagree_count / $total) * 100, 1);
    $not_answered_percent = round(($not_answered_count / $total) * 100, 1);
    
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>SUMI Results</title>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <style>
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                margin: 0;
                padding: 20px;
                background-color: #f5f5f5;
            }
            .container {
                max-width: 1000px;
                margin: 0 auto;
                background-color: white;
                padding: 20px;
                border-radius: 5px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
            }
            h1 {
                color: #333;
                border-bottom: 1px solid #ddd;
                padding-bottom: 10px;
            }
            .chart-container {
                width: 100%;
                height: 400px;
                margin: 30px 0;
            }
            .stats-container {
                display: flex;
                flex-wrap: wrap;
                gap: 15px;
                margin: 20px 0;
            }
            .stat-box {
                text-align: center;
                padding: 15px;
                border-radius: 5px;
                flex: 1;
                min-width: 200px;
            }
            .agree { background-color: #e8f5e9; border-left: 4px solid #4caf50; }
            .undecided { background-color: #fff3e0; border-left: 4px solid #ff9800; }
            .disagree { background-color: #ffebee; border-left: 4px solid #f44336; }
            .not-answered { background-color: #f5f5f5; border-left: 4px solid #9e9e9e; }
            .stat-value {
                font-size: 2em;
                font-weight: bold;
                margin: 10px 0;
            }
            .general-answers {
                margin-top: 30px;
            }
            .answer-section {
                margin-bottom: 20px;
                padding: 15px;
                background-color: #f9f9f9;
                border-radius: 5px;
            }
            button {
                background-color: #007cba;
                color: white;
                border: none;
                padding: 10px 20px;
                border-radius: 4px;
                cursor: pointer;
                font-size: 1em;
                margin-top: 20px;
            }
            button:hover {
                background-color: #005a87;
            }
            .success-message {
                background: #e8f5e9;
                color: #2e7d32;
                padding: 10px;
                border-radius: 4px;
                margin: 10px 0;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>SUMI Results</h1>
            
            <div class="success-message">
                ✓ Your responses have been saved successfully! Response ID: #<?php echo $_SESSION['respondent_id']; ?>
            </div>
            
            <div class="stats-container">
                <div class="stat-box agree">
                    <h3>Agree</h3>
                    <div class="stat-value"><?php echo $agree_count; ?></div>
                    <div><?php echo $agree_percent; ?>%</div>
                </div>
                <div class="stat-box undecided">
                    <h3>Undecided</h3>
                    <div class="stat-value"><?php echo $undecided_count; ?></div>
                    <div><?php echo $undecided_percent; ?>%</div>
                </div>
                <div class="stat-box disagree">
                    <h3>Disagree</h3>
                    <div class="stat-value"><?php echo $disagree_count; ?></div>
                    <div><?php echo $disagree_percent; ?>%</div>
                </div>
                <?php if ($not_answered_count > 0): ?>
                <div class="stat-box not-answered">
                    <h3>Not Answered</h3>
                    <div class="stat-value"><?php echo $not_answered_count; ?></div>
                    <div><?php echo $not_answered_percent; ?>%</div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="chart-container">
                <canvas id="resultsChart"></canvas>
            </div>
            
            <div class="general-answers">
                <h2>General Questions Answers</h2>
                
                <div class="answer-section">
                    <h3>What, in general, do you use this software for?</h3>
                    <p><?php echo nl2br(htmlspecialchars($general['software_use'])); ?></p>
                </div>
                
                <div class="answer-section">
                    <h3>How important for you is the kind of software you have just been rating?</h3>
                    <p><?php echo ucfirst(str_replace('_', ' ', $general['importance'])); ?></p>
                </div>
                
                <div class="answer-section">
                    <h3>How would you rate your software skills and knowledge?</h3>
                    <p><?php echo ucfirst(str_replace('_', ' ', $general['skills'])); ?></p>
                </div>
                
                <div class="answer-section">
                    <h3>What do you think is the best aspect of this software, and why?</h3>
                    <p><?php echo nl2br(htmlspecialchars($general['best_aspect'])); ?></p>
                </div>
                
                <div class="answer-section">
                    <h3>What do you think needs most improvement, and why?</h3>
                    <p><?php echo nl2br(htmlspecialchars($general['improvement'])); ?></p>
                </div>
            </div>
            
            <button onclick="window.location.href='<?php echo $_SERVER['PHP_SELF']; ?>'">Back to Form</button>
        </div>
        
        <script>
            // Data untuk chart
            const ctx = document.getElementById('resultsChart').getContext('2d');
            const resultsChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Agree', 'Undecided', 'Disagree', 'Not Answered'],
                    datasets: [{
                        data: [
                            <?php echo $agree_count; ?>, 
                            <?php echo $undecided_count; ?>, 
                            <?php echo $disagree_count; ?>,
                            <?php echo $not_answered_count; ?>
                        ],
                        backgroundColor: [
                            '#4caf50',
                            '#ff9800',
                            '#f44336',
                            '#9e9e9e'
                        ],
                        borderColor: [
                            '#388e3c',
                            '#f57c00',
                            '#d32f2f',
                            '#757575'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                        title: {
                            display: true,
                            text: 'SUMI Results Distribution'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        </script>
    </body>
    </html>
    <?php
}
?>