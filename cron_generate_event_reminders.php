<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

/**
 * Generate scheduled event reminders for customers and assigned staff.
 *
 * Suggested cron (daily):
 *   php c:\xampp\htdocs\perpek\cron_generate_event_reminders.php
 */

function reminder_type_for_days_left(int $daysLeft): ?string
{
    $map = [
        7 => 'event_7d',
        2 => 'event_2d',
        1 => 'event_1d',
        0 => 'event_day',
    ];

    return $map[$daysLeft] ?? null;
}

function reminder_title_for_days_left(int $daysLeft): string
{
    if ($daysLeft === 0) {
        return 'Event Reminder: Today';
    }

    if ($daysLeft === 1) {
        return 'Event Reminder: Tomorrow';
    }

    return 'Event Reminder: ' . $daysLeft . ' Days Left';
}

function reminder_message(array $booking, int $daysLeft): string
{
    $eventDate = (string) ($booking['event_date'] ?? '');
    $eventTime = (string) ($booking['event_time'] ?? 'Not set');
    $location = trim((string) ($booking['location'] ?? ''));
    $locationText = $location !== '' ? $location : 'your selected venue';

    if ($daysLeft === 0) {
        return 'Booking #' . (int) $booking['id'] . ' is scheduled today at ' . $eventTime . ' in ' . $locationText . '.';
    }

    if ($daysLeft === 1) {
        return 'Booking #' . (int) $booking['id'] . ' is scheduled tomorrow (' . $eventDate . ') at ' . $eventTime . ' in ' . $locationText . '.';
    }

    return 'Booking #' . (int) $booking['id'] . ' is scheduled on ' . $eventDate . ' at ' . $eventTime . ' in ' . $locationText . '.';
}

function notification_exists_for_today(PDO $pdo, int $userId, int $bookingId, string $type): bool
{
    $stmt = $pdo->prepare(
        "SELECT id
         FROM notifications
         WHERE user_id = :user_id
           AND booking_id = :booking_id
           AND notification_type = :notification_type
           AND DATE(created_at) = CURDATE()
         LIMIT 1"
    );

    $stmt->execute([
        'user_id' => $userId,
        'booking_id' => $bookingId,
        'notification_type' => $type,
    ]);

    return (bool) $stmt->fetchColumn();
}

function insert_notification(PDO $pdo, int $userId, int $bookingId, string $type, string $title, string $message): void
{
    $stmt = $pdo->prepare(
        'INSERT INTO notifications (user_id, booking_id, notification_type, title, message_text, scheduled_at)
         VALUES (:user_id, :booking_id, :notification_type, :title, :message_text, NOW())'
    );

    $stmt->execute([
        'user_id' => $userId,
        'booking_id' => $bookingId,
        'notification_type' => $type,
        'title' => $title,
        'message_text' => $message,
    ]);
}

function refund_paid_amount_for_booking(PDO $pdo, int $bookingId, int $customerId, string $reason): float
{
    if ($bookingId <= 0 || $customerId <= 0) {
        return 0.0;
    }

    $alreadyRefundedStmt = $pdo->prepare(
        "SELECT id
         FROM payments
         WHERE booking_id = :booking_id
           AND status = 'paid'
           AND transaction_ref LIKE 'REFUND-%'
         LIMIT 1"
    );
    $alreadyRefundedStmt->execute(['booking_id' => $bookingId]);
    if ($alreadyRefundedStmt->fetch()) {
        return 0.0;
    }

    $paidTotalStmt = $pdo->prepare(
        "SELECT COALESCE(SUM(amount), 0)
         FROM payments
         WHERE booking_id = :booking_id
           AND status = 'paid'
           AND (transaction_ref IS NULL OR transaction_ref NOT LIKE 'REFUND-%')"
    );
    $paidTotalStmt->execute(['booking_id' => $bookingId]);
    $paidTotal = round((float) ($paidTotalStmt->fetchColumn() ?: 0), 2);
    if ($paidTotal <= 0) {
        return 0.0;
    }

    $refundRef = 'REFUND-' . $bookingId . '-' . date('YmdHis') . '-' . (string) random_int(1000, 9999);
    $refundInsert = $pdo->prepare(
        "INSERT INTO payments (booking_id, amount, payment_type, status, transaction_ref, paid_at)
         VALUES (:booking_id, :amount, 'partial', 'paid', :transaction_ref, NOW())"
    );
    $refundInsert->execute([
        'booking_id' => $bookingId,
        'amount' => -$paidTotal,
        'transaction_ref' => $refundRef,
    ]);

    insert_notification(
        $pdo,
        $customerId,
        $bookingId,
        'refund',
        'Payment Refunded',
        'Booking #' . $bookingId . ' refund of $' . number_format($paidTotal, 2) . ' has been processed. Reason: ' . $reason
    );

    return $paidTotal;
}

function auto_cancel_overdue_down_payments(PDO $pdo): int
{
    $stmt = $pdo->query(
        "SELECT
            b.id,
            b.customer_id,
            b.total_amount,
            COALESCE(SUM(CASE WHEN p.status = 'paid' THEN p.amount ELSE 0 END), 0) AS paid_total,
            MAX(CASE WHEN p.status = 'paid' THEN p.paid_at ELSE NULL END) AS last_paid_at
         FROM bookings b
         LEFT JOIN payments p ON p.booking_id = b.id
         WHERE b.status IN ('pending', 'approved')
         GROUP BY b.id, b.customer_id, b.total_amount
         HAVING paid_total > 0
            AND paid_total < b.total_amount
            AND last_paid_at IS NOT NULL
            AND TIMESTAMPDIFF(DAY, last_paid_at, NOW()) >= 6"
    );

    $rows = $stmt->fetchAll();
    if (empty($rows)) {
        return 0;
    }

    $reason = 'Auto-canceled: Next down payment was not completed within 6 days.';
    $canceledCount = 0;

    $updateBooking = $pdo->prepare(
        "UPDATE bookings
         SET status = 'rejected',
             notes = CASE
                             WHEN notes IS NULL OR TRIM(notes) = '' THEN :reason_primary
                             ELSE CONCAT(notes, '\n', :reason_append)
             END
         WHERE id = :id
           AND status IN ('pending', 'approved')"
    );

    $updatePendingPayments = $pdo->prepare(
        "UPDATE payments
         SET status = 'failed'
         WHERE booking_id = :booking_id
           AND status = 'pending'"
    );

    foreach ($rows as $row) {
        $bookingId = (int) ($row['id'] ?? 0);
        if ($bookingId <= 0) {
            continue;
        }

        $updateBooking->execute([
            'reason_primary' => $reason,
            'reason_append' => $reason,
            'id' => $bookingId,
        ]);
        if ($updateBooking->rowCount() < 1) {
            continue;
        }

        $updatePendingPayments->execute(['booking_id' => $bookingId]);
        $refundedAmount = refund_paid_amount_for_booking(
            $pdo,
            $bookingId,
            (int) ($row['customer_id'] ?? 0),
            'Next down payment was not completed within 6 days.'
        );
        insert_notification(
            $pdo,
            (int) ($row['customer_id'] ?? 0),
            $bookingId,
            'payment',
            'Booking Auto-Canceled: Payment Overdue',
            'Booking #' . $bookingId . ' was automatically canceled because the next down payment was not paid within 6 days.' .
              ($refundedAmount > 0 ? ' A refund of $' . number_format($refundedAmount, 2) . ' has been processed automatically.' : '')
        );
        $canceledCount++;
    }

    return $canceledCount;
}

$pdo = db();

$autoCanceledCount = auto_cancel_overdue_down_payments($pdo);

$bookingsStmt = $pdo->query(
    "SELECT b.id, b.customer_id, b.event_date, b.event_time, b.location
     FROM bookings b
     WHERE b.status IN ('pending', 'approved')
       AND b.event_date >= CURDATE()
       AND b.event_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
     ORDER BY b.event_date ASC, b.id ASC"
);

$bookings = $bookingsStmt->fetchAll();
$nowDate = new DateTimeImmutable('today');

$createdCount = 0;

foreach ($bookings as $booking) {
    $eventDateRaw = (string) ($booking['event_date'] ?? '');
    if ($eventDateRaw === '') {
        continue;
    }

    $eventDate = DateTimeImmutable::createFromFormat('Y-m-d', $eventDateRaw);
    if (!$eventDate) {
        continue;
    }

    $daysLeft = (int) $nowDate->diff($eventDate)->format('%r%a');
    $type = reminder_type_for_days_left($daysLeft);
    if ($type === null) {
        continue;
    }

    $title = reminder_title_for_days_left($daysLeft);
    $message = reminder_message($booking, $daysLeft);
    $bookingId = (int) $booking['id'];
    $customerId = (int) $booking['customer_id'];

    if ($customerId > 0 && !notification_exists_for_today($pdo, $customerId, $bookingId, $type)) {
        insert_notification($pdo, $customerId, $bookingId, $type, $title, $message);
        $createdCount++;
    }

    $staffStmt = $pdo->prepare('SELECT staff_id FROM booking_staff WHERE booking_id = :booking_id');
    $staffStmt->execute(['booking_id' => $bookingId]);
    $staffIds = $staffStmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($staffIds as $staffIdRaw) {
        $staffId = (int) $staffIdRaw;
        if ($staffId <= 0) {
            continue;
        }

        if (!notification_exists_for_today($pdo, $staffId, $bookingId, $type)) {
            insert_notification($pdo, $staffId, $bookingId, $type, $title, $message);
            $createdCount++;
        }
    }
}

echo 'Reminder generation complete. Notifications created: ' . $createdCount . ', Auto-canceled bookings: ' . $autoCanceledCount . PHP_EOL;
