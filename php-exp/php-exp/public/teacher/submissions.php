<?php
require_once __DIR__ . '/../../includes/functions.php';
require_role('teacher');
global $mysqli;

// Danh sách bài tập để filter
$assignmentOptions = [];
$res = $mysqli->query('SELECT a.id, a.title, c.name AS course_name FROM assignments a JOIN courses c ON a.course_id = c.id ORDER BY a.due_date DESC');
if ($res) {
    $assignmentOptions = $res->fetch_all(MYSQLI_ASSOC);
}

// Chấm điểm
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submissionId = (int)($_POST['submission_id'] ?? 0);
    $grade = trim($_POST['grade'] ?? '');
    $feedback = trim($_POST['feedback'] ?? '');
    $stmt = $mysqli->prepare('UPDATE submissions SET grade = ?, feedback = ? WHERE id = ?');
    $stmt->bind_param('ssi', $grade, $feedback, $submissionId);
    $stmt->execute();
    $stmt->close();
    redirect('public/teacher/submissions.php?assignment=' . (int)($_GET['assignment'] ?? 0), ['success' => 'Đã cập nhật điểm']);
}

$filterAssignment = (int)($_GET['assignment'] ?? 0);
$query = 'SELECT s.id, s.file_path, s.submitted_at, s.grade, s.feedback,
                 u.name AS student_name, u.email,
                 a.title AS assignment_title, c.name AS course_name
          FROM submissions s
          JOIN users u ON s.student_id = u.id
          JOIN assignments a ON s.assignment_id = a.id
          JOIN courses c ON a.course_id = c.id';
if ($filterAssignment) {
    $query .= ' WHERE s.assignment_id = ?';
}
$query .= ' ORDER BY s.submitted_at DESC';

if ($filterAssignment) {
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('i', $filterAssignment);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $mysqli->query($query);
}
$submissions = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
if (isset($stmt)) {
    $stmt->close();
}

include __DIR__ . '/../../includes/header.php';
?>
<h4 class="mb-3">Bài nộp của sinh viên</h4>
<form class="row g-3 mb-3" method="get">
    <div class="col-md-4">
        <label class="form-label">Lọc theo bài tập</label>
        <select name="assignment" class="form-select" onchange="this.form.submit()">
            <option value="0">Tất cả</option>
            <?php foreach ($assignmentOptions as $opt): ?>
                <option value="<?= $opt['id'] ?>" <?= $filterAssignment === (int)$opt['id'] ? 'selected' : '' ?>>
                    <?= e($opt['course_name'] . ' - ' . $opt['title']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
        <tr>
            <th>Sinh viên</th>
            <th>Bài tập</th>
            <th>Thời gian nộp</th>
            <th>Điểm</th>
            <th>Nhận xét</th>
            <th>File</th>
            <th>Hành động</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($submissions as $s): ?>
            <tr>
                <td><?= e($s['student_name']) ?><br><small><?= e($s['email']) ?></small></td>
                <td><?= e($s['course_name'] . ' - ' . $s['assignment_title']) ?></td>
                <td><?= e($s['submitted_at']) ?></td>
                <td><?= e($s['grade'] ?? '-') ?></td>
                <td><?= e($s['feedback'] ?? '') ?></td>
                <td><a href="<?= BASE_URL ?>uploads/<?= e($s['file_path']) ?>" target="_blank">Tải</a></td>
                <td>
                    <form method="post" class="d-flex flex-column gap-1">
                        <input type="hidden" name="submission_id" value="<?= $s['id'] ?>">
                        <input type="text" name="grade" class="form-control form-control-sm" placeholder="Điểm" value="<?= e($s['grade'] ?? '') ?>">
                        <input type="text" name="feedback" class="form-control form-control-sm" placeholder="Nhận xét" value="<?= e($s['feedback'] ?? '') ?>">
                        <button class="btn btn-sm btn-primary">Lưu</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>

