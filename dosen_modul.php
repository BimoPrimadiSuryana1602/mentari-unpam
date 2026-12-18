<?php
require_once 'config.php';
check_auth(['guru']);

$guru_id = $_SESSION['user_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_module') {
    $sub_id = intval($_POST['subject_id']);
    $no = intval($_POST['pertemuan_no']);
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $video = trim($_POST['video_url']);
    $stmt = $conn->prepare("INSERT INTO modules (subject_id, teacher_id, pertemuan_no, title, content, video_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiisss", $sub_id, $guru_id, $no, $title, $content, $video);
    if ($stmt->execute()) $msg = "Modul pertemuan berhasil diterbitkan!";
}

$my_subjects = $conn->query("SELECT * FROM subjects WHERE guru_id = '$guru_id'");
$my_modules = $conn->query("SELECT m.*, s.subject_name FROM modules m JOIN subjects s ON m.subject_id = s.id WHERE m.teacher_id = '$guru_id' ORDER BY m.id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Unggah Modul - PURNAMA 1</title>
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
        <div class="breadcrumb">Dosen > <b>Unggah Modul Pertemuan</b></div>
        <div class="user-profile"><div class="user-avatar">FA</div><div><strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong></div></div>
    </div>

    <?php if ($msg): ?>
        <div style="padding:12px; background:#dcfce7; color:#166534; border-radius:10px; margin-bottom:20px; font-size:13px; font-weight:600;"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="card-box">
        <div class="card-header-title"><span class="material-icons-round">upload_file</span> Form Unggah Modul Pertemuan</div>
        <form method="POST">
            <input type="hidden" name="action" value="add_module">
            <label class="breadcrumb">Pilih Mata Kuliah</label>
            <select name="subject_id" class="form-control" required>
                <?php while($s = $my_subjects->fetch_assoc()): ?>
                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['subject_name']) ?></option>
                <?php endwhile; ?>
            </select>

            <div style="display:grid; grid-template-columns: 1fr 3fr; gap:10px;">
                <div><label class="breadcrumb">Pertemuan Ke-</label><input type="number" name="pertemuan_no" class="form-control" value="1" required></div>
                <div><label class="breadcrumb">Judul Modul Pertemuan</label><input type="text" name="title" class="form-control" placeholder="RESTful API & Auth JWT" required></div>
            </div>

            <label class="breadcrumb">Link Video Youtube (Optional)</label>
            <input type="text" name="video_url" class="form-control" placeholder="https://youtube.com/...">

            <label class="breadcrumb">Materi Pertemuan Teks</label>
            <textarea name="content" class="form-control" rows="4" required></textarea>

            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Terbit Modul Perkuliahan</button>
        </form>
    </div>

    <div class="card-box">
        <div class="card-header-title"><span class="material-icons-round">list_alt</span> Modul Diterbitkan</div>
        <table>
            <thead>
                <tr><th>Mata Kuliah</th><th>Pertemuan & Judul</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php if ($my_modules->num_rows > 0): while($m = $my_modules->fetch_assoc()): ?>
                    <tr>
                        <td><b><?= htmlspecialchars($m['subject_name']) ?></b></td>
                        <td>Pertemuan <?= $m['pertemuan_no'] ?>: <?= htmlspecialchars($m['title']) ?></td>
                        <td><span style="color:var(--success); font-weight:700;">Aktif</span></td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="3" style="text-align:center;">Belum ada modul.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>