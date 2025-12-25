<?php
require_once __DIR__ . '/../../includes/functions.php';
require_role('student');
global $mysqli;

$assignments = [];
$sql = 'SELECT a.id, a.title, a.description, a.due_date, c.name AS course_name
        FROM assignments a
        JOIN courses c ON a.course_id = c.id
        ORDER BY a.due_date ASC';
$result = $mysqli->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $assignments[] = $row;
    }
}

include __DIR__ . '/../../includes/header.php';
?>
<h4 class="mb-3">Danh sách bài tập</h4>
<div class="row">
    <?php foreach ($assignments as $assignment): ?>
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title"><?= e($assignment['title']) ?></h5>
                    <p class="text-muted mb-1">Môn: <?= e($assignment['course_name']) ?></p>
                    <p class="text-muted">Hạn nộp: <?= e($assignment['due_date']) ?></p>
                    <p><?= nl2br(e($assignment['description'])) ?></p>
                    <a class="btn btn-sm btn-primary" href="<?= BASE_URL ?>public/student/submit.php?id=<?= $assignment['id'] ?>">Nộp bài</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>

