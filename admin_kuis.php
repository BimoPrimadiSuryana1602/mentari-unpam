<?php
require_once 'config.php';
check_auth(['admin']);

if (isset($_GET['act_quiz']) && isset($_GET['id'])) {
    $st = ($_GET['act_quiz'] === 'approve') ? 'approved' : 'rejected';
    $stmt = $conn->prepare("UPDATE quizzes SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $st, $_GET['id']);
    $stmt->execute();
    header("Location: admin_kuis.php");
    exit;
}

$pending_quizzes = $conn->query("SELECT q.*, u.full_name AS guru_name FROM quizzes q JOIN users u ON q.guru_id = u.id WHERE q.status='pending'");
$approved_quizzes = $conn->query("SELECT q.*, u.full_name AS guru_name FROM quizzes q JOIN users u ON q.guru_id = u.id WHERE q.status='approved'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Validasi Kuis - PURNAMA 1</title>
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
            <li class="nav-section-label">Menu Admin</li>
            <li class="nav-item"><a href="admin_dashboard.php"><span class="material-icons-round">dashboard</span> Control Panel</a></li>
            <li class="nav-item"><a href="admin_dosen.php"><span class="material-icons-round">badge</span> Pendaftaran Dosen</a></li>
            <li class="nav-item"><a href="admin_mahasiswa.php"><span class="material-icons-round">people</span> Validasi Mahasiswa</a></li>
            <li class="nav-item"><a href="admin_kuis.php" class="active"><span class="material-icons-round">quiz</span> Validasi Kuis</a></li>
        </ul>
    </div>
    <a href="logout.php" class="btn btn-danger" style="justify-content:center;"><span class="material-icons-round">logout</span> Keluar</a>
</aside>

<div class="main-wrapper">
    <div class="top-header">
        <div class="breadcrumb">Administrasi > <b>Validasi Kuis Perkuliahan</b></div>
        <div class="user-profile"><div class="user-avatar" style="background:#1e1b2e;">AD</div><div><strong>Administrator</strong></div></div>
    </div>

    <div class="card-box">
        <div class="card-header-title"><span class="material-icons-round">fact_check</span> Validasi Kuis Evaluasi Dosen</div>
        <table>
            <thead>
                <tr><th>Judul Kuis</th><th>Dosen Pengaju</th><th>Aksi Moderasi</th></tr>
            </thead>
            <tbody>
                <?php if ($pending_quizzes->num_rows > 0): while($q = $pending_quizzes->fetch_assoc()): ?>
                    <tr>
                        <td><b><?= htmlspecialchars($q['quiz_title']) ?></b></td>
                        <td><?= htmlspecialchars($q['guru_name']) ?></td>
                        <td>
                            <a href="?act_quiz=approve&id=<?= $q['id'] ?>" class="btn btn-success">Setujui & Publikasikan</a>
                            <a href="?act_quiz=reject&id=<?= $q['id'] ?>" class="btn btn-danger">Tolak</a>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="3" style="text-align:center; color:var(--text-muted);">Semua kuis telah terverifikasi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card-box">
        <div class="card-header-title"><span class="material-icons-round">task_alt</span> Kuis Terpublikasi</div>
        <table>
            <thead>
                <tr><th>Judul Kuis</th><th>Dosen</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php while($aq = $approved_quizzes->fetch_assoc()): ?>
                    <tr>
                        <td><b><?= htmlspecialchars($aq['quiz_title']) ?></b></td>
                        <td><?= htmlspecialchars($aq['guru_name']) ?></td>
                        <td><span style="color:var(--success); font-weight:700;">Aktif</span></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>