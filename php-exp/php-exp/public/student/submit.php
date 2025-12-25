<?php
require_once __DIR__ . '/../../includes/functions.php';
require_role('student');
global $mysqli;

$assignmentId = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare('SELECT a.id, a.title, a.description, a.due_date, c.name AS course_name FROM assignments a JOIN courses c ON a.course_id = c.id WHERE a.id = ?');
$stmt->bind_param('i', $assignmentId);
$stmt->execute();
$assignment = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$assignment) {
    redirect('public/student/assignments.php', ['error' => 'Bài tập không tồn tại']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $detail = null;
    $filePath = handle_upload($_FILES['submission'] ?? [], $detail);
    if (!$filePath) {
        $error = 'Vui lòng chọn file hợp lệ' . ($detail ? ' - ' . e($detail) : '');
    } else {
        $studentId = current_user()['id'];
        $stmt = $mysqli->prepare('INSERT INTO submissions (assignment_id, student_id, file_path) VALUES (?, ?, ?)');
        $stmt->bind_param('iis', $assignmentId, $studentId, $filePath);
        $ok = $stmt->execute();
        $stmt->close();
        if ($ok) {
            redirect('public/student/submissions.php', ['success' => 'Nộp bài thành công']);
        } else {
            $error = 'Không thể lưu bài nộp';
        }
    }
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-body">
                <h4 class="card-title mb-2"><?= e($assignment['title']) ?></h4>
                <p class="text-muted">Môn: <?= e($assignment['course_name']) ?> | Hạn nộp: <?= e($assignment['due_date']) ?></p>
                <p><?= nl2br(e($assignment['description'])) ?></p>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Nộp bài</h5>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">File bài làm (Tài liệu hoặc ảnh: PDF/ZIP/DOC/DOCX/TXT/PNG/JPG/GIF/WEBP)</label>
                        <input type="file" name="submission" class="form-control" required>
                    </div>
                    <button class="btn btn-primary">Nộp bài</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>

