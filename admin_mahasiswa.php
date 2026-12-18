<?php
require_once 'config.php';
check_auth(['admin']);

if (isset($_GET['act_user']) && isset($_GET['id'])) {
    $st = ($_GET['act_user'] === 'approve') ? 'approved' : 'rejected';
    $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $st, $_GET['id']);
    $stmt->execute();
    header("Location: admin_mahasiswa.php");
    exit;
}

$pending_students = $conn->query("SELECT * FROM users WHERE role='siswa' AND status='pending' ORDER BY created_at DESC");
$approved_students = $conn->query("SELECT * FROM users WHERE role='siswa' AND status='approved' ORDER BY id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Validasi Mahasiswa - PURNAMA 1</title>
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
            <li class="nav-item"><a href="admin_mahasiswa.php" class="active"><span class="material-icons-round">people</span> Validasi Mahasiswa</a></li>
            <li class="nav-item"><a href="admin_kuis.php"><span class="material-icons-round">quiz</span> Validasi Kuis</a></li>
        </ul>
    </div>
    <a href="logout.php" class="btn btn-danger" style="justify-content:center;"><span class="material-icons-round">logout</span> Keluar</a>
</aside>

<div class="main-wrapper">
    <div class="top-header">
        <div class="breadcrumb">Administrasi > <b>Validasi Mahasiswa Baru</b></div>
        <div class="user-profile"><div class="user-avatar" style="background:#1e1b2e;">AD</div><div><strong>Administrator</strong></div></div>
    </div>

    <div class="card-box">
        <div class="card-header-title"><span class="material-icons-round">person_search</span> Antrean Validasi Mahasiswa Baru</div>
        <table>
            <thead>
                <tr><th>NIM</th><th>Nama Mahasiswa</th><th>Username</th><th>Aksi Validasi</th></tr>
            </thead>
            <tbody>
                <?php if ($pending_students->num_rows > 0): while($s = $pending_students->fetch_assoc()): ?>
                    <tr>
                        <td><b><?= htmlspecialchars($s['nim_nip']) ?></b></td>
                        <td><?= htmlspecialchars($s['full_name']) ?></td>
                        <td><?= htmlspecialchars($s['username']) ?></td>
                        <td>
                            <a href="?act_user=approve&id=<?= $s['id'] ?>" class="btn btn-success">Setujui</a>
                            <a href="?act_user=reject&id=<?= $s['id'] ?>" class="btn btn-danger">Tolak</a>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="4" style="text-align:center; color:var(--text-muted);">Tidak ada antrean mahasiswa baru.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card-box">
        <div class="card-header-title"><span class="material-icons-round">how_to_reg</span> Mahasiswa Aktif Terverifikasi</div>
        <table>
            <thead>
                <tr><th>NIM</th><th>Nama Mahasiswa</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php while($a = $approved_students->fetch_assoc()): ?>
                    <tr>
                        <td><b><?= htmlspecialchars($a['nim_nip']) ?></b></td>
                        <td><?= htmlspecialchars($a['full_name']) ?></td>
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