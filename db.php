<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function indexExists(PDO $pdo, string $tableName, string $indexName): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*)
         FROM information_schema.STATISTICS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = :table_name
           AND INDEX_NAME = :index_name'
    );
    $stmt->execute([
        'table_name' => $tableName,
        'index_name' => $indexName,
    ]);

    return (int) $stmt->fetchColumn() > 0;
}

function columnExists(PDO $pdo, string $tableName, string $columnName): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*)
         FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = :table_name
           AND COLUMN_NAME = :column_name'
    );
    $stmt->execute([
        'table_name' => $tableName,
        'column_name' => $columnName,
    ]);

    return (int) $stmt->fetchColumn() > 0;
}

function isSchemaUpToDate(PDO $pdo): bool
{
    return columnExists($pdo, 'customer_inquiries', 'resolved_by')
    && columnExists($pdo, 'customer_inquiries', 'category')
    && columnExists($pdo, 'customer_inquiries', 'priority')
    && columnExists($pdo, 'staff_customer_messages', 'attachment_path')
    && columnExists($pdo, 'catering_packages', 'package_image')
    && columnExists($pdo, 'custom_package_requests', 'status')
    && columnExists($pdo, 'custom_package_requests', 'converted_booking_id');
}

function arePerformanceIndexesReady(PDO $pdo): bool
{
    return indexExists($pdo, 'bookings', 'idx_bookings_customer_status_date');
}

function isRuntimeSchemaReady(PDO $pdo): bool
{
    $checks = [
        'SELECT 1 FROM users LIMIT 1',
        'SELECT category, priority, resolved_by FROM customer_inquiries LIMIT 1',
        'SELECT attachment_path FROM staff_customer_messages LIMIT 1',
        'SELECT package_image FROM catering_packages LIMIT 1',
        'SELECT status, converted_booking_id FROM custom_package_requests LIMIT 1',
    ];

    foreach ($checks as $sql) {
        try {
            $pdo->query($sql);
        } catch (Throwable $e) {
            return false;
        }
    }

    return true;
}

function ensureIndex(PDO $pdo, string $tableName, string $indexName, string $columnsSql): void
{
    if (indexExists($pdo, $tableName, $indexName)) {
        return;
    }

    $safeTable = '`' . str_replace('`', '``', $tableName) . '`';
    $safeIndex = '`' . str_replace('`', '``', $indexName) . '`';
    $pdo->exec("ALTER TABLE {$safeTable} ADD INDEX {$safeIndex} ({$columnsSql})");
}

function ensurePerformanceIndexes(PDO $pdo): void
{
    ensureIndex($pdo, 'users', 'idx_users_role_active_created', 'role, is_active, created_at');
    ensureIndex($pdo, 'users', 'idx_users_role_name', 'role, full_name');

    ensureIndex($pdo, 'catering_packages', 'idx_packages_active_name', 'is_active, package_name');

    ensureIndex($pdo, 'bookings', 'idx_bookings_customer_status_date', 'customer_id, status, event_date');
    ensureIndex($pdo, 'bookings', 'idx_bookings_status_date_time', 'status, event_date, event_time');
    ensureIndex($pdo, 'bookings', 'idx_bookings_customer_date', 'customer_id, event_date');

    ensureIndex($pdo, 'booking_staff', 'idx_booking_staff_staff_progress', 'staff_id, progress_status, booking_id');
    ensureIndex($pdo, 'booking_staff', 'idx_booking_staff_staff_booking', 'staff_id, booking_id');

    ensureIndex($pdo, 'quotes', 'idx_quotes_customer_status_id', 'customer_id, status, id');
    ensureIndex($pdo, 'quotes', 'idx_quotes_status_converted', 'status, converted_booking_id');

    ensureIndex($pdo, 'staff_customer_messages', 'idx_staff_messages_staff_booking_created', 'staff_id, booking_id, created_at');

    ensureIndex($pdo, 'staff_issue_reports', 'idx_staff_issue_staff_status_created', 'staff_id, issue_status, created_at');
    ensureIndex($pdo, 'staff_issue_reports', 'idx_staff_issue_booking', 'booking_id');

    ensureIndex($pdo, 'customer_inquiries', 'idx_customer_inquiries_customer_status_id', 'customer_id, inquiry_status, id');
    ensureIndex($pdo, 'customer_inquiries', 'idx_customer_inquiries_status_created', 'inquiry_status, created_at');

    ensureIndex($pdo, 'custom_package_requests', 'idx_custom_packages_customer_status_created', 'customer_id, status, created_at');
    ensureIndex($pdo, 'custom_package_requests', 'idx_custom_packages_status_created', 'status, created_at');
    ensureIndex($pdo, 'custom_package_requests', 'idx_custom_packages_converted_booking', 'converted_booking_id');

    ensureIndex($pdo, 'payments', 'idx_payments_booking_status_paid_at', 'booking_id, status, paid_at');
    ensureIndex($pdo, 'payments', 'idx_payments_status_paid_at', 'status, paid_at');
    ensureIndex($pdo, 'payments', 'idx_payments_booking_created', 'booking_id, created_at');

    ensureIndex($pdo, 'inventory_items', 'idx_inventory_items_name', 'item_name');
    ensureIndex($pdo, 'inventory_items', 'idx_inventory_items_quantity_threshold', 'quantity, low_stock_threshold');

    ensureIndex($pdo, 'feedback', 'idx_feedback_customer_booking', 'customer_id, booking_id');
}

function normalizeLegacyDemoNames(PDO $pdo): void
{
    static $normalized = false;
    if ($normalized) {
        return;
    }

    $normalized = true;

    try {
        $stmt = $pdo->prepare(
            "UPDATE users
             SET full_name = 'Administrator'
             WHERE role = 'admin'
               AND email = 'admin@perpek.local'
               AND full_name = 'Admin Demo'"
        );
        $stmt->execute();
    } catch (Throwable $e) {
        // Ignore legacy normalization failures to keep auth/dashboard available.
    }
}

function bootstrapDatabase(PDO $serverPdo): void
{
    $dbNameSql = '`' . str_replace('`', '``', DB_NAME) . '`';

    $serverPdo->exec("CREATE DATABASE IF NOT EXISTS {$dbNameSql} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $serverPdo->exec("USE {$dbNameSql}");

    $serverPdo->exec(
        "CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(120) NOT NULL,
            email VARCHAR(190) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role ENUM('customer', 'staff', 'admin') NOT NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )"
    );

    $serverPdo->exec(
        "CREATE TABLE IF NOT EXISTS catering_packages (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            package_name VARCHAR(150) NOT NULL,
            description TEXT NULL,
            price DECIMAL(10,2) NOT NULL DEFAULT 0,
            package_image VARCHAR(255) NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )"
    );

    $serverPdo->exec(
        "CREATE TABLE IF NOT EXISTS bookings (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            customer_id INT UNSIGNED NOT NULL,
            package_id INT UNSIGNED NULL,
            event_date DATE NOT NULL,
            event_time TIME NULL,
            location VARCHAR(180) NULL,
            theme VARCHAR(120) NULL,
            additional_services TEXT NULL,
            guest_count INT UNSIGNED NOT NULL DEFAULT 1,
            total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
            status ENUM('pending','approved','rejected','completed') NOT NULL DEFAULT 'pending',
            notes TEXT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT fk_bookings_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
            CONSTRAINT fk_bookings_package FOREIGN KEY (package_id) REFERENCES catering_packages(id) ON DELETE SET NULL
        )"
    );

    $serverPdo->exec(
        "CREATE TABLE IF NOT EXISTS booking_staff (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            booking_id INT UNSIGNED NOT NULL,
            staff_id INT UNSIGNED NOT NULL,
            progress_status ENUM('preparing','on-going','completed') NOT NULL DEFAULT 'preparing',
            assigned_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_booking_staff (booking_id, staff_id),
            CONSTRAINT fk_booking_staff_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
            CONSTRAINT fk_booking_staff_staff FOREIGN KEY (staff_id) REFERENCES users(id) ON DELETE CASCADE
        )"
    );

    $serverPdo->exec(
        "CREATE TABLE IF NOT EXISTS quotes (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            customer_id INT UNSIGNED NOT NULL,
            package_id INT UNSIGNED NULL,
            event_date DATE NOT NULL,
            event_time TIME NULL,
            location VARCHAR(180) NULL,
            guest_count INT UNSIGNED NOT NULL DEFAULT 1,
            requirements TEXT NULL,
            quoted_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
            status ENUM('requested','draft','sent','accepted','rejected','converted') NOT NULL DEFAULT 'requested',
            valid_until DATE NULL,
            notes TEXT NULL,
            created_by INT UNSIGNED NULL,
            converted_booking_id INT UNSIGNED NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT fk_quotes_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
            CONSTRAINT fk_quotes_package FOREIGN KEY (package_id) REFERENCES catering_packages(id) ON DELETE SET NULL,
            CONSTRAINT fk_quotes_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
            CONSTRAINT fk_quotes_booking FOREIGN KEY (converted_booking_id) REFERENCES bookings(id) ON DELETE SET NULL
        )"
    );

    $serverPdo->exec(
        "CREATE TABLE IF NOT EXISTS staff_customer_messages (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            booking_id INT UNSIGNED NOT NULL,
            staff_id INT UNSIGNED NOT NULL,
            customer_id INT UNSIGNED NOT NULL,
            message_text TEXT NOT NULL,
            attachment_path VARCHAR(255) NULL,
            attachment_name VARCHAR(255) NULL,
            attachment_mime VARCHAR(120) NULL,
            attachment_size INT UNSIGNED NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_staff_msg_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
            CONSTRAINT fk_staff_msg_staff FOREIGN KEY (staff_id) REFERENCES users(id) ON DELETE CASCADE,
            CONSTRAINT fk_staff_msg_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE
        )"
    );

    $serverPdo->exec(
        "CREATE TABLE IF NOT EXISTS staff_issue_reports (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            booking_id INT UNSIGNED NOT NULL,
            staff_id INT UNSIGNED NOT NULL,
            issue_details TEXT NOT NULL,
            issue_status ENUM('open','resolved') NOT NULL DEFAULT 'open',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            resolved_at DATETIME NULL,
            resolved_by INT UNSIGNED NULL,
            CONSTRAINT fk_staff_issue_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
            CONSTRAINT fk_staff_issue_staff FOREIGN KEY (staff_id) REFERENCES users(id) ON DELETE CASCADE,
            CONSTRAINT fk_staff_issue_resolved_by FOREIGN KEY (resolved_by) REFERENCES users(id) ON DELETE SET NULL
        )"
    );

    $serverPdo->exec(
        "CREATE TABLE IF NOT EXISTS customer_inquiries (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            customer_id INT UNSIGNED NOT NULL,
            subject VARCHAR(180) NOT NULL,
            category VARCHAR(60) NULL,
            priority ENUM('low','normal','high') NOT NULL DEFAULT 'normal',
            message_text TEXT NOT NULL,
            admin_reply TEXT NULL,
            inquiry_status ENUM('open','resolved') NOT NULL DEFAULT 'open',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            resolved_at DATETIME NULL,
            replied_at DATETIME NULL,
            resolved_by INT UNSIGNED NULL,
            CONSTRAINT fk_customer_inquiry_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
            CONSTRAINT fk_customer_inquiry_resolved_by FOREIGN KEY (resolved_by) REFERENCES users(id) ON DELETE SET NULL
        )"
    );

    $serverPdo->exec(
        "CREATE TABLE IF NOT EXISTS custom_package_requests (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            customer_id INT UNSIGNED NOT NULL,
            package_name VARCHAR(150) NOT NULL,
            event_type VARCHAR(80) NOT NULL,
            event_date DATE NOT NULL,
            event_time TIME NULL,
            guest_count INT UNSIGNED NOT NULL DEFAULT 1,
            selected_dishes_json TEXT NULL,
            menu_notes TEXT NULL,
            budget_range VARCHAR(80) NOT NULL,
            special_instructions TEXT NULL,
            admin_adjustments TEXT NULL,
            approved_price DECIMAL(10,2) NULL,
            status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
            rejection_reason VARCHAR(255) NULL,
            reviewed_by INT UNSIGNED NULL,
            reviewed_at DATETIME NULL,
            converted_booking_id INT UNSIGNED NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT fk_custom_package_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
            CONSTRAINT fk_custom_package_reviewer FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
            CONSTRAINT fk_custom_package_booking FOREIGN KEY (converted_booking_id) REFERENCES bookings(id) ON DELETE SET NULL
        )"
    );

    $serverPdo->exec(
        "CREATE TABLE IF NOT EXISTS notifications (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NULL,
            booking_id INT UNSIGNED NULL,
            notification_type VARCHAR(40) NOT NULL DEFAULT 'system',
            title VARCHAR(160) NOT NULL,
            message_text TEXT NOT NULL,
            is_read TINYINT(1) NOT NULL DEFAULT 0,
            scheduled_at DATETIME NULL,
            read_at DATETIME NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_notifications_user (user_id, is_read, created_at),
            INDEX idx_notifications_booking (booking_id),
            CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            CONSTRAINT fk_notifications_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
        )"
    );

    $serverPdo->exec(
        "CREATE TABLE IF NOT EXISTS audit_logs (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NULL,
            user_role VARCHAR(30) NULL,
            action_name VARCHAR(90) NOT NULL,
            entity_name VARCHAR(90) NOT NULL,
            entity_id INT UNSIGNED NULL,
            meta_json TEXT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_audit_entity (entity_name, entity_id),
            INDEX idx_audit_action (action_name),
            INDEX idx_audit_user (user_id),
            CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        )"
    );

    // Keep existing databases compatible with newly introduced staff workflow fields.
    $serverPdo->exec("ALTER TABLE bookings ADD COLUMN IF NOT EXISTS event_time TIME NULL AFTER event_date");
    $serverPdo->exec("ALTER TABLE bookings ADD COLUMN IF NOT EXISTS location VARCHAR(180) NULL AFTER event_time");
    $serverPdo->exec("ALTER TABLE bookings ADD COLUMN IF NOT EXISTS theme VARCHAR(120) NULL AFTER location");
    $serverPdo->exec("ALTER TABLE bookings ADD COLUMN IF NOT EXISTS additional_services TEXT NULL AFTER theme");
    $serverPdo->exec("ALTER TABLE catering_packages ADD COLUMN IF NOT EXISTS package_image VARCHAR(255) NULL AFTER price");
    $serverPdo->exec("ALTER TABLE booking_staff ADD COLUMN IF NOT EXISTS progress_status ENUM('preparing','on-going','completed') NOT NULL DEFAULT 'preparing' AFTER staff_id");
    $serverPdo->exec("ALTER TABLE staff_customer_messages ADD COLUMN IF NOT EXISTS attachment_path VARCHAR(255) NULL AFTER message_text");
    $serverPdo->exec("ALTER TABLE staff_customer_messages ADD COLUMN IF NOT EXISTS attachment_name VARCHAR(255) NULL AFTER attachment_path");
    $serverPdo->exec("ALTER TABLE staff_customer_messages ADD COLUMN IF NOT EXISTS attachment_mime VARCHAR(120) NULL AFTER attachment_name");
    $serverPdo->exec("ALTER TABLE staff_customer_messages ADD COLUMN IF NOT EXISTS attachment_size INT UNSIGNED NULL AFTER attachment_mime");
    $serverPdo->exec("ALTER TABLE staff_issue_reports ADD COLUMN IF NOT EXISTS resolved_by INT UNSIGNED NULL AFTER resolved_at");
    $serverPdo->exec("ALTER TABLE customer_inquiries ADD COLUMN IF NOT EXISTS admin_reply TEXT NULL AFTER message_text");
    $serverPdo->exec("ALTER TABLE customer_inquiries ADD COLUMN IF NOT EXISTS category VARCHAR(60) NULL AFTER subject");
    $serverPdo->exec("ALTER TABLE customer_inquiries ADD COLUMN IF NOT EXISTS priority ENUM('low','normal','high') NOT NULL DEFAULT 'normal' AFTER category");
    $serverPdo->exec("ALTER TABLE customer_inquiries ADD COLUMN IF NOT EXISTS resolved_at DATETIME NULL AFTER created_at");
    $serverPdo->exec("ALTER TABLE customer_inquiries ADD COLUMN IF NOT EXISTS replied_at DATETIME NULL AFTER resolved_at");
    $serverPdo->exec("ALTER TABLE customer_inquiries ADD COLUMN IF NOT EXISTS resolved_by INT UNSIGNED NULL AFTER replied_at");
    $serverPdo->exec("ALTER TABLE custom_package_requests ADD COLUMN IF NOT EXISTS converted_booking_id INT UNSIGNED NULL AFTER reviewed_at");

    $serverPdo->exec(
        "CREATE TABLE IF NOT EXISTS payments (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            booking_id INT UNSIGNED NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            payment_type ENUM('deposit','partial','full') NOT NULL DEFAULT 'deposit',
            status ENUM('pending','paid','failed') NOT NULL DEFAULT 'pending',
            transaction_ref VARCHAR(120) NULL,
            paid_at DATETIME NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT fk_payments_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
        )"
    );

    $serverPdo->exec(
        "CREATE TABLE IF NOT EXISTS inventory_items (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            item_name VARCHAR(140) NOT NULL,
            category VARCHAR(80) NULL,
            quantity DECIMAL(10,2) NOT NULL DEFAULT 0,
            unit VARCHAR(30) NOT NULL DEFAULT 'pcs',
            low_stock_threshold DECIMAL(10,2) NOT NULL DEFAULT 0,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        )"
    );

    $serverPdo->exec(
        "CREATE TABLE IF NOT EXISTS inventory_movements (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            inventory_item_id INT UNSIGNED NULL,
            actor_user_id INT UNSIGNED NULL,
            movement_type ENUM('in','out','adjustment','create','delete') NOT NULL,
            quantity_change DECIMAL(10,2) NOT NULL DEFAULT 0,
            quantity_before DECIMAL(10,2) NULL,
            quantity_after DECIMAL(10,2) NULL,
            movement_note VARCHAR(255) NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_inventory_movements_item (inventory_item_id, created_at),
            INDEX idx_inventory_movements_actor (actor_user_id, created_at),
            CONSTRAINT fk_inventory_movements_item FOREIGN KEY (inventory_item_id) REFERENCES inventory_items(id) ON DELETE SET NULL,
            CONSTRAINT fk_inventory_movements_actor FOREIGN KEY (actor_user_id) REFERENCES users(id) ON DELETE SET NULL
        )"
    );

    $serverPdo->exec(
        "CREATE TABLE IF NOT EXISTS feedback (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            booking_id INT UNSIGNED NOT NULL,
            customer_id INT UNSIGNED NOT NULL,
            rating TINYINT UNSIGNED NOT NULL,
            comments TEXT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_feedback_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
            CONSTRAINT fk_feedback_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE
        )"
    );

    // Keep existing deployments fast by ensuring indexes for frequently-used dashboard queries.
    ensurePerformanceIndexes($serverPdo);

    $seedUsers = [
        ['Customer Demo', 'customer@perpek.local', 'password', 'customer'],
        ['Staff Demo', 'staff@perpek.local', 'staff123', 'staff'],
        ['Administrator', 'admin@perpek.local', 'admin123', 'admin'],
    ];

    $stmt = $serverPdo->prepare(
        'INSERT INTO users (full_name, email, password_hash, role, is_active)
         VALUES (:full_name, :email, :password_hash, :role, 1)
         ON DUPLICATE KEY UPDATE
           full_name = VALUES(full_name),
                     password_hash = VALUES(password_hash),
           role = VALUES(role),
           is_active = VALUES(is_active)'
    );

    foreach ($seedUsers as [$fullName, $email, $password, $role]) {
        $stmt->execute([
            'full_name' => $fullName,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
        ]);
    }
}

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        // Prevent hanging requests when the database service is unhealthy.
        PDO::ATTR_TIMEOUT => 5,
    ];

    $hosts = [DB_HOST];
    if (DB_HOST !== 'localhost') {
        $hosts[] = 'localhost';
    }
    if (DB_HOST !== '127.0.0.1') {
        $hosts[] = '127.0.0.1';
    }

    $lastException = null;

    foreach ($hosts as $host) {
        $dsnWithDb = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, DB_PORT, DB_NAME);

        try {
            $pdo = new PDO($dsnWithDb, DB_USER, DB_PASS, $options);
            // Keep request-time checks lightweight to avoid auth/dashboard stalls.
            if (!isRuntimeSchemaReady($pdo)) {
                bootstrapDatabase($pdo);
            }
            normalizeLegacyDemoNames($pdo);
            return $pdo;
        } catch (PDOException $e) {
            $lastException = $e;
        }
    }

    foreach ($hosts as $host) {
        $dsnNoDb = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', $host, DB_PORT);
        $dsnWithDb = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, DB_PORT, DB_NAME);

        try {
            $serverPdo = new PDO($dsnNoDb, DB_USER, DB_PASS, $options);
            bootstrapDatabase($serverPdo);

            $pdo = new PDO($dsnWithDb, DB_USER, DB_PASS, $options);
            normalizeLegacyDemoNames($pdo);
            return $pdo;
        } catch (PDOException $e) {
            $lastException = $e;
        }
    }

    if ($lastException instanceof PDOException) {
        throw $lastException;
    }

    throw new RuntimeException('Unable to connect to the database.');
}
