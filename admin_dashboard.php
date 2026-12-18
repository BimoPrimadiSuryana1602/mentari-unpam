<?php
require_once 'config.php';
check_auth(['admin']);

$stat_siswa = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='siswa' AND status='approved'")->fetch_assoc()['total'];
$stat_pending_siswa = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='siswa' AND status='pending'")->fetch_assoc()['total'];
$stat_dosen = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='guru'")->fetch_assoc()['total'];
$stat_pending_quiz = $conn->query("SELECT COUNT(*) AS total FROM quizzes WHERE status='pending'")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Control Panel Admin - PURNAMA 1</title>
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
            <li class="nav-section-label">Menu Admin</li>
            <li class="nav-item"><a href="admin_dashboard.php" class="active"><span class="material-icons-round">dashboard</span> Control Panel</a></li>
            <li class="nav-item"><a href="admin_dosen.php"><span class="material-icons-round">badge</span> Pendaftaran Dosen</a></li>
            <li class="nav-item"><a href="admin_mahasiswa.php"><span class="material-icons-round">people</span> Validasi Mahasiswa</a></li>
            <li class="nav-item"><a href="admin_kuis.php"><span class="material-icons-round">quiz</span> Validasi Kuis</a></li>
        </ul>
    </div>
    <a href="logout.php" class="btn btn-danger" style="justify-content:center;"><span class="material-icons-round">logout</span> Keluar</a>
</aside>

<div class="main-wrapper">
    <div class="top-header">
        <div class="breadcrumb">Administrasi > <b>Control Panel Utama</b></div>
        <div class="user-profile">
            <div class="user-avatar" style="background:#1e1b2e;">AD</div>
            <div><strong>Administrator Akademik</strong></div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f3eefc; color:var(--primary);"><span class="material-icons-round">groups</span></div>
            <div><div style="font-size:11px; color:var(--text-muted); font-weight:700;">MAHASISWA AKTIF</div><div style="font-size:24px; font-weight:800;"><?= $stat_siswa ?></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef3c7; color:var(--warning);"><span class="material-icons-round">person_add</span></div>
            <div><div style="font-size:11px; color:var(--text-muted); font-weight:700;">ANTREAN MAHASISWA</div><div style="font-size:24px; font-weight:800; color:var(--warning);"><?= $stat_pending_siswa ?></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#dcfce7; color:var(--success);"><span class="material-icons-round">badge</span></div>
            <div><div style="font-size:11px; color:var(--text-muted); font-weight:700;">DOSEN PENGAMPU</div><div style="font-size:24px; font-weight:800;"><?= $stat_dosen ?></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#e0f2fe; color:var(--info);"><span class="material-icons-round">quiz</span></div>
            <div><div style="font-size:11px; color:var(--text-muted); font-weight:700;">ANTREAN KUIS</div><div style="font-size:24px; font-weight:800; color:var(--info);"><?= $stat_pending_quiz ?></div></div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 24px;">
        <div class="card-box">
            <div class="card-header-title"><span class="material-icons-round">analytics</span> Demografi Akun & Aktivitas Sistem</div>
            <div class="chart-container">
                <canvas id="adminChart"></canvas>
            </div>
        </div>

        <div class="card-box">
            <div class="card-header-title"><span class="material-icons-round">bolt</span> Akses Menu Cepat</div>
            <div style="display:flex; flex-direction:column; gap:12px;">
                <a href="admin_dosen.php" class="btn btn-primary" style="justify-content:flex-start; padding:14px;"><span class="material-icons-round">person_add</span> Kelola & Tambah Dosen</a>
                <a href="admin_mahasiswa.php" class="btn btn-success" style="justify-content:flex-start; padding:14px;"><span class="material-icons-round">how_to_reg</span> Validasi Pendaftaran Mahasiswa</a>
                <a href="admin_kuis.php" class="btn" style="justify-content:flex-start; padding:14px; background:var(--info); color:white;"><span class="material-icons-round">fact_check</span> Moderasi & Setujui Kuis</a>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('adminChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Mahasiswa Aktif', 'Antrean Mahasiswa', 'Dosen Pengampu', 'Kuis Pending'],
            datasets: [{
                label: 'Jumlah Total',
                data: [<?= $stat_siswa ?>, <?= $stat_pending_siswa ?>, <?= $stat_dosen ?>, <?= $stat_pending_quiz ?>],
                backgroundColor: ['#5b32a8', '#f59e0b', '#10b981', '#0284c7'],
                borderRadius: 8
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
</script>
<script src="assets/js/main.js"></script>
</body>
</html>