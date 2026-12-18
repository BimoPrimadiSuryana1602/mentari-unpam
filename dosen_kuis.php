<?php
require_once 'config.php';
check_auth(['guru']);

$guru_id = $_SESSION['user_id'];$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) &&$_POST['action'] === 'add_quiz') {
    $mod_id = intval($_POST['module_id']);
    $title = trim($_POST['quiz_title']);
    $duration = intval($_POST['duration_minutes']);

    $stmt =$conn->prepare("INSERT INTO quizzes (module_id, guru_id, quiz_title, duration_minutes, status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->bind_param("iisi", $mod_id,$guru_id, $title,$duration);
    if ($stmt->execute()) {
        $qid =$stmt->insert_id;
        if (isset($_POST['questions']) && is_array($_POST['questions'])) {
            $stmt_q =$conn->prepare("INSERT INTO quiz_questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
            foreach ($_POST['questions'] as$q) {
                if (!empty($q['text'])) {$stmt_q->bind_param("issssss", $qid,$q['text'], $q['opt_a'],$q['opt_b'], $q['opt_c'],$q['opt_d'], $q['correct']);$stmt_q->execute();
                }
            }
        }
        $msg = "Kuis berhasil dibuat dengan jumlah soal kustom dan dikirim ke Admin!";
    }
}

$my_modules =$conn->query("SELECT m.*, s.subject_name FROM modules m JOIN subjects s ON m.subject_id = s.id WHERE m.teacher_id = '$guru_id'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Kuis Dinamis - PURNAMA 1</title>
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
        <div class="breadcrumb">Dosen > <b>Pembuat Kuis Dinamis</b></div>
        <div class="user-profile"><div class="user-avatar">FA</div><div><strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong></div></div>
    </div>

    <?php if ($msg): ?>
        <div style="padding:12px; background:#dcfce7; color:#166534; border-radius:10px; margin-bottom:20px; font-size:13px; font-weight:600;"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="card-box">
        <div class="card-header-title"><span class="material-icons-round">post_add</span> Form Buat Kuis (Bebas Jumlah Soal)</div>
        <form method="POST">
            <input type="hidden" name="action" value="add_quiz">
            <div style="display:grid; grid-template-columns: 2fr 1fr; gap:16px;">
                <div>
                    <label class="breadcrumb">Pilih Modul Pertemuan Target</label>
                    <select name="module_id" class="form-control" required>
                        <?php while($m =$my_modules->fetch_assoc()): ?>
                            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['subject_name']) ?> - Pertemuan <?=$m['pertemuan_no'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label class="breadcrumb">Durasi Pengerjaan (Menit)</label>
                    <input type="number" name="duration_minutes" class="form-control" value="30" required>
                </div>
            </div>

            <label class="breadcrumb">Judul Kuis / Evaluasi</label>
            <input type="text" name="quiz_title" class="form-control" placeholder="Evaluasi Modul API REST & JWT" required>

            <div id="questionContainer">
                <!-- Question Cards Render Dynamically Here -->
            </div>

            <div style="display:flex; justify-content:space-between; margin-top:16px;">
                <button type="button" class="btn btn-success" onclick="addQuestion()"><span class="material-icons-round">add</span> Tambah Soal Lagi</button>
                <button type="submit" class="btn btn-primary">Kirim Kuis ke Admin untuk Divalidasi</button>
            </div>
        </form>
    </div>
</div>

<script>
    let questionIndex = 0;

    function addQuestion() {
        const container = document.getElementById('questionContainer');
        const div = document.createElement('div');
        div.className = 'question-card';
        div.id = `question_card_${questionIndex}`;
        div.innerHTML = `
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <strong style="font-size:13px;">Soal Pertanyaan #${questionIndex + 1}</strong>
                ${questionIndex > 0 ? `<button type="button" class="btn btn-danger" style="padding:4px 8px; font-size:11px;" onclick="removeQuestion(${questionIndex})">Hapus Soal</button>` : ''}
            </div>
            <input type="text" name="questions[${questionIndex}][text]" class="form-control" placeholder="Ketik kalimat soal di sini..." required>
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px;">
                <input type="text" name="questions[${questionIndex}][opt_a]" class="form-control" placeholder="Pilihan A" required>
                <input type="text" name="questions[${questionIndex}][opt_b]" class="form-control" placeholder="Pilihan B" required>
                <input type="text" name="questions[${questionIndex}][opt_c]" class="form-control" placeholder="Pilihan C" required>
                <input type="text" name="questions[${questionIndex}][opt_d]" class="form-control" placeholder="Pilihan D" required>
            </div>
            <label class="breadcrumb">Kunci Jawaban Benar:</label>
            <select name="questions[${questionIndex}][correct]" class="form-control">
                <option value="A">Pilihan A</option>
                <option value="B">Pilihan B</option>
                <option value="C">Pilihan C</option>
                <option value="D">Pilihan D</option>
            </select>
        `;
        container.appendChild(div);
        questionIndex++;
    }

    function removeQuestion(index) {
        const card = document.getElementById(`question_card_${index}`);
        if (card) card.remove();
    }

    // Auto load first question
    addQuestion();
</script>
<script src="assets/js/main.js"></script>
</body>
</html>