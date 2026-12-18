<?php
require_once 'config.php';
check_auth(['guru']);

$guru_id = $_SESSION['user_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_subject') {
    $code = trim($_POST['code']);
    $name = trim($_POST['name']);
    $sks = intval($_POST['sks']);
    $stmt = $conn->prepare("INSERT INTO subjects (subject_code, subject_name, sks, guru_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssii", $code, $name, $sks, $guru_id);
    if ($stmt->execute()) $msg = "Mata kuliah baru berhasil disimpan!";
}

$my_subjects = $conn->query("SELECT * FROM subjects WHERE guru_id = '$guru_id'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mata Kuliah - PURNAMA 1</title>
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
        <div class="breadcrumb">Dosen > <b>Mata Kuliah Baru</b></div>
        <div class="user-profile"><div class="user-avatar">FA</div><div><strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong></div></div>
    </div>

    <?php if ($msg): ?>
        <div style="padding:12px; background:#dcfce7; color:#166534; border-radius:10px; margin-bottom:20px; font-size:13px; font-weight:600;"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div style="display:grid; grid-template-columns: 1fr 1.5fr; gap:24px;">
        <div class="card-box">
            <div class="card-header-title"><span class="material-icons-round">add_box</span> Form Mata Kuliah Baru</div>
            <form method="POST">
                <input type="hidden" name="action" value="add_subject">
                <label class="breadcrumb">Kode Mata Kuliah</label>
                <input type="text" name="code" class="form-control" placeholder="TIF101" required>

                <label class="breadcrumb">Nama Mata Kuliah</label>
                <input type="text" name="name" class="form-control" placeholder="Pemrograman Web" required>

                <label class="breadcrumb">SKS</label>
                <input type="number" name="sks" class="form-control" value="3" required>

                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Simpan Mata Kuliah</button>
            </form>
        </div>

        <div class="card-box">
            <div class="card-header-title"><span class="material-icons-round">list</span> Daftar Mata Kuliah Saya</div>
            <table>
                <thead>
                    <tr><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th></tr>
                </thead>
                <tbody>
                    <?php if ($my_subjects->num_rows > 0): while($s = $my_subjects->fetch_assoc()): ?>
                        <tr>
                            <td><b><?= htmlspecialchars($s['subject_code']) ?></b></td>
                            <td><?= htmlspecialchars($s['subject_name']) ?></td>
                            <td><?= $s['sks'] ?> SKS</td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="3" style="text-align:center;">Belum ada mata kuliah.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>