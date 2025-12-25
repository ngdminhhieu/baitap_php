<?php
require_once __DIR__ . '/../../includes/functions.php';
require_role('student');
global $mysqli;
$studentId = current_user()['id'];

$sql = 'SELECT s.id, s.file_path, s.submitted_at, s.grade, s.feedback,
               a.title, c.name AS course_name
        FROM submissions s
        JOIN assignments a ON s.assignment_id = a.id
        JOIN courses c ON a.course_id = c.id
        WHERE s.student_id = ?
        ORDER BY s.submitted_at DESC';
$stmt = $mysqli->prepare($sql);
$stmt->bind_param('i', $studentId);
$stmt->execute();
$result = $stmt->get_result();
$submissions = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

include __DIR__ . '/../../includes/header.php';
?>
<h4 class="mb-3">Lịch sử nộp bài</h4>
<div class="table-responsive">
    <table class="table table-striped">
        <thead>
        <tr>
            <th>Bài tập</th>
            <th>Môn học</th>
            <th>Thời gian nộp</th>
            <th>Điểm</th>
            <th>Nhận xét</th>
            <th>File</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($submissions as $s): ?>
            <tr>
                <td><?= e($s['title']) ?></td>
                <td><?= e($s['course_name']) ?></td>
                <td><?= e($s['submitted_at']) ?></td>
                <td><?= e($s['grade'] ?? '-') ?></td>
                <td><?= e($s['feedback'] ?? '') ?></td>
                <td><a href="<?= BASE_URL ?>uploads/<?= e($s['file_path']) ?>" target="_blank">Tải</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>

