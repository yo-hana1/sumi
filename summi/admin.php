<?php
// admin.php
require_once 'config.php';
session_start();

// Simple authentication
if (!isset($_SESSION['admin_logged_in'])) {
    if ($_POST['admin_password'] === 'admin123') { // Ganti dengan password yang aman
        $_SESSION['admin_logged_in'] = true;
    } else {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $error = "Invalid password!";
        }
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>SUMI Admin Login</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 50px; }
                .login-form { max-width: 300px; margin: 0 auto; }
                input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; }
                button { width: 100%; padding: 10px; background: #007cba; color: white; border: none; }
                .error { color: red; }
            </style>
        </head>
        <body>
            <div class="login-form">
                <h2>SUMI Admin Login</h2>
                <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
                <form method="POST">
                    <input type="password" name="admin_password" placeholder="Admin Password" required>
                    <button type="submit">Login</button>
                </form>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

$stats = getSUMIStatistics();
$all_responses = getAllResponses();
?>
<!DOCTYPE html>
<html>
<head>
    <title>SUMI Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .stats-container { display: flex; gap: 20px; margin: 20px 0; }
        .stat-box { padding: 20px; background: #f5f5f5; border-radius: 5px; flex: 1; }
        .chart-container { height: 400px; margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h1>SUMI Admin Dashboard</h1>
    
    <?php if ($stats): ?>
    <div class="stats-container">
        <div class="stat-box">
            <h3>Total Respondents</h3>
            <div style="font-size: 2em;"><?php echo $stats['total_respondents']; ?></div>
        </div>
        <div class="stat-box">
            <h3>Agree</h3>
            <div style="font-size: 2em;"><?php echo $stats['answers_summary']['agree']; ?></div>
        </div>
        <div class="stat-box">
            <h3>Undecided</h3>
            <div style="font-size: 2em;"><?php echo $stats['answers_summary']['undecided']; ?></div>
        </div>
        <div class="stat-box">
            <h3>Disagree</h3>
            <div style="font-size: 2em;"><?php echo $stats['answers_summary']['disagree']; ?></div>
        </div>
    </div>

    <div class="chart-container">
        <canvas id="summaryChart"></canvas>
    </div>

    <h2>All Responses</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Software Use</th>
                <th>Importance</th>
                <th>Skills</th>
                <th>Best Aspect</th>
                <th>Improvement</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($all_responses as $response): ?>
            <tr>
                <td><?php echo $response['id']; ?></td>
                <td><?php echo $response['created_at']; ?></td>
                <td><?php echo substr($response['software_use'], 0, 50) . '...'; ?></td>
                <td><?php echo str_replace('_', ' ', $response['importance']); ?></td>
                <td><?php echo str_replace('_', ' ', $response['skills']); ?></td>
                <td><?php echo substr($response['best_aspect'], 0, 50) . '...'; ?></td>
                <td><?php echo substr($response['improvement'], 0, 50) . '...'; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No data available yet.</p>
    <?php endif; ?>

    <script>
        const ctx = document.getElementById('summaryChart').getContext('2d');
        const summaryChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Agree', 'Undecided', 'Disagree'],
                datasets: [{
                    label: 'Answers Summary',
                    data: [
                        <?php echo $stats['answers_summary']['agree']; ?>,
                        <?php echo $stats['answers_summary']['undecided']; ?>,
                        <?php echo $stats['answers_summary']['disagree']; ?>
                    ],
                    backgroundColor: ['#4caf50', '#ff9800', '#f44336']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>
</body>
</html>