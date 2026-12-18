<?php
require_once 'config.php';
check_auth(['admin']);

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_dosen') {
    $nip = trim($_POST['nip']);
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO users (nim_nip, username, password, full_name, email, role, status) VALUES (?, ?, ?, ?, ?, 'guru', 'approved')");
    $stmt->bind_param("sssss", $nip, $username, $password, $fullname, $email);
    if ($stmt->execute()) {
        $msg = "Akun Dosen Pengampu berhasil diterbitkan!";
    } else {
        $msg = "Gagal menambah dosen, NIP atau Username sudah ada!";
    }
}

$dosens = $conn->query("SELECT * FROM users WHERE role='guru' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Dosen - PURNAMA 1</title>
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
            <li class="nav-item"><a href="admin_dosen.php" class="active"><span class="material-icons-round">badge</span> Pendaftaran Dosen</a></li>
            <li class="nav-item"><a href="admin_mahasiswa.php"><span class="material-icons-round">people</span> Validasi Mahasiswa</a></li>
            <li class="nav-item"><a href="admin_kuis.php"><span class="material-icons-round">quiz</span> Validasi Kuis</a></li>
        </ul>
    </div>
    <a href="logout.php" class="btn btn-danger" style="justify-content:center;"><span class="material-icons-round">logout</span> Keluar</a>
</aside>

<div class="main-wrapper">
    <div class="top-header">
        <div class="breadcrumb">Administrasi > <b>Form Pendaftaran Dosen</b></div>
        <div class="user-profile"><div class="user-avatar" style="background:#1e1b2e;">AD</div><div><strong>Administrator</strong></div></div>
    </div>

    <?php if ($msg): ?>
        <div style="padding:12px; background:#dcfce7; color:#166534; border-radius:10px; margin-bottom:20px; font-size:13px; font-weight:600;"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 24px;">
        <div class="card-box">
            <div class="card-header-title"><span class="material-icons-round">person_add_alt_1</span> Form Pendaftaran Dosen</div>
            <form method="POST">
                <input type="hidden" name="action" value="add_dosen">
                <label class="breadcrumb">NIP / NIDN Dosen</label>
                <input type="text" name="nip" class="form-control" placeholder="" required>

                <label class="breadcrumb">Nama Lengkap & Gelar</label>
                <input type="text" name="fullname" class="form-control" placeholder="" required>

                <label class="breadcrumb">Email Kampus</label>
                <input type="email" name="email" class="form-control" placeholder="" required>

                <label class="breadcrumb">Username</label>
                <input type="text" name="username" class="form-control" required>

                <label class="breadcrumb">Password</label>
                <input type="password" name="password" class="form-control" required>

                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; margin-top:10px;">Terbitkan Akun Dosen</button>
            </form>
        </div>

        <div class="card-box">
            <div class="card-header-title"><span class="material-icons-round">list</span> Daftar Dosen Terdaftar</div>
            <table>
                <thead>
                    <tr><th>NIP</th><th>Nama Dosen</th><th>Email</th></tr>
                </thead>
                <tbody>
                    <?php if ($dosens->num_rows > 0): while($d = $dosens->fetch_assoc()): ?>
                        <tr>
                            <td><b><?= htmlspecialchars($d['nim_nip']) ?></b></td>
                            <td><?= htmlspecialchars($d['full_name']) ?></td>
                            <td><?= htmlspecialchars($d['email']) ?></td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="3" style="text-align:center;">Belum ada dosen.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>