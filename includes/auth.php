<?php
/**
 * Afrosoft Holdings — CMS Session Authentication
 */

function current_admin(): ?array
{
    return $_SESSION['admin_user'] ?? null;
}

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_user']['id']);
}

function require_admin(bool $api = false): array
{
    if (!is_admin_logged_in()) {
        if ($api) {
            json_response(['success' => false, 'message' => 'Authentication required. Please sign in again.'], 401);
        }
        header('Location: ' . app_url('/admin/login/'));
        exit;
    }
    return $_SESSION['admin_user'];
}

function attempt_admin_login(PDO $pdo, string $email, string $password): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM admin_users WHERE email = ? LIMIT 1');
    $stmt->execute([strtolower(trim($email))]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return null;
    }

    session_regenerate_id(true);
    $_SESSION['admin_user'] = [
        'id'              => (int)$user['id'],
        'full_name'       => $user['full_name'],
        'email'           => $user['email'],
        'role'            => $user['role'],
        'avatar_initials' => $user['avatar_initials'],
    ];

    $upd = $pdo->prepare('UPDATE admin_users SET last_login_at = NOW() WHERE id = ?');
    $upd->execute([$user['id']]);

    log_activity($pdo, $user['full_name'], 'CMS Sign-In', 'Authenticated into Afrosoft CMS Console.', 'security');
    return $_SESSION['admin_user'];
}

function logout_admin(PDO $pdo): void
{
    $actor = $_SESSION['admin_user']['full_name'] ?? 'Admin';
    log_activity($pdo, $actor, 'CMS Sign-Out', 'Ended CMS administrative session.', 'security');
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
