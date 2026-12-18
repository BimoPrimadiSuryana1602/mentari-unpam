<?php
require_once 'config.php';
check_auth(['guru']);

$guru_id = $_SESSION['user_id'];

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Rekap_Nilai_Mahasiswa_" . date('Ymd') . ".xls");

$attempts = $conn->query("
    SELECT qa.*, u.full_name AS student_name, u.nim_nip, q.quiz_title
    FROM quiz_attempts qa
    JOIN users u ON qa.student_id = u.id
    JOIN quizzes q ON qa.quiz_id = q.id
    WHERE q.guru_id = '$guru_id'
    ORDER BY qa.completed_at DESC
");
?>
<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>NIM</th>
            <th>Nama Mahasiswa</th>
            <th>Judul Kuis</th>
            <th>Jawaban Benar</th>
            <th>Jawaban Salah</th>
            <th>Nilai Akhir</th>
            <th>Tanggal Selesai</th>
        </tr>
    </thead>
    <tbody>
        <?php while($r = $attempts->fetch_assoc()): ?>
            <tr>
                <td>'<?= htmlspecialchars($r['nim_nip']) ?></td>
                <td><?= htmlspecialchars($r['student_name']) ?></td>
                <td><?= htmlspecialchars($r['quiz_title']) ?></td>
                <td><?= $r['correct_count'] ?></td>
                <td><?= $r['wrong_count'] ?></td>
                <td><?= number_format($r['score'], 2) ?></td>
                <td><?= $r['completed_at'] ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>