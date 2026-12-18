<?php
require_once 'config.php';
check_auth(['siswa']);

$student_id = $_SESSION['user_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['task_file'])) {
    $assign_id = intval($_POST['assignment_id']);
    $file_name = $_FILES['task_file']['name'];
    $file_tmp = $_FILES['task_file']['tmp_name'];
    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (in_array($ext, ['pdf', 'zip', 'rar'])) {
        $target_dir = "uploads/tugas/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $new_filename = "tugas_" . $assign_id . "_" . $student_id . "_" . time() . "." . $ext;
        $dest = $target_dir . $new_filename;

        if (move_uploaded_file($file_tmp, $dest)) {
            $stmt = $conn->prepare("INSERT INTO assignment_submissions (assignment_id, student_id, file_path) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE file_path=?, submitted_at=NOW()");
            $stmt->bind_param("iiss", $assign_id, $student_id, $dest, $dest);
            $stmt->execute();
            $msg = "Tugas berhasil diunggah!";
        }
    } else {
        $msg = "Ekstensi file harus berupa PDF, ZIP, atau RAR!";
    }
}

$assignments = $conn->query("
    SELECT a.*, m.title AS module_title,
    sub.file_path, sub.grade, sub.feedback, sub.submitted_at
    FROM assignments a
    JOIN modules m ON a.module_id = m.id
    LEFT JOIN assignment_submissions sub ON a.id = sub.assignment_id AND sub.student_id = '$student_id'
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengumpulan Tugas - PURNAMA 1</title>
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
            <li class="nav-item"><a href="siswa_tugas.php" class="active"><span class="material-icons-round">assignment</span> Pengumpulan Tugas</a></li>
            <li class="nav-item"><a href="siswa_kuis.php"><span class="material-icons-round">quiz</span> Evaluasi Kuis</a></li>
            <li class="nav-item"><a href="siswa_khs.php"><span class="material-icons-round">grade</span> Transkrip & KHS</a></li>
        </ul>
    </div>
    <a href="logout.php" class="btn btn-danger" style="justify-content:center;"><span class="material-icons-round">logout</span> Keluar</a>
</aside>

<div class="main-wrapper">
    <div class="top-header">
        <div class="breadcrumb">Mahasiswa > <b>Pengumpulan Tugas Digital</b></div>
        <div class="user-profile"><div class="user-avatar">M</div><div><strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong></div></div>
    </div>

    <?php if ($msg): ?>
        <div style="padding:12px; background:#dcfce7; color:#166534; border-radius:10px; margin-bottom:20px; font-size:13px; font-weight:600;"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="card-box">
        <div class="card-header-title"><span class="material-icons-round">upload_file</span> Daftar Tugas Perkuliahan</div>
        <table>
            <thead>
                <tr><th>Judul Tugas & Modul</th><th>Batas Waktu (Deadline)</th><th>Status & Nilai</th><th>Aksi Upload</th></tr>
            </thead>
            <tbody>
                <?php while($a = $assignments->fetch_assoc()): ?>
                    <tr>
                        <td><b><?= htmlspecialchars($a['title']) ?></b><br><span style="font-size:11px; color:var(--text-muted);"><?= htmlspecialchars($a['module_title']) ?></span></td>
                        <td><?= $a['deadline'] ?></td>
                        <td>
                            <?php if ($a['file_path']): ?>
                                <span class="badge badge-success">Sudah Dikirim</span>
                                <?= $a['grade'] !== null ? '<br><strong style="color:var(--primary)">Nilai: '.$a['grade'].'</strong>' : '<br><i>(Belum dinilai)</i>' ?>
                            <?php else: ?>
                                <span class="badge badge-warning">Belum Mengirim</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST" enctype="multipart/form-data" style="display:flex; gap:6px;">
                                <input type="hidden" name="assignment_id" value="<?= $a['id'] ?>">
                                <input type="file" name="task_file" class="form-control" style="margin:0; padding:6px;" required>
                                <button type="submit" class="btn btn-primary" style="padding:6px 12px; font-size:12px;">Unggah</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>