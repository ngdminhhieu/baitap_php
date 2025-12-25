<?php
require_once __DIR__ . '/../../includes/functions.php';
require_role('teacher');
global $mysqli;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    if ($name) {
        $stmt = $mysqli->prepare('INSERT INTO courses (name, description, created_by) VALUES (?, ?, ?)');
        $teacherId = current_user()['id'];
        $stmt->bind_param('ssi', $name, $desc, $teacherId);
        $stmt->execute();
        $stmt->close();
        redirect('public/teacher/courses.php', ['success' => 'Thêm môn học thành công']);
    } else {
        $error = 'Tên môn học không được để trống';
    }
}

$courses = [];
$res = $mysqli->query('SELECT c.id, c.name, c.description, u.name AS teacher FROM courses c LEFT JOIN users u ON c.created_by = u.id ORDER BY c.id DESC');
if ($res) {
    $courses = $res->fetch_all(MYSQLI_ASSOC);
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="row">
    <div class="col-md-5">
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Thêm môn học</h5>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Tên môn học</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <button class="btn btn-primary">Lưu</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Danh sách môn học</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>Tên</th>
                            <th>Mô tả</th>
                            <th>Người tạo</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($courses as $c): ?>
                            <tr>
                                <td><?= e($c['name']) ?></td>
                                <td><?= e($c['description']) ?></td>
                                <td><?= e($c['teacher'] ?? 'N/A') ?></td>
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

