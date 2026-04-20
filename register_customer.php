<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    $_SESSION['register_error'] = 'Invalid session token. Please try again.';
    header('Location: index.php');
    exit;
}

$fullName = trim((string) ($_POST['full_name'] ?? ''));
$identifier = strtolower(trim((string) ($_POST['username'] ?? '')));
$password = (string) ($_POST['password'] ?? '');
$confirmPassword = (string) ($_POST['confirm_password'] ?? '');

if ($fullName === '' || $identifier === '' || $password === '' || $confirmPassword === '') {
    $_SESSION['register_error'] = 'Please fill in all registration fields.';
    header('Location: index.php');
    exit;
}

if (strlen($fullName) < 2 || strlen($fullName) > 120) {
    $_SESSION['register_error'] = 'Full name must be between 2 and 120 characters.';
    header('Location: index.php');
    exit;
}

$reservedAliases = ['client', 'customer', 'staff', 'admin'];

if (str_contains($identifier, '@')) {
    if (!filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['register_error'] = 'Please enter a valid email address.';
        header('Location: index.php');
        exit;
    }

    $email = $identifier;
    $localPart = strtolower((string) strstr($email, '@', true));

    if (in_array($localPart, $reservedAliases, true)) {
        $_SESSION['register_error'] = 'This username/email alias is reserved. Please choose another one.';
        header('Location: index.php');
        exit;
    }
} else {
    if (!preg_match('/^[a-z0-9][a-z0-9._-]{2,29}$/', $identifier)) {
        $_SESSION['register_error'] = 'Username must be 3-30 chars and may include letters, numbers, dot, underscore, or hyphen.';
        header('Location: index.php');
        exit;
    }

    if (in_array($identifier, $reservedAliases, true)) {
        $_SESSION['register_error'] = 'This username is reserved. Please choose another one.';
        header('Location: index.php');
        exit;
    }

    $email = $identifier . '@perpek.local';
}

if (strlen($password) < 8) {
    $_SESSION['register_error'] = 'Password must be at least 8 characters.';
    header('Location: index.php');
    exit;
}

if (!hash_equals($password, $confirmPassword)) {
    $_SESSION['register_error'] = 'Password confirmation does not match.';
    header('Location: index.php');
    exit;
}

try {
    $check = db()->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $check->execute(['email' => $email]);

    if ($check->fetch()) {
        $_SESSION['register_error'] = 'This username/email is already registered.';
        header('Location: index.php');
        exit;
    }

    $insert = db()->prepare('INSERT INTO users (full_name, email, password_hash, role, is_active) VALUES (:full_name, :email, :password_hash, :role, 1)');
    $insert->execute([
        'full_name' => $fullName,
        'email' => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'role' => 'customer',
    ]);

    $_SESSION['register_success'] = 'Registration successful. You can now login with your username/email.';
    header('Location: index.php');
    exit;
} catch (Throwable $e) {
    $_SESSION['register_error'] = 'Registration is unavailable right now. Please try again.';
    header('Location: index.php');
    exit;
}
