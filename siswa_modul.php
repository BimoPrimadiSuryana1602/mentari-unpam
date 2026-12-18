<?php
require_once 'config.php';
check_auth(['siswa']);

$student_id = $_SESSION['user_id'];
$view_id = isset($_GET['view_module']) ? intval($_GET['view_module']) : 0;
$msg = '';

// Proses Kirim Komentar Diskusi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_discussion') {
    $mod_id = intval($_POST['module_id']);
    $msg_text = trim($_POST['message']);
    if (!empty($msg_text)) {
        $stmt_disc = $conn->prepare("INSERT INTO discussions (module_id, user_id, message) VALUES (?, ?, ?)");
        $stmt_disc->bind_param("iis", $mod_id, $student_id, $msg_text);
        $stmt_disc->execute();
        $msg = "Komentar berhasil dikirim!";
    }
}

// Pencatatan Presensi Otomatis saat Buka Modul
if ($view_id > 0) {
    $stmt_att = $conn->prepare("INSERT IGNORE INTO attendance (student_id, module_id, status) VALUES (?, ?, 'hadir')");
    $stmt_att->bind_param("ii", $student_id, $view_id);
    $stmt_att->execute();
}

$now = date('Y-m-d H:i:s');
$modules = $conn->query("
    SELECT m.*, s.subject_name,
    (SELECT COUNT(*) FROM attendance a WHERE a.student_id = '$student_id' AND a.module_id = m.id) AS is_attended
    FROM modules m
    JOIN subjects s ON m.subject_id = s.id
    WHERE m.available_from IS NULL OR m.available_from <= '$now'
    ORDER BY m.pertemuan_no ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Modul Perkuliahan - PURNAMA 1</title>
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
            <li class="nav-item"><a href="siswa_modul.php" class="active"><span class="material-icons-round">auto_stories</span> Modul Perkuliahan</a></li>
            <li class="nav-item"><a href="siswa_tugas.php"><span class="material-icons-round">assignment</span> Pengumpulan Tugas</a></li>
            <li class="nav-item"><a href="siswa_kuis.php"><span class="material-icons-round">quiz</span> Evaluasi Kuis</a></li>
            <li class="nav-item"><a href="siswa_khs.php"><span class="material-icons-round">grade</span> Transkrip & KHS</a></li>
        </ul>
    </div>
    <a href="logout.php" class="btn btn-danger" style="justify-content:center;"><span class="material-icons-round">logout</span> Keluar</a>
</aside>

<div class="main-wrapper">
    <div class="top-header">
        <div class="breadcrumb">Mahasiswa > <b>Modul Perkuliahan & Presensi</b></div>
        <div class="user-profile"><div class="user-avatar">M</div><div><strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong></div></div>
    </div>

    <?php if ($msg): ?>
        <div style="padding:12px; background:#dcfce7; color:#166534; border-radius:10px; margin-bottom:20px; font-size:13px; font-weight:600;"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="card-box">
        <div class="card-header-title"><span class="material-icons-round">menu_book</span> Materi Pembelajaran</div>
        <table>
            <thead>
                <tr><th>Mata Kuliah</th><th>Judul Pertemuan</th><th>Presensi Otomatis</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php while($m = $modules->fetch_assoc()): ?>
                    <tr>
                        <td><b><?= htmlspecialchars($m['subject_name']) ?></b></td>
                        <td>Pertemuan <?= $m['pertemuan_no'] ?>: <?= htmlspecialchars($m['title']) ?></td>
                        <td><?= $m['is_attended'] > 0 ? '<span class="badge badge-success">Hadir (Tercatat)</span>' : '<span class="badge badge-warning">Belum Dibaca</span>' ?></td>
                        <td>
                            <a href="siswa_modul.php?view_module=<?= $m['id'] ?>#modul_<?= $m['id'] ?>" class="btn btn-primary">
                                <span class="material-icons-round">visibility</span> <?= $view_id === intval($m['id']) ? 'Tutup' : 'Buka & Catat Hadir' ?>
                            </a>
                        </td>
                    </tr>
                    <?php if ($view_id === intval($m['id'])): ?>
                        <tr id="modul_<?= $m['id'] ?>">
                            <td colspan="4" style="background:#faf8ff; padding:20px; border-left: 4px solid var(--primary);">
                                <h4 style="color:var(--primary); margin-bottom:10px;">Pertemuan <?= $m['pertemuan_no'] ?>: <?= htmlspecialchars($m['title']) ?></h4>
                                <div style="margin-top:8px; line-height:1.7; color:var(--text-dark); background:white; padding:16px; border-radius:10px; border:1px solid var(--border-color);">
                                    <?= nl2br(htmlspecialchars($m['content'])) ?>
                                </div>

                                <!-- Forum Diskusi -->
                                <div style="margin-top:24px; border-top:1px solid var(--border-color); padding-top:16px;">
                                    <h5 style="margin-bottom:12px; font-size:14px;"><span class="material-icons-round" style="vertical-align:-3px;">forum</span> Forum Diskusi Kelas</h5>
                                    <?php
                                    $disc = $conn->query("SELECT d.*, u.full_name, u.role FROM discussions d JOIN users u ON d.user_id = u.id WHERE d.module_id = '{$m['id']}' ORDER BY d.created_at ASC");
                                    while($d = $disc->fetch_assoc()):
                                    ?>
                                        <div style="background:white; padding:10px 14px; border-radius:8px; margin-bottom:8px; border:1px solid var(--border-color);">
                                            <strong><?= htmlspecialchars($d['full_name']) ?></strong> <small style="color:var(--text-muted);">(<?= strtoupper($d['role']) ?>)</small>
                                            <p style="font-size:13px; margin-top:4px;"><?= htmlspecialchars($d['message']) ?></p>
                                        </div>
                                    <?php endwhile; ?>

                                    <form method="POST" style="margin-top:12px;">
                                        <input type="hidden" name="action" value="add_discussion">
                                        <input type="hidden" name="module_id" value="<?= $m['id'] ?>">
                                        <input type="text" name="message" class="form-control" placeholder="Tulis tanggapan atau pertanyaan..." required>
                                        <button type="submit" class="btn btn-primary" style="padding:6px 14px; font-size:12px;">Kirim Pesan</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>