<?php
require_once __DIR__ . '/../config/config.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path, array $flash = []): void
{
    if ($flash) {
        $_SESSION['flash'] = $flash;
    }
    header('Location: ' . BASE_URL . ltrim($path, '/'));
    exit;
}

function get_flash(): array
{
    $flash = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flash;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']);
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect('public/login.php', ['error' => 'Vui lòng đăng nhập.']);
    }
}

function require_role(string $role): void
{
    require_login();
    if (($_SESSION['user']['role'] ?? '') !== $role) {
        redirect('public/dashboard.php', ['error' => 'Bạn không có quyền truy cập.']);
    }
}

function sanitize_file_name(string $filename): string
{
    $filename = preg_replace('/[^a-zA-Z0-9-_\\.]/', '_', $filename);
    return $filename ?: 'file';
}

function is_image_path(string $filePath): bool
{
    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
}

function handle_upload(array $file, ?string &$error = null): ?string
{
    // 1) Kiểm tra lỗi upload mặc định của PHP
    $err = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($err !== UPLOAD_ERR_OK) {
        $map = [
            UPLOAD_ERR_INI_SIZE => 'File vượt quá upload_max_filesize trong php.ini',
            UPLOAD_ERR_FORM_SIZE => 'File vượt quá MAX_FILE_SIZE trong form',
            UPLOAD_ERR_PARTIAL => 'File tải lên chưa hoàn tất',
            UPLOAD_ERR_NO_FILE => 'Chưa chọn file',
            UPLOAD_ERR_NO_TMP_DIR => 'Thiếu thư mục tạm (tmp)',
            UPLOAD_ERR_CANT_WRITE => 'Không thể ghi file lên đĩa',
            UPLOAD_ERR_EXTENSION => 'Upload bị chặn bởi extension PHP',
        ];
        $error = $map[$err] ?? 'Lỗi upload không xác định';
        return null;
    }

    // 2) Kích thước (<= 10MB)
    $size = (int)($file['size'] ?? 0);
    if ($size <= 0) {
        $error = 'Kích thước file không hợp lệ (0 byte)';
        return null;
    }
    if ($size > 10 * 1024 * 1024) {
        $error = 'File quá lớn (tối đa 10MB)';
        return null;
    }

    // 3) Cho phép cả tài liệu và ảnh (mở rộng MIME phổ biến)
    $allowedExts = ['pdf','zip','rar','doc','docx','txt','jpg','jpeg','png','gif','webp','heic','heif'];
    $allowedMimes = [
        'application/pdf','application/zip','application/x-zip-compressed','application/x-rar-compressed','application/octet-stream',
        'application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'text/plain',
        'image/jpeg','image/jpg','image/pjpeg','image/png','image/x-png','image/gif','image/webp','image/heic','image/heif'
    ];

    $origName = (string)($file['name'] ?? '');
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) {
        $error = 'Định dạng không được phép';
        return null;
    }

    // 4) Kiểm tra MIME khi có thể, nhưng chỉ cảnh báo nếu không trùng
    $mime = null;
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : null;
        if ($finfo) finfo_close($finfo);
    }
    if ($mime && !in_array($mime, $allowedMimes, true)) {
        // Không chặn cứng vì một số trình duyệt/nền tảng gán MIME lạ
        // nhưng vẫn đảm bảo chỉ cho phép theo phần mở rộng đã whitelist ở trên
        // Nếu muốn chặn cứng, bỏ comment 2 dòng dưới
        // $error = 'Loại tệp không hợp lệ (MIME: ' . $mime . ')';
        // return null;
    }

    // 5) Lưu file
    $safeName = sanitize_file_name(pathinfo($origName, PATHINFO_FILENAME));
    $newName = $safeName . '_' . uniqid('', true) . ($ext ? '.' . $ext : '');
    $targetDir = rtrim(UPLOAD_DIR, '/');
    $target = $targetDir . '/' . $newName;

    if (!is_dir($targetDir)) {
        if (!mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
            $error = 'Không thể tạo thư mục uploads';
            return null;
        }
    }

    if (!is_writable($targetDir)) {
        @chmod($targetDir, 0775);
    }

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        $error = 'Di chuyển file thất bại (move_uploaded_file)';
        return null;
    }

    @chmod($target, 0644);
    return $newName;
}

