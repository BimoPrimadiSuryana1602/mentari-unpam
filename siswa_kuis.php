<?php
require_once 'config.php';
check_auth(['siswa']);

$student_id = $_SESSION['user_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit_quiz') {
    $qid = intval($_POST['quiz_id']);
    $questions = $conn->query("SELECT id, correct_option FROM quiz_questions WHERE quiz_id = '$qid'");
    $total = $questions->num_rows;
    $correct = 0;

    if ($total > 0) {
        while ($q = $questions->fetch_assoc()) {
            if (isset($_POST['answers'][$q['id']]) && $_POST['answers'][$q['id']] === $q['correct_option']) {
                $correct++;
            }
        }
        $score = ($correct / $total) * 100;
    } else { $score = 0; }

    $stmt = $conn->prepare("INSERT INTO quiz_attempts (quiz_id, student_id, score, correct_count, wrong_count) VALUES (?, ?, ?, ?, ?)");
    $wrong = $total - $correct;
    $stmt->bind_param("iidii", $qid, $student_id, $score, $correct, $wrong);
    if ($stmt->execute()) {
        $msg = "Kuis Selesai Dikerjakan! Nilai Anda: " . number_format($score, 1);
    }
}


$quizzes = $conn->query("
    SELECT 
        q.*, 
        m.title AS module_title,

        (
            SELECT COUNT(*)
            FROM module_views mv
            WHERE mv.student_id = '$student_id'
            AND mv.module_id = q.module_id
        ) AS is_unlocked,

        (
            SELECT score
            FROM quiz_attempts qa
            WHERE qa.quiz_id = q.id
            AND qa.student_id = '$student_id'
            ORDER BY qa.id DESC
            LIMIT 1
        ) AS attempt_score

    FROM quizzes q
    JOIN modules m ON q.module_id = m.id
    WHERE q.status = 'approved'
");


$active_quiz = null;
$quiz_questions = [];
if (isset($_GET['take_quiz'])) {
    $qid = intval($_GET['take_quiz']);
    $active_quiz = $conn->query("SELECT * FROM quizzes WHERE id = '$qid'")->fetch_assoc();
    $quiz_questions = $conn->query("SELECT * FROM quiz_questions WHERE quiz_id = '$qid'");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Evaluasi Kuis - PURNAMA 1</title>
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
            <li class="nav-item"><a href="siswa_dashboard.php" class="active"><span class="material-icons-round">dashboard</span> Dashboard</a></li>
            <li class="nav-item"><a href="siswa_modul.php"><span class="material-icons-round">auto_stories</span> Modul Perkuliahan</a></li>
            <li class="nav-item"><a href="siswa_tugas.php"><span class="material-icons-round">assignment</span> Pengumpulan Tugas</a></li>
            <li class="nav-item"><a href="siswa_kuis.php"><span class="material-icons-round">quiz</span> Evaluasi Kuis</a></li>
            <li class="nav-item"><a href="siswa_khs.php"><span class="material-icons-round">grade</span> Transkrip & KHS</a></li>
        </ul>
    </div>
    <a href="logout.php" class="btn btn-danger" style="justify-content:center;"><span class="material-icons-round">logout</span> Keluar</a>
</aside>

<div class="main-wrapper">
    <div class="top-header">
        <div class="breadcrumb">Mahasiswa > <b>Evaluasi Kuis Perkuliahan</b></div>
        <div class="user-profile"><div class="user-avatar">AS</div><div><strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong></div></div>
    </div>

    <?php if ($msg): ?>
        <div style="padding:12px; background:#dcfce7; color:#166534; border-radius:10px; margin-bottom:20px; font-size:13px; font-weight:600;"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <!-- Modal Quiz Active -->
    <?php if ($active_quiz && $quiz_questions->num_rows > 0): ?>
        <div class="card-box" style="border: 2px solid var(--primary);">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <h3>Pengerjaan Kuis: <?= htmlspecialchars($active_quiz['quiz_title']) ?></h3>
                <div style="background:var(--danger); color:white; padding:6px 14px; border-radius:20px; font-weight:700; font-size:13px;">
                    Timer: <span id="timer">30:00</span>
                </div>
            </div>

            <form id="quizForm" method="POST">
                <input type="hidden" name="action" value="submit_quiz">
                <input type="hidden" name="quiz_id" value="<?= $active_quiz['id'] ?>">

                <?php $i=1; while($q = $quiz_questions->fetch_assoc()): ?>
                    <div style="margin-bottom:16px; padding:14px; background:#faf8ff; border-radius:10px;">
                        <p style="font-weight:700;">Soal #<?= $i++ ?>: <?= htmlspecialchars($q['question_text']) ?></p>
                        <label style="display:block; margin-top:8px;"><input type="radio" name="answers[<?= $q['id'] ?>]" value="A" required> A. <?= htmlspecialchars($q['option_a']) ?></label>
                        <label style="display:block; margin-top:4px;"><input type="radio" name="answers[<?= $q['id'] ?>]" value="B"> B. <?= htmlspecialchars($q['option_b']) ?></label>
                        <label style="display:block; margin-top:4px;"><input type="radio" name="answers[<?= $q['id'] ?>]" value="C"> C. <?= htmlspecialchars($q['option_c']) ?></label>
                        <label style="display:block; margin-top:4px;"><input type="radio" name="answers[<?= $q['id'] ?>]" value="D"> D. <?= htmlspecialchars($q['option_d']) ?></label>
                    </div>
                <?php endwhile; ?>

                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:12px;">Kirim Jawaban Kuis</button>
            </form>
        </div>

        <script>
            let duration = 30 * 60;
            const timerDisplay = document.getElementById('timer');
            const countdown = setInterval(() => {
                let m = parseInt(duration / 60, 10);
                let s = parseInt(duration % 60, 10);
                m = m < 10 ? "0" + m : m;
                s = s < 10 ? "0" + s : s;
                timerDisplay.textContent = m + ":" + s;
                if (--duration < 0) {
                    clearInterval(countdown);
                    alert("Waktu Pengerjaan Habis!");
                    document.getElementById('quizForm').submit();
                }
            }, 1000);
        </script>
    <?php endif; ?>

    <div class="card-box">
        <div class="card-header-title"><span class="material-icons-round">quiz</span> Evaluasi Kuis & Ujian</div>
        <table>
            <thead>
                <tr><th>Judul Kuis</th><th>Nilai Terakhir</th><th>Aksi Pengerjaan</th></tr>
            </thead>
            <tbody>
                <?php while($q = $quizzes->fetch_assoc()): ?>
                    <tr>
                        <td><b><?= htmlspecialchars($q['quiz_title']) ?></b></td>
                        <td><?= $q['attempt_score'] !== null ? '<b>'.number_format($q['attempt_score'], 1).' / 100</b>' : 'Belum Dikerjakan' ?></td>
                        <td>
                            <?php if ($q['attempt_score'] !== null): ?>
                                <button class="btn" style="background:#eae5f5; color:var(--text-muted);" disabled>Selesai (1x Attempt)</button>
                            <?php elseif ($q['is_unlocked'] > 0): ?>
                                <a href="?take_quiz=<?= $q['id'] ?>" class="btn btn-primary">Mulai Ujian Sekarang</a>
                            <?php else: ?>
                                <button class="btn" style="background:#eae5f5; color:var(--text-muted);" disabled>Terkunci (Buka Modul Dulu)</button>
                            <?php endif; ?>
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