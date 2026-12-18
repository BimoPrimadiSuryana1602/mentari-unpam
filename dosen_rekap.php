<?php
require_once 'config.php';
check_auth(['guru']);

$guru_id = $_SESSION['user_id'];

$attempts = $conn->query("
    SELECT qa.*, u.full_name AS student_name, u.nim_nip, q.quiz_title, m.title AS module_title
    FROM quiz_attempts qa
    JOIN users u ON qa.student_id = u.id
    JOIN quizzes q ON qa.quiz_id = q.id
    JOIN modules m ON q.module_id = m.id
    WHERE q.guru_id = '$guru_id'
    ORDER BY qa.completed_at DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Nilai Siswa - PURNAMA 1</title>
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
            <li class="nav-section-label">Menu Pengajar</li>
            <li class="nav-item"><a href="dosen_dashboard.php"><span class="material-icons-round">dashboard</span> Dashboard</a></li>
            <li class="nav-item"><a href="dosen_matkul.php"><span class="material-icons-round">class</span> Buat Mata Kuliah</a></li>
            <li class="nav-item"><a href="dosen_modul.php"><span class="material-icons-round">description</span> Unggah Modul</a></li>
            <li class="nav-item"><a href="dosen_kuis.php"><span class="material-icons-round">quiz</span> Buat Kuis</a></li>
            <li class="nav-item"><a href="dosen_rekap.php" class="active"><span class="material-icons-round">grade</span> Rekap Nilai Siswa</a></li>
        </ul>
    </div>
    <a href="logout.php" class="btn btn-danger" style="justify-content:center;"><span class="material-icons-round">logout</span> Keluar</a>
</aside>

<div class="main-wrapper">
    <div class="top-header">
        <div class="breadcrumb">Dosen > <b>Rekapitulasi Nilai Kuis Mahasiswa</b></div>
        <div class="user-profile"><div class="user-avatar">FA</div><div><strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong></div></div>
    </div>

    <div class="card-box">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
            <div class="card-header-title" style="margin-bottom:0;"><span class="material-icons-round">fact_check</span> Hasil & Nilai Pengerjaan Kuis Mahasiswa</div>
            <a href="dosen_export_excel.php" class="btn btn-success"><span class="material-icons-round">file_download</span> Ekspor Rekap ke Excel</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>NIM & Nama Mahasiswa</th>
                    <th>Judul Kuis / Evaluasi</th>
                    <th>Benar / Salah</th>
                    <th>Nilai Akhir</th>
                    <th>Tanggal Selesai</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($attempts->num_rows > 0): while($r = $attempts->fetch_assoc()): ?>
                    <tr>
                        <td><b><?= htmlspecialchars($r['student_name']) ?></b><br><span style="font-size:11px; color:var(--text-muted);"><?= htmlspecialchars($r['nim_nip']) ?></span></td>
                        <td><?= htmlspecialchars($r['quiz_title']) ?></td>
                        <td>
                            <span class="badge badge-success"><?= $r['correct_count'] ?> Benar</span>
                            <span class="badge badge-warning"><?= $r['wrong_count'] ?> Salah</span>
                        </td>
                        <td><strong style="font-size:15px; color:var(--primary);"><?= number_format($r['score'], 1) ?></strong></td>
                        <td><?= $r['completed_at'] ?></td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="5" style="text-align:center; color:var(--text-muted);">Belum ada mahasiswa yang menyelesaikan kuis.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>