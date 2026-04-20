<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

// One-time utility: creates or updates the admin user with password admin123.
$email = 'admin@.local';
$fullName = 'Admin';
$passwordHash = password_hash('admin123', PASSWORD_DEFAULT);

$stmt = db()->prepare(
    'INSERT INTO users (full_name, email, password_hash, role, is_active)
     VALUES (:full_name, :email, :password_hash, :role, 1)
     ON DUPLICATE KEY UPDATE
       full_name = VALUES(full_name),
       password_hash = VALUES(password_hash),
       role = VALUES(role),
       is_active = VALUES(is_active)'
);

$stmt->execute([
    'full_name' => $fullName,
    'email' => $email,
    'password_hash' => $passwordHash,
    'role' => 'admin',
]);

echo 'Admin user ready: ' . $email . PHP_EOL;
echo 'Password: admin123' . PHP_EOL;
