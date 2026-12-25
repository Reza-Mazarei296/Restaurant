<?php
/** Session-based auth helpers. */

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    static $user = null;
    if ($user !== null) {
        return $user;
    }
    $stmt = db()->prepare('SELECT * FROM users WHERE id = ? AND is_active = 1');
    $stmt->execute([$_SESSION['user_id']]);
    $row = $stmt->fetch();
    if (!$row) {
        return null;
    }
    $user = $row;
    return $user;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    $u = current_user();
    return $u !== null && $u['role'] === 'admin';
}

function require_login(string $next = ''): void
{
    if (!is_logged_in()) {
        $target = $next !== '' ? '?next=' . urlencode($next) : '';
        redirect('/login.php' . $target);
    }
}

function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        exit('Admins only.');
    }
}

function login_user(int $userId): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
}

function logout_user(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}

function find_user_by_email(string $email): ?array
{
    $stmt = db()->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([strtolower(trim($email))]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function create_otp(int $userId, string $purpose, int $ttlMinutes = 10): string
{
    $code = generate_otp();
    $expires = date('Y-m-d H:i:s', time() + $ttlMinutes * 60);
    db()->prepare('INSERT INTO otp_codes (user_id, code, purpose, expires_at) VALUES (?, ?, ?, ?)')
        ->execute([$userId, $code, $purpose, $expires]);
    return $code;
}

function verify_otp(int $userId, string $purpose, string $code): bool
{
    $stmt = db()->prepare("
        SELECT * FROM otp_codes
        WHERE user_id = ? AND purpose = ? AND used = 0
        ORDER BY id DESC LIMIT 1
    ");
    $stmt->execute([$userId, $purpose]);
    $row = $stmt->fetch();
    if (!$row) {
        return false;
    }
    if (!hash_equals($row['code'], trim($code))) {
        return false;
    }
    if (strtotime($row['expires_at']) < time()) {
        return false;
    }
    db()->prepare('UPDATE otp_codes SET used = 1 WHERE id = ?')->execute([$row['id']]);
    return true;
}
