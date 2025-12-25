<?php
require_once __DIR__ . '/functions.php';
$flash = get_flash();
$user = current_user();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý bài tập</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>public/dashboard.php">Nộp Bài Tập</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample" aria-controls="navbarsExample" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarsExample">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if ($user && $user['role'] === 'student'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>public/student/assignments.php">Bài tập</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>public/student/submissions.php">Lịch sử nộp</a></li>
                <?php elseif ($user && $user['role'] === 'teacher'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>public/teacher/courses.php">Môn học</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>public/teacher/assignments.php">Bài tập</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>public/teacher/submissions.php">Bài nộp</a></li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto">
                <?php if ($user): ?>
                    <li class="nav-item"><span class="nav-link">Xin chào, <?= e($user['name']); ?></span></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>public/profile.php">Tài khoản</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>public/logout.php">Đăng xuất</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>public/login.php">Đăng nhập</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container">
    <?php if (!empty($flash['success'])): ?>
        <div class="alert alert-success"><?= e($flash['success']) ?></div>
    <?php endif; ?>
    <?php if (!empty($flash['error'])): ?>
        <div class="alert alert-danger"><?= e($flash['error']) ?></div>
    <?php endif; ?>

