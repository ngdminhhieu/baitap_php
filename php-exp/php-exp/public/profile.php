<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
global $mysqli;
$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $name = trim($_POST['name'] ?? '');
        if ($name) {
            $stmt = $mysqli->prepare('UPDATE users SET name = ? WHERE id = ?');
            $stmt->bind_param('si', $name, $user['id']);
            $stmt->execute();
            $stmt->close();
            $_SESSION['user']['name'] = $name;
            redirect('public/profile.php', ['success' => 'Cập nhật thông tin thành công']);
        } else {
            $error = 'Tên không được để trống';
        }
    } elseif (isset($_POST['change_password'])) {
        $current = $_POST['current'] ?? '';
        $new = $_POST['new'] ?? '';
        $confirm = $_POST['confirm'] ?? '';

        $stmt = $mysqli->prepare('SELECT password_hash FROM users WHERE id = ?');
        $stmt->bind_param('i', $user['id']);
        $stmt->execute();
        $stmt->bind_result($hash);
        $stmt->fetch();
        $stmt->close();

        if (!$hash || !password_verify($current, $hash)) {
            $error = 'Mật khẩu hiện tại không đúng';
        } elseif ($new !== $confirm) {
            $error = 'Mật khẩu mới không khớp';
        } elseif (strlen($new) < 6) {
            $error = 'Mật khẩu mới tối thiểu 6 ký tự';
        } else {
            $newHash = password_hash($new, PASSWORD_BCRYPT);
            $stmt = $mysqli->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $stmt->bind_param('si', $newHash, $user['id']);
            $stmt->execute();
            $stmt->close();
            redirect('public/profile.php', ['success' => 'Đổi mật khẩu thành công']);
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Thông tin cá nhân</h5>
                <?php if (!empty($error) && isset($_POST['update_profile'])): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>
                <form method="post">
                    <input type="hidden" name="update_profile" value="1">
                    <div class="mb-3">
                        <label class="form-label">Tên hiển thị</label>
                        <input type="text" name="name" class="form-control" value="<?= e($user['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?= e($user['email']) ?>" disabled>
                    </div>
                    <button class="btn btn-primary">Lưu thay đổi</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Đổi mật khẩu</h5>
                <?php if (!empty($error) && isset($_POST['change_password'])): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>
                <form method="post">
                    <input type="hidden" name="change_password" value="1">
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu hiện tại</label>
                        <input type="password" name="current" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu mới</label>
                        <input type="password" name="new" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nhập lại mật khẩu mới</label>
                        <input type="password" name="confirm" class="form-control" required>
                    </div>
                    <button class="btn btn-outline-primary">Đổi mật khẩu</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

