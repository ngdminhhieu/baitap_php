<?php
// Khởi tạo session và thiết lập kết nối DB dùng mysqli + UTF8MB4
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Có thể cấu hình qua biến môi trường hoặc chỉnh trực tiếp giá trị mặc định
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'online_assignment');

define('BASE_URL', '/php-exp/');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_errno) {
    http_response_code(500);
    die('Không thể kết nối cơ sở dữ liệu: ' . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');

