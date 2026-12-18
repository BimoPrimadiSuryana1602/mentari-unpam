<?php
require_once 'config.php';
check_auth(['guru']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portal Dosen - PURNAMA 1</title>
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
            <li class="nav-item"><a href="dosen_kuis.php" class="active"><span class="material-icons-round">quiz</span> Buat Kuis</a></li>
            <li class="nav-item"><a href="dosen_rekap.php"><span class="material-icons-round">grade</span> Rekap Nilai Siswa</a></li>
        </ul>
    </div>
    <a href="logout.php" class="btn btn-danger" style="justify-content:center;"><span class="material-icons-round">logout</span> Keluar</a>
</aside>

<div class="main-wrapper">
    <div class="top-header">
        <div class="breadcrumb">Akademik > <b>Portal Dosen</b></div>
        <div class="user-profile"><div class="user-avatar">FA</div><div><strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong></div></div>
    </div>

    <div class="hero-banner">
        <div>
            <h2>Selamat Datang, Bapak/Ibu <?= htmlspecialchars($_SESSION['full_name']) ?></h2>
            <p style="font-size:13px; color:var(--text-muted);">Silakan gunakan menu navigasi di sisi kiri untuk menambah Mata Kuliah, Modul, atau Kuis baru.</p>
        </div>
    </div>

    <div class="card-box">
        <div class="card-header-title"><span class="material-icons-round">apps</span> Akses Fitur Dosen</div>
        <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:16px;">
            <a href="dosen_matkul.php" class="btn btn-primary" style="padding:16px; justify-content:center;">+ Buat Mata Kuliah Baru</a>
            <a href="dosen_modul.php" class="btn btn-primary" style="padding:16px; justify-content:center; background:#10b981;">+ Unggah Modul Pertemuan</a>
            <a href="dosen_kuis.php" class="btn btn-primary" style="padding:16px; justify-content:center; background:#0284c7;">+ Buat Kuis Evaluasi</a>
        </div>
    </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>