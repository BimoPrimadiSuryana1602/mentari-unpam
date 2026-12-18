<?php
require_once 'config.php';
check_auth(['siswa']);

$student_id = $_SESSION['user_id'];

$scores = $conn->query("
    SELECT qa.score, q.quiz_title 
    FROM quiz_attempts qa 
    JOIN quizzes q ON qa.quiz_id = q.id 
    WHERE qa.student_id = '$student_id'
    ORDER BY qa.completed_at ASC
");

$titles = [];
$vals = [];
while($row = $scores->fetch_assoc()) {
    $titles[] = $row['quiz_title'];
    $vals[] = $row['score'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ruang Mahasiswa - MPURNAMA 1</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<aside class="sidebar">
    <div>
        <div class="brand-box">
            <div class="brand-icon"><span class="material-icons-round">wb_sunny</span></div>
            <div class="brand-text"><h4>PURNAMA 1</h4><p>JAKARTA</p></div>
        </div>
        <ul class="nav-menu">
            <li class="nav-section-label">Menu Akademik</li>
            <li class="nav-item"><a href="siswa_dashboard.php" class="active"><span class="material-icons-round">dashboard</span> Dashboard</a></li>
            <li class="nav-item"><a href="siswa_modul.php"><span class="material-icons-round">auto_stories</span> Modul Perkuliahan</a></li>
            <li class="nav-item"><a href="siswa_tugas.php"><span class="material-icons-round">assignment</span> Pengumpulan Tugas</a></li>
            <li class="nav-item"><a href="siswa_kuis.php"><span class="material-icons-round">quiz</span> Evaluasi Kuis</a></li>
            <li class="nav-item"><a href="siswa_khs.php"><span class="material-icons-round">grade</span> Transkrip & KHS</a></li>
        </ul>
    </div>
    <a href="logout.php" class="btn btn-danger" style="justify-content:center;"><span class="material-icons-round">logout</span> Keluar</a>
</aside>

<div class="main-wrapper">
    <div class="top-header">
        <div class="breadcrumb">Akademik > <b>Ruang Mahasiswa</b></div>
        <div class="user-profile"><div class="user-avatar">AS</div><div><strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong></div></div>
    </div>

    <div class="hero-banner">
        <div>
            <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['full_name']) ?></h2>
            <p style="font-size:13px; color:var(--text-muted);">S1 Teknik Informatika • Pantau progres pembelajaran dan capaian evaluasi kuis secara berkala.</p>
        </div>
    </div>

    <div class="card-box">
        <div class="card-header-title"><span class="material-icons-round">show_chart</span> Progres Perkembangan Nilai Kuis</div>
        <div class="chart-container">
            <canvas id="studentChart"></canvas>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('studentChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($titles) ?>,
            datasets: [{
                label: 'Nilai Kuis (0-100)',
                data: <?= json_encode($vals) ?>,
                borderColor: '#5b32a8',
                backgroundColor: 'rgba(91, 50, 168, 0.1)',
                fill: true,
                tension: 0.3,
                borderWidth: 3
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
</script>
<script src="assets/js/main.js"></script>
</body>
</html>