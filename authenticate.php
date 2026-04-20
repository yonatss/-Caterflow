<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    $_SESSION['login_error'] = 'Invalid session token. Please try again.';
    header('Location: index.php');
    exit;
}

$loginId = trim((string) ($_POST['login_id'] ?? $_POST['email'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

$maxAttempts = 5;
$lockSeconds = 300;
$now = time();
$failedAttempts = (int) ($_SESSION['login_failed_attempts'] ?? 0);
$lockUntil = (int) ($_SESSION['login_lock_until'] ?? 0);

if ($lockUntil > $now) {
    $remaining = $lockUntil - $now;
    $_SESSION['login_error'] = 'Too many failed logins. Try again in ' . $remaining . ' seconds.';
    header('Location: index.php');
    exit;
}

if ($loginId === '' || $password === '') {
    $_SESSION['login_error'] = 'Username/email and password are required.';
    header('Location: index.php');
    exit;
}

$normalizedId = strtolower($loginId);
$roleAliasMap = [
    'client' => 'customer@perpek.local',
    'customer' => 'customer@perpek.local',
    'staff' => 'staff@perpek.local',
    'admin' => 'admin@perpek.local',
];

if (isset($roleAliasMap[$normalizedId])) {
    $lookupEmail = $roleAliasMap[$normalizedId];
} elseif (str_contains($loginId, '@')) {
    $lookupEmail = $loginId;
} else {
    // Support username-only login by mapping it to internal local email.
    $lookupEmail = $normalizedId . '@perpek.local';
}

try {
    $stmt = db()->prepare('SELECT id, full_name, email, password_hash, role, is_active FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $lookupEmail]);
    $user = $stmt->fetch();

    if (!$user || (int) $user['is_active'] !== 1 || !password_verify($password, $user['password_hash'])) {
        $failedAttempts++;
        $_SESSION['login_failed_attempts'] = $failedAttempts;
        if ($failedAttempts >= $maxAttempts) {
            $_SESSION['login_lock_until'] = $now + $lockSeconds;
            $_SESSION['login_error'] = 'Too many failed logins. Account access is temporarily locked.';
        } else {
            $_SESSION['login_error'] = 'Invalid credentials.';
        }
        header('Location: index.php');
        exit;
    }

    session_regenerate_id(true);
    unset($_SESSION['login_failed_attempts'], $_SESSION['login_lock_until']);

    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'full_name' => (string) $user['full_name'],
        'email' => (string) $user['email'],
        'role' => (string) $user['role'],
    ];

    header('Location: dashboard.php');
    exit;
} catch (Throwable $e) {
    $_SESSION['login_error'] = 'Login is unavailable right now. Check database connection.';
    header('Location: index.php');
    exit;
}
