<?php
require_once __DIR__ . '/../../includes/functions.php';
require_role('teacher');
global $mysqli;

$courses = [];
$res = $mysqli->query('SELECT id, name FROM courses ORDER BY name ASC');
if ($res) {
    $courses = $res->fetch_all(MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseId = (int)($_POST['course_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $due = $_POST['due_date'] ?? null;

    if (!$courseId || !$title || !$due) {
        $error = 'Vui lòng nhập đầy đủ thông tin';
    } else {
        $stmt = $mysqli->prepare('INSERT INTO assignments (course_id, title, description, due_date) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('isss', $courseId, $title, $desc, $due);
        $stmt->execute();
        $stmt->close();
        redirect('public/teacher/assignments.php', ['success' => 'Tạo bài tập thành công']);
    }
}

$assignments = [];
$res2 = $mysqli->query('SELECT a.id, a.title, a.due_date, c.name AS course_name FROM assignments a JOIN courses c ON a.course_id = c.id ORDER BY a.due_date DESC');
if ($res2) {
    $assignments = $res2->fetch_all(MYSQLI_ASSOC);
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="row">
    <div class="col-md-5">
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Tạo bài tập</h5>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Môn học</label>
                        <select name="course_id" class="form-select" required>
                            <option value="">-- Chọn môn --</option>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tiêu đề</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hạn nộp</label>
                        <input type="datetime-local" name="due_date" class="form-control" required>
                    </div>
                    <button class="btn btn-primary">Lưu</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Danh sách bài tập</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>Tiêu đề</th>
                            <th>Môn học</th>
                            <th>Hạn nộp</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($assignments as $a): ?>
                            <tr>
                                <td><?= e($a['title']) ?></td>
                                <td><?= e($a['course_name']) ?></td>
                                <td><?= e($a['due_date']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>

