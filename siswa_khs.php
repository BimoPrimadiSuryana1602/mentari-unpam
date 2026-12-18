<?php
require_once 'config.php';
check_auth(['siswa']);

$student_id = $_SESSION['user_id'];

// Hitung Presensi (10%)
$total_mod = $conn->query("SELECT COUNT(*) AS total FROM modules")->fetch_assoc()['total'];
$total_att = $conn->query("SELECT COUNT(*) AS total FROM attendance WHERE student_id='$student_id'")->fetch_assoc()['total'];
$presensi_score = $total_mod > 0 ? ($total_att / $total_mod) * 100 : 0;

// Hitung Rata-rata Tugas (20%)
$avg_tugas = $conn->query("SELECT AVG(grade) AS avg_score FROM assignment_submissions WHERE student_id='$student_id'")->fetch_assoc()['avg_score'] ?? 0;

// Hitung Rata-rata Kuis (20%)
$avg_kuis = $conn->query("SELECT AVG(score) AS avg_score FROM quiz_attempts WHERE student_id='$student_id'")->fetch_assoc()['avg_score'] ?? 0;

// Default UTS & UAS (Simulasi Nilai 80)
$uts_score = 80;
$uas_score = 85;

// Formula Bobot
$final_score = ($presensi_score * 0.10) + ($avg_tugas * 0.20) + ($avg_kuis * 0.20) + ($uts_score * 0.25) + ($uas_score * 0.25);

// Mutu Nilai
if ($final_score >= 85) { $grade_letter = 'A'; $ipk = 4.0; }
elseif ($final_score >= 70) { $grade_letter = 'B'; $ipk = 3.0; }
elseif ($final_score >= 55) { $grade_letter = 'C'; $ipk = 2.0; }
elseif ($final_score >= 40) { $grade_letter = 'D'; $ipk = 1.0; }
else { $grade_letter = 'E'; $ipk = 0.0; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Hasil Studi - PURNAMA 1</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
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
            <li class="nav-item"><a href="siswa_dashboard.php"><span class="material-icons-round">dashboard</span> Dashboard</a></li>
            <li class="nav-item"><a href="siswa_modul.php"><span class="material-icons-round">auto_stories</span> Modul Perkuliahan</a></li>
            <li class="nav-item"><a href="siswa_tugas.php"><span class="material-icons-round">assignment</span> Pengumpulan Tugas</a></li>
            <li class="nav-item"><a href="siswa_kuis.php"><span class="material-icons-round">quiz</span> Evaluasi Kuis</a></li>
            <li class="nav-item"><a href="siswa_khs.php" class="active"><span class="material-icons-round">grade</span> Transkrip & KHS</a></li>
        </ul>
    </div>
    <a href="logout.php" class="btn btn-danger" style="justify-content:center;"><span class="material-icons-round">logout</span> Keluar</a>
</aside>

<div class="main-wrapper">
    <div class="top-header">
        <div class="breadcrumb">Mahasiswa > <b>Kartu Hasil Studi (KHS)</b></div>
        <div class="user-profile"><div class="user-avatar">M</div><div><strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong></div></div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f3eefc; color:var(--primary);"><span class="material-icons-round">calculate</span></div>
            <div><div style="font-size:11px; color:var(--text-muted); font-weight:700;">NILAI AKHIR KUMULATIF</div><div style="font-size:24px; font-weight:800;"><?= number_format($final_score, 2) ?></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#dcfce7; color:var(--success);"><span class="material-icons-round">workspace_premium</span></div>
            <div><div style="font-size:11px; color:var(--text-muted); font-weight:700;">HURUF MUTU</div><div style="font-size:24px; font-weight:800; color:var(--success);"><?= $grade_letter ?></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#e0f2fe; color:var(--info);"><span class="material-icons-round">stars</span></div>
            <div><div style="font-size:11px; color:var(--text-muted); font-weight:700;">INDEKS PRESTASI (IPK)</div><div style="font-size:24px; font-weight:800; color:var(--info);"><?= number_format($ipk, 2) ?></div></div>
        </div>
    </div>

    <div class="card-box">
        <div class="card-header-title"><span class="material-icons-round">receipt_long</span> Rincian Bobot Penilaian</div>
        <table>
            <thead>
                <tr><th>Komponen Penilaian</th><th>Bobot</th><th>Nilai Capaian</th><th>Kontribusi Nilai</th></tr>
            </thead>
            <tbody>
                <tr><td>Presensi & Kehadiran Modul</td><td>10%</td><td><?= number_format($presensi_score, 1) ?></td><td><?= number_format($presensi_score * 0.10, 2) ?></td></tr>
                <tr><td>Rata-Rata Tugas Digital</td><td>20%</td><td><?= number_format($avg_tugas, 1) ?></td><td><?= number_format($avg_tugas * 0.20, 2) ?></td></tr>
                <tr><td>Rata-Rata Evaluasi Kuis</td><td>20%</td><td><?= number_format($avg_kuis, 1) ?></td><td><?= number_format($avg_kuis * 0.20, 2) ?></td></tr>
                <tr><td>Ujian Tengah Semester (UTS)</td><td>25%</td><td><?= number_format($uts_score, 1) ?></td><td><?= number_format($uts_score * 0.25, 2) ?></td></tr>
                <tr><td>Ujian Akhir Semester (UAS)</td><td>25%</td><td><?= number_format($uas_score, 1) ?></td><td><?= number_format($uas_score * 0.25, 2) ?></td></tr>
            </tbody>
        </table>
        <div style="margin-top:16px;">
            <button onclick="window.print()" class="btn btn-primary"><span class="material-icons-round">print</span> Cetak Transkrip KHS (PDF)</button>
        </div>
    </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>