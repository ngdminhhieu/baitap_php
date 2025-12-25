<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
$user = current_user();
include __DIR__ . '/../includes/header.php';
?>
<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-body">
                <h4 class="card-title mb-3">Bảng điều khiển</h4>
                <p>Vai trò: <strong><?= e($user['role'] === 'teacher' ? 'Giảng viên' : 'Sinh viên') ?></strong></p>
                <?php if ($user['role'] === 'student'): ?>
                    <a class="btn btn-primary me-2 mb-2" href="<?= BASE_URL ?>public/student/assignments.php">Xem bài tập</a>
                    <a class="btn btn-outline-primary mb-2" href="<?= BASE_URL ?>public/student/submissions.php">Lịch sử nộp</a>
                <?php else: ?>
                    <a class="btn btn-primary me-2 mb-2" href="<?= BASE_URL ?>public/teacher/courses.php">Quản lý môn học</a>
                    <a class="btn btn-outline-primary me-2 mb-2" href="<?= BASE_URL ?>public/teacher/assignments.php">Quản lý bài tập</a>
                    <a class="btn btn-outline-secondary mb-2" href="<?= BASE_URL ?>public/teacher/submissions.php">Xem bài nộp</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

