<?php
require_once __DIR__ . '/functions.php';

function find_user_by_email(string $email): ?array
{
    global $mysqli;
    $stmt = $mysqli->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    return $user ?: null;
}

function register_student(string $name, string $email, string $password): array
{
    global $mysqli;
    if (find_user_by_email($email)) {
        return ['success' => false, 'message' => 'Email đã tồn tại'];
    }
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $role = 'student';
    $stmt = $mysqli->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $name, $email, $hash, $role);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok ? ['success' => true, 'message' => 'Đăng ký thành công'] : ['success' => false, 'message' => 'Không thể đăng ký'];
}

function attempt_login(string $email, string $password): array
{
    $user = find_user_by_email($email);
    if (!$user || !password_verify($password, $user['password_hash'])) {
        return ['success' => false, 'message' => 'Sai email hoặc mật khẩu'];
    }

    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];
    return ['success' => true];
}

function logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

