<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';
require_login();

$user = current_user();
$role = $user['role'] ?? 'customer';
$currentUserId = (int) ($user['id'] ?? 0);
$pdo = db();

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if ($role === 'admin' && isset($user['full_name']) && trim((string) $user['full_name']) === 'Admin Demo') {
  $user['full_name'] = 'Administrator';
  $_SESSION['user']['full_name'] = 'Administrator';
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function format_datetime_ampm(?string $value, string $fallback = '-'): string
{
  $normalized = trim((string) $value);
  if ($normalized === '') {
    return $fallback;
  }

  $timestamp = strtotime($normalized);
  if ($timestamp === false) {
    return $normalized;
  }

  return date('M d, Y g:i A', $timestamp);
}

function format_datetime_readable(?string $value, string $fallback = '-'): string
{
  $normalized = trim((string) $value);
  if ($normalized === '') {
    return $fallback;
  }

  $timestamp = strtotime($normalized);
  if ($timestamp === false) {
    return $normalized;
  }

  return date('M d, Y', $timestamp) . ' - ' . date('g:i A', $timestamp);
}

function format_time_ampm(?string $value, string $fallback = '-'): string
{
  $normalized = trim((string) $value);
  if ($normalized === '') {
    return $fallback;
  }

  $timestamp = strtotime($normalized);
  if ($timestamp === false) {
    return $normalized;
  }

  return date('g:i A', $timestamp);
}

function format_stock_quantity(float $value): string
{
  $rounded = round($value, 2);
  if (abs($rounded - round($rounded)) < 0.00001) {
    return (string) (int) round($rounded);
  }

  $formatted = number_format($rounded, 2, '.', '');
  return rtrim(rtrim($formatted, '0'), '.');
}

function feature_icon_svg(string $feature): string
{
  $iconName = 'grid';

  if ($feature === 'overview') {
    $iconName = 'grid';
  } elseif (in_array($feature, ['browse-packages', 'packages'], true)) {
    $iconName = 'box';
  } elseif (in_array($feature, ['book-service', 'bookings', 'status-tracking', 'order-history', 'staff-assignment'], true)) {
    $iconName = 'calendar';
  } elseif (in_array($feature, ['payments-online', 'payments'], true)) {
    $iconName = 'card';
  } elseif (in_array($feature, ['contact-inquiry', 'inquiries', 'messages'], true)) {
    $iconName = 'message';
  } elseif (in_array($feature, ['feedback-ratings', 'feedback'], true)) {
    $iconName = 'star';
  } elseif ($feature === 'settings') {
    $iconName = 'settings';
  } elseif (in_array($feature, ['customers', 'staff'], true)) {
    $iconName = 'users';
  } elseif ($feature === 'inventory') {
    $iconName = 'archive';
  } elseif ($feature === 'reports') {
    $iconName = 'chart';
  } elseif ($feature === 'audit-logs') {
    $iconName = 'clipboard';
  } elseif (in_array($feature, ['report-issues', 'staff-issues'], true)) {
    $iconName = 'alert';
  } elseif (in_array($feature, ['quotes', 'quote-requests', 'custom-package', 'incoming-packages', 'custom-package-menu'], true)) {
    $iconName = 'file';
  }

  $icons = [
    'grid' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect></svg>',
    'box' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 8.5 12 4l9 4.5-9 4.5-9-4.5Z"></path><path d="M3 8.5V16L12 20.5 21 16V8.5"></path><path d="M12 13v7.5"></path></svg>',
    'calendar' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 10h18"></path></svg>',
    'card' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="5" width="19" height="14" rx="2"></rect><path d="M2.5 10h19M7 15h3"></path></svg>',
    'message' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H9l-5 4v-4H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"></path></svg>',
    'star' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 2.6 5.3 5.9.9-4.3 4.2 1 5.9-5.2-2.7-5.2 2.7 1-5.9L3.5 9.2l5.9-.9L12 3Z"></path></svg>',
    'settings' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z"></path><path d="M19.4 14.1a1 1 0 0 0 .2 1.1l.1.1a1 1 0 0 1 0 1.4l-1.2 1.2a1 1 0 0 1-1.4 0l-.1-.1a1 1 0 0 0-1.1-.2 1 1 0 0 0-.6.9V19a1 1 0 0 1-1 1h-1.7a1 1 0 0 1-1-1v-.2a1 1 0 0 0-.6-.9 1 1 0 0 0-1.1.2l-.1.1a1 1 0 0 1-1.4 0l-1.2-1.2a1 1 0 0 1 0-1.4l.1-.1a1 1 0 0 0 .2-1.1 1 1 0 0 0-.9-.6H5a1 1 0 0 1-1-1v-1.7a1 1 0 0 1 1-1h.2a1 1 0 0 0 .9-.6 1 1 0 0 0-.2-1.1l-.1-.1a1 1 0 0 1 0-1.4l1.2-1.2a1 1 0 0 1 1.4 0l.1.1a1 1 0 0 0 1.1.2 1 1 0 0 0 .6-.9V5a1 1 0 0 1 1-1h1.7a1 1 0 0 1 1 1v.2a1 1 0 0 0 .6.9 1 1 0 0 0 1.1-.2l.1-.1a1 1 0 0 1 1.4 0l1.2 1.2a1 1 0 0 1 0 1.4l-.1.1a1 1 0 0 0-.2 1.1 1 1 0 0 0 .9.6h.2a1 1 0 0 1 1 1v1.7a1 1 0 0 1-1 1h-.2a1 1 0 0 0-.9.6Z"></path></svg>',
    'users' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 19a4 4 0 0 0-8 0"></path><circle cx="12" cy="9" r="3"></circle><path d="M22 19a4 4 0 0 0-3.5-3.95M2 19a4 4 0 0 1 3.5-3.95"></path></svg>',
    'archive' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="4" rx="1"></rect><path d="M5 8h14v11a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V8Zm5 5h4"></path></svg>',
    'chart' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"></path></svg>',
    'clipboard' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="4" width="12" height="17" rx="2"></rect><path d="M9 4.5h6v3H9zM9 11h6M9 15h6"></path></svg>',
    'alert' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 2.8 19h18.4L12 3Z"></path><path d="M12 9v5M12 17h.01"></path></svg>',
    'file' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3h7l5 5v13H7z"></path><path d="M14 3v5h5M9 13h6M9 17h6"></path></svg>',
  ];

  return $icons[$iconName] ?? $icons['grid'];
}

function flash_redirect(string $feature, string $message, string $type = 'success'): void
{
    $_SESSION['dashboard_flash'] = ['type' => $type, 'message' => $message];
    header('Location: dashboard.php?feature=' . urlencode($feature));
    exit;
}

function process_package_image_upload(?array $file): ?string
{
  if (!is_array($file) || !isset($file['error'])) {
    return null;
  }

  if ((int) $file['error'] === UPLOAD_ERR_NO_FILE) {
    return null;
  }

  if ((int) $file['error'] !== UPLOAD_ERR_OK) {
    throw new RuntimeException('Image upload failed. Please try again.');
  }

  $tmpName = (string) ($file['tmp_name'] ?? '');
  if ($tmpName === '' || !is_uploaded_file($tmpName)) {
    throw new RuntimeException('Invalid uploaded image file.');
  }

  $maxBytes = 5 * 1024 * 1024;
  if ((int) ($file['size'] ?? 0) > $maxBytes) {
    throw new RuntimeException('Package image must be 5MB or smaller.');
  }

  $finfo = finfo_open(FILEINFO_MIME_TYPE);
  if ($finfo === false) {
    throw new RuntimeException('Server is missing file type validation support.');
  }
  $mime = (string) (finfo_file($finfo, $tmpName) ?: '');
  finfo_close($finfo);
  $allowedMimes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
    'image/gif' => 'gif',
  ];

  if (!isset($allowedMimes[$mime])) {
    throw new RuntimeException('Only JPG, PNG, WEBP, or GIF images are allowed.');
  }

  $uploadDir = __DIR__ . '/uploads/packages';
  if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
    throw new RuntimeException('Unable to create package upload directory.');
  }

  $fileName = 'pkg_' . date('YmdHis') . '_' . bin2hex(random_bytes(6)) . '.' . $allowedMimes[$mime];
  $targetPath = $uploadDir . '/' . $fileName;
  if (!move_uploaded_file($tmpName, $targetPath)) {
    throw new RuntimeException('Failed to save uploaded package image.');
  }

  return 'uploads/packages/' . $fileName;
}

function delete_package_image_file(?string $imagePath): void
{
  $path = trim((string) $imagePath);
  if ($path === '' || strpos($path, 'uploads/packages/') !== 0) {
    return;
  }

  $absolutePath = __DIR__ . '/' . $path;
  if (is_file($absolutePath)) {
    @unlink($absolutePath);
  }
}

function username_from_email(string $email): string
{
  $normalized = strtolower(trim($email));
  if ($normalized === '') {
    return '';
  }

  $parts = explode('@', $normalized, 2);
  return trim((string) ($parts[0] ?? ''));
}

function email_domain_from_email(string $email): string
{
  $normalized = trim($email);
  if ($normalized === '') {
    return 'perpek.local';
  }

  $parts = explode('@', $normalized, 2);
  $domain = strtolower(trim((string) ($parts[1] ?? '')));
  return $domain !== '' ? $domain : 'perpek.local';
}

function get_profile_upload_dir(): string
{
  return __DIR__ . '/uploads/profiles';
}

function get_user_profile_image_web_path(int $userId): ?string
{
  if ($userId <= 0) {
    return null;
  }

  $uploadDir = get_profile_upload_dir();
  $extensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
  foreach ($extensions as $ext) {
    $absolutePath = $uploadDir . '/user_' . $userId . '.' . $ext;
    if (!is_file($absolutePath)) {
      continue;
    }

    $version = (string) ((int) (filemtime($absolutePath) ?: time()));
    return 'uploads/profiles/user_' . $userId . '.' . $ext . '?v=' . $version;
  }

  return null;
}

function process_user_profile_image_upload(?array $file, int $userId): ?string
{
  if ($userId <= 0 || !is_array($file) || !isset($file['error'])) {
    return null;
  }

  if ((int) $file['error'] === UPLOAD_ERR_NO_FILE) {
    return null;
  }

  if ((int) $file['error'] !== UPLOAD_ERR_OK) {
    throw new RuntimeException('Profile image upload failed. Please try again.');
  }

  $tmpName = (string) ($file['tmp_name'] ?? '');
  if ($tmpName === '' || !is_uploaded_file($tmpName)) {
    throw new RuntimeException('Invalid uploaded profile image file.');
  }

  $maxBytes = 3 * 1024 * 1024;
  if ((int) ($file['size'] ?? 0) > $maxBytes) {
    throw new RuntimeException('Profile image must be 3MB or smaller.');
  }

  $finfo = finfo_open(FILEINFO_MIME_TYPE);
  if ($finfo === false) {
    throw new RuntimeException('Server is missing file type validation support.');
  }
  $mime = (string) (finfo_file($finfo, $tmpName) ?: '');
  finfo_close($finfo);

  $allowedMimes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
    'image/gif' => 'gif',
  ];
  if (!isset($allowedMimes[$mime])) {
    throw new RuntimeException('Only JPG, PNG, WEBP, or GIF images are allowed.');
  }

  $uploadDir = get_profile_upload_dir();
  if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
    throw new RuntimeException('Unable to create profile upload directory.');
  }

  $extension = $allowedMimes[$mime];
  $fileName = 'user_' . $userId . '.' . $extension;
  $targetPath = $uploadDir . '/' . $fileName;

  foreach (glob($uploadDir . '/user_' . $userId . '.*') ?: [] as $existingPath) {
    if (is_file($existingPath) && $existingPath !== $targetPath) {
      @unlink($existingPath);
    }
  }

  if (!move_uploaded_file($tmpName, $targetPath)) {
    throw new RuntimeException('Failed to save uploaded profile image.');
  }

  return 'uploads/profiles/' . $fileName;
}

function process_coordination_attachment_upload(?array $file, int $bookingId): array
{
  if (!is_array($file) || !isset($file['error'])) {
    return [
      'path' => null,
      'name' => null,
      'mime' => null,
      'size' => null,
    ];
  }

  if ((int) $file['error'] === UPLOAD_ERR_NO_FILE) {
    return [
      'path' => null,
      'name' => null,
      'mime' => null,
      'size' => null,
    ];
  }

  if ((int) $file['error'] !== UPLOAD_ERR_OK) {
    throw new RuntimeException('Attachment upload failed. Please try again.');
  }

  $tmpName = (string) ($file['tmp_name'] ?? '');
  if ($tmpName === '' || !is_uploaded_file($tmpName)) {
    throw new RuntimeException('Invalid attachment upload.');
  }

  $maxBytes = 8 * 1024 * 1024;
  $size = (int) ($file['size'] ?? 0);
  if ($size <= 0 || $size > $maxBytes) {
    throw new RuntimeException('Attachment must be smaller than 8MB.');
  }

  $finfo = finfo_open(FILEINFO_MIME_TYPE);
  if ($finfo === false) {
    throw new RuntimeException('Server is missing file type validation support.');
  }

  $mime = strtolower((string) (finfo_file($finfo, $tmpName) ?: ''));
  finfo_close($finfo);

  $allowedMimes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
    'image/gif' => 'gif',
    'application/pdf' => 'pdf',
    'text/plain' => 'txt',
    'application/msword' => 'doc',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
  ];

  if (!isset($allowedMimes[$mime])) {
    throw new RuntimeException('Only image, PDF, TXT, DOC, or DOCX attachments are allowed.');
  }

  $uploadDir = __DIR__ . '/uploads/messages';
  if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
    throw new RuntimeException('Unable to create chat attachment directory.');
  }

  $extension = $allowedMimes[$mime];
  $safeBookingId = $bookingId > 0 ? $bookingId : 0;
  $fileName = 'msg_' . $safeBookingId . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(6)) . '.' . $extension;
  $targetPath = $uploadDir . '/' . $fileName;
  if (!move_uploaded_file($tmpName, $targetPath)) {
    throw new RuntimeException('Failed to save attachment.');
  }

  $originalName = trim((string) ($file['name'] ?? 'attachment.' . $extension));
  $sanitizedName = preg_replace('/[^A-Za-z0-9._\- ]+/', '_', $originalName) ?: ('attachment.' . $extension);
  $sanitizedName = trim((string) $sanitizedName);

  return [
    'path' => 'uploads/messages/' . $fileName,
    'name' => $sanitizedName !== '' ? $sanitizedName : ('attachment.' . $extension),
    'mime' => $mime,
    'size' => $size,
  ];
}

function is_valid_booking_transition(string $from, string $to): bool
{
  if ($from === $to) {
    return true;
  }

  $allowed = [
    'pending' => ['approved', 'rejected'],
    'approved' => ['completed', 'rejected'],
    'rejected' => [],
    'completed' => [],
  ];

  return in_array($to, $allowed[$from] ?? [], true);
}

function booking_status_label(string $status): string
{
  $normalizedStatus = strtolower(trim($status));
  if ($normalizedStatus === 'rejected') {
    return 'Canceled';
  }

  return $normalizedStatus !== '' ? ucfirst($normalizedStatus) : '';
}

function custom_package_status_label(string $status): string
{
  $normalizedStatus = strtolower(trim($status));
  if (!in_array($normalizedStatus, ['pending', 'approved', 'rejected'], true)) {
    return 'Unknown';
  }

  return ucfirst($normalizedStatus);
}

function custom_package_dish_catalog(): array
{
  return [
    'Appetizers' => ['Spring Rolls', 'Caesar Salad', 'Bruschetta', 'Stuffed Mushrooms'],
    'Main Courses' => ['Chicken Adobo', 'Beef Caldereta', 'Grilled Fish Fillet', 'Vegetable Pasta'],
    'Sides' => ['Garlic Rice', 'Buttered Vegetables', 'Mashed Potato', 'Mixed Garden Salad'],
    'Desserts' => ['Leche Flan', 'Fruit Salad', 'Chocolate Cake', 'Mango Graham'],
    'Beverages' => ['Iced Tea', 'Fresh Lemonade', 'Coffee Station', 'Fruit Punch'],
  ];
}

function normalize_custom_package_dishes(array $dishes): array
{
  $allowed = [];
  foreach (custom_package_dish_catalog() as $items) {
    foreach ($items as $dishName) {
      $normalizedKey = strtolower(trim((string) $dishName));
      if ($normalizedKey !== '') {
        $allowed[$normalizedKey] = (string) $dishName;
      }
    }
  }

  $valid = [];
  foreach ($dishes as $dish) {
    $normalizedKey = strtolower(trim((string) $dish));
    if ($normalizedKey === '' || !isset($allowed[$normalizedKey])) {
      continue;
    }
    $valid[$allowed[$normalizedKey]] = $allowed[$normalizedKey];
  }

  return array_values($valid);
}

function decode_custom_package_dishes(?string $selectedDishesJson): array
{
  $decoded = json_decode((string) $selectedDishesJson, true);
  if (!is_array($decoded)) {
    return [];
  }

  $dishes = [];
  foreach ($decoded as $dish) {
    $value = trim((string) $dish);
    if ($value !== '') {
      $dishes[] = $value;
    }
  }

  return $dishes;
}

function has_booking_conflict(PDO $pdo, string $eventDate, ?string $eventTime, ?string $location, ?int $excludeBookingId = null): bool
{
  $normalizedDate = trim($eventDate);
  $normalizedLocation = trim((string) $location);
  $normalizedTime = $eventTime !== null ? trim($eventTime) : null;

  if ($normalizedDate === '' || $normalizedLocation === '') {
    return false;
  }

  $sql =
    "SELECT id
     FROM bookings
     WHERE event_date = :event_date
       AND status IN ('pending', 'approved')
       AND LOWER(TRIM(COALESCE(location, ''))) = :location
       AND (event_time IS NULL OR :event_time_null IS NULL OR event_time = :event_time_match)";

  $params = [
    'event_date' => $normalizedDate,
    'location' => strtolower($normalizedLocation),
    'event_time_null' => $normalizedTime !== '' ? $normalizedTime : null,
    'event_time_match' => $normalizedTime !== '' ? $normalizedTime : null,
  ];

  if ($excludeBookingId !== null && $excludeBookingId > 0) {
    $sql .= ' AND id <> :exclude_id';
    $params['exclude_id'] = $excludeBookingId;
  }

  $sql .= ' LIMIT 1';

  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);

  return (bool) $stmt->fetchColumn();
}

function get_booking_paid_amount(PDO $pdo, int $bookingId): float
{
  $stmt = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE booking_id = :booking_id AND status = 'paid'");
  $stmt->execute(['booking_id' => $bookingId]);

  return (float) ($stmt->fetchColumn() ?: 0);
}

function get_required_deposit_amount(float $totalAmount): float
{
  $depositRate = 0.30;
  if ($totalAmount <= 0) {
    return 0.0;
  }

  return round($totalAmount * $depositRate, 2);
}

function resolve_customer_payment_amount(float $bookingTotal, float $paidAmount, string $mode, float $customAmount): float
{
  $remaining = max(0, round($bookingTotal - $paidAmount, 2));
  if ($remaining <= 0) {
    return 0.0;
  }

  if ($mode === 'deposit') {
    $depositDue = max(0, round(get_required_deposit_amount($bookingTotal) - $paidAmount, 2));
    return min($depositDue, $remaining);
  }

  if ($mode === 'remaining' || $mode === 'full') {
    return $remaining;
  }

  return round($customAmount, 2);
}

function consume_payment_submit_token(?string $token): bool
{
  if (!is_string($token) || $token === '') {
    return false;
  }

  $tokens = $_SESSION['payment_submit_tokens'] ?? [];
  if (!is_array($tokens) || !isset($tokens[$token])) {
    return false;
  }

  unset($tokens[$token]);
  $_SESSION['payment_submit_tokens'] = $tokens;
  return true;
}

function issue_payment_submit_token(): string
{
  $tokens = $_SESSION['payment_submit_tokens'] ?? [];
  if (!is_array($tokens)) {
    $tokens = [];
  }

  if (count($tokens) > 40) {
    $tokens = array_slice($tokens, -20, null, true);
  }

  $token = bin2hex(random_bytes(16));
  $tokens[$token] = time();
  $_SESSION['payment_submit_tokens'] = $tokens;

  return $token;
}

function create_notification(PDO $pdo, ?int $userId, ?int $bookingId, string $type, string $title, string $message): void
{
  try {
    $stmt = $pdo->prepare(
      'INSERT INTO notifications (user_id, booking_id, notification_type, title, message_text)
       VALUES (:user_id, :booking_id, :notification_type, :title, :message_text)'
    );
    $stmt->execute([
      'user_id' => $userId,
      'booking_id' => $bookingId,
      'notification_type' => $type,
      'title' => $title,
      'message_text' => $message,
    ]);
  } catch (Throwable $e) {
    error_log('Notification write failed: ' . $e->getMessage());
  }
}

function create_admin_notifications(PDO $pdo, ?int $bookingId, string $type, string $title, string $message): void
{
  try {
    $stmt = $pdo->query("SELECT id FROM users WHERE role = 'admin' AND is_active = 1");
    $adminIds = $stmt ? $stmt->fetchAll(PDO::FETCH_COLUMN) : [];
    foreach ($adminIds as $adminId) {
      $id = (int) $adminId;
      if ($id > 0) {
        create_notification($pdo, $id, $bookingId, $type, $title, $message);
      }
    }
  } catch (Throwable $e) {
    error_log('Admin notification write failed: ' . $e->getMessage());
  }
}

function normalize_coordination_message(string $message, string $senderRole): string
{
  $trimmed = trim($message);
  $role = strtoupper($senderRole) === 'STAFF' ? 'STAFF' : 'CUSTOMER';

  if ($trimmed === '') {
    return '[' . $role . ']';
  }

  if (preg_match('/^\[(STAFF|CUSTOMER)\]\s*/i', $trimmed)) {
    return $trimmed;
  }

  return '[' . $role . '] ' . $trimmed;
}

function parse_coordination_message(string $rawMessage): array
{
  $message = trim($rawMessage);
  if ($message === '') {
    return ['sender_role' => 'unknown', 'message_body' => ''];
  }

  if (preg_match('/^\[(STAFF|CUSTOMER)\]\s*(.*)$/si', $message, $matches)) {
    return [
      'sender_role' => strtolower((string) $matches[1]),
      'message_body' => trim((string) $matches[2]),
    ];
  }

  return ['sender_role' => 'unknown', 'message_body' => $message];
}

function normalize_posted_id_list($rawValue): array
{
  $parts = [];
  if (is_array($rawValue)) {
    $parts = $rawValue;
  } elseif (is_string($rawValue)) {
    $parts = explode(',', $rawValue);
  }

  $ids = [];
  foreach ($parts as $part) {
    $id = (int) trim((string) $part);
    if ($id > 0) {
      $ids[] = $id;
    }
  }

  $ids = array_values(array_unique($ids));
  sort($ids);
  return $ids;
}

function resolve_customer_login_identifier(string $identifier): array
{
  $identifier = strtolower(trim($identifier));
  $reservedAliases = ['client', 'customer', 'staff', 'admin'];

  if ($identifier === '') {
    return ['email' => '', 'error' => 'Email or username is required.'];
  }

  if (str_contains($identifier, '@')) {
    if (!filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
      return ['email' => '', 'error' => 'Please enter a valid email address or username.'];
    }

    $localPart = strtolower((string) strstr($identifier, '@', true));
    if ($localPart !== '' && in_array($localPart, $reservedAliases, true)) {
      return ['email' => '', 'error' => 'This email alias is reserved. Please choose another one.'];
    }

    return ['email' => $identifier, 'error' => ''];
  }

  if (!preg_match('/^[a-z0-9][a-z0-9._-]{2,29}$/', $identifier)) {
    return ['email' => '', 'error' => 'Username must be 3-30 chars and may include letters, numbers, dot, underscore, or hyphen.'];
  }

  if (in_array($identifier, $reservedAliases, true)) {
    return ['email' => '', 'error' => 'This username is reserved. Please choose another one.'];
  }

  return ['email' => $identifier . '@perpek.local', 'error' => ''];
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

  create_notification(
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

  $updatedCount = 0;
  $reason = 'Auto-canceled: Next down payment was not completed within 6 days.';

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
    create_notification(
      $pdo,
      (int) ($row['customer_id'] ?? 0),
      $bookingId,
      'payment',
      'Booking Auto-Canceled: Payment Overdue',
      'Booking #' . $bookingId . ' was automatically canceled because the next down payment was not paid within 6 days.' .
        ($refundedAmount > 0 ? ' A refund of $' . number_format($refundedAmount, 2) . ' has been processed automatically.' : '')
    );
    $updatedCount++;
  }

  return $updatedCount;
}

function log_inventory_movement(
  PDO $pdo,
  ?int $actorUserId,
  ?int $inventoryItemId,
  string $movementType,
  float $quantityChange,
  ?float $quantityBefore,
  ?float $quantityAfter,
  ?string $movementNote = null
): void {
  try {
    $stmt = $pdo->prepare(
      'INSERT INTO inventory_movements
       (inventory_item_id, actor_user_id, movement_type, quantity_change, quantity_before, quantity_after, movement_note)
       VALUES (:inventory_item_id, :actor_user_id, :movement_type, :quantity_change, :quantity_before, :quantity_after, :movement_note)'
    );
    $stmt->execute([
      'inventory_item_id' => $inventoryItemId,
      'actor_user_id' => $actorUserId,
      'movement_type' => $movementType,
      'quantity_change' => $quantityChange,
      'quantity_before' => $quantityBefore,
      'quantity_after' => $quantityAfter,
      'movement_note' => $movementNote,
    ]);
  } catch (Throwable $e) {
    error_log('Inventory movement log failed: ' . $e->getMessage());
  }
}

function write_audit_log(PDO $pdo, array $user, string $actionName, string $entityName, ?int $entityId = null, array $meta = []): void
{
  try {
    $stmt = $pdo->prepare(
      'INSERT INTO audit_logs (user_id, user_role, action_name, entity_name, entity_id, meta_json)
       VALUES (:user_id, :user_role, :action_name, :entity_name, :entity_id, :meta_json)'
    );
    $stmt->execute([
      'user_id' => isset($user['id']) ? (int) $user['id'] : null,
      'user_role' => (string) ($user['role'] ?? ''),
      'action_name' => $actionName,
      'entity_name' => $entityName,
      'entity_id' => $entityId,
      'meta_json' => !empty($meta) ? json_encode($meta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
    ]);
  } catch (Throwable $e) {
    error_log('Audit log write failed: ' . $e->getMessage());
  }
}

$roleConfigs = [
    'admin' => require __DIR__ . '/dashboard_roles/admin.php',
    'staff' => require __DIR__ . '/dashboard_roles/staff.php',
    'customer' => require __DIR__ . '/dashboard_roles/customer.php',
];

$fallbackConfig = [
    'features' => ['overview' => 'Dashboard Overview'],
    'allowed_actions' => [],
];

$currentRoleConfig = $roleConfigs[$role] ?? $fallbackConfig;
$adminFeatures = $currentRoleConfig['features'];

$requestedFeature = trim((string) ($_GET['feature'] ?? ''));
$defaultFeature = 'overview';

$selectedFeature = $requestedFeature !== '' ? $requestedFeature : $defaultFeature;
if (!array_key_exists($selectedFeature, $adminFeatures)) {
  $selectedFeature = array_key_exists($defaultFeature, $adminFeatures)
    ? $defaultFeature
    : (array_key_first($adminFeatures) ?? 'overview');
}

auto_cancel_overdue_down_payments($pdo);

$requestTraceId = strtoupper(bin2hex(random_bytes(4)));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        flash_redirect($selectedFeature, 'Invalid session token. Please retry.', 'error');
    }

    $action = (string) ($_POST['action'] ?? '');

    $adminOnlyActions = $roleConfigs['admin']['allowed_actions'];
    $staffOnlyActions = $roleConfigs['staff']['allowed_actions'];
    $customerOnlyActions = $roleConfigs['customer']['allowed_actions'];
    $currentRoleAllowedActions = $currentRoleConfig['allowed_actions'] ?? [];

    if ($action !== '' && !in_array($action, $currentRoleAllowedActions, true)) {
      if (in_array($action, $adminOnlyActions, true)) {
        flash_redirect('overview', 'Only admin can manage this action.', 'error');
      }

      if (in_array($action, $staffOnlyActions, true)) {
        flash_redirect('overview', 'Only staff can manage this action.', 'error');
      }

      if (in_array($action, $customerOnlyActions, true)) {
        flash_redirect('overview', 'Only customers can manage this action.', 'error');
      }

      flash_redirect('overview', 'Unauthorized action.', 'error');
    }

    try {
        switch ($action) {
            case 'notification_mark_read':
                $notificationId = (int) ($_POST['notification_id'] ?? 0);
                if ($notificationId <= 0) {
                  flash_redirect('overview', 'Invalid reminder.', 'error');
                }

                if ($role === 'admin') {
                  $stmt = $pdo->prepare('UPDATE notifications SET is_read = 1, read_at = NOW() WHERE id = :id AND (user_id = :user_id OR user_id IS NULL)');
                  $stmt->execute(['id' => $notificationId, 'user_id' => $currentUserId]);
                } else {
                  $stmt = $pdo->prepare('UPDATE notifications SET is_read = 1, read_at = NOW() WHERE id = :id AND user_id = :user_id');
                  $stmt->execute(['id' => $notificationId, 'user_id' => $currentUserId]);
                }

                flash_redirect('overview', 'Reminder marked as read.');
                break;

            case 'notification_mark_all_read':
                if ($role === 'admin') {
                  $stmt = $pdo->prepare('UPDATE notifications SET is_read = 1, read_at = NOW() WHERE is_read = 0 AND (user_id = :user_id OR user_id IS NULL)');
                  $stmt->execute(['user_id' => $currentUserId]);
                } else {
                  $stmt = $pdo->prepare('UPDATE notifications SET is_read = 1, read_at = NOW() WHERE is_read = 0 AND user_id = :user_id');
                  $stmt->execute(['user_id' => $currentUserId]);
                }

                flash_redirect('overview', 'All reminders marked as read.');
                break;

            case 'customer_profile_settings_update':
                $accountStmt = $pdo->prepare('SELECT id, full_name, email, password_hash FROM users WHERE id = :id AND role = :role LIMIT 1');
                $accountStmt->execute(['id' => $currentUserId, 'role' => 'customer']);
                $accountRow = $accountStmt->fetch();
                if (!$accountRow) {
                  flash_redirect($selectedFeature, 'Customer account not found.', 'error');
                }

                $fullName = trim((string) ($_POST['full_name'] ?? ''));
                $fullName = preg_replace('/\s+/', ' ', $fullName) ?? '';
                $username = strtolower(trim((string) ($_POST['username'] ?? '')));
                $currentPassword = (string) ($_POST['current_password'] ?? '');
                $newPassword = (string) ($_POST['new_password'] ?? '');
                $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

                if (strlen($fullName) < 2 || strlen($fullName) > 120) {
                  flash_redirect($selectedFeature, 'Full name must be between 2 and 120 characters.', 'error');
                }

                $currentFullName = trim((string) ($accountRow['full_name'] ?? ''));
                $fullNameChanged = strcasecmp($fullName, $currentFullName) !== 0;

                if (!preg_match('/^[a-z0-9][a-z0-9._-]{2,29}$/', $username)) {
                  flash_redirect($selectedFeature, 'Username must be 3-30 chars and may include letters, numbers, dot, underscore, or hyphen.', 'error');
                }

                $reservedAliases = ['client', 'customer', 'staff', 'admin'];
                if (in_array($username, $reservedAliases, true)) {
                  flash_redirect($selectedFeature, 'This username is reserved. Please choose another one.', 'error');
                }

                $currentEmail = (string) ($accountRow['email'] ?? '');
                $domain = email_domain_from_email($currentEmail);
                $newEmail = $username . '@' . $domain;
                $emailChanged = strcasecmp($newEmail, $currentEmail) !== 0;

                if ($emailChanged) {
                  $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = :email AND id <> :id LIMIT 1');
                  $checkStmt->execute(['email' => $newEmail, 'id' => $currentUserId]);
                  if ($checkStmt->fetch()) {
                    flash_redirect($selectedFeature, 'That username is already taken. Try another one.', 'error');
                  }
                }

                $hasPasswordChange = $currentPassword !== '' || $newPassword !== '' || $confirmPassword !== '';
                $newPasswordHash = null;
                if ($hasPasswordChange) {
                  if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
                    flash_redirect($selectedFeature, 'Current, new, and confirm password are all required to change password.', 'error');
                  }

                  if (strlen($newPassword) < 8) {
                    flash_redirect($selectedFeature, 'New password must be at least 8 characters.', 'error');
                  }

                  if (!preg_match('/[A-Za-z]/', $newPassword) || !preg_match('/\d/', $newPassword)) {
                    flash_redirect($selectedFeature, 'New password must contain at least one letter and one number.', 'error');
                  }

                  if ($newPassword !== $confirmPassword) {
                    flash_redirect($selectedFeature, 'New password and confirmation do not match.', 'error');
                  }

                  $currentHash = (string) ($accountRow['password_hash'] ?? '');
                  if ($currentHash === '' || !password_verify($currentPassword, $currentHash)) {
                    flash_redirect($selectedFeature, 'Current password is incorrect.', 'error');
                  }

                  if (password_verify($newPassword, $currentHash)) {
                    flash_redirect($selectedFeature, 'New password must be different from current password.', 'error');
                  }

                  $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
                }

                $profileImageChanged = false;
                try {
                  $uploadedProfilePath = process_user_profile_image_upload($_FILES['profile_image'] ?? null, $currentUserId);
                  $profileImageChanged = is_string($uploadedProfilePath) && $uploadedProfilePath !== '';
                } catch (RuntimeException $e) {
                  flash_redirect($selectedFeature, $e->getMessage(), 'error');
                }

                $updates = [];
                $params = ['id' => $currentUserId, 'role' => 'customer'];
                if ($fullNameChanged) {
                  $updates[] = 'full_name = :full_name';
                  $params['full_name'] = $fullName;
                }

                if ($emailChanged) {
                  $updates[] = 'email = :email';
                  $params['email'] = $newEmail;
                }

                if (is_string($newPasswordHash) && $newPasswordHash !== '') {
                  $updates[] = 'password_hash = :password_hash';
                  $params['password_hash'] = $newPasswordHash;
                }

                if (!empty($updates)) {
                  $stmt = $pdo->prepare('UPDATE users SET ' . implode(', ', $updates) . ' WHERE id = :id AND role = :role');
                  $stmt->execute($params);
                }

                if ($emailChanged) {
                  $_SESSION['user']['email'] = $newEmail;
                  $user['email'] = $newEmail;
                }

                if ($fullNameChanged) {
                  $_SESSION['user']['full_name'] = $fullName;
                  $user['full_name'] = $fullName;
                }

                write_audit_log($pdo, $user, 'customer_profile_updated', 'user', $currentUserId, [
                  'full_name_changed' => $fullNameChanged,
                  'email_changed' => $emailChanged,
                  'password_changed' => $newPasswordHash !== null,
                  'profile_image_changed' => $profileImageChanged,
                ]);

                if ($fullNameChanged || $emailChanged || $newPasswordHash !== null || $profileImageChanged) {
                  flash_redirect($selectedFeature, 'Profile settings updated successfully.');
                }

                flash_redirect($selectedFeature, 'No profile changes were detected.', 'error');
                break;

            case 'customer_update':
              $id = (int) ($_POST['customer_id'] ?? 0);
              $fullName = trim((string) ($_POST['full_name'] ?? ''));
              $loginIdentifier = trim((string) ($_POST['email'] ?? $_POST['login_id'] ?? ''));
              $password = (string) ($_POST['password'] ?? '');
              $isActive = isset($_POST['is_active']) ? 1 : 0;

              if ($id <= 0 || $fullName === '' || $loginIdentifier === '') {
                flash_redirect('customers', 'Customer name and email/username are required.', 'error');
              }

              if (strlen($fullName) < 2 || strlen($fullName) > 120) {
                flash_redirect('customers', 'Full name must be between 2 and 120 characters.', 'error');
              }

              $resolvedLogin = resolve_customer_login_identifier($loginIdentifier);
              if (($resolvedLogin['error'] ?? '') !== '') {
                flash_redirect('customers', (string) $resolvedLogin['error'], 'error');
              }

              $email = (string) ($resolvedLogin['email'] ?? '');
              $currentStmt = $pdo->prepare('SELECT id, email, password_hash FROM users WHERE id = :id AND role = :role LIMIT 1');
              $currentStmt->execute(['id' => $id, 'role' => 'customer']);
              $currentCustomer = $currentStmt->fetch();
              if (!$currentCustomer) {
                flash_redirect('customers', 'Customer not found.', 'error');
              }

              $duplicateStmt = $pdo->prepare('SELECT id FROM users WHERE email = :email AND id <> :id LIMIT 1');
              $duplicateStmt->execute(['email' => $email, 'id' => $id]);
              if ($duplicateStmt->fetch()) {
                flash_redirect('customers', 'That email or username is already in use.', 'error');
              }

              $updates = ['full_name = :full_name', 'email = :email', 'is_active = :is_active'];
              $params = [
                'id' => $id,
                'role' => 'customer',
                'full_name' => $fullName,
                'email' => $email,
                'is_active' => $isActive,
              ];

              $passwordHash = null;
              if ($password !== '') {
                if (strlen($password) < 8) {
                  flash_redirect('customers', 'Password must be at least 8 characters.', 'error');
                }

                $currentHash = (string) ($currentCustomer['password_hash'] ?? '');
                if ($currentHash !== '' && password_verify($password, $currentHash)) {
                  flash_redirect('customers', 'New password must be different from the current password.', 'error');
                }

                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $updates[] = 'password_hash = :password_hash';
                $params['password_hash'] = $passwordHash;
              }

              $stmt = $pdo->prepare('UPDATE users SET ' . implode(', ', $updates) . ' WHERE id = :id AND role = :role');
              $stmt->execute($params);

              write_audit_log($pdo, $user, 'customer_updated', 'user', $id, [
                'full_name' => $fullName,
                'email' => $email,
                'is_active' => $isActive,
                'password_changed' => $passwordHash !== null,
              ]);

              flash_redirect('customers', 'Customer updated successfully.');
                break;

            case 'customer_create':
              $fullName = trim((string) ($_POST['full_name'] ?? ''));
              $loginIdentifier = trim((string) ($_POST['email'] ?? $_POST['login_id'] ?? ''));
              $password = (string) ($_POST['password'] ?? '');
              $isActive = isset($_POST['is_active']) ? 1 : 0;

              if ($fullName === '' || $loginIdentifier === '' || $password === '') {
                flash_redirect('customers', 'Full name, email/username, and password are required.', 'error');
              }

              if (strlen($fullName) < 2 || strlen($fullName) > 120) {
                flash_redirect('customers', 'Full name must be between 2 and 120 characters.', 'error');
              }

              $resolvedLogin = resolve_customer_login_identifier($loginIdentifier);
              if (($resolvedLogin['error'] ?? '') !== '') {
                flash_redirect('customers', (string) $resolvedLogin['error'], 'error');
              }

              if (strlen($password) < 8) {
                flash_redirect('customers', 'Password must be at least 8 characters.', 'error');
              }

              $email = (string) ($resolvedLogin['email'] ?? '');
              $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
              $checkStmt->execute(['email' => $email]);
              if ($checkStmt->fetch()) {
                flash_redirect('customers', 'That email or username is already registered.', 'error');
              }

              $insertStmt = $pdo->prepare(
                'INSERT INTO users (full_name, email, password_hash, role, is_active)
                 VALUES (:full_name, :email, :password_hash, :role, :is_active)'
              );
              $insertStmt->execute([
                'full_name' => $fullName,
                'email' => $email,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'role' => 'customer',
                'is_active' => $isActive,
              ]);

              write_audit_log($pdo, $user, 'customer_created', 'user', (int) $pdo->lastInsertId(), [
                'full_name' => $fullName,
                'email' => $email,
                'is_active' => $isActive,
              ]);

              flash_redirect('customers', 'Customer created successfully.');
              break;

            case 'customer_delete':
                $id = (int) ($_POST['customer_id'] ?? 0);
              if ($id <= 0) {
                flash_redirect('customers', 'Invalid customer record.', 'error');
              }

              $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id AND role = :role');
                $stmt->execute(['id' => $id, 'role' => 'customer']);
              write_audit_log($pdo, $user, 'customer_deleted', 'user', $id);
                flash_redirect('customers', 'Customer removed.');
                break;

            case 'customer_bulk_update_status':
                $customerIds = normalize_posted_id_list($_POST['customer_ids'] ?? []);
                if (empty($customerIds)) {
                  flash_redirect('customers', 'Select at least one customer.', 'error');
                }

                $statusRaw = (string) ($_POST['is_active'] ?? '');
                if ($statusRaw !== '0' && $statusRaw !== '1') {
                  flash_redirect('customers', 'Choose a valid status for bulk update.', 'error');
                }

                $isActive = (int) $statusRaw;
                $placeholders = implode(',', array_fill(0, count($customerIds), '?'));
                $sql = "UPDATE users SET is_active = ? WHERE role = 'customer' AND id IN ($placeholders)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(array_merge([$isActive], $customerIds));
                flash_redirect('customers', 'Selected customers updated.');
                break;

            case 'customer_bulk_delete':
                $customerIds = normalize_posted_id_list($_POST['customer_ids'] ?? []);
                if (empty($customerIds)) {
                  flash_redirect('customers', 'Select at least one customer to remove.', 'error');
                }

                $placeholders = implode(',', array_fill(0, count($customerIds), '?'));
                $sql = "DELETE FROM users WHERE role = 'customer' AND id IN ($placeholders)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute($customerIds);
                flash_redirect('customers', 'Selected customers removed.');
                break;

            case 'staff_create':
              $fullName = trim((string) ($_POST['full_name'] ?? ''));
              $username = strtolower(trim((string) ($_POST['username'] ?? '')));
              $password = (string) ($_POST['password'] ?? '');
              $isActive = isset($_POST['is_active']) ? 1 : 0;

              if ($fullName === '' || $username === '' || $password === '') {
                flash_redirect('staff', 'Full name, username, and password are required.', 'error');
              }

              if (strlen($fullName) < 2 || strlen($fullName) > 120) {
                flash_redirect('staff', 'Full name must be between 2 and 120 characters.', 'error');
              }

              if (!preg_match('/^[a-z0-9][a-z0-9._-]{2,29}$/', $username)) {
                flash_redirect('staff', 'Username must be 3-30 chars and may include letters, numbers, dot, underscore, or hyphen.', 'error');
              }

              $reservedAliases = ['client', 'customer', 'staff', 'admin'];
              if (in_array($username, $reservedAliases, true)) {
                flash_redirect('staff', 'This username is reserved. Please choose another one.', 'error');
              }

              if (strlen($password) < 8) {
                flash_redirect('staff', 'Password must be at least 8 characters.', 'error');
              }

              $email = $username . '@perpek.local';
              $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
              $checkStmt->execute(['email' => $email]);
              if ($checkStmt->fetch()) {
                flash_redirect('staff', 'This username is already in use.', 'error');
              }

              $insertStmt = $pdo->prepare(
                'INSERT INTO users (full_name, email, password_hash, role, is_active)
                 VALUES (:full_name, :email, :password_hash, :role, :is_active)'
              );
              $insertStmt->execute([
                'full_name' => $fullName,
                'email' => $email,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'role' => 'staff',
                'is_active' => $isActive,
              ]);
              write_audit_log($pdo, $user, 'staff_created', 'user', (int) $pdo->lastInsertId(), ['email' => $email]);
              flash_redirect('staff', 'Staff account created successfully.');
              break;

            case 'package_add':
                $name = trim((string) ($_POST['package_name'] ?? ''));
                $description = trim((string) ($_POST['description'] ?? ''));
                $price = (float) ($_POST['price'] ?? 0);
                if ($name === '' || $price < 0) {
                    flash_redirect('packages', 'Package name and valid price are required.', 'error');
                }

                try {
                  $imagePath = process_package_image_upload($_FILES['package_image'] ?? null);
                } catch (RuntimeException $e) {
                  flash_redirect('packages', $e->getMessage(), 'error');
                }

                $stmt = $pdo->prepare('INSERT INTO catering_packages (package_name, description, price, package_image, is_active) VALUES (:n, :d, :p, :img, 1)');
                $stmt->execute(['n' => $name, 'd' => $description, 'p' => $price, 'img' => $imagePath]);
                flash_redirect('packages', 'Package added.');
                break;

            case 'package_update':
                $id = (int) ($_POST['package_id'] ?? 0);
                $name = trim((string) ($_POST['package_name'] ?? ''));
                $description = trim((string) ($_POST['description'] ?? ''));
                $price = (float) ($_POST['price'] ?? 0);
                $isActive = 1;

                $stmt = $pdo->prepare('SELECT package_image FROM catering_packages WHERE id=:id LIMIT 1');
                $stmt->execute(['id' => $id]);
                $packageRow = $stmt->fetch();
                if (!$packageRow) {
                  flash_redirect('packages', 'Package not found.', 'error');
                }

                $newImagePath = null;
                try {
                  $newImagePath = process_package_image_upload($_FILES['package_image'] ?? null);
                } catch (RuntimeException $e) {
                  flash_redirect('packages', $e->getMessage(), 'error');
                }

                $finalImagePath = $newImagePath !== null ? $newImagePath : (string) ($packageRow['package_image'] ?? '');
                $stmt = $pdo->prepare('UPDATE catering_packages SET package_name=:n, description=:d, price=:p, package_image=:img, is_active=:a WHERE id=:id');
                $stmt->execute(['n' => $name, 'd' => $description, 'p' => $price, 'img' => $finalImagePath !== '' ? $finalImagePath : null, 'a' => $isActive, 'id' => $id]);

                if ($newImagePath !== null && !empty($packageRow['package_image']) && (string) $packageRow['package_image'] !== $newImagePath) {
                  delete_package_image_file((string) $packageRow['package_image']);
                }
                flash_redirect('packages', 'Package updated.');
                break;

            case 'package_delete':
                $id = (int) ($_POST['package_id'] ?? 0);

                $stmt = $pdo->prepare('SELECT package_image FROM catering_packages WHERE id=:id LIMIT 1');
                $stmt->execute(['id' => $id]);
                $packageDeleteRow = $stmt->fetch();
                $stmt = $pdo->prepare('DELETE FROM catering_packages WHERE id = :id');
                $stmt->execute(['id' => $id]);

                if ($packageDeleteRow && !empty($packageDeleteRow['package_image'])) {
                  delete_package_image_file((string) $packageDeleteRow['package_image']);
                }
                flash_redirect('packages', 'Package deleted.');
                break;

            case 'booking_add':
                $customerId = (int) ($_POST['customer_id'] ?? 0);
                $packageIdRaw = (string) ($_POST['package_id'] ?? '');
                $packageId = $packageIdRaw === '' ? null : (int) $packageIdRaw;
                $eventDate = (string) ($_POST['event_date'] ?? '');
              $eventTime = trim((string) ($_POST['event_time'] ?? ''));
              $location = trim((string) ($_POST['location'] ?? ''));
                $guestCount = max(1, (int) ($_POST['guest_count'] ?? 1));
                $totalAmount = (float) ($_POST['total_amount'] ?? 0);
                $notes = trim((string) ($_POST['notes'] ?? ''));
                if ($customerId <= 0 || $eventDate === '') {
                    flash_redirect('bookings', 'Customer and event date are required.', 'error');
                }

              if (has_booking_conflict($pdo, $eventDate, $eventTime !== '' ? $eventTime : null, $location !== '' ? $location : null)) {
                flash_redirect('bookings', 'Booking conflict detected. Another event already uses the same date/time/location slot.', 'error');
              }

              $stmt = $pdo->prepare('INSERT INTO bookings (customer_id, package_id, event_date, event_time, location, guest_count, total_amount, status, notes) VALUES (:c,:p,:d,:et,:l,:g,:t,\'pending\',:n)');
              $stmt->execute([
                'c' => $customerId,
                'p' => $packageId,
                'd' => $eventDate,
                'et' => $eventTime !== '' ? $eventTime : null,
                'l' => $location !== '' ? $location : null,
                'g' => $guestCount,
                't' => $totalAmount,
                'n' => $notes,
              ]);
                flash_redirect('bookings', 'Booking created.');
                break;

            case 'booking_update':
                $id = (int) ($_POST['booking_id'] ?? 0);
                $eventDate = (string) ($_POST['event_date'] ?? '');
              $eventTime = trim((string) ($_POST['event_time'] ?? ''));
              $location = trim((string) ($_POST['location'] ?? ''));
                $guestCount = max(1, (int) ($_POST['guest_count'] ?? 1));
                $totalAmount = (float) ($_POST['total_amount'] ?? 0);
                $status = (string) ($_POST['status'] ?? 'pending');
                $notes = trim((string) ($_POST['notes'] ?? ''));
                $allowedStatus = ['pending', 'approved', 'rejected', 'completed'];
                if (!in_array($status, $allowedStatus, true)) {
                    $status = 'pending';
                }

              $statusStmt = $pdo->prepare('SELECT status FROM bookings WHERE id=:id LIMIT 1');
              $statusStmt->execute(['id' => $id]);
              $currentStatus = (string) ($statusStmt->fetchColumn() ?: 'pending');
              if (!is_valid_booking_transition($currentStatus, $status)) {
                  flash_redirect('bookings', 'Invalid booking status transition.', 'error');
              }

              if ($status === 'approved') {
                $requiredDeposit = get_required_deposit_amount($totalAmount);
                $paidAmount = get_booking_paid_amount($pdo, $id);
                if ($paidAmount + 0.00001 < $requiredDeposit) {
                  flash_redirect(
                    'bookings',
                    'Approval blocked. Required deposit is $' . number_format($requiredDeposit, 2) . ' but only $' . number_format($paidAmount, 2) . ' is paid.',
                    'error'
                  );
                }
              }

              if (has_booking_conflict($pdo, $eventDate, $eventTime !== '' ? $eventTime : null, $location !== '' ? $location : null, $id)) {
                flash_redirect('bookings', 'Booking conflict detected. Another event already uses the same date/time/location slot.', 'error');
              }

              $stmt = $pdo->prepare('UPDATE bookings SET event_date=:d, event_time=:et, location=:l, guest_count=:g, total_amount=:t, status=:s, notes=:n WHERE id=:id');
              $stmt->execute([
                'd' => $eventDate,
                'et' => $eventTime !== '' ? $eventTime : null,
                'l' => $location !== '' ? $location : null,
                'g' => $guestCount,
                't' => $totalAmount,
                's' => $status,
                'n' => $notes,
                'id' => $id,
              ]);
                if ($status === 'approved' && $currentStatus !== 'approved') {
                  $stmt = $pdo->prepare('SELECT customer_id, event_date, location FROM bookings WHERE id=:id LIMIT 1');
                  $stmt->execute(['id' => $id]);
                  $approvedBooking = $stmt->fetch();
                  if ($approvedBooking) {
                    create_notification(
                      $pdo,
                      (int) $approvedBooking['customer_id'],
                      $id,
                      'booking',
                      'Booking Approved',
                      'Your booking #' . $id . ' for ' . (string) $approvedBooking['event_date'] . ' at ' . ((string) ($approvedBooking['location'] ?? 'your selected venue')) . ' has been approved.'
                    );
                  }
                }
                write_audit_log($pdo, $user, 'booking_updated', 'booking', $id, ['from_status' => $currentStatus, 'to_status' => $status]);
                flash_redirect('bookings', 'Booking updated.');
                break;

            case 'booking_delete':
                $id = (int) ($_POST['booking_id'] ?? 0);
                $stmt = $pdo->prepare('DELETE FROM bookings WHERE id=:id');
                $stmt->execute(['id' => $id]);
              write_audit_log($pdo, $user, 'booking_deleted', 'booking', $id);
                flash_redirect('bookings', 'Booking deleted.');
                break;

            case 'assign_staff':
                $bookingId = (int) ($_POST['booking_id'] ?? 0);
                $staffId = (int) ($_POST['staff_id'] ?? 0);
                $stmt = $pdo->prepare('INSERT IGNORE INTO booking_staff (booking_id, staff_id) VALUES (:b,:s)');
                $stmt->execute(['b' => $bookingId, 's' => $staffId]);
                $stmt = $pdo->prepare(
                  'SELECT b.id, b.event_date, b.location, b.customer_id, su.full_name AS staff_name
                   FROM bookings b
                   LEFT JOIN users su ON su.id = :staff_id
                   WHERE b.id = :booking_id
                   LIMIT 1'
                );
                $stmt->execute(['staff_id' => $staffId, 'booking_id' => $bookingId]);
                $assignedRow = $stmt->fetch();
                if ($assignedRow) {
                  create_notification(
                    $pdo,
                    $staffId,
                    $bookingId,
                    'assignment',
                    'New Event Assignment',
                    'You were assigned to booking #' . $bookingId . ' on ' . (string) $assignedRow['event_date'] . ' at ' . ((string) ($assignedRow['location'] ?? 'the listed venue')) . '.'
                  );
                  create_notification(
                    $pdo,
                    (int) $assignedRow['customer_id'],
                    $bookingId,
                    'assignment',
                    'Staff Assigned',
                    'Staff has been assigned to your booking #' . $bookingId . '. Assigned staff: ' . (string) ($assignedRow['staff_name'] ?? 'Team member') . '.'
                  );
                }
                flash_redirect('staff-assignment', 'Staff assigned to booking.');
                break;

            case 'remove_assignment':
                $id = (int) ($_POST['assignment_id'] ?? 0);
                $stmt = $pdo->prepare('DELETE FROM booking_staff WHERE id=:id');
                $stmt->execute(['id' => $id]);
                flash_redirect('staff-assignment', 'Assignment removed.');
                break;

            case 'payment_add':
                $bookingId = (int) ($_POST['booking_id'] ?? 0);
                $amount = (float) ($_POST['amount'] ?? 0);
                $paymentType = (string) ($_POST['payment_type'] ?? 'deposit');
                $status = (string) ($_POST['status'] ?? 'pending');
                $txRef = trim((string) ($_POST['transaction_ref'] ?? ''));
                $paidAt = trim((string) ($_POST['paid_at'] ?? ''));
                $stmt = $pdo->prepare('INSERT INTO payments (booking_id, amount, payment_type, status, transaction_ref, paid_at) VALUES (:b,:a,:t,:s,:r,:p)');
                $stmt->execute([
                    'b' => $bookingId,
                    'a' => $amount,
                    't' => $paymentType,
                    's' => $status,
                    'r' => $txRef !== '' ? $txRef : null,
                    'p' => $paidAt !== '' ? $paidAt : null,
                ]);
                  write_audit_log($pdo, $user, 'payment_record_added', 'payment', (int) $pdo->lastInsertId(), ['booking_id' => $bookingId, 'amount' => $amount]);
                flash_redirect('payments', 'Payment saved.');
                break;

            case 'payment_delete':
                $id = (int) ($_POST['payment_id'] ?? 0);
                $stmt = $pdo->prepare('DELETE FROM payments WHERE id=:id');
                $stmt->execute(['id' => $id]);
                flash_redirect('payments', 'Payment deleted.');
                break;

            case 'inventory_add':
                $item = trim((string) ($_POST['item_name'] ?? ''));
                $category = trim((string) ($_POST['category'] ?? ''));
                $quantityRaw = trim((string) ($_POST['quantity'] ?? '0'));
                $unit = trim((string) ($_POST['unit'] ?? 'pcs'));
                $thresholdRaw = trim((string) ($_POST['low_stock_threshold'] ?? '0'));

                if (!is_numeric($quantityRaw) || !is_numeric($thresholdRaw)) {
                  flash_redirect('inventory', 'Quantity and threshold must be valid numbers.', 'error');
                }

                $quantity = (float) $quantityRaw;
                $threshold = (float) $thresholdRaw;

                if ($item === '') {
                  flash_redirect('inventory', 'Item name is required.', 'error');
                }

                if (strlen($item) > 140) {
                  flash_redirect('inventory', 'Item name is too long (maximum 140 characters).', 'error');
                }

                if (strlen($category) > 80) {
                  flash_redirect('inventory', 'Category is too long (maximum 80 characters).', 'error');
                }

                if ($unit === '') {
                  $unit = 'pcs';
                }

                if (strlen($unit) > 30) {
                  flash_redirect('inventory', 'Unit is too long (maximum 30 characters).', 'error');
                }

                if ($quantity < 0 || $threshold < 0) {
                  flash_redirect('inventory', 'Quantity and threshold cannot be negative.', 'error');
                }

                $stmt = $pdo->prepare('SELECT id FROM inventory_items WHERE LOWER(item_name) = LOWER(:item_name) AND LOWER(unit) = LOWER(:unit) LIMIT 1');
                $stmt->execute(['item_name' => $item, 'unit' => $unit]);
                if ($stmt->fetch()) {
                  flash_redirect('inventory', 'This item already exists for the same unit.', 'error');
                }

                $stmt = $pdo->prepare('INSERT INTO inventory_items (item_name, category, quantity, unit, low_stock_threshold) VALUES (:i,:c,:q,:u,:t)');
                $stmt->execute([
                  'i' => $item,
                  'c' => $category !== '' ? $category : null,
                  'q' => $quantity,
                  'u' => $unit,
                  't' => $threshold,
                ]);
                $newItemId = (int) $pdo->lastInsertId();
                log_inventory_movement($pdo, $currentUserId, $newItemId, 'create', $quantity, 0.0, $quantity, 'Item created');
                flash_redirect('inventory', 'Inventory item added.');
                break;

            case 'inventory_update':
                $id = (int) ($_POST['item_id'] ?? 0);
                $item = trim((string) ($_POST['item_name'] ?? ''));
                $category = trim((string) ($_POST['category'] ?? ''));
                $quantityRaw = trim((string) ($_POST['quantity'] ?? '0'));
                $unit = trim((string) ($_POST['unit'] ?? 'pcs'));
                $thresholdRaw = trim((string) ($_POST['low_stock_threshold'] ?? '0'));

                if (!is_numeric($quantityRaw) || !is_numeric($thresholdRaw)) {
                  flash_redirect('inventory', 'Quantity and threshold must be valid numbers.', 'error');
                }

                $quantity = (float) $quantityRaw;
                $threshold = (float) $thresholdRaw;

                if ($id <= 0) {
                  flash_redirect('inventory', 'Invalid inventory item.', 'error');
                }

                if ($item === '') {
                  flash_redirect('inventory', 'Item name is required.', 'error');
                }

                if (strlen($item) > 140) {
                  flash_redirect('inventory', 'Item name is too long (maximum 140 characters).', 'error');
                }

                if (strlen($category) > 80) {
                  flash_redirect('inventory', 'Category is too long (maximum 80 characters).', 'error');
                }

                if ($unit === '') {
                  $unit = 'pcs';
                }

                if (strlen($unit) > 30) {
                  flash_redirect('inventory', 'Unit is too long (maximum 30 characters).', 'error');
                }

                if ($quantity < 0 || $threshold < 0) {
                  flash_redirect('inventory', 'Quantity and threshold cannot be negative.', 'error');
                }

                $stmt = $pdo->prepare('SELECT quantity FROM inventory_items WHERE id=:id LIMIT 1');
                $stmt->execute(['id' => $id]);
                $existingInventory = $stmt->fetch();
                if (!$existingInventory) {
                  flash_redirect('inventory', 'Inventory item not found.', 'error');
                }

                $stmt = $pdo->prepare('SELECT id FROM inventory_items WHERE LOWER(item_name) = LOWER(:item_name) AND LOWER(unit) = LOWER(:unit) AND id <> :id LIMIT 1');
                $stmt->execute(['item_name' => $item, 'unit' => $unit, 'id' => $id]);
                if ($stmt->fetch()) {
                  flash_redirect('inventory', 'Another item already uses the same name and unit.', 'error');
                }

                $quantityBefore = (float) $existingInventory['quantity'];
                $stmt = $pdo->prepare('UPDATE inventory_items SET item_name=:i, category=:c, quantity=:q, unit=:u, low_stock_threshold=:t WHERE id=:id');
                $stmt->execute([
                  'i' => $item,
                  'c' => $category !== '' ? $category : null,
                  'q' => $quantity,
                  'u' => $unit,
                  't' => $threshold,
                  'id' => $id,
                ]);
                $change = $quantity - $quantityBefore;
                $movementType = 'adjustment';
                if ($change > 0) {
                  $movementType = 'in';
                } elseif ($change < 0) {
                  $movementType = 'out';
                }
                if (abs($change) > 0.00001) {
                  log_inventory_movement($pdo, $currentUserId, $id, $movementType, $change, $quantityBefore, $quantity, 'Stock updated from inventory manager');
                }
                flash_redirect('inventory', 'Inventory updated.');
                break;

            case 'inventory_delete':
                $id = (int) ($_POST['item_id'] ?? 0);

                if ($id <= 0) {
                  flash_redirect('inventory', 'Invalid inventory item.', 'error');
                }

                $stmt = $pdo->prepare('SELECT quantity, item_name FROM inventory_items WHERE id=:id LIMIT 1');
                $stmt->execute(['id' => $id]);
                $inventoryDeleteRow = $stmt->fetch();
                if (!$inventoryDeleteRow) {
                  flash_redirect('inventory', 'Inventory item not found.', 'error');
                }
                $quantityBeforeDelete = (float) $inventoryDeleteRow['quantity'];
                log_inventory_movement(
                  $pdo,
                  $currentUserId,
                  $id,
                  'delete',
                  -$quantityBeforeDelete,
                  $quantityBeforeDelete,
                  0.0,
                  'Item deleted: ' . (string) ($inventoryDeleteRow['item_name'] ?? 'Inventory item')
                );
                $stmt = $pdo->prepare('DELETE FROM inventory_items WHERE id=:id');
                $stmt->execute(['id' => $id]);
                flash_redirect('inventory', 'Inventory item deleted.');
                break;

            case 'feedback_delete':
                $id = (int) ($_POST['feedback_id'] ?? 0);
                $stmt = $pdo->prepare('DELETE FROM feedback WHERE id=:id');
                $stmt->execute(['id' => $id]);
                flash_redirect('feedback', 'Feedback removed.');
                break;

            case 'staff_update_status':
              $assignmentId = (int) ($_POST['assignment_id'] ?? 0);
              $progressStatus = (string) ($_POST['progress_status'] ?? 'preparing');
              $allowedProgress = ['preparing', 'on-going', 'completed'];
              if (!in_array($progressStatus, $allowedProgress, true)) {
                $progressStatus = 'preparing';
              }
              $stmt = $pdo->prepare('UPDATE booking_staff SET progress_status=:p WHERE id=:id AND staff_id=:staff_id');
              $stmt->execute(['p' => $progressStatus, 'id' => $assignmentId, 'staff_id' => $currentUserId]);
              flash_redirect('event-status', 'Event status updated.');
              break;

            case 'staff_add_message':
              $bookingId = (int) ($_POST['booking_id'] ?? 0);
              $message = trim((string) ($_POST['message_text'] ?? ''));
              try {
                $attachment = process_coordination_attachment_upload($_FILES['attachment_file'] ?? null, $bookingId);
              } catch (Throwable $e) {
                flash_redirect('customer-coordination', $e->getMessage(), 'error');
              }
              if ($bookingId <= 0 || ($message === '' && $attachment['path'] === null)) {
                flash_redirect('customer-coordination', 'Booking and either a message or attachment are required.', 'error');
              }

              $stmt = $pdo->prepare(
                'SELECT b.customer_id
                 FROM booking_staff bs
                 JOIN bookings b ON b.id = bs.booking_id
                 WHERE bs.booking_id = :booking_id AND bs.staff_id = :staff_id
                 LIMIT 1'
              );
              $stmt->execute(['booking_id' => $bookingId, 'staff_id' => $currentUserId]);
              $ownerRow = $stmt->fetch();
              if (!$ownerRow) {
                flash_redirect('customer-coordination', 'You can only message customers for your assigned events.', 'error');
              }

              $stmt = $pdo->prepare(
                'INSERT INTO staff_customer_messages (
                  booking_id, staff_id, customer_id, message_text,
                  attachment_path, attachment_name, attachment_mime, attachment_size
                ) VALUES (:b,:s,:c,:m,:ap,:an,:am,:asz)'
              );
              $stmt->execute([
                'b' => $bookingId,
                's' => $currentUserId,
                'c' => (int) $ownerRow['customer_id'],
                'm' => normalize_coordination_message($message, 'staff'),
                'ap' => $attachment['path'],
                'an' => $attachment['name'],
                'am' => $attachment['mime'],
                'asz' => $attachment['size'],
              ]);
              create_notification(
                $pdo,
                (int) $ownerRow['customer_id'],
                $bookingId,
                'coordination',
                'New Staff Message',
                'Staff sent a coordination update for booking #' . $bookingId . '.'
              );
              flash_redirect('customer-coordination', 'Customer coordination note sent.');
              break;

            case 'customer_add_message':
              $bookingId = (int) ($_POST['booking_id'] ?? 0);
              $staffId = (int) ($_POST['staff_id'] ?? 0);
              $message = trim((string) ($_POST['message_text'] ?? ''));
              try {
                $attachment = process_coordination_attachment_upload($_FILES['attachment_file'] ?? null, $bookingId);
              } catch (Throwable $e) {
                flash_redirect('contact-inquiry', $e->getMessage(), 'error');
              }
              if ($bookingId <= 0 || $staffId <= 0 || ($message === '' && $attachment['path'] === null)) {
                flash_redirect('contact-inquiry', 'Booking, assigned staff, and either a message or attachment are required.', 'error');
              }

              $stmt = $pdo->prepare(
                'SELECT bs.id
                 FROM booking_staff bs
                 JOIN bookings b ON b.id = bs.booking_id
                 WHERE bs.booking_id = :booking_id
                   AND bs.staff_id = :staff_id
                   AND b.customer_id = :customer_id
                 LIMIT 1'
              );
              $stmt->execute([
                'booking_id' => $bookingId,
                'staff_id' => $staffId,
                'customer_id' => $currentUserId,
              ]);
              if (!$stmt->fetch()) {
                flash_redirect('contact-inquiry', 'You can only message staff assigned to your bookings.', 'error');
              }

              $stmt = $pdo->prepare(
                'INSERT INTO staff_customer_messages (
                  booking_id, staff_id, customer_id, message_text,
                  attachment_path, attachment_name, attachment_mime, attachment_size
                ) VALUES (:b,:s,:c,:m,:ap,:an,:am,:asz)'
              );
              $stmt->execute([
                'b' => $bookingId,
                's' => $staffId,
                'c' => $currentUserId,
                'm' => normalize_coordination_message($message, 'customer'),
                'ap' => $attachment['path'],
                'an' => $attachment['name'],
                'am' => $attachment['mime'],
                'asz' => $attachment['size'],
              ]);
              create_notification(
                $pdo,
                $staffId,
                $bookingId,
                'coordination',
                'New Customer Message',
                'Customer replied in the coordination chat for booking #' . $bookingId . '.'
              );
              flash_redirect('contact-inquiry', 'Reply sent to staff.');
              break;

            case 'staff_delete_conversation':
              $bookingId = (int) ($_POST['booking_id'] ?? 0);
              if ($bookingId <= 0) {
                flash_redirect('customer-coordination', 'Booking is required.', 'error');
              }

              $stmt = $pdo->prepare(
                'SELECT id
                 FROM booking_staff
                 WHERE booking_id = :booking_id AND staff_id = :staff_id
                 LIMIT 1'
              );
              $stmt->execute(['booking_id' => $bookingId, 'staff_id' => $currentUserId]);
              if (!$stmt->fetch()) {
                flash_redirect('customer-coordination', 'You can only delete conversations for your assigned bookings.', 'error');
              }

              $stmt = $pdo->prepare('DELETE FROM staff_customer_messages WHERE booking_id = :booking_id AND staff_id = :staff_id');
              $stmt->execute(['booking_id' => $bookingId, 'staff_id' => $currentUserId]);
              flash_redirect('customer-coordination', 'Conversation deleted.');
              break;

            case 'customer_delete_conversation':
              $bookingId = (int) ($_POST['booking_id'] ?? 0);
              if ($bookingId <= 0) {
                flash_redirect('contact-inquiry', 'Booking is required.', 'error');
              }

              $stmt = $pdo->prepare('SELECT id FROM bookings WHERE id = :booking_id AND customer_id = :customer_id LIMIT 1');
              $stmt->execute(['booking_id' => $bookingId, 'customer_id' => $currentUserId]);
              if (!$stmt->fetch()) {
                flash_redirect('contact-inquiry', 'You can only delete your own booking conversations.', 'error');
              }

              $stmt = $pdo->prepare('DELETE FROM staff_customer_messages WHERE booking_id = :booking_id AND customer_id = :customer_id');
              $stmt->execute(['booking_id' => $bookingId, 'customer_id' => $currentUserId]);
              flash_redirect('contact-inquiry', 'Conversation deleted.');
              break;

            case 'admin_delete_conversation':
              $bookingId = (int) ($_POST['booking_id'] ?? 0);
              if ($bookingId <= 0) {
                flash_redirect('inquiries', 'Booking is required.', 'error');
              }

              $stmt = $pdo->prepare('DELETE FROM staff_customer_messages WHERE booking_id = :booking_id');
              $stmt->execute(['booking_id' => $bookingId]);
              write_audit_log($pdo, $user, 'admin_deleted_conversation', 'staff_customer_messages', $bookingId);
              flash_redirect('inquiries', 'Conversation deleted.');
              break;

            case 'staff_report_issue':
              $bookingId = (int) ($_POST['booking_id'] ?? 0);
              $issueDetails = trim((string) ($_POST['issue_details'] ?? ''));
              if ($bookingId <= 0 || $issueDetails === '') {
                flash_redirect('report-issues', 'Booking and issue details are required.', 'error');
              }

              $stmt = $pdo->prepare('SELECT id FROM booking_staff WHERE booking_id=:booking_id AND staff_id=:staff_id LIMIT 1');
              $stmt->execute(['booking_id' => $bookingId, 'staff_id' => $currentUserId]);
              if (!$stmt->fetch()) {
                flash_redirect('report-issues', 'You can only report issues for your assigned events.', 'error');
              }

              $stmt = $pdo->prepare('INSERT INTO staff_issue_reports (booking_id, staff_id, issue_details, issue_status) VALUES (:b,:s,:d,\'open\')');
              $stmt->execute(['b' => $bookingId, 's' => $currentUserId, 'd' => $issueDetails]);
              $staffName = trim((string) ($user['full_name'] ?? 'Staff'));
              create_admin_notifications(
                $pdo,
                $bookingId,
                'issue',
                'Staff Issue Reported',
                $staffName . ' reported an issue for booking #' . $bookingId . '.'
              );
              flash_redirect('report-issues', 'Issue reported to admin.');
              break;

            case 'quote_create':
              $customerId = (int) ($_POST['customer_id'] ?? 0);
              $packageIdRaw = (string) ($_POST['package_id'] ?? '');
              $packageId = $packageIdRaw === '' ? null : (int) $packageIdRaw;
              $eventDate = (string) ($_POST['event_date'] ?? '');
              $eventTime = trim((string) ($_POST['event_time'] ?? ''));
              $location = trim((string) ($_POST['location'] ?? ''));
              $guestCount = max(1, (int) ($_POST['guest_count'] ?? 1));
              $requirements = trim((string) ($_POST['requirements'] ?? ''));
              $quotedAmount = max(0, (float) ($_POST['quoted_amount'] ?? 0));
              $validUntil = trim((string) ($_POST['valid_until'] ?? ''));
              $notes = trim((string) ($_POST['notes'] ?? ''));

              if ($customerId <= 0 || $eventDate === '' || $location === '') {
                flash_redirect('quotes', 'Customer, event date, and location are required.', 'error');
              }

              $stmt = $pdo->prepare(
                "INSERT INTO quotes (customer_id, package_id, event_date, event_time, location, guest_count, requirements, quoted_amount, status, valid_until, notes, created_by)
                 VALUES (:c,:p,:d,:et,:l,:g,:r,:a,'draft',:v,:n,:cb)"
              );
              $stmt->execute([
                'c' => $customerId,
                'p' => $packageId,
                'd' => $eventDate,
                'et' => $eventTime !== '' ? $eventTime : null,
                'l' => $location,
                'g' => $guestCount,
                'r' => $requirements !== '' ? $requirements : null,
                'a' => $quotedAmount,
                'v' => $validUntil !== '' ? $validUntil : null,
                'n' => $notes !== '' ? $notes : null,
                'cb' => $currentUserId,
              ]);
              write_audit_log($pdo, $user, 'quote_created', 'quote', (int) $pdo->lastInsertId(), ['customer_id' => $customerId]);
              flash_redirect('quotes', 'Quote created.');
              break;

            case 'quote_update':
              $quoteId = (int) ($_POST['quote_id'] ?? 0);
              $packageIdRaw = (string) ($_POST['package_id'] ?? '');
              $packageId = $packageIdRaw === '' ? null : (int) $packageIdRaw;
              $eventDate = (string) ($_POST['event_date'] ?? '');
              $eventTime = trim((string) ($_POST['event_time'] ?? ''));
              $location = trim((string) ($_POST['location'] ?? ''));
              $guestCount = max(1, (int) ($_POST['guest_count'] ?? 1));
              $requirements = trim((string) ($_POST['requirements'] ?? ''));
              $quotedAmount = max(0, (float) ($_POST['quoted_amount'] ?? 0));
              $status = (string) ($_POST['status'] ?? 'draft');
              $validUntil = trim((string) ($_POST['valid_until'] ?? ''));
              $notes = trim((string) ($_POST['notes'] ?? ''));
              $allowedQuoteStatus = ['requested', 'draft', 'sent', 'accepted', 'rejected'];
              if (!in_array($status, $allowedQuoteStatus, true)) {
                $status = 'draft';
              }
              if ($status === 'sent' && $quotedAmount <= 0) {
                flash_redirect('quotes', 'Quoted amount must be greater than 0 before sending.', 'error');
              }

              $stmt = $pdo->prepare(
                'UPDATE quotes
                 SET package_id=:p, event_date=:d, event_time=:et, location=:l, guest_count=:g,
                     requirements=:r, quoted_amount=:a, status=:s, valid_until=:v, notes=:n
                 WHERE id=:id AND status <> \'converted\''
              );
              $stmt->execute([
                'p' => $packageId,
                'd' => $eventDate,
                'et' => $eventTime !== '' ? $eventTime : null,
                'l' => $location !== '' ? $location : null,
                'g' => $guestCount,
                'r' => $requirements !== '' ? $requirements : null,
                'a' => $quotedAmount,
                's' => $status,
                'v' => $validUntil !== '' ? $validUntil : null,
                'n' => $notes !== '' ? $notes : null,
                'id' => $quoteId,
              ]);
              write_audit_log($pdo, $user, 'quote_updated', 'quote', $quoteId, ['status' => $status]);
              flash_redirect('quotes', 'Quote updated.');
              break;

            case 'quote_send':
              $quoteId = (int) ($_POST['quote_id'] ?? 0);
              $stmt = $pdo->prepare('SELECT customer_id, quoted_amount, status FROM quotes WHERE id=:id LIMIT 1');
              $stmt->execute(['id' => $quoteId]);
              $quoteRow = $stmt->fetch();
              if (!$quoteRow) {
                flash_redirect('quotes', 'Quote not found.', 'error');
              }
              if ((string) $quoteRow['status'] === 'converted') {
                flash_redirect('quotes', 'Converted quote cannot be sent again.', 'error');
              }
              if ((float) $quoteRow['quoted_amount'] <= 0) {
                flash_redirect('quotes', 'Set a quoted amount before sending.', 'error');
              }

              $stmt = $pdo->prepare("UPDATE quotes SET status='sent' WHERE id=:id");
              $stmt->execute(['id' => $quoteId]);
              create_notification(
                $pdo,
                (int) $quoteRow['customer_id'],
                null,
                'quote',
                'New Quote Sent',
                'A new quote #' . $quoteId . ' has been sent to you. Please review and accept or reject it from your Quotes page.'
              );
              write_audit_log($pdo, $user, 'quote_sent', 'quote', $quoteId);
              flash_redirect('quotes', 'Quote sent to customer.');
              break;

            case 'quote_convert':
              $quoteId = (int) ($_POST['quote_id'] ?? 0);
              try {
                $pdo->beginTransaction();

                $stmt = $pdo->prepare(
                  'SELECT id, customer_id, package_id, event_date, event_time, location, guest_count, requirements, quoted_amount, status, notes, converted_booking_id
                   FROM quotes
                   WHERE id=:id
                   LIMIT 1
                   FOR UPDATE'
                );
                $stmt->execute(['id' => $quoteId]);
                $quoteRow = $stmt->fetch();

                if (!$quoteRow) {
                  throw new RuntimeException('Quote not found.');
                }
                if ((string) $quoteRow['status'] !== 'accepted') {
                  throw new RuntimeException('Only accepted quotes can be converted.');
                }
                if (!empty($quoteRow['converted_booking_id'])) {
                  throw new RuntimeException('Quote is already converted.');
                }

                $quoteLocation = trim((string) ($quoteRow['location'] ?? ''));
                if (has_booking_conflict(
                  $pdo,
                  (string) $quoteRow['event_date'],
                  !empty($quoteRow['event_time']) ? (string) $quoteRow['event_time'] : null,
                  $quoteLocation !== '' ? $quoteLocation : null
                )) {
                  throw new RuntimeException('Cannot convert quote because the selected schedule is no longer available.');
                }

                $bookingNotes = trim((string) ($quoteRow['notes'] ?? ''));
                $requirements = trim((string) ($quoteRow['requirements'] ?? ''));
                if ($requirements !== '') {
                  $bookingNotes = trim($bookingNotes . "\nQuote requirements: " . $requirements);
                }

                $stmt = $pdo->prepare(
                  "INSERT INTO bookings (customer_id, package_id, event_date, event_time, location, guest_count, total_amount, status, notes)
                   VALUES (:c,:p,:d,:et,:l,:g,:t,'pending',:n)"
                );
                $stmt->execute([
                  'c' => (int) $quoteRow['customer_id'],
                  'p' => $quoteRow['package_id'] !== null ? (int) $quoteRow['package_id'] : null,
                  'd' => (string) $quoteRow['event_date'],
                  'et' => !empty($quoteRow['event_time']) ? (string) $quoteRow['event_time'] : null,
                  'l' => $quoteLocation !== '' ? $quoteLocation : null,
                  'g' => (int) $quoteRow['guest_count'],
                  't' => (float) $quoteRow['quoted_amount'],
                  'n' => $bookingNotes !== '' ? $bookingNotes : null,
                ]);

                $newBookingId = (int) $pdo->lastInsertId();
                $stmt = $pdo->prepare("UPDATE quotes SET status='converted', converted_booking_id=:booking_id WHERE id=:id AND status='accepted' AND converted_booking_id IS NULL");
                $stmt->execute(['booking_id' => $newBookingId, 'id' => $quoteId]);
                if ($stmt->rowCount() < 1) {
                  throw new RuntimeException('Quote conversion lock failed. Please retry.');
                }

                $pdo->commit();
                write_audit_log($pdo, $user, 'quote_converted', 'quote', $quoteId, ['booking_id' => $newBookingId]);
                flash_redirect('quotes', 'Quote converted to booking #' . $newBookingId . '.');
              } catch (RuntimeException $e) {
                if ($pdo->inTransaction()) {
                  $pdo->rollBack();
                }
                flash_redirect('quotes', $e->getMessage(), 'error');
              } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                  $pdo->rollBack();
                }
                throw $e;
              }
              break;

            case 'custom_package_review':
              $requestId = (int) ($_POST['request_id'] ?? 0);
              $decision = strtolower(trim((string) ($_POST['decision'] ?? '')));
              $adminAdjustments = trim((string) ($_POST['admin_adjustments'] ?? ''));
              $rejectionReason = trim((string) ($_POST['rejection_reason'] ?? ''));
              $approvedPriceRaw = trim((string) ($_POST['approved_price'] ?? ''));
              $approvedPrice = $approvedPriceRaw !== '' ? (float) $approvedPriceRaw : null;

              if ($requestId <= 0) {
                flash_redirect('incoming-packages', 'Custom package request not found.', 'error');
              }

              if (!in_array($decision, ['approved', 'rejected'], true)) {
                flash_redirect('incoming-packages', 'Please choose approve or reject.', 'error');
              }

              if ($decision === 'approved' && ($approvedPrice === null || $approvedPrice <= 0)) {
                flash_redirect('incoming-packages', 'Approved price is required and must be greater than 0.', 'error');
              }

              if ($decision === 'rejected' && strlen($rejectionReason) < 5) {
                flash_redirect('incoming-packages', 'Rejection reason must be at least 5 characters.', 'error');
              }

              if ($approvedPrice !== null && $approvedPrice < 0) {
                flash_redirect('incoming-packages', 'Approved price cannot be negative.', 'error');
              }

              try {
                $pdo->beginTransaction();

                $stmt = $pdo->prepare(
                  'SELECT id, customer_id, package_name, event_type, event_date, event_time, guest_count,
                          selected_dishes_json, menu_notes, special_instructions, status, converted_booking_id
                   FROM custom_package_requests
                   WHERE id = :id
                   LIMIT 1
                   FOR UPDATE'
                );
                $stmt->execute(['id' => $requestId]);
                $requestRow = $stmt->fetch();
                if (!$requestRow) {
                  throw new RuntimeException('Custom package request not found.');
                }

                if ((string) ($requestRow['status'] ?? '') !== 'pending') {
                  throw new RuntimeException('Only pending custom package requests can be reviewed.');
                }

                $convertedBookingId = (int) ($requestRow['converted_booking_id'] ?? 0);

                if ($decision === 'approved') {
                  $selectedDishes = decode_custom_package_dishes((string) ($requestRow['selected_dishes_json'] ?? ''));
                  $dishesText = !empty($selectedDishes) ? implode(', ', $selectedDishes) : '';

                  $additionalServicesParts = [];
                  if ($dishesText !== '') {
                    $additionalServicesParts[] = 'Dishes: ' . $dishesText;
                  }
                  $menuNotesText = trim((string) ($requestRow['menu_notes'] ?? ''));
                  if ($menuNotesText !== '') {
                    $additionalServicesParts[] = 'Menu notes: ' . $menuNotesText;
                  }
                  $additionalServices = !empty($additionalServicesParts) ? implode(' | ', $additionalServicesParts) : null;

                  $bookingNoteParts = ['Created from approved custom package request #' . $requestId . '.'];
                  $specialInstructionsText = trim((string) ($requestRow['special_instructions'] ?? ''));
                  if ($specialInstructionsText !== '') {
                    $bookingNoteParts[] = 'Special instructions: ' . $specialInstructionsText;
                  }
                  if ($adminAdjustments !== '') {
                    $bookingNoteParts[] = 'Admin adjustments: ' . $adminAdjustments;
                  }
                  $bookingNotes = implode("\n", $bookingNoteParts);

                  if ($convertedBookingId > 0) {
                    $updateBookingStmt = $pdo->prepare(
                      "UPDATE bookings
                       SET event_date = :event_date,
                           event_time = :event_time,
                           theme = :theme,
                           additional_services = :additional_services,
                           guest_count = :guest_count,
                           total_amount = :total_amount,
                           status = 'pending',
                           notes = :notes
                       WHERE id = :id AND customer_id = :customer_id"
                    );
                    $updateBookingStmt->execute([
                      'event_date' => (string) $requestRow['event_date'],
                      'event_time' => !empty($requestRow['event_time']) ? (string) $requestRow['event_time'] : null,
                      'theme' => trim((string) ($requestRow['event_type'] ?? '')) !== '' ? (string) $requestRow['event_type'] : null,
                      'additional_services' => $additionalServices,
                      'guest_count' => (int) ($requestRow['guest_count'] ?? 1),
                      'total_amount' => $approvedPrice,
                      'notes' => $bookingNotes,
                      'id' => $convertedBookingId,
                      'customer_id' => (int) $requestRow['customer_id'],
                    ]);
                    if ($updateBookingStmt->rowCount() < 1) {
                      throw new RuntimeException('Linked booking could not be updated.');
                    }
                  } else {
                    $insertBookingStmt = $pdo->prepare(
                      "INSERT INTO bookings
                        (customer_id, package_id, event_date, event_time, location, theme, additional_services, guest_count, total_amount, status, notes)
                       VALUES
                        (:customer_id, NULL, :event_date, :event_time, NULL, :theme, :additional_services, :guest_count, :total_amount, 'pending', :notes)"
                    );
                    $insertBookingStmt->execute([
                      'customer_id' => (int) $requestRow['customer_id'],
                      'event_date' => (string) $requestRow['event_date'],
                      'event_time' => !empty($requestRow['event_time']) ? (string) $requestRow['event_time'] : null,
                      'theme' => trim((string) ($requestRow['event_type'] ?? '')) !== '' ? (string) $requestRow['event_type'] : null,
                      'additional_services' => $additionalServices,
                      'guest_count' => (int) ($requestRow['guest_count'] ?? 1),
                      'total_amount' => $approvedPrice,
                      'notes' => $bookingNotes,
                    ]);
                    $convertedBookingId = (int) $pdo->lastInsertId();
                  }
                }

                $stmt = $pdo->prepare(
                  'UPDATE custom_package_requests
                   SET status = :status,
                       rejection_reason = :rejection_reason,
                       admin_adjustments = :admin_adjustments,
                       approved_price = :approved_price,
                       reviewed_by = :reviewed_by,
                       reviewed_at = NOW(),
                       converted_booking_id = :converted_booking_id
                   WHERE id = :id AND status = \'pending\''
                );
                $stmt->execute([
                  'status' => $decision,
                  'rejection_reason' => $decision === 'rejected' ? ($rejectionReason !== '' ? $rejectionReason : null) : null,
                  'admin_adjustments' => $adminAdjustments !== '' ? $adminAdjustments : null,
                  'approved_price' => $approvedPrice,
                  'reviewed_by' => $currentUserId,
                  'converted_booking_id' => $decision === 'approved' && $convertedBookingId > 0 ? $convertedBookingId : null,
                  'id' => $requestId,
                ]);

                if ($stmt->rowCount() < 1) {
                  throw new RuntimeException('Request was already reviewed. Refresh and try again.');
                }

                $pdo->commit();

                $statusLabel = custom_package_status_label($decision);
                $message = 'Your custom package "' . (string) ($requestRow['package_name'] ?? ('Request #' . $requestId)) . '" is now ' . strtoupper($statusLabel) . '.';
                if ($decision === 'rejected' && $rejectionReason !== '') {
                  $message .= ' Reason: ' . $rejectionReason;
                }
                if ($adminAdjustments !== '') {
                  $message .= ' Admin notes: ' . $adminAdjustments;
                }
                if ($approvedPrice !== null && $decision === 'approved') {
                  $message .= ' Approved price: $' . number_format($approvedPrice, 2) . '.';
                }
                if ($decision === 'approved' && $convertedBookingId > 0) {
                  $message .= ' Booking #' . $convertedBookingId . ' was created. You can now proceed to Payments.';
                }

                create_notification(
                  $pdo,
                  (int) $requestRow['customer_id'],
                  $decision === 'approved' && $convertedBookingId > 0 ? $convertedBookingId : null,
                  'custom-package',
                  'Custom Package ' . ucfirst($decision),
                  $message
                );

                write_audit_log($pdo, $user, 'custom_package_reviewed', 'custom_package_request', $requestId, [
                  'status' => $decision,
                  'approved_price' => $approvedPrice,
                  'booking_id' => $convertedBookingId,
                ]);

                flash_redirect('incoming-packages', 'Custom package request updated.');
              } catch (RuntimeException $e) {
                if ($pdo->inTransaction()) {
                  $pdo->rollBack();
                }
                flash_redirect('incoming-packages', $e->getMessage(), 'error');
              } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                  $pdo->rollBack();
                }
                throw $e;
              }
              break;

            case 'customer_custom_package_add':
              $packageName = trim((string) ($_POST['package_name'] ?? ''));
              $eventType = trim((string) ($_POST['event_type'] ?? ''));
              $eventDate = trim((string) ($_POST['event_date'] ?? ''));
              $eventTime = trim((string) ($_POST['event_time'] ?? ''));
              $eventLocation = trim((string) ($_POST['event_location'] ?? ''));
              $locationLatitudeRaw = trim((string) ($_POST['location_latitude'] ?? ''));
              $locationLongitudeRaw = trim((string) ($_POST['location_longitude'] ?? ''));
              $locationAccuracyRaw = trim((string) ($_POST['location_accuracy'] ?? ''));
              $guestCount = max(1, (int) ($_POST['guest_count'] ?? 1));
              $selectedDishesRaw = $_POST['selected_dishes'] ?? [];
              $menuNotes = trim((string) ($_POST['menu_notes'] ?? ''));
              $budgetRange = trim((string) ($_POST['budget_range'] ?? ''));
              $specialInstructions = trim((string) ($_POST['special_instructions'] ?? ''));

              $locationLatitude = is_numeric($locationLatitudeRaw) ? (float) $locationLatitudeRaw : null;
              $locationLongitude = is_numeric($locationLongitudeRaw) ? (float) $locationLongitudeRaw : null;
              $locationAccuracy = is_numeric($locationAccuracyRaw) ? (float) $locationAccuracyRaw : null;

              if ($locationLatitude !== null && ($locationLatitude < -90 || $locationLatitude > 90)) {
                $locationLatitude = null;
              }

              if ($locationLongitude !== null && ($locationLongitude < -180 || $locationLongitude > 180)) {
                $locationLongitude = null;
              }

              if ($locationAccuracy !== null && $locationAccuracy < 0) {
                $locationAccuracy = null;
              }

              if (!is_array($selectedDishesRaw)) {
                $selectedDishesRaw = [];
              }

              if ($packageName === '' || $eventType === '' || $eventDate === '' || $budgetRange === '') {
                flash_redirect('custom-package', 'Package name, event type, event date, and budget are required.', 'error');
              }

              if (strlen($packageName) < 3) {
                flash_redirect('custom-package', 'Package name must be at least 3 characters.', 'error');
              }

              $normalizedDishes = normalize_custom_package_dishes($selectedDishesRaw);
              if (empty($normalizedDishes) && $menuNotes === '') {
                flash_redirect('custom-package', 'Select at least one dish or provide a custom menu request.', 'error');
              }

              $eventTimestamp = strtotime($eventDate);
              if ($eventTimestamp === false) {
                flash_redirect('custom-package', 'Please provide a valid event date.', 'error');
              }

              $locationNotes = [];
              if ($eventLocation !== '') {
                $locationNotes[] = 'Location: ' . $eventLocation;
              }

              if ($locationLatitude !== null && $locationLongitude !== null) {
                $locationNotes[] = 'Coordinates: ' . number_format($locationLatitude, 6, '.', '') . ', ' . number_format($locationLongitude, 6, '.', '');
              }

              if ($locationAccuracy !== null) {
                $locationNotes[] = 'Location accuracy: +/- ' . (string) max(1, (int) round($locationAccuracy)) . ' meters';
              }

              if (!empty($locationNotes)) {
                $locationBlock = implode("\n", $locationNotes);
                $specialInstructions = $specialInstructions !== ''
                  ? ($specialInstructions . "\n\n" . $locationBlock)
                  : $locationBlock;
              }

              $stmt = $pdo->prepare(
                'INSERT INTO custom_package_requests
                 (customer_id, package_name, event_type, event_date, event_time, guest_count, selected_dishes_json, menu_notes, budget_range, special_instructions, status)
                 VALUES
                 (:customer_id, :package_name, :event_type, :event_date, :event_time, :guest_count, :selected_dishes_json, :menu_notes, :budget_range, :special_instructions, \'pending\')'
              );
              $stmt->execute([
                'customer_id' => $currentUserId,
                'package_name' => $packageName,
                'event_type' => $eventType,
                'event_date' => $eventDate,
                'event_time' => $eventTime !== '' ? $eventTime : null,
                'guest_count' => $guestCount,
                'selected_dishes_json' => !empty($normalizedDishes) ? json_encode($normalizedDishes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                'menu_notes' => $menuNotes !== '' ? $menuNotes : null,
                'budget_range' => $budgetRange,
                'special_instructions' => $specialInstructions !== '' ? $specialInstructions : null,
              ]);

              $requestId = (int) $pdo->lastInsertId();

              create_admin_notifications(
                $pdo,
                null,
                'custom-package',
                'New Custom Package Request',
                (string) ($user['full_name'] ?? 'A customer') . ' submitted custom package #' . $requestId . ' (' . $packageName . ').'
              );

              write_audit_log($pdo, $user, 'customer_custom_package_created', 'custom_package_request', $requestId, [
                'package_name' => $packageName,
                'event_type' => $eventType,
                'event_date' => $eventDate,
                'event_location' => $eventLocation,
              ]);

              flash_redirect('custom-package', 'Custom package submitted successfully. Admin will review it soon.');
              break;

              case 'customer_booking_add':
                $packageIdRaw = (string) ($_POST['package_id'] ?? '');
                $packageId = $packageIdRaw === '' ? null : (int) $packageIdRaw;
                $eventDate = (string) ($_POST['event_date'] ?? '');
                $eventTime = trim((string) ($_POST['event_time'] ?? ''));
                $location = trim((string) ($_POST['location'] ?? ''));
                $theme = trim((string) ($_POST['theme'] ?? ''));
                $additionalServices = trim((string) ($_POST['additional_services'] ?? ''));
                $guestCount = max(1, (int) ($_POST['guest_count'] ?? 1));
                $notes = trim((string) ($_POST['notes'] ?? ''));

                if ($eventDate === '' || $location === '') {
                  flash_redirect('book-service', 'Event date and location are required.', 'error');
                }

                if (has_booking_conflict($pdo, $eventDate, $eventTime !== '' ? $eventTime : null, $location)) {
                  flash_redirect('book-service', 'Selected schedule is unavailable. Please pick a different date/time or venue.', 'error');
                }

                $totalAmount = 0.0;
                if ($packageId !== null) {
                  $stmt = $pdo->prepare('SELECT price FROM catering_packages WHERE id=:id AND is_active=1 LIMIT 1');
                  $stmt->execute(['id' => $packageId]);
                  $pkg = $stmt->fetch();
                  if (!$pkg) {
                    flash_redirect('book-service', 'Selected package is not available.', 'error');
                  }
                  $totalAmount = (float) $pkg['price'];
                }

                $stmt = $pdo->prepare(
                  'INSERT INTO bookings (customer_id, package_id, event_date, event_time, location, theme, additional_services, guest_count, total_amount, status, notes)
                   VALUES (:c,:p,:d,:et,:l,:th,:as,:g,:t,\'pending\',:n)'
                );
                $stmt->execute([
                  'c' => $currentUserId,
                  'p' => $packageId,
                  'd' => $eventDate,
                  'et' => $eventTime !== '' ? $eventTime : null,
                  'l' => $location,
                  'th' => $theme !== '' ? $theme : null,
                  'as' => $additionalServices !== '' ? $additionalServices : null,
                  'g' => $guestCount,
                  't' => $totalAmount,
                  'n' => $notes,
                ]);
                $newBookingId = (int) $pdo->lastInsertId();
                $customerName = trim((string) ($user['full_name'] ?? 'A customer'));
                create_admin_notifications(
                  $pdo,
                  $newBookingId,
                  'booking',
                  'New Booking Request',
                  $customerName . ' submitted booking #' . $newBookingId . ' for ' . $eventDate . '.'
                );
                flash_redirect('status-tracking', 'Booking submitted successfully.');
                break;

              case 'customer_booking_update':
                $bookingId = (int) ($_POST['booking_id'] ?? 0);
                $eventDate = (string) ($_POST['event_date'] ?? '');
                $eventTime = trim((string) ($_POST['event_time'] ?? ''));
                $location = trim((string) ($_POST['location'] ?? ''));
                $theme = trim((string) ($_POST['theme'] ?? ''));
                $additionalServices = trim((string) ($_POST['additional_services'] ?? ''));
                $guestCount = max(1, (int) ($_POST['guest_count'] ?? 1));
                $notes = trim((string) ($_POST['notes'] ?? ''));

                $stmt = $pdo->prepare('SELECT status FROM bookings WHERE id=:id AND customer_id=:customer_id LIMIT 1');
                $stmt->execute(['id' => $bookingId, 'customer_id' => $currentUserId]);
                $bookingRow = $stmt->fetch();
                if (!$bookingRow) {
                  flash_redirect('status-tracking', 'Booking not found.', 'error');
                }
                if ((string) $bookingRow['status'] !== 'pending') {
                  flash_redirect('status-tracking', 'Only pending bookings can be edited.', 'error');
                }

                if (has_booking_conflict($pdo, $eventDate, $eventTime !== '' ? $eventTime : null, $location, $bookingId)) {
                  flash_redirect('status-tracking', 'Selected schedule is unavailable. Please pick a different date/time or venue.', 'error');
                }

                $stmt = $pdo->prepare(
                  'UPDATE bookings
                   SET event_date=:d, event_time=:et, location=:l, theme=:th, additional_services=:as, guest_count=:g, notes=:n
                   WHERE id=:id AND customer_id=:customer_id'
                );
                $stmt->execute([
                  'd' => $eventDate,
                  'et' => $eventTime !== '' ? $eventTime : null,
                  'l' => $location,
                  'th' => $theme !== '' ? $theme : null,
                  'as' => $additionalServices !== '' ? $additionalServices : null,
                  'g' => $guestCount,
                  'n' => $notes,
                  'id' => $bookingId,
                  'customer_id' => $currentUserId,
                ]);
                flash_redirect('status-tracking', 'Booking updated.');
                break;

              case 'customer_booking_cancel':
                $bookingId = (int) ($_POST['booking_id'] ?? 0);
                $cancelReason = trim((string) ($_POST['cancel_reason'] ?? ''));
                $cancelReason = preg_replace('/\s+/', ' ', $cancelReason) ?? '';
                if ($bookingId <= 0) {
                  flash_redirect('status-tracking', 'Booking not found.', 'error');
                }

                if (strlen($cancelReason) < 5 || strlen($cancelReason) > 240) {
                  flash_redirect('status-tracking', 'Please provide a cancellation reason between 5 and 240 characters.', 'error');
                }

                try {
                  $pdo->beginTransaction();

                  $stmt = $pdo->prepare('SELECT id, status FROM bookings WHERE id=:id AND customer_id=:customer_id LIMIT 1 FOR UPDATE');
                  $stmt->execute(['id' => $bookingId, 'customer_id' => $currentUserId]);
                  $bookingRow = $stmt->fetch();
                  if (!$bookingRow) {
                    throw new RuntimeException('Booking not found.');
                  }

                  $status = (string) ($bookingRow['status'] ?? '');
                  if (!in_array($status, ['pending', 'approved'], true)) {
                    throw new RuntimeException('Only pending or approved bookings can be canceled.');
                  }

                  $reason = 'Canceled by customer. Paid amount refunded automatically when applicable.';
                  $reasonWithMessage = $reason . ' Cancellation reason: ' . $cancelReason;
                  $stmt = $pdo->prepare(
                    "UPDATE bookings
                     SET status='rejected',
                         notes = CASE
                           WHEN notes IS NULL OR TRIM(notes) = '' THEN :reason_primary
                           ELSE CONCAT(notes, '\n', :reason_append)
                         END
                     WHERE id=:id AND customer_id=:customer_id AND status IN ('pending', 'approved')"
                  );
                  $stmt->execute([
                    'reason_primary' => $reasonWithMessage,
                    'reason_append' => $reasonWithMessage,
                    'id' => $bookingId,
                    'customer_id' => $currentUserId,
                  ]);
                  if ($stmt->rowCount() < 1) {
                    throw new RuntimeException('Unable to cancel booking at this time.');
                  }

                  $stmt = $pdo->prepare("UPDATE payments SET status='failed' WHERE booking_id=:booking_id AND status='pending'");
                  $stmt->execute(['booking_id' => $bookingId]);

                  $refundedAmount = refund_paid_amount_for_booking($pdo, $bookingId, $currentUserId, 'Booking canceled by customer. Reason: ' . $cancelReason);

                  $customerName = trim((string) ($user['full_name'] ?? 'A customer'));
                  create_admin_notifications(
                    $pdo,
                    $bookingId,
                    'booking',
                    'Booking Canceled by Customer',
                    $customerName . ' canceled booking #' . $bookingId . '. Reason: ' . $cancelReason .
                      ($refundedAmount > 0 ? ' Refund: $' . number_format($refundedAmount, 2) . '.' : '')
                  );

                  $pdo->commit();

                  flash_redirect(
                    'status-tracking',
                    $refundedAmount > 0
                      ? 'Booking canceled. Refund of $' . number_format($refundedAmount, 2) . ' has been processed.'
                      : 'Booking canceled.'
                  );
                } catch (RuntimeException $e) {
                  if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                  }
                  flash_redirect('status-tracking', $e->getMessage(), 'error');
                } catch (Throwable $e) {
                  if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                  }
                  throw $e;
                }
                break;

              case 'customer_payment_add':
                $bookingId = (int) ($_POST['booking_id'] ?? 0);
                $mode = (string) ($_POST['amount_mode'] ?? 'custom');
                $customAmount = (float) ($_POST['amount'] ?? 0);
                $paymentType = (string) ($_POST['payment_type'] ?? 'partial');
                $txRef = trim((string) ($_POST['transaction_ref'] ?? ''));
                $paymentToken = (string) ($_POST['payment_submit_token'] ?? '');

                if (!consume_payment_submit_token($paymentToken)) {
                  flash_redirect('payments-online', 'Payment session expired or duplicate submit detected. Please try again.', 'error');
                }

                $allowedModes = ['deposit', 'remaining', 'full', 'custom'];
                if (!in_array($mode, $allowedModes, true)) {
                  $mode = 'custom';
                }

                if ($bookingId <= 0) {
                  flash_redirect('payments-online', 'Booking is required.', 'error');
                }

                try {
                  $pdo->beginTransaction();

                  $stmt = $pdo->prepare('SELECT id, total_amount, status FROM bookings WHERE id=:id AND customer_id=:customer_id LIMIT 1 FOR UPDATE');
                  $stmt->execute(['id' => $bookingId, 'customer_id' => $currentUserId]);
                  $bookingRow = $stmt->fetch();
                  if (!$bookingRow) {
                    throw new RuntimeException('You can only pay for your own bookings.');
                  }

                  if ((string) $bookingRow['status'] === 'rejected') {
                    throw new RuntimeException('Payments are disabled for canceled bookings.');
                  }

                  $stmt = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE booking_id = :booking_id AND status = 'paid'");
                  $stmt->execute(['booking_id' => $bookingId]);
                  $paidAmount = (float) ($stmt->fetchColumn() ?: 0);

                  $bookingTotal = (float) ($bookingRow['total_amount'] ?? 0);
                  $remaining = max(0, round($bookingTotal - $paidAmount, 2));
                  if ($remaining <= 0) {
                    throw new RuntimeException('This booking is already fully paid.');
                  }

                  $amount = resolve_customer_payment_amount($bookingTotal, $paidAmount, $mode, $customAmount);
                  if ($amount <= 0) {
                    if ($mode === 'deposit') {
                      throw new RuntimeException('Required deposit is already fully paid for this booking.');
                    }
                    throw new RuntimeException('Please enter a valid payment amount.');
                  }

                  if ($amount - $remaining > 0.00001) {
                    throw new RuntimeException('Payment exceeds remaining balance.');
                  }

                  if ($mode === 'deposit') {
                    $paymentType = 'deposit';
                  } elseif ($mode === 'full' || abs($amount - $remaining) < 0.00001) {
                    $paymentType = 'full';
                  } elseif (!in_array($paymentType, ['deposit', 'partial', 'full'], true)) {
                    $paymentType = 'partial';
                  }

                  $stmt = $pdo->prepare(
                    'INSERT INTO payments (booking_id, amount, payment_type, status, transaction_ref, paid_at)
                     VALUES (:b,:a,:t,\'paid\',:r,NOW())'
                  );
                  $finalTxRef = $txRef !== '' ? $txRef : ('TXN-' . strtoupper(bin2hex(random_bytes(4))));
                  $stmt->execute([
                    'b' => $bookingId,
                    'a' => $amount,
                    't' => $paymentType,
                    'r' => $finalTxRef,
                  ]);

                  $customerName = trim((string) ($user['full_name'] ?? 'A customer'));
                  create_admin_notifications(
                    $pdo,
                    $bookingId,
                    'payment',
                    'Customer Payment Received',
                    $customerName . ' paid $' . number_format($amount, 2) . ' for booking #' . $bookingId . '. Ref: ' . $finalTxRef
                  );

                  $pdo->commit();
                  $newPaidAmount = round($paidAmount + $amount, 2);
                  write_audit_log($pdo, $user, 'customer_payment_completed', 'payment', (int) $pdo->lastInsertId(), [
                    'booking_id' => $bookingId,
                    'amount' => $amount,
                    'mode' => $mode,
                    'transaction_ref' => $finalTxRef,
                    'balance_after' => max(0, round($bookingTotal - $newPaidAmount, 2)),
                  ]);
                  flash_redirect('payments-online', 'Payment completed successfully. Ref: ' . $finalTxRef);
                } catch (RuntimeException $e) {
                  if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                  }
                  flash_redirect('payments-online', $e->getMessage(), 'error');
                } catch (Throwable $e) {
                  if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                  }
                  throw $e;
                }
                break;

              case 'customer_inquiry_add':
                $subject = trim((string) ($_POST['subject'] ?? ''));
                if ($subject === '') {
                  $subject = 'General Inquiry';
                }

                $category = trim((string) ($_POST['category'] ?? ''));
                $messageText = trim((string) ($_POST['message_text'] ?? ''));
                if ($messageText === '') {
                  flash_redirect('contact-inquiry', 'Message is required.', 'error');
                }

                if (strlen($subject) > 180) {
                  flash_redirect('contact-inquiry', 'Subject is too long (maximum 180 characters).', 'error');
                }

                if (strlen($category) > 60) {
                  flash_redirect('contact-inquiry', 'Category is too long (maximum 60 characters).', 'error');
                }

                $stmt = $pdo->prepare('INSERT INTO customer_inquiries (customer_id, subject, category, priority, message_text, inquiry_status) VALUES (:c,:s,:cat,:p,:m,\'open\')');
                $stmt->execute([
                  'c' => $currentUserId,
                  's' => $subject,
                  'cat' => $category !== '' ? $category : null,
                  'p' => 'normal',
                  'm' => $messageText,
                ]);
                $inquiryId = (int) $pdo->lastInsertId();
                write_audit_log($pdo, $user, 'customer_inquiry_created', 'customer_inquiry', $inquiryId);
                $customerName = trim((string) ($user['full_name'] ?? 'A customer'));
                create_admin_notifications(
                  $pdo,
                  null,
                  'inquiry',
                  'New Customer Inquiry',
                  $customerName . ' sent inquiry #' . $inquiryId . ' (' . $subject . ').'
                );
                flash_redirect('contact-inquiry', 'Inquiry sent to admin.');
                break;

              case 'customer_inquiry_delete':
                $inquiryId = (int) ($_POST['inquiry_id'] ?? 0);
                if ($inquiryId <= 0) {
                  flash_redirect($role === 'admin' ? 'inquiries' : 'contact-inquiry', 'Invalid inquiry selected.', 'error');
                }

                if ($role === 'admin') {
                  $stmt = $pdo->prepare('DELETE FROM customer_inquiries WHERE id = :id');
                  $stmt->execute(['id' => $inquiryId]);
                  write_audit_log($pdo, $user, 'customer_inquiry_deleted', 'customer_inquiry', $inquiryId);
                  flash_redirect('inquiries', 'Inquiry removed.');
                }

                if ($role === 'customer') {
                  $stmt = $pdo->prepare('DELETE FROM customer_inquiries WHERE id = :id AND customer_id = :customer_id');
                  $stmt->execute(['id' => $inquiryId, 'customer_id' => $currentUserId]);
                  if ($stmt->rowCount() < 1) {
                    flash_redirect('contact-inquiry', 'You can only remove your own inquiries.', 'error');
                  }

                  write_audit_log($pdo, $user, 'customer_inquiry_deleted', 'customer_inquiry', $inquiryId);
                  flash_redirect('contact-inquiry', 'Inquiry removed.');
                }

                flash_redirect('overview', 'Unauthorized action.', 'error');
                break;

              case 'customer_feedback_add':
                $bookingId = (int) ($_POST['booking_id'] ?? 0);
                $rating = max(1, min(5, (int) ($_POST['rating'] ?? 5)));
                $comments = trim((string) ($_POST['comments'] ?? ''));

                if ($bookingId <= 0) {
                  $stmt = $pdo->prepare(
                    "SELECT b.id
                     FROM bookings b
                     LEFT JOIN feedback f ON f.booking_id = b.id AND f.customer_id = :feedback_customer_id
                     WHERE b.customer_id = :booking_customer_id
                       AND b.status IN ('completed', 'approved')
                       AND f.id IS NULL
                     ORDER BY FIELD(b.status, 'completed', 'approved'), b.event_date DESC, b.id DESC
                     LIMIT 1"
                  );
                  $stmt->execute([
                    'feedback_customer_id' => $currentUserId,
                    'booking_customer_id' => $currentUserId,
                  ]);
                  $autoBooking = $stmt->fetch();
                  $bookingId = (int) ($autoBooking['id'] ?? 0);
                }

                if ($bookingId <= 0) {
                  flash_redirect('feedback-ratings', 'No eligible booking available for feedback.', 'error');
                }

                $stmt = $pdo->prepare('SELECT id, status FROM bookings WHERE id=:id AND customer_id=:customer_id LIMIT 1');
                $stmt->execute(['id' => $bookingId, 'customer_id' => $currentUserId]);
                $bookingRow = $stmt->fetch();
                if (!$bookingRow) {
                  flash_redirect('feedback-ratings', 'Booking not found.', 'error');
                }
                if (!in_array((string) $bookingRow['status'], ['completed', 'approved'], true)) {
                  flash_redirect('feedback-ratings', 'Feedback can only be submitted for approved or completed bookings.', 'error');
                }

                $stmt = $pdo->prepare('SELECT id FROM feedback WHERE booking_id=:booking_id AND customer_id=:customer_id LIMIT 1');
                $stmt->execute(['booking_id' => $bookingId, 'customer_id' => $currentUserId]);
                if ($stmt->fetch()) {
                  flash_redirect('feedback-ratings', 'Feedback already submitted for this booking.', 'error');
                }

                $stmt = $pdo->prepare('INSERT INTO feedback (booking_id, customer_id, rating, comments) VALUES (:b,:c,:r,:m)');
                $stmt->execute(['b' => $bookingId, 'c' => $currentUserId, 'r' => $rating, 'm' => $comments !== '' ? $comments : null]);
                flash_redirect('feedback-ratings', 'Thank you for your feedback.');
                break;

              case 'inquiry_resolve':
                $id = (int) ($_POST['inquiry_id'] ?? 0);
                $stmt = $pdo->prepare("UPDATE customer_inquiries SET inquiry_status='resolved', resolved_at=NOW(), resolved_by=:resolved_by WHERE id=:id");
                $stmt->execute(['id' => $id, 'resolved_by' => $currentUserId]);
                write_audit_log($pdo, $user, 'inquiry_resolved', 'customer_inquiry', $id);
                flash_redirect('inquiries', 'Inquiry marked as resolved.');
                break;

              case 'inquiry_reply':
                $id = (int) ($_POST['inquiry_id'] ?? 0);
                $replyText = trim((string) ($_POST['admin_reply'] ?? ''));
                if ($replyText === '') {
                    flash_redirect('inquiries', 'Reply message is required.', 'error');
                }
                $stmt = $pdo->prepare(
                    "UPDATE customer_inquiries
                     SET admin_reply=:reply, replied_at=NOW(), inquiry_status='resolved', resolved_at=NOW(), resolved_by=:resolved_by
                     WHERE id=:id"
                );
                $stmt->execute(['reply' => $replyText, 'resolved_by' => $currentUserId, 'id' => $id]);
                write_audit_log($pdo, $user, 'inquiry_replied', 'customer_inquiry', $id);
                flash_redirect('inquiries', 'Reply sent and inquiry resolved.');
                break;

              case 'inquiry_thread_delete':
                $customerId = (int) ($_POST['customer_id'] ?? 0);
                if ($customerId <= 0) {
                  flash_redirect('inquiries', 'Invalid inquiry thread selected.', 'error');
                }

                $stmt = $pdo->prepare('DELETE FROM customer_inquiries WHERE customer_id = :customer_id');
                $stmt->execute(['customer_id' => $customerId]);
                write_audit_log($pdo, $user, 'inquiry_thread_deleted', 'customer_inquiry_thread', $customerId, [
                  'deleted_entries' => (int) $stmt->rowCount(),
                ]);
                flash_redirect('inquiries', 'Inquiry thread deleted.');
                break;

              case 'staff_issue_resolve':
                $id = (int) ($_POST['issue_id'] ?? 0);
                $stmt = $pdo->prepare("UPDATE staff_issue_reports SET issue_status='resolved', resolved_at=NOW(), resolved_by=:resolved_by WHERE id=:id");
                $stmt->execute(['id' => $id, 'resolved_by' => $currentUserId]);
                write_audit_log($pdo, $user, 'staff_issue_resolved', 'staff_issue', $id);
                flash_redirect('staff-issues', 'Issue marked as resolved.');
                break;

            default:
                flash_redirect($selectedFeature, 'Unknown action.', 'error');
        }
        } catch (Throwable $e) {
          error_log('Dashboard action failed [' . $action . '][trace=' . $requestTraceId . ']: ' . $e->getMessage());
          flash_redirect($selectedFeature, 'Action failed. Please try again. Ref: ' . $requestTraceId, 'error');
    }
}

$flash = $_SESSION['dashboard_flash'] ?? null;
unset($_SESSION['dashboard_flash']);

$overview = [
    'total_bookings' => 0,
    'total_customers' => 0,
    'total_revenue' => 0.0,
    'upcoming_events' => 0,
];

if ($role === 'admin') {
    $overview = [
        'total_bookings' => (int) ($pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn() ?: 0),
    'total_customers' => (int) ($pdo->query("SELECT COUNT(*) FROM users WHERE role='customer' AND email NOT IN ('customer@perpek.local', 'staff@perpek.local', 'admin@perpek.local')")->fetchColumn() ?: 0),
        'total_revenue' => (float) ($pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='paid'")->fetchColumn() ?: 0),
        'upcoming_events' => (int) ($pdo->query("SELECT COUNT(*) FROM bookings WHERE event_date >= CURDATE() AND status IN ('pending','approved')")->fetchColumn() ?: 0),
    ];
} elseif ($role === 'staff') {
  $overview = [
    'total_bookings' => 0,
    'total_customers' => 0,
    'total_revenue' => 0.0,
    'upcoming_events' => 0,
  ];

  $stmt = $pdo->prepare('SELECT COUNT(*) FROM booking_staff WHERE staff_id = :staff_id');
  $stmt->execute(['staff_id' => $currentUserId]);
  $overview['total_bookings'] = (int) ($stmt->fetchColumn() ?: 0);

  $stmt = $pdo->prepare(
    "SELECT COUNT(*)
     FROM booking_staff bs
     JOIN bookings b ON b.id = bs.booking_id
     WHERE bs.staff_id = :staff_id AND b.event_date >= CURDATE()"
  );
  $stmt->execute(['staff_id' => $currentUserId]);
  $overview['upcoming_events'] = (int) ($stmt->fetchColumn() ?: 0);

  $stmt = $pdo->prepare("SELECT COUNT(*) FROM booking_staff WHERE staff_id = :staff_id AND progress_status = 'completed'");
  $stmt->execute(['staff_id' => $currentUserId]);
  $overview['total_customers'] = (int) ($stmt->fetchColumn() ?: 0);

  $stmt = $pdo->prepare("SELECT COUNT(*) FROM staff_issue_reports WHERE staff_id = :staff_id AND issue_status = 'open'");
  $stmt->execute(['staff_id' => $currentUserId]);
  $overview['total_revenue'] = (float) ($stmt->fetchColumn() ?: 0);
} elseif ($role === 'customer') {
  $stmt = $pdo->prepare('SELECT COUNT(*) FROM bookings WHERE customer_id = :customer_id');
  $stmt->execute(['customer_id' => $currentUserId]);
  $overview['total_bookings'] = (int) ($stmt->fetchColumn() ?: 0);

  $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE customer_id = :customer_id AND status = 'completed'");
  $stmt->execute(['customer_id' => $currentUserId]);
  $overview['total_customers'] = (int) ($stmt->fetchColumn() ?: 0);

  $stmt = $pdo->prepare(
      "SELECT COALESCE(SUM(amount),0)
       FROM payments p
       JOIN bookings b ON b.id = p.booking_id
       WHERE b.customer_id = :customer_id AND p.status = 'paid'"
  );
  $stmt->execute(['customer_id' => $currentUserId]);
  $overview['total_revenue'] = (float) ($stmt->fetchColumn() ?: 0);

  $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE customer_id = :customer_id AND status IN ('pending','approved') AND event_date >= CURDATE()");
  $stmt->execute(['customer_id' => $currentUserId]);
  $overview['upcoming_events'] = (int) ($stmt->fetchColumn() ?: 0);
}

$todayEvents = [];
if ($role === 'admin') {
  $stmt = $pdo->query(
    "SELECT b.id, b.event_date, b.event_time, b.location, b.status, u.full_name AS customer_name
     FROM bookings b
     JOIN users u ON u.id = b.customer_id
     WHERE b.event_date = CURDATE()
     ORDER BY b.event_time ASC, b.id ASC"
  );
  $todayEvents = $stmt->fetchAll();
} elseif ($role === 'staff') {
  $stmt = $pdo->prepare(
    "SELECT b.id, b.event_date, b.event_time, b.location, b.status, u.full_name AS customer_name
     FROM booking_staff bs
     JOIN bookings b ON b.id = bs.booking_id
     JOIN users u ON u.id = b.customer_id
     WHERE bs.staff_id = :staff_id AND b.event_date = CURDATE()
     ORDER BY b.event_time ASC, b.id ASC"
  );
  $stmt->execute(['staff_id' => $currentUserId]);
  $todayEvents = $stmt->fetchAll();
} elseif ($role === 'customer') {
  $stmt = $pdo->prepare(
    "SELECT b.id, b.event_date, b.event_time, b.location, b.status, u.full_name AS customer_name
     FROM bookings b
     JOIN users u ON u.id = b.customer_id
     WHERE b.customer_id = :customer_id AND b.event_date = CURDATE()
     ORDER BY b.event_time ASC, b.id ASC"
  );
  $stmt->execute(['customer_id' => $currentUserId]);
  $todayEvents = $stmt->fetchAll();
}

$recentNotifications = [];
if (in_array($role, ['admin', 'staff', 'customer'], true)) {
  $notificationParams = ['user_id' => $currentUserId];
  $notificationQuery =
    "SELECT id, booking_id, notification_type, title, message_text, is_read, created_at
     FROM notifications
     WHERE user_id = :user_id";

  if ($role === 'admin') {
    $notificationQuery .= ' OR user_id IS NULL';
  }

  $notificationQuery .= ' ORDER BY id DESC LIMIT 12';
  $stmt = $pdo->prepare($notificationQuery);
  $stmt->execute($notificationParams);
  $recentNotifications = $stmt->fetchAll();
}

$unreadReminderCount = 0;
foreach ($recentNotifications as $notificationRow) {
  if ((int) ($notificationRow['is_read'] ?? 0) === 0) {
    $unreadReminderCount++;
  }
}

$customPackageEventTypes = ['Birthday', 'Wedding', 'Corporate', 'Debut', 'Anniversary', 'Baptism', 'Other'];
$customPackageBudgetRanges = ['Below $500', '$500 - $1,000', '$1,000 - $2,500', '$2,500 - $5,000', 'Above $5,000'];
$customPackageDishCatalog = custom_package_dish_catalog();

$customers = $role === 'admin' ? $pdo->query("SELECT id, full_name, email, is_active, created_at FROM users WHERE role='customer' AND email NOT IN ('customer@perpek.local', 'staff@perpek.local', 'admin@perpek.local') ORDER BY id DESC")->fetchAll() : [];
$customerStats = [
  'total' => count($customers),
  'active' => 0,
  'inactive' => 0,
  'recent' => 0,
];

if ($role === 'admin') {
  $recentThreshold = strtotime('-30 days');
  foreach ($customers as $customerRow) {
    if ((int) ($customerRow['is_active'] ?? 0) === 1) {
      $customerStats['active']++;
    } else {
      $customerStats['inactive']++;
    }

    $createdAt = strtotime((string) ($customerRow['created_at'] ?? '')) ?: 0;
    if ($createdAt >= $recentThreshold) {
      $customerStats['recent']++;
    }
  }
}

$packages = $role === 'admin'
    ? $pdo->query('SELECT * FROM catering_packages ORDER BY id DESC')->fetchAll()
    : ($role === 'customer' ? $pdo->query('SELECT * FROM catering_packages WHERE is_active=1 ORDER BY package_name ASC')->fetchAll() : []);
$staffUsers = $role === 'admin' ? $pdo->query("SELECT id, full_name, email FROM users WHERE role='staff' AND is_active=1 AND email NOT IN ('customer@perpek.local', 'staff@perpek.local', 'admin@perpek.local') ORDER BY full_name ASC")->fetchAll() : [];
$staffAccounts = $role === 'admin' ? $pdo->query("SELECT id, full_name, email, is_active, created_at FROM users WHERE role='staff' AND email NOT IN ('customer@perpek.local', 'staff@perpek.local', 'admin@perpek.local') ORDER BY id DESC")->fetchAll() : [];

$bookings = $role === 'admin' ? $pdo->query(
  "SELECT b.id, b.customer_id, b.package_id, b.event_date, b.event_time, b.location, b.theme, b.additional_services, b.guest_count, b.total_amount, b.status, b.notes,
            u.full_name AS customer_name,
            cp.package_name
     FROM bookings b
     JOIN users u ON u.id = b.customer_id
     LEFT JOIN catering_packages cp ON cp.id = b.package_id
     ORDER BY b.event_date DESC, b.id DESC"
)->fetchAll() : [];

$assignments = $role === 'admin' ? $pdo->query(
  "SELECT bs.id, bs.booking_id, bs.staff_id, bs.progress_status, bs.assigned_at,
            u.full_name AS staff_name,
            b.event_date,
            c.full_name AS customer_name
     FROM booking_staff bs
     JOIN users u ON u.id = bs.staff_id
     JOIN bookings b ON b.id = bs.booking_id
     JOIN users c ON c.id = b.customer_id
     ORDER BY bs.id DESC"
)->fetchAll() : [];

$payments = $role === 'admin' ? $pdo->query(
    "SELECT p.*, b.event_date, u.full_name AS customer_name
     FROM payments p
     JOIN bookings b ON b.id = p.booking_id
     JOIN users u ON u.id = b.customer_id
     ORDER BY p.id DESC"
)->fetchAll() : [];

$inventory = $role === 'admin' ? $pdo->query('SELECT * FROM inventory_items ORDER BY item_name ASC')->fetchAll() : [];

$lowStockItems = $role === 'admin' ? $pdo->query(
  'SELECT id, item_name, category, quantity, unit, low_stock_threshold
   FROM inventory_items
   WHERE quantity <= low_stock_threshold
   ORDER BY quantity ASC, item_name ASC'
)->fetchAll() : [];

$inventoryMovements = $role === 'admin' ? $pdo->query(
  "SELECT im.id, im.inventory_item_id, im.actor_user_id, im.movement_type, im.quantity_change, im.quantity_before, im.quantity_after, im.movement_note, im.created_at,
          ii.item_name,
          au.full_name AS actor_name
   FROM inventory_movements im
   LEFT JOIN inventory_items ii ON ii.id = im.inventory_item_id
   LEFT JOIN users au ON au.id = im.actor_user_id
   ORDER BY im.id DESC
   LIMIT 200"
)->fetchAll() : [];

$feedbackRows = $role === 'admin' ? $pdo->query(
  "SELECT f.id, f.booking_id, f.customer_id, f.rating, f.comments, f.created_at,
      cu.full_name AS customer_name,
      b.event_date
     FROM feedback f
     JOIN users cu ON cu.id = f.customer_id
     JOIN bookings b ON b.id = f.booking_id
   ORDER BY f.created_at DESC, f.id DESC"
)->fetchAll() : [];

$reportStatus = $role === 'admin' ? $pdo->query(
    "SELECT status, COUNT(*) AS total FROM bookings GROUP BY status ORDER BY status"
)->fetchAll() : [];

$reportRevenue = $role === 'admin' ? $pdo->query(
    "SELECT DATE_FORMAT(COALESCE(p.paid_at, p.created_at), '%Y-%m') AS month_key,
            COALESCE(SUM(CASE WHEN p.status='paid' THEN p.amount ELSE 0 END),0) AS revenue
     FROM payments p
     GROUP BY month_key
     ORDER BY month_key DESC
     LIMIT 6"
)->fetchAll() : [];

$reportTopCustomers = $role === 'admin' ? $pdo->query(
    "SELECT u.full_name, COUNT(*) AS bookings_count, COALESCE(SUM(b.total_amount),0) AS booking_value
     FROM bookings b
     JOIN users u ON u.id = b.customer_id
     GROUP BY u.id, u.full_name
     ORDER BY bookings_count DESC, booking_value DESC
     LIMIT 5"
)->fetchAll() : [];

$adminInquiries = $role === 'admin' ? $pdo->query(
  "SELECT ci.id, ci.subject, ci.category, ci.priority, ci.message_text, ci.admin_reply, ci.inquiry_status, ci.created_at, ci.resolved_at, ci.replied_at,
       u.id AS customer_id, u.full_name AS customer_name, u.email AS customer_email,
       ru.full_name AS resolved_by_name
   FROM customer_inquiries ci
   JOIN users u ON u.id = ci.customer_id
     LEFT JOIN users ru ON ru.id = ci.resolved_by
   ORDER BY ci.id DESC"
)->fetchAll() : [];

$incomingCustomPackages = $role === 'admin' ? $pdo->query(
  "SELECT cpr.id, cpr.customer_id, cpr.package_name, cpr.event_type, cpr.event_date, cpr.event_time, cpr.guest_count,
       cpr.selected_dishes_json, cpr.menu_notes, cpr.budget_range, cpr.special_instructions,
       cpr.admin_adjustments, cpr.approved_price, cpr.status, cpr.rejection_reason,
       cpr.reviewed_at, cpr.created_at, cpr.converted_booking_id,
    b.status AS booking_status, b.total_amount AS booking_total_amount, b.notes AS booking_notes,
       COALESCE(pay.paid_amount, 0) AS booking_paid_amount,
    COALESCE(stf.assigned_staff_names, '') AS assigned_staff_names,
    COALESCE(stf.assigned_staff_count, 0) AS assigned_staff_count,
       cu.full_name AS customer_name,
       ru.full_name AS reviewed_by_name
  FROM custom_package_requests cpr
  JOIN users cu ON cu.id = cpr.customer_id
  LEFT JOIN bookings b ON b.id = cpr.converted_booking_id
  LEFT JOIN (
    SELECT booking_id, COALESCE(SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END), 0) AS paid_amount
    FROM payments
    GROUP BY booking_id
  ) pay ON pay.booking_id = cpr.converted_booking_id
  LEFT JOIN (
    SELECT bs.booking_id,
           COUNT(DISTINCT bs.staff_id) AS assigned_staff_count,
           GROUP_CONCAT(DISTINCT u.full_name ORDER BY u.full_name SEPARATOR ', ') AS assigned_staff_names
    FROM booking_staff bs
    JOIN users u ON u.id = bs.staff_id
    GROUP BY bs.booking_id
  ) stf ON stf.booking_id = cpr.converted_booking_id
  LEFT JOIN users ru ON ru.id = cpr.reviewed_by
  ORDER BY FIELD(cpr.status, 'pending', 'approved', 'rejected'), cpr.created_at DESC"
)->fetchAll() : [];

$adminCoordinationLogs = $role === 'admin' ? $pdo->query(
  "SELECT scm.id, scm.booking_id, scm.staff_id, scm.customer_id, scm.message_text,
          scm.attachment_path, scm.attachment_name, scm.attachment_mime, scm.attachment_size,
          scm.created_at,
      b.event_date, b.status AS booking_status,
      su.full_name AS staff_name,
      cu.full_name AS customer_name
   FROM staff_customer_messages scm
   JOIN bookings b ON b.id = scm.booking_id
   JOIN users su ON su.id = scm.staff_id
   JOIN users cu ON cu.id = scm.customer_id
   ORDER BY scm.booking_id DESC, scm.id ASC
   LIMIT 300"
)->fetchAll() : [];

$adminChatThreads = [];
foreach ($adminCoordinationLogs as $log) {
  $parsedMessage = parse_coordination_message((string) ($log['message_text'] ?? ''));
  $log['sender_role'] = $parsedMessage['sender_role'];
  $log['message_body'] = $parsedMessage['message_body'];
  $bookingId = (int) ($log['booking_id'] ?? 0);
  if ($bookingId <= 0) {
    continue;
  }

  if (!isset($adminChatThreads[$bookingId])) {
    $adminChatThreads[$bookingId] = [
      'booking_id' => $bookingId,
      'staff_id' => (int) ($log['staff_id'] ?? 0),
      'customer_id' => (int) ($log['customer_id'] ?? 0),
      'event_date' => (string) ($log['event_date'] ?? ''),
      'booking_status' => (string) ($log['booking_status'] ?? ''),
      'customer_name' => (string) ($log['customer_name'] ?? 'Customer'),
      'staff_name' => (string) ($log['staff_name'] ?? 'Staff'),
      'messages' => [],
    ];
  }

  $adminChatThreads[$bookingId]['messages'][] = $log;
}

$adminIssueReports = $role === 'admin' ? $pdo->query(
  "SELECT sir.id, sir.booking_id, sir.issue_details, sir.issue_status, sir.created_at, sir.resolved_at,
      su.full_name AS staff_name,
       cu.full_name AS customer_name,
       ru.full_name AS resolved_by_name
   FROM staff_issue_reports sir
   JOIN users su ON su.id = sir.staff_id
   JOIN bookings b ON b.id = sir.booking_id
   JOIN users cu ON cu.id = b.customer_id
     LEFT JOIN users ru ON ru.id = sir.resolved_by
   ORDER BY sir.id DESC"
)->fetchAll() : [];

$adminAuditLogs = $role === 'admin' ? $pdo->query(
  "SELECT al.id, al.user_id, al.user_role, al.action_name, al.entity_name, al.entity_id, al.meta_json, al.created_at,
      u.full_name AS actor_name, u.email AS actor_email
   FROM audit_logs al
   LEFT JOIN users u ON u.id = al.user_id
   ORDER BY al.id DESC
   LIMIT 250"
)->fetchAll() : [];

$staffAssignments = $role === 'staff' ? $pdo->prepare(
  "SELECT bs.id AS assignment_id, bs.progress_status, bs.assigned_at,
  b.id AS booking_id, b.event_date, b.event_time, b.location, b.guest_count, b.additional_services, b.notes, b.status,
      cp.package_name,
      cu.full_name AS customer_name, cu.email AS customer_email
   FROM booking_staff bs
   JOIN bookings b ON b.id = bs.booking_id
   JOIN users cu ON cu.id = b.customer_id
   LEFT JOIN catering_packages cp ON cp.id = b.package_id
   WHERE bs.staff_id = :staff_id
   ORDER BY b.event_date DESC, b.id DESC"
) : null;

$staffAssignedEvents = [];
if ($staffAssignments) {
  $staffAssignments->execute(['staff_id' => $currentUserId]);
  $staffAssignedEvents = $staffAssignments->fetchAll();
}

$inventory = $role === 'staff'
  ? $pdo->query('SELECT * FROM inventory_items ORDER BY item_name ASC')->fetchAll()
  : $inventory;

$staffMessages = $role === 'staff' ? $pdo->prepare(
  "SELECT scm.id, scm.booking_id, scm.staff_id, scm.customer_id, scm.message_text,
          scm.attachment_path, scm.attachment_name, scm.attachment_mime, scm.attachment_size,
          scm.created_at,
    b.event_date,
    su.full_name AS staff_name,
    cu.full_name AS customer_name
   FROM staff_customer_messages scm
  JOIN bookings b ON b.id = scm.booking_id
  JOIN users su ON su.id = scm.staff_id
   JOIN users cu ON cu.id = scm.customer_id
   WHERE scm.staff_id = :staff_id
  ORDER BY scm.booking_id DESC, scm.id ASC"
) : null;

$staffCoordinationLogs = [];
if ($staffMessages) {
  $staffMessages->execute(['staff_id' => $currentUserId]);
  $staffCoordinationLogs = $staffMessages->fetchAll();
}

$staffChatThreads = [];
foreach ($staffCoordinationLogs as $log) {
  $parsedMessage = parse_coordination_message((string) ($log['message_text'] ?? ''));
  $log['sender_role'] = $parsedMessage['sender_role'];
  $log['message_body'] = $parsedMessage['message_body'];
  $bookingId = (int) ($log['booking_id'] ?? 0);
  if ($bookingId <= 0) {
    continue;
  }

  if (!isset($staffChatThreads[$bookingId])) {
    $staffChatThreads[$bookingId] = [
      'booking_id' => $bookingId,
      'staff_id' => (int) ($log['staff_id'] ?? 0),
      'customer_id' => (int) ($log['customer_id'] ?? 0),
      'event_date' => (string) ($log['event_date'] ?? ''),
      'customer_name' => (string) ($log['customer_name'] ?? 'Customer'),
      'staff_name' => (string) ($log['staff_name'] ?? 'Staff'),
      'messages' => [],
    ];
  }

  $staffChatThreads[$bookingId]['messages'][] = $log;
}

$staffIssuesStmt = $role === 'staff' ? $pdo->prepare(
  "SELECT sir.id, sir.booking_id, sir.issue_details, sir.issue_status, sir.created_at,
      cu.full_name AS customer_name
   FROM staff_issue_reports sir
   JOIN bookings b ON b.id = sir.booking_id
   JOIN users cu ON cu.id = b.customer_id
   WHERE sir.staff_id = :staff_id
   ORDER BY sir.id DESC"
) : null;

$staffIssueLogs = [];
if ($staffIssuesStmt) {
  $staffIssuesStmt->execute(['staff_id' => $currentUserId]);
  $staffIssueLogs = $staffIssuesStmt->fetchAll();
}

$staffCustomPackagesStmt = $role === 'staff' ? $pdo->prepare(
  "SELECT cpr.id, cpr.package_name, cpr.event_type, cpr.event_date, cpr.event_time, cpr.guest_count,
          cpr.selected_dishes_json, cpr.menu_notes, cpr.special_instructions, cpr.admin_adjustments,
          cpr.approved_price, cpr.status, cpr.reviewed_at, cpr.converted_booking_id,
          b.location,
          cu.full_name AS customer_name
   FROM custom_package_requests cpr
   JOIN bookings b ON b.id = cpr.converted_booking_id
   JOIN booking_staff bs ON bs.booking_id = b.id
   JOIN users cu ON cu.id = cpr.customer_id
   WHERE bs.staff_id = :staff_id
     AND cpr.status = 'approved'
   ORDER BY cpr.event_date DESC, cpr.id DESC"
) : null;

$staffCustomPackages = [];
if ($staffCustomPackagesStmt) {
  $staffCustomPackagesStmt->execute(['staff_id' => $currentUserId]);
  $staffCustomPackages = $staffCustomPackagesStmt->fetchAll();
}

$customerBookings = $role === 'customer' ? $pdo->prepare(
  "SELECT b.id, b.event_date, b.event_time, b.location, b.theme, b.additional_services, b.guest_count, b.total_amount, b.status, b.notes, b.created_at,
      cp.package_name
   FROM bookings b
   LEFT JOIN catering_packages cp ON cp.id = b.package_id
   WHERE b.customer_id = :customer_id
   ORDER BY b.event_date DESC, b.id DESC"
) : null;

$customerBookingRows = [];
if ($customerBookings) {
  $customerBookings->execute(['customer_id' => $currentUserId]);
  $customerBookingRows = $customerBookings->fetchAll();
}

$customerCustomPackagesStmt = $role === 'customer' ? $pdo->prepare(
  "SELECT cpr.id, cpr.package_name, cpr.event_type, cpr.event_date, cpr.event_time, cpr.guest_count,
          cpr.selected_dishes_json, cpr.menu_notes, cpr.budget_range, cpr.special_instructions,
          cpr.admin_adjustments, cpr.approved_price, cpr.status, cpr.rejection_reason,
          cpr.reviewed_at, cpr.created_at, cpr.converted_booking_id,
          b.status AS booking_status, b.total_amount AS booking_total_amount,
          COALESCE(pay.paid_amount, 0) AS booking_paid_amount,
          ru.full_name AS reviewed_by_name
   FROM custom_package_requests cpr
   LEFT JOIN bookings b ON b.id = cpr.converted_booking_id
   LEFT JOIN (
     SELECT booking_id, COALESCE(SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END), 0) AS paid_amount
     FROM payments
     GROUP BY booking_id
   ) pay ON pay.booking_id = cpr.converted_booking_id
   LEFT JOIN users ru ON ru.id = cpr.reviewed_by
   WHERE cpr.customer_id = :customer_id
   ORDER BY cpr.created_at DESC"
) : null;

$customerCustomPackages = [];
if ($customerCustomPackagesStmt) {
  $customerCustomPackagesStmt->execute(['customer_id' => $currentUserId]);
  $customerCustomPackages = $customerCustomPackagesStmt->fetchAll();
}

$customerPaidByBooking = [];
if ($role === 'customer') {
  $customerPaidSummaryStmt = $pdo->prepare(
    "SELECT p.booking_id, COALESCE(SUM(p.amount), 0) AS total_paid
     FROM payments p
     JOIN bookings b ON b.id = p.booking_id
     WHERE b.customer_id = :customer_id AND p.status = 'paid'
     GROUP BY p.booking_id"
  );
  $customerPaidSummaryStmt->execute(['customer_id' => $currentUserId]);
  foreach ($customerPaidSummaryStmt->fetchAll() as $row) {
    $customerPaidByBooking[(int) $row['booking_id']] = (float) $row['total_paid'];
  }
}

$customerBookingPaymentSummary = [];
if ($role === 'customer') {
  foreach ($customerBookingRows as $bookingRow) {
    $bookingId = (int) $bookingRow['id'];
    $totalAmount = (float) ($bookingRow['total_amount'] ?? 0);
    $paidAmount = (float) ($customerPaidByBooking[$bookingId] ?? 0);
    $remainingAmount = max(0, round($totalAmount - $paidAmount, 2));
    $requiredDeposit = get_required_deposit_amount($totalAmount);
    $depositDue = max(0, round($requiredDeposit - $paidAmount, 2));

    $customerBookingPaymentSummary[$bookingId] = [
      'total' => $totalAmount,
      'paid' => $paidAmount,
      'remaining' => $remainingAmount,
      'required_deposit' => $requiredDeposit,
      'deposit_due' => min($depositDue, $remainingAmount),
    ];
  }
}

$customerPaymentsStmt = $role === 'customer' ? $pdo->prepare(
  "SELECT p.id, p.booking_id, p.amount, p.payment_type, p.status, p.transaction_ref, p.paid_at, p.created_at
   FROM payments p
   JOIN bookings b ON b.id = p.booking_id
   WHERE b.customer_id = :customer_id
   ORDER BY p.id DESC"
) : null;

$customerPayments = [];
if ($customerPaymentsStmt) {
  $customerPaymentsStmt->execute(['customer_id' => $currentUserId]);
  $customerPayments = $customerPaymentsStmt->fetchAll();
}

$customerInquiriesStmt = $role === 'customer' ? $pdo->prepare(
  "SELECT id, subject, category, priority, message_text, admin_reply, inquiry_status, created_at, replied_at, resolved_at
   FROM customer_inquiries
   WHERE customer_id = :customer_id
   ORDER BY id DESC"
) : null;

$customerInquiries = [];
if ($customerInquiriesStmt) {
  $customerInquiriesStmt->execute(['customer_id' => $currentUserId]);
  $customerInquiries = $customerInquiriesStmt->fetchAll();
}

$customerCoordinationStmt = $role === 'customer' ? $pdo->prepare(
  "SELECT scm.id, scm.booking_id, scm.staff_id, scm.customer_id, scm.message_text,
          scm.attachment_path, scm.attachment_name, scm.attachment_mime, scm.attachment_size,
          scm.created_at,
    b.event_date,
    su.full_name AS staff_name,
    cu.full_name AS customer_name
   FROM staff_customer_messages scm
  JOIN bookings b ON b.id = scm.booking_id
   JOIN users su ON su.id = scm.staff_id
  JOIN users cu ON cu.id = scm.customer_id
   WHERE scm.customer_id = :customer_id
  ORDER BY scm.booking_id DESC, scm.id ASC"
) : null;

$customerCoordinationLogs = [];
if ($customerCoordinationStmt) {
  $customerCoordinationStmt->execute(['customer_id' => $currentUserId]);
  $customerCoordinationLogs = $customerCoordinationStmt->fetchAll();
}

$customerChatThreads = [];
foreach ($customerCoordinationLogs as $log) {
  $parsedMessage = parse_coordination_message((string) ($log['message_text'] ?? ''));
  $log['sender_role'] = $parsedMessage['sender_role'];
  $log['message_body'] = $parsedMessage['message_body'];
  $bookingId = (int) ($log['booking_id'] ?? 0);
  if ($bookingId <= 0) {
    continue;
  }

  if (!isset($customerChatThreads[$bookingId])) {
    $customerChatThreads[$bookingId] = [
      'booking_id' => $bookingId,
      'staff_id' => (int) ($log['staff_id'] ?? 0),
      'customer_id' => (int) ($log['customer_id'] ?? 0),
      'event_date' => (string) ($log['event_date'] ?? ''),
      'customer_name' => (string) ($log['customer_name'] ?? 'Customer'),
      'staff_name' => (string) ($log['staff_name'] ?? 'Staff'),
      'messages' => [],
    ];
  }

  $customerChatThreads[$bookingId]['messages'][] = $log;
}

$customerAssignedStaffStmt = $role === 'customer' ? $pdo->prepare(
  "SELECT bs.booking_id, bs.staff_id, b.event_date,
      su.full_name AS staff_name
   FROM booking_staff bs
   JOIN bookings b ON b.id = bs.booking_id
   JOIN users su ON su.id = bs.staff_id
   WHERE b.customer_id = :customer_id
   ORDER BY b.event_date DESC, bs.id DESC"
) : null;

$customerAssignedStaff = [];
if ($customerAssignedStaffStmt) {
  $customerAssignedStaffStmt->execute(['customer_id' => $currentUserId]);
  $customerAssignedStaff = $customerAssignedStaffStmt->fetchAll();
}

$customerFeedbackRows = $role === 'customer' ? $pdo->prepare(
  "SELECT f.id, f.booking_id, f.rating, f.comments, f.created_at
   FROM feedback f
   WHERE f.customer_id = :customer_id
   ORDER BY f.id DESC"
) : null;

$customerFeedback = [];
if ($customerFeedbackRows) {
  $customerFeedbackRows->execute(['customer_id' => $currentUserId]);
  $customerFeedback = $customerFeedbackRows->fetchAll();
}

$accountDisplayName = (string) ($user['full_name'] ?? 'User');
$accountInitial = strtoupper(substr($accountDisplayName, 0, 1));
$accountUsername = username_from_email((string) ($user['email'] ?? 'user'));
if ($accountUsername === '') {
  $accountUsername = 'user';
}
$accountProfileImageUrl = get_user_profile_image_web_path($currentUserId);

$sidebarProfileName = $accountDisplayName;
$sidebarProfileInitial = $accountInitial !== '' ? $accountInitial : 'U';
$sidebarRoleLabel = $role === 'admin' ? 'Administrator' : ($role === 'staff' ? 'Staff' : 'Client');

$roleSidebarMaps = [
  'admin' => [
    'Dashboard' => ['overview'],
    'Management' => ['customers', 'staff', 'packages', 'incoming-packages'],
    'Operations' => ['bookings', 'staff-assignment', 'inquiries'],
    'Financial' => ['payments', 'inventory'],
    'Reports' => ['reports'],
    'System' => ['audit-logs'],
  ],
  'staff' => [
    'Dashboard' => ['overview'],
    'Management' => ['custom-package-menu', 'inventory-check'],
    'Operations' => ['assigned-events', 'event-details', 'event-status', 'customer-coordination'],
    'System' => ['report-issues'],
  ],
  'customer' => [
    'Dashboard' => ['overview'],
    'Management' => ['browse-packages', 'custom-package'],
    'Operations' => ['book-service', 'status-tracking', 'order-history', 'contact-inquiry'],
    'Financial' => ['payments-online'],
    'Reports' => ['feedback-ratings'],
    'System' => ['settings'],
  ],
];

$sidebarSections = [];
$selectedSidebarMap = $roleSidebarMaps[$role] ?? ['Dashboard' => ['overview']];
$mappedSidebarKeys = [];

foreach ($selectedSidebarMap as $sectionLabel => $sectionKeys) {
  $sectionItems = [];
  foreach ($sectionKeys as $featureKey) {
    if (!isset($adminFeatures[$featureKey])) {
      continue;
    }
    $sectionItems[$featureKey] = (string) $adminFeatures[$featureKey];
    $mappedSidebarKeys[$featureKey] = true;
  }
  if (!empty($sectionItems)) {
    $sidebarSections[$sectionLabel] = $sectionItems;
  }
}

foreach ($adminFeatures as $featureKey => $featureLabel) {
  $normalizedFeatureKey = (string) $featureKey;
  if (isset($mappedSidebarKeys[$normalizedFeatureKey])) {
    continue;
  }

  if (!isset($sidebarSections['System'])) {
    $sidebarSections['System'] = [];
  }
  $sidebarSections['System'][$normalizedFeatureKey] = (string) $featureLabel;
}

$csrfToken = csrf_token();
$paymentSubmitToken = issue_payment_submit_token();
$dashboardCssPath = __DIR__ . '/assets/dashboard.css';
$dashboardJsPath = __DIR__ . '/assets/dashboard.js';
$dashboardCssVersion = is_file($dashboardCssPath) ? (string) filemtime($dashboardCssPath) : '1';
$dashboardJsVersion = is_file($dashboardJsPath) ? (string) filemtime($dashboardJsPath) : '1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="assets/dashboard.css?v=<?php echo urlencode($dashboardCssVersion); ?>">
</head>
<body class="role-<?php echo h($role); ?> feature-<?php echo h($selectedFeature); ?>">
  <button type="button" class="sidebar-toggle" id="sidebarToggle">Menu</button>
  <div class="sidebar-overlay" id="sidebarOverlay"></div>
  <div class="layout">
    <aside class="sidebar sidebar-modern" id="sidebarNav">
      <a class="brand" href="dashboard.php" aria-label="Return to dashboard home">
        <img class="brand-logo" src="assets/caterflow-logo.svg" alt="" aria-hidden="true">
        <span class="brand-word">Cater<span>Flow</span></span>
      </a>
      <nav class="side-nav-groups" aria-label="Primary navigation">
        <?php foreach ($sidebarSections as $sectionLabel => $sectionItems): ?>
          <section class="side-nav-group">
            <p class="side-nav-group-label"><?php echo h((string) $sectionLabel); ?></p>
            <ul class="side-nav side-nav-group-list">
              <?php foreach ($sectionItems as $key => $label): ?>
                <li>
                  <a class="<?php echo $selectedFeature === $key ? 'active' : ''; ?>" href="dashboard.php?feature=<?php echo urlencode((string) $key); ?>">
                    <span class="nav-icon" aria-hidden="true"><?php echo feature_icon_svg((string) $key); ?></span>
                    <span class="nav-label"><?php echo h((string) $label); ?></span>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </section>
        <?php endforeach; ?>
      </nav>
      <div class="sidebar-footer">
        <div class="sidebar-profile" role="presentation">
          <span class="sidebar-profile-avatar <?php echo $accountProfileImageUrl !== null ? 'has-image' : ''; ?>">
            <?php if ($accountProfileImageUrl !== null): ?>
              <img src="<?php echo h($accountProfileImageUrl); ?>" alt="Profile picture">
            <?php else: ?>
              <?php echo h($sidebarProfileInitial); ?>
            <?php endif; ?>
          </span>
          <span class="sidebar-profile-meta">
            <strong><?php echo h($sidebarProfileName); ?></strong>
            <small><?php echo h($sidebarRoleLabel); ?></small>
          </span>
        </div>
        <a class="logout" href="logout.php">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><path d="m16 17 5-5-5-5"></path><path d="M21 12H9"></path></svg>
          <span>Logout</span>
        </a>
      </div>
    </aside>

    <main class="main">
      <?php if ($role === 'admin'): ?>
        <div class="admin-toolbar" aria-label="Dashboard controls">
          <label class="admin-toolbar-search" for="adminQuickSearch">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.6-3.6"></path></svg>
            <input id="adminQuickSearch" type="search" placeholder="Search..." autocomplete="off" aria-haspopup="listbox" aria-expanded="false" aria-controls="adminSearchResults">
            <span class="search-key">CTRL + K</span>
            <div class="admin-search-results" id="adminSearchResults" role="listbox" hidden></div>
          </label>
          <div class="admin-toolbar-actions">
            <button type="button" class="toolbar-icon-btn theme-toggle-btn" id="themeToggleBtn" aria-label="Switch to dark mode" title="Switch to dark mode" aria-pressed="false">
              <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3.4"></circle><path d="M12 2v2.2M12 19.8V22M4.9 4.9l1.6 1.6M17.5 17.5l1.6 1.6M2 12h2.2M19.8 12H22M4.9 19.1l1.6-1.6M17.5 6.5l1.6-1.6"></path></svg>
            </button>
            <div class="toolbar-popover-wrap">
              <button type="button" class="toolbar-icon-btn" id="notificationToggleBtn" aria-label="Open notifications" title="Notifications" aria-expanded="false" aria-controls="notificationPanel">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 17H4.5a1.5 1.5 0 0 1-1.2-2.4L5 12.5V8a7 7 0 1 1 14 0v4.5l1.7 2.1a1.5 1.5 0 0 1-1.2 2.4H19"></path><path d="M9 17a3 3 0 0 0 6 0"></path></svg>
                <?php if ($unreadReminderCount > 0): ?>
                  <span class="toolbar-dot"><?php echo $unreadReminderCount > 99 ? '99+' : (string) (int) $unreadReminderCount; ?></span>
                <?php endif; ?>
              </button>
              <div class="notification-panel" id="notificationPanel" hidden>
                <div class="notification-panel-head">
                  <strong>Notifications</strong>
                  <span class="muted"><?php echo (int) $unreadReminderCount; ?> unread</span>
                </div>
                <?php if ($unreadReminderCount > 0): ?>
                  <form method="post" class="notification-mark-all-form">
                    <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                    <input type="hidden" name="action" value="notification_mark_all_read">
                    <button type="submit">Mark all as read</button>
                  </form>
                <?php endif; ?>
                <div class="notification-panel-list">
                  <?php if (empty($recentNotifications)): ?>
                    <p class="muted">No reminders yet.</p>
                  <?php else: ?>
                    <?php foreach ($recentNotifications as $note): ?>
                      <?php $isRead = (int) ($note['is_read'] ?? 0) === 1; ?>
                      <article class="notification-item <?php echo $isRead ? 'is-read' : 'is-unread'; ?>">
                        <div class="notification-item-head">
                          <span class="notification-type"><?php echo h((string) $note['notification_type']); ?></span>
                          <span class="notification-time"><?php echo h((string) $note['created_at']); ?></span>
                        </div>
                        <p class="notification-title"><?php echo h((string) $note['title']); ?></p>
                        <p class="notification-message"><?php echo h((string) $note['message_text']); ?></p>
                        <div class="notification-item-actions">
                          <?php if (!$isRead): ?>
                            <form method="post">
                              <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                              <input type="hidden" name="action" value="notification_mark_read">
                              <input type="hidden" name="notification_id" value="<?php echo (int) $note['id']; ?>">
                              <button type="submit">Mark read</button>
                            </form>
                          <?php else: ?>
                            <span class="muted">Read</span>
                          <?php endif; ?>
                        </div>
                      </article>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        </div>

      <?php endif; ?>

      <?php if ($role !== 'admin'): ?>
        <div class="header header-no-title">
          <div class="header-actions">
            <div class="toolbar-popover-wrap">
              <button type="button" class="toolbar-icon-btn" id="notificationToggleBtn" aria-label="Open notifications" title="Notifications" aria-expanded="false" aria-controls="notificationPanel">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 17H4.5a1.5 1.5 0 0 1-1.2-2.4L5 12.5V8a7 7 0 1 1 14 0v4.5l1.7 2.1a1.5 1.5 0 0 1-1.2 2.4H19"></path><path d="M9 17a3 3 0 0 0 6 0"></path></svg>
                <?php if ($unreadReminderCount > 0): ?>
                  <span class="toolbar-dot"><?php echo $unreadReminderCount > 99 ? '99+' : (string) (int) $unreadReminderCount; ?></span>
                <?php endif; ?>
              </button>
              <div class="notification-panel" id="notificationPanel" hidden>
                <div class="notification-panel-head">
                  <strong>Notifications</strong>
                  <span class="muted"><?php echo (int) $unreadReminderCount; ?> unread</span>
                </div>
                <?php if ($unreadReminderCount > 0): ?>
                  <form method="post" class="notification-mark-all-form">
                    <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                    <input type="hidden" name="action" value="notification_mark_all_read">
                    <button type="submit">Mark all as read</button>
                  </form>
                <?php endif; ?>
                <div class="notification-panel-list">
                  <?php if (empty($recentNotifications)): ?>
                    <p class="muted">No reminders yet.</p>
                  <?php else: ?>
                    <?php foreach ($recentNotifications as $note): ?>
                      <?php $isRead = (int) ($note['is_read'] ?? 0) === 1; ?>
                      <article class="notification-item <?php echo $isRead ? 'is-read' : 'is-unread'; ?>">
                        <div class="notification-item-head">
                          <span class="notification-type"><?php echo h((string) $note['notification_type']); ?></span>
                          <span class="notification-time"><?php echo h((string) $note['created_at']); ?></span>
                        </div>
                        <p class="notification-title"><?php echo h((string) $note['title']); ?></p>
                        <p class="notification-message"><?php echo h((string) $note['message_text']); ?></p>
                        <div class="notification-item-actions">
                          <?php if (!$isRead): ?>
                            <form method="post">
                              <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                              <input type="hidden" name="action" value="notification_mark_read">
                              <input type="hidden" name="notification_id" value="<?php echo (int) $note['id']; ?>">
                              <button type="submit">Mark read</button>
                            </form>
                          <?php else: ?>
                            <span class="muted">Read</span>
                          <?php endif; ?>
                        </div>
                      </article>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
              </div>
            </div>
            <button type="button" class="toolbar-icon-btn theme-toggle-btn" id="themeToggleBtn" aria-label="Switch to dark mode" title="Switch to dark mode" aria-pressed="false">
              <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3.4"></circle><path d="M12 2v2.2M12 19.8V22M4.9 4.9l1.6 1.6M17.5 17.5l1.6 1.6M2 12h2.2M19.8 12H22M4.9 19.1l1.6-1.6M17.5 6.5l1.6-1.6"></path></svg>
            </button>
          </div>
        </div>
      <?php endif; ?>

      <?php if ($flash): ?>
        <div class="flash <?php echo h((string) $flash['type']); ?>"><?php echo h((string) $flash['message']); ?></div>
      <?php endif; ?>

      <?php if (!in_array($role, ['admin', 'staff', 'customer'], true)): ?>
        <div class="section">
          <h2>Access Restricted</h2>
          <p class="muted">These backend modules are admin-only. Please sign in as admin to manage system data.</p>
        </div>
      <?php elseif ($selectedFeature === 'overview'): ?>
        <?php
          $overviewRoleLabel = 'Administrator';
          $overviewTitle = 'Business Snapshot';
          $overviewSubtitle = 'Review key performance indicators, monitor reminders, and keep operations on track from one clear workspace.';
          $quickActions = [
            ['label' => 'New Booking', 'feature' => 'bookings'],
            ['label' => 'Record Payment', 'feature' => 'payments'],
            ['label' => 'View Reports', 'feature' => 'reports'],
          ];
          $emptyEventCta = ['label' => 'Create Event', 'feature' => 'bookings'];

          $currentRangeStart = date('Y-m-01 00:00:00');
          $currentRangeEnd = date('Y-m-t 23:59:59');
          $previousRangeStart = date('Y-m-01 00:00:00', strtotime('-1 month'));
          $previousRangeEnd = date('Y-m-t 23:59:59', strtotime('-1 month'));
          $upcomingStart = date('Y-m-d');
          $upcomingEnd = date('Y-m-d', strtotime('+30 days'));
          $pastWindowStart = date('Y-m-d', strtotime('-30 days'));
          $pastWindowEnd = date('Y-m-d', strtotime('-1 day'));

          $buildTrend = static function (float $current, float $previous): array {
            if ($current <= 0.0 && $previous <= 0.0) {
              return ['direction' => 'flat', 'percent' => 0.0];
            }

            if ($previous <= 0.0) {
              return ['direction' => 'up', 'percent' => 100.0];
            }

            $delta = (($current - $previous) / $previous) * 100;
            if ($delta > 0.05) {
              return ['direction' => 'up', 'percent' => round(abs($delta), 1)];
            }

            if ($delta < -0.05) {
              return ['direction' => 'down', 'percent' => round(abs($delta), 1)];
            }

            return ['direction' => 'flat', 'percent' => round(abs($delta), 1)];
          };

          $bookingsCurrent = 0.0;
          $bookingsPrevious = 0.0;
          $secondMetricCurrent = 0.0;
          $secondMetricPrevious = 0.0;
          $thirdMetricCurrent = 0.0;
          $thirdMetricPrevious = 0.0;
          $upcomingCurrent = (float) $overview['upcoming_events'];
          $upcomingPrevious = 0.0;

          if ($role === 'staff') {
            $overviewRoleLabel = 'Staff';
            $overviewTitle = 'Operations Snapshot';
            $overviewSubtitle = 'Monitor assigned work, completion progress, and issue load with quick daily context.';
            $quickActions = [
              ['label' => 'Assigned Events', 'feature' => 'assigned-events'],
              ['label' => 'Update Status', 'feature' => 'event-status'],
              ['label' => 'Report Issue', 'feature' => 'report-issues'],
            ];
            $emptyEventCta = ['label' => 'View Assignments', 'feature' => 'assigned-events'];

            $stmt = $pdo->prepare(
              "SELECT COUNT(*)
               FROM booking_staff bs
               JOIN bookings b ON b.id = bs.booking_id
               WHERE bs.staff_id = :staff_id AND b.created_at BETWEEN :start_at AND :end_at"
            );
            $stmt->execute(['staff_id' => $currentUserId, 'start_at' => $currentRangeStart, 'end_at' => $currentRangeEnd]);
            $bookingsCurrent = (float) ($stmt->fetchColumn() ?: 0);
            $stmt->execute(['staff_id' => $currentUserId, 'start_at' => $previousRangeStart, 'end_at' => $previousRangeEnd]);
            $bookingsPrevious = (float) ($stmt->fetchColumn() ?: 0);

            $stmt = $pdo->prepare(
              "SELECT COUNT(*)
               FROM booking_staff
               WHERE staff_id = :staff_id AND progress_status = 'completed' AND assigned_at BETWEEN :start_at AND :end_at"
            );
            $stmt->execute(['staff_id' => $currentUserId, 'start_at' => $currentRangeStart, 'end_at' => $currentRangeEnd]);
            $secondMetricCurrent = (float) ($stmt->fetchColumn() ?: 0);
            $stmt->execute(['staff_id' => $currentUserId, 'start_at' => $previousRangeStart, 'end_at' => $previousRangeEnd]);
            $secondMetricPrevious = (float) ($stmt->fetchColumn() ?: 0);

            $stmt = $pdo->prepare(
              "SELECT COUNT(*)
               FROM staff_issue_reports
               WHERE staff_id = :staff_id AND created_at BETWEEN :start_at AND :end_at"
            );
            $stmt->execute(['staff_id' => $currentUserId, 'start_at' => $currentRangeStart, 'end_at' => $currentRangeEnd]);
            $thirdMetricCurrent = (float) ($stmt->fetchColumn() ?: 0);
            $stmt->execute(['staff_id' => $currentUserId, 'start_at' => $previousRangeStart, 'end_at' => $previousRangeEnd]);
            $thirdMetricPrevious = (float) ($stmt->fetchColumn() ?: 0);

            $stmt = $pdo->prepare(
              "SELECT COUNT(*)
               FROM booking_staff bs
               JOIN bookings b ON b.id = bs.booking_id
               WHERE bs.staff_id = :staff_id AND b.event_date BETWEEN :start_date AND :end_date"
            );
            $stmt->execute(['staff_id' => $currentUserId, 'start_date' => $pastWindowStart, 'end_date' => $pastWindowEnd]);
            $upcomingPrevious = (float) ($stmt->fetchColumn() ?: 0);

            $metricCards = [
              ['label' => 'Assigned Events', 'value' => (string) $overview['total_bookings'], 'tone' => 'bookings', 'icon' => 'calendar', 'trend' => $buildTrend($bookingsCurrent, $bookingsPrevious)],
              ['label' => 'Completed Events', 'value' => (string) $overview['total_customers'], 'tone' => 'success', 'icon' => 'check', 'trend' => $buildTrend($secondMetricCurrent, $secondMetricPrevious)],
              ['label' => 'Open Issues', 'value' => (string) ((int) $overview['total_revenue']), 'tone' => 'warning', 'icon' => 'alert', 'trend' => $buildTrend($thirdMetricCurrent, $thirdMetricPrevious)],
              ['label' => 'Upcoming Events', 'value' => (string) $overview['upcoming_events'], 'tone' => 'neutral', 'icon' => 'clock', 'trend' => $buildTrend($upcomingCurrent, $upcomingPrevious)],
            ];
          } elseif ($role === 'customer') {
            $overviewRoleLabel = 'Customer';
            $overviewTitle = 'My Booking Snapshot';
            $overviewSubtitle = 'Track bookings, payments, and reminders with a cleaner and more readable dashboard overview.';
            $quickActions = [
              ['label' => 'Book Service', 'feature' => 'book-service'],
              ['label' => 'Browse Packages', 'feature' => 'browse-packages'],
              ['label' => 'Send Inquiry', 'feature' => 'contact-inquiry'],
            ];
            $emptyEventCta = ['label' => 'Create Event', 'feature' => 'book-service'];

            $stmt = $pdo->prepare(
              "SELECT COUNT(*)
               FROM bookings
               WHERE customer_id = :customer_id AND created_at BETWEEN :start_at AND :end_at"
            );
            $stmt->execute(['customer_id' => $currentUserId, 'start_at' => $currentRangeStart, 'end_at' => $currentRangeEnd]);
            $bookingsCurrent = (float) ($stmt->fetchColumn() ?: 0);
            $stmt->execute(['customer_id' => $currentUserId, 'start_at' => $previousRangeStart, 'end_at' => $previousRangeEnd]);
            $bookingsPrevious = (float) ($stmt->fetchColumn() ?: 0);

            $stmt = $pdo->prepare(
              "SELECT COUNT(*)
               FROM bookings
               WHERE customer_id = :customer_id AND status = 'completed' AND created_at BETWEEN :start_at AND :end_at"
            );
            $stmt->execute(['customer_id' => $currentUserId, 'start_at' => $currentRangeStart, 'end_at' => $currentRangeEnd]);
            $secondMetricCurrent = (float) ($stmt->fetchColumn() ?: 0);
            $stmt->execute(['customer_id' => $currentUserId, 'start_at' => $previousRangeStart, 'end_at' => $previousRangeEnd]);
            $secondMetricPrevious = (float) ($stmt->fetchColumn() ?: 0);

            $stmt = $pdo->prepare(
              "SELECT COALESCE(SUM(p.amount), 0)
               FROM payments p
               JOIN bookings b ON b.id = p.booking_id
               WHERE b.customer_id = :customer_id
                 AND p.status = 'paid'
                 AND COALESCE(p.paid_at, p.created_at) BETWEEN :start_at AND :end_at"
            );
            $stmt->execute(['customer_id' => $currentUserId, 'start_at' => $currentRangeStart, 'end_at' => $currentRangeEnd]);
            $thirdMetricCurrent = (float) ($stmt->fetchColumn() ?: 0);
            $stmt->execute(['customer_id' => $currentUserId, 'start_at' => $previousRangeStart, 'end_at' => $previousRangeEnd]);
            $thirdMetricPrevious = (float) ($stmt->fetchColumn() ?: 0);

            $stmt = $pdo->prepare(
              "SELECT COUNT(*)
               FROM bookings
               WHERE customer_id = :customer_id
                 AND status IN ('pending','approved')
                 AND event_date BETWEEN :start_date AND :end_date"
            );
            $stmt->execute(['customer_id' => $currentUserId, 'start_date' => $pastWindowStart, 'end_date' => $pastWindowEnd]);
            $upcomingPrevious = (float) ($stmt->fetchColumn() ?: 0);

            $metricCards = [
              ['label' => 'Total Bookings', 'value' => (string) $overview['total_bookings'], 'tone' => 'bookings', 'icon' => 'calendar', 'trend' => $buildTrend($bookingsCurrent, $bookingsPrevious)],
              ['label' => 'Completed Events', 'value' => (string) $overview['total_customers'], 'tone' => 'success', 'icon' => 'check', 'trend' => $buildTrend($secondMetricCurrent, $secondMetricPrevious)],
              ['label' => 'Total Paid', 'value' => '$' . number_format($overview['total_revenue'], 2), 'tone' => 'revenue', 'icon' => 'revenue', 'trend' => $buildTrend($thirdMetricCurrent, $thirdMetricPrevious)],
              ['label' => 'Upcoming Events', 'value' => (string) $overview['upcoming_events'], 'tone' => 'neutral', 'icon' => 'clock', 'trend' => $buildTrend($upcomingCurrent, $upcomingPrevious)],
            ];
          } else {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM bookings WHERE created_at BETWEEN :start_at AND :end_at');
            $stmt->execute(['start_at' => $currentRangeStart, 'end_at' => $currentRangeEnd]);
            $bookingsCurrent = (float) ($stmt->fetchColumn() ?: 0);
            $stmt->execute(['start_at' => $previousRangeStart, 'end_at' => $previousRangeEnd]);
            $bookingsPrevious = (float) ($stmt->fetchColumn() ?: 0);

            $stmt = $pdo->prepare(
              "SELECT COUNT(*)
               FROM users
               WHERE role = 'customer'
                 AND email NOT IN ('customer@perpek.local', 'staff@perpek.local', 'admin@perpek.local')
                 AND created_at BETWEEN :start_at AND :end_at"
            );
            $stmt->execute(['start_at' => $currentRangeStart, 'end_at' => $currentRangeEnd]);
            $secondMetricCurrent = (float) ($stmt->fetchColumn() ?: 0);
            $stmt->execute(['start_at' => $previousRangeStart, 'end_at' => $previousRangeEnd]);
            $secondMetricPrevious = (float) ($stmt->fetchColumn() ?: 0);

            $stmt = $pdo->prepare(
              "SELECT COALESCE(SUM(amount), 0)
               FROM payments
               WHERE status = 'paid'
                 AND COALESCE(paid_at, created_at) BETWEEN :start_at AND :end_at"
            );
            $stmt->execute(['start_at' => $currentRangeStart, 'end_at' => $currentRangeEnd]);
            $thirdMetricCurrent = (float) ($stmt->fetchColumn() ?: 0);
            $stmt->execute(['start_at' => $previousRangeStart, 'end_at' => $previousRangeEnd]);
            $thirdMetricPrevious = (float) ($stmt->fetchColumn() ?: 0);

            $stmt = $pdo->prepare(
              "SELECT COUNT(*)
               FROM bookings
               WHERE status IN ('pending','approved')
                 AND event_date BETWEEN :start_date AND :end_date"
            );
            $stmt->execute(['start_date' => $pastWindowStart, 'end_date' => $pastWindowEnd]);
            $upcomingPrevious = (float) ($stmt->fetchColumn() ?: 0);

            $metricCards = [
              ['label' => 'Total Bookings', 'value' => (string) $overview['total_bookings'], 'tone' => 'bookings', 'icon' => 'calendar', 'trend' => $buildTrend($bookingsCurrent, $bookingsPrevious)],
              ['label' => 'Total Customers', 'value' => (string) $overview['total_customers'], 'tone' => 'success', 'icon' => 'users', 'trend' => $buildTrend($secondMetricCurrent, $secondMetricPrevious)],
              ['label' => 'Total Revenue', 'value' => '$' . number_format($overview['total_revenue'], 2), 'tone' => 'revenue', 'icon' => 'revenue', 'trend' => $buildTrend($thirdMetricCurrent, $thirdMetricPrevious)],
              ['label' => 'Upcoming Events', 'value' => (string) $overview['upcoming_events'], 'tone' => 'neutral', 'icon' => 'clock', 'trend' => $buildTrend($upcomingCurrent, $upcomingPrevious)],
            ];
          }

          $trendStartDate = date('Y-m-01', strtotime('-5 months'));
          $trendRows = [];

          if ($role === 'staff') {
            $stmt = $pdo->prepare(
              "SELECT DATE_FORMAT(b.event_date, '%Y-%m') AS month_key, COUNT(*) AS total
               FROM booking_staff bs
               JOIN bookings b ON b.id = bs.booking_id
               WHERE bs.staff_id = :staff_id AND b.event_date >= :start_date
               GROUP BY month_key
               ORDER BY month_key ASC"
            );
            $stmt->execute(['staff_id' => $currentUserId, 'start_date' => $trendStartDate]);
            $trendRows = $stmt->fetchAll();
          } elseif ($role === 'customer') {
            $stmt = $pdo->prepare(
              "SELECT DATE_FORMAT(event_date, '%Y-%m') AS month_key, COUNT(*) AS total
               FROM bookings
               WHERE customer_id = :customer_id AND event_date >= :start_date
               GROUP BY month_key
               ORDER BY month_key ASC"
            );
            $stmt->execute(['customer_id' => $currentUserId, 'start_date' => $trendStartDate]);
            $trendRows = $stmt->fetchAll();
          } else {
            $stmt = $pdo->prepare(
              "SELECT DATE_FORMAT(event_date, '%Y-%m') AS month_key, COUNT(*) AS total
               FROM bookings
               WHERE event_date >= :start_date
               GROUP BY month_key
               ORDER BY month_key ASC"
            );
            $stmt->execute(['start_date' => $trendStartDate]);
            $trendRows = $stmt->fetchAll();
          }

          $trendMap = [];
          foreach ($trendRows as $trendRow) {
            $trendMap[(string) ($trendRow['month_key'] ?? '')] = (int) ($trendRow['total'] ?? 0);
          }

          $overviewTrendPoints = [];
          $overviewTrendMax = 1;
          for ($i = 5; $i >= 0; $i--) {
            $monthTimestamp = strtotime('-' . $i . ' month');
            $monthKey = date('Y-m', $monthTimestamp);
            $monthValue = (int) ($trendMap[$monthKey] ?? 0);
            $overviewTrendPoints[] = [
              'label' => date('M', $monthTimestamp),
              'value' => $monthValue,
            ];
            if ($monthValue > $overviewTrendMax) {
              $overviewTrendMax = $monthValue;
            }
          }

          $reminderTypeOptions = [];
          foreach ($recentNotifications as $note) {
            $noteTypeLabel = trim((string) ($note['notification_type'] ?? 'System'));
            if ($noteTypeLabel === '') {
              $noteTypeLabel = 'System';
            }

            $noteTypeValue = strtolower((string) preg_replace('/[^a-z0-9]+/', '-', $noteTypeLabel));
            if ($noteTypeValue === '') {
              $noteTypeValue = 'system';
            }
            $reminderTypeOptions[$noteTypeValue] = $noteTypeLabel;
          }
          ksort($reminderTypeOptions);
        ?>

        <div class="overview-dashboard" data-overview-dashboard="1">
          <?php if ($role !== 'customer'): ?>
            <div class="overview-insight-grid">
              <section class="section overview-snapshot-panel">
                <div class="overview-section-head">
                  <div>
                    <h3>Business Snapshot</h3>
                    <p>At-a-glance metrics with month-over-month trend indicators.</p>
                  </div>
                </div>

                <div class="overview-kpi-grid">
                  <?php foreach ($metricCards as $metricCard): ?>
                    <?php
                      $trend = (array) ($metricCard['trend'] ?? ['direction' => 'flat', 'percent' => 0.0]);
                      $trendDirection = (string) ($trend['direction'] ?? 'flat');
                      $trendArrow = $trendDirection === 'up' ? '&#8593;' : ($trendDirection === 'down' ? '&#8595;' : '&#8594;');
                      $trendPrefix = $trendDirection === 'up' ? '+' : ($trendDirection === 'down' ? '-' : '');
                      $trendPercent = (float) ($trend['percent'] ?? 0.0);
                      $cardTone = (string) ($metricCard['tone'] ?? 'neutral');
                      $iconName = (string) ($metricCard['icon'] ?? 'calendar');
                    ?>
                    <article class="overview-kpi-card tone-<?php echo h($cardTone); ?>">
                      <div class="overview-kpi-head">
                        <span class="overview-kpi-icon" aria-hidden="true">
                          <?php if ($iconName === 'revenue'): ?>
                            <svg viewBox="0 0 24 24"><path d="M12 3v18M17 7.5c0-1.9-2.2-3.5-5-3.5S7 5.6 7 7.5 9.2 11 12 11s5 1.6 5 3.5S14.8 18 12 18s-5-1.6-5-3.5"></path></svg>
                          <?php elseif ($iconName === 'users'): ?>
                            <svg viewBox="0 0 24 24"><path d="M16 19a4 4 0 0 0-8 0"></path><circle cx="12" cy="10" r="3"></circle><path d="M20 18a3 3 0 0 0-3-3"></path><path d="M18 8a2.6 2.6 0 1 1 0 5.2"></path></svg>
                          <?php elseif ($iconName === 'check'): ?>
                            <svg viewBox="0 0 24 24"><path d="m5 12 4.1 4.1L19 6.2"></path></svg>
                          <?php elseif ($iconName === 'alert'): ?>
                            <svg viewBox="0 0 24 24"><path d="m12 3 9 16H3z"></path><path d="M12 9v4"></path><path d="M12 16.5h.01"></path></svg>
                          <?php elseif ($iconName === 'clock'): ?>
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v5l3 2"></path></svg>
                          <?php else: ?>
                            <svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="14" rx="2"></rect><path d="M8 3v4M16 3v4M4 10h16"></path></svg>
                          <?php endif; ?>
                        </span>
                        <p class="overview-kpi-label"><?php echo h((string) $metricCard['label']); ?></p>
                      </div>
                      <p class="overview-kpi-value"><?php echo h((string) $metricCard['value']); ?></p>
                      <p class="overview-kpi-trend trend-<?php echo h($trendDirection); ?>">
                        <span class="overview-kpi-trend-arrow" aria-hidden="true"><?php echo $trendArrow; ?></span>
                        <span><?php echo h($trendPrefix . number_format($trendPercent, 1) . '%'); ?> vs last month</span>
                      </p>
                    </article>
                  <?php endforeach; ?>
                </div>
              </section>

              <section class="section overview-trend-panel">
                <div class="overview-section-head">
                  <div>
                    <h3>Bookings Trend</h3>
                    <p>Last 6 months</p>
                  </div>
                </div>
                <div class="overview-trend-bars" role="img" aria-label="Bookings trend for the last 6 months">
                  <?php foreach ($overviewTrendPoints as $trendPoint): ?>
                    <?php
                      $trendValue = (int) ($trendPoint['value'] ?? 0);
                      $barHeight = (int) round(($trendValue / max(1, $overviewTrendMax)) * 100);
                      if ($barHeight > 0 && $barHeight < 12) {
                        $barHeight = 12;
                      }
                    ?>
                    <div class="overview-trend-bar-item">
                      <div class="overview-trend-bar-track">
                        <span class="overview-trend-bar" style="--bar-height: <?php echo $barHeight; ?>%;">
                          <span class="overview-trend-bar-value"><?php echo $trendValue; ?></span>
                        </span>
                      </div>
                      <span class="overview-trend-bar-label"><?php echo h((string) ($trendPoint['label'] ?? '')); ?></span>
                    </div>
                  <?php endforeach; ?>
                </div>
              </section>
            </div>
          <?php endif; ?>

          <div class="overview-content-grid">
            <section class="section overview-events-panel">
              <div class="overview-section-head">
                <div>
                  <h3>Today's Events</h3>
                  <p>Prioritized schedule for today.</p>
                </div>
              </div>

              <?php if (empty($todayEvents)): ?>
                <div class="overview-empty-state">
                  <span class="overview-empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="14" rx="2"></rect><path d="M8 3v4M16 3v4M4 10h16"></path></svg>
                  </span>
                  <h4>No events scheduled today</h4>
                  <p>Everything is clear right now. Create a new event when needed.</p>
                  <a class="overview-empty-cta" href="dashboard.php?feature=<?php echo h((string) $emptyEventCta['feature']); ?>"><?php echo h((string) $emptyEventCta['label']); ?></a>
                </div>
              <?php else: ?>
                <div class="overview-event-list">
                  <?php foreach ($todayEvents as $evt): ?>
                    <?php
                      $statusLabel = ucfirst((string) ($evt['status'] ?? 'pending'));
                      $statusClass = strtolower((string) preg_replace('/[^a-z0-9]+/', '-', (string) ($evt['status'] ?? 'pending')));
                    ?>
                    <article class="overview-event-item">
                      <div class="overview-event-time"><?php echo h(format_time_ampm((string) ($evt['event_time'] ?? ''), 'Not set')); ?></div>
                      <div class="overview-event-body">
                        <p class="overview-event-title">Booking #<?php echo (int) ($evt['id'] ?? 0); ?> • <?php echo h((string) ($evt['customer_name'] ?? 'Customer')); ?></p>
                        <p class="overview-event-meta"><?php echo h((string) (($evt['location'] ?? '') !== '' ? $evt['location'] : 'No location specified')); ?></p>
                      </div>
                      <span class="overview-event-status status-<?php echo h($statusClass !== '' ? $statusClass : 'pending'); ?>"><?php echo h($statusLabel); ?></span>
                    </article>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </section>

            <section class="section overview-reminders-panel" data-overview-reminders="1">
              <div class="overview-reminders-head">
                <div>
                  <h3>Recent Reminders</h3>
                  <p>Filter alerts by type and status, then open any row for details.</p>
                </div>
                <div class="overview-reminders-head-actions">
                  <span class="overview-reminder-pill <?php echo $unreadReminderCount > 0 ? 'has-unread' : ''; ?>">
                    <?php echo (int) $unreadReminderCount; ?> unread
                  </span>
                  <?php if ($unreadReminderCount > 0): ?>
                    <form method="post" class="overview-mark-all-form">
                      <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                      <input type="hidden" name="action" value="notification_mark_all_read">
                      <button type="submit" class="overview-mark-all-btn">Mark all read</button>
                    </form>
                  <?php endif; ?>
                </div>
              </div>

              <?php if (empty($recentNotifications)): ?>
                <div class="overview-empty-state compact">
                  <span class="overview-empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M6 8a6 6 0 1 1 12 0v4.5l1.4 2.1a1 1 0 0 1-.8 1.6H5.4a1 1 0 0 1-.8-1.6L6 12.5z"></path><path d="M10 18a2 2 0 0 0 4 0"></path></svg>
                  </span>
                  <h4>No reminders yet</h4>
                  <p>New reminders will appear here as booking and payment activity happens.</p>
                </div>
              <?php else: ?>
                <div class="overview-reminder-toolbar">
                  <label class="overview-filter-field overview-filter-search" for="overviewReminderSearchInput">
                    <span>Search</span>
                    <input id="overviewReminderSearchInput" type="search" placeholder="Search title, message, booking">
                  </label>

                  <label class="overview-filter-field" for="overviewReminderTypeFilter">
                    <span>Type</span>
                    <select id="overviewReminderTypeFilter">
                      <option value="all">All types</option>
                      <?php foreach ($reminderTypeOptions as $typeValue => $typeLabel): ?>
                        <option value="<?php echo h((string) $typeValue); ?>"><?php echo h((string) $typeLabel); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </label>

                  <label class="overview-filter-field" for="overviewReminderStatusFilter">
                    <span>Status</span>
                    <select id="overviewReminderStatusFilter">
                      <option value="all">All status</option>
                      <option value="unread">Unread</option>
                      <option value="read">Read</option>
                    </select>
                  </label>

                  <label class="overview-filter-field" for="overviewReminderSortFilter">
                    <span>Sort</span>
                    <select id="overviewReminderSortFilter">
                      <option value="newest">Newest first</option>
                      <option value="oldest">Oldest first</option>
                      <option value="type-asc">Type A-Z</option>
                    </select>
                  </label>
                </div>

                <div class="overview-reminders-table-wrap">
                  <table class="overview-reminders-table">
                    <thead>
                      <tr>
                        <th>Time</th>
                        <th>Type</th>
                        <th>Title</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody id="overviewReminderTableBody">
                      <?php foreach ($recentNotifications as $note): ?>
                        <?php
                          $noteTypeLabel = trim((string) ($note['notification_type'] ?? 'System'));
                          if ($noteTypeLabel === '') {
                            $noteTypeLabel = 'System';
                          }
                          $noteTypeValue = strtolower((string) preg_replace('/[^a-z0-9]+/', '-', $noteTypeLabel));
                          if ($noteTypeValue === '') {
                            $noteTypeValue = 'system';
                          }

                          $noteStatusValue = (int) ($note['is_read'] ?? 0) === 1 ? 'read' : 'unread';
                          $noteStatusLabel = $noteStatusValue === 'read' ? 'Read' : 'Unread';
                          $noteTitle = trim((string) ($note['title'] ?? 'Notification'));
                          if ($noteTitle === '') {
                            $noteTitle = 'Notification';
                          }

                          $noteMessage = trim((string) ($note['message_text'] ?? ''));
                          $noteMessageFull = $noteMessage !== '' ? $noteMessage : 'No message details available.';
                          $noteMessagePreview = strlen($noteMessageFull) > 105 ? substr($noteMessageFull, 0, 102) . '...' : $noteMessageFull;
                          $noteBookingLabel = !empty($note['booking_id']) ? ('Booking #' . (int) $note['booking_id']) : 'General reminder';
                          $noteTimestamp = (int) (strtotime((string) ($note['created_at'] ?? '')) ?: 0);
                          $noteDateReadable = format_datetime_readable((string) ($note['created_at'] ?? ''), '-');
                          $noteSearch = strtolower(trim(implode(' ', [
                            $noteTitle,
                            $noteMessageFull,
                            $noteTypeLabel,
                            $noteBookingLabel,
                          ])));
                        ?>
                        <tr
                          class="overview-reminder-row"
                          data-overview-reminder-row="1"
                          data-search="<?php echo h($noteSearch); ?>"
                          data-type="<?php echo h($noteTypeValue); ?>"
                          data-status="<?php echo h($noteStatusValue); ?>"
                          data-created-ts="<?php echo $noteTimestamp; ?>"
                          data-title="<?php echo h($noteTitle); ?>"
                          data-message="<?php echo h($noteMessageFull); ?>"
                          data-time="<?php echo h($noteDateReadable); ?>"
                          data-booking="<?php echo h($noteBookingLabel); ?>"
                          data-type-label="<?php echo h($noteTypeLabel); ?>"
                          tabindex="0"
                        >
                          <td data-label="Time"><?php echo h($noteDateReadable); ?></td>
                          <td data-label="Type"><?php echo h($noteTypeLabel); ?></td>
                          <td data-label="Title">
                            <p class="overview-reminder-title"><?php echo h($noteTitle); ?></p>
                            <span class="overview-reminder-booking"><?php echo h($noteBookingLabel); ?></span>
                          </td>
                          <td data-label="Message">
                            <span class="overview-reminder-message"><?php echo h($noteMessagePreview); ?></span>
                          </td>
                          <td data-label="Status">
                            <span class="overview-status-badge status-<?php echo h($noteStatusValue); ?>"><?php echo h($noteStatusLabel); ?></span>
                          </td>
                          <td data-label="Action">
                            <?php if ($noteStatusValue === 'unread'): ?>
                              <form method="post" class="overview-mark-read-form">
                                <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                                <input type="hidden" name="action" value="notification_mark_read">
                                <input type="hidden" name="notification_id" value="<?php echo (int) ($note['id'] ?? 0); ?>">
                                <button type="submit" class="overview-mark-read-btn" aria-label="Mark reminder as read">
                                  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4.1 4.1L19 6.2"></path></svg>
                                  <span>Mark Read</span>
                                </button>
                              </form>
                            <?php else: ?>
                              <span class="overview-action-done">Done</span>
                            <?php endif; ?>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>

                <p class="overview-reminders-empty" id="overviewReminderEmptyState" hidden>No reminders match your search and filters.</p>

                <article class="overview-reminder-detail" id="overviewReminderDetail" hidden>
                  <p class="overview-reminder-detail-kicker">Reminder details</p>
                  <h4 id="overviewReminderDetailTitle">Select a reminder</h4>
                  <p id="overviewReminderDetailMessage" class="overview-reminder-detail-message"></p>
                  <div class="overview-reminder-detail-meta">
                    <span id="overviewReminderDetailType"></span>
                    <span id="overviewReminderDetailBooking"></span>
                    <span id="overviewReminderDetailTime"></span>
                  </div>
                </article>
              <?php endif; ?>
            </section>
          </div>
        </div>
      <?php elseif ($selectedFeature === 'browse-packages'): ?>
        <div class="section">
          <div class="package-section-head">
            <h2>Available Catering Packages</h2>
            <a class="package-cta package-create-btn" href="dashboard.php?feature=custom-package">Create Package</a>
          </div>
          <?php if (empty($packages)): ?>
            <p class="muted">No active packages are available right now. Please check back soon.</p>
          <?php else: ?>
            <div class="package-grid">
              <?php foreach ($packages as $p): ?>
                <article class="package-card">
                  <div class="package-media">
                    <?php if (!empty($p['package_image'])): ?>
                      <img src="<?php echo h((string) $p['package_image']); ?>" alt="<?php echo h((string) $p['package_name']); ?>">
                    <?php else: ?>
                      <div class="package-media-fallback">No Image</div>
                    <?php endif; ?>
                  </div>
                  <div class="package-body">
                    <h3><?php echo h((string) $p['package_name']); ?></h3>
                    <p><?php echo h((string) ($p['description'] !== '' ? $p['description'] : 'A tailored catering experience designed for your event.')); ?></p>
                  </div>
                  <div class="package-footer">
                    <div class="package-price">$<?php echo number_format((float) $p['price'], 2); ?></div>
                    <a class="package-cta" href="dashboard.php?feature=book-service">Book This Package</a>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php elseif ($selectedFeature === 'book-service'): ?>
        <div class="section">
          <h2>Book Catering Service</h2>
          <form class="grid" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
            <input type="hidden" name="action" value="customer_booking_add">
            <select name="package_id">
              <option value="">Select Package (optional)</option>
              <?php foreach ($packages as $p): ?>
                <option value="<?php echo (int) $p['id']; ?>"><?php echo h((string) $p['package_name']); ?> - $<?php echo number_format((float) $p['price'], 2); ?></option>
              <?php endforeach; ?>
            </select>
            <input type="date" name="event_date" required>
            <input type="time" name="event_time">
            <input name="location" placeholder="Event Location" required>
            <input type="number" name="guest_count" min="1" placeholder="Number of Guests" required>
            <input name="theme" placeholder="Event Theme">
            <textarea class="full" name="additional_services" placeholder="Order Customization: menu changes, extra tables/chairs, servers, etc."></textarea>
            <textarea class="full" name="notes" placeholder="Additional event details"></textarea>
            <button class="full" type="submit">Submit Booking</button>
          </form>
        </div>
      <?php elseif ($selectedFeature === 'custom-package'): ?>
        <div class="section">
          <h2>Create Custom Package</h2>
          <p class="sub">Build your own package and send it for admin review.</p>
          <form class="grid" method="post" data-custom-package-form="1">
            <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
            <input type="hidden" name="action" value="customer_custom_package_add">
            <input type="hidden" name="location_latitude" value="" data-custom-location-lat>
            <input type="hidden" name="location_longitude" value="" data-custom-location-lng>
            <input type="hidden" name="location_accuracy" value="" data-custom-location-accuracy>

            <input name="package_name" placeholder="Package Name" maxlength="150" required>
            <select name="event_type" required>
              <option value="">Event Type</option>
              <?php foreach ($customPackageEventTypes as $eventType): ?>
                <option value="<?php echo h($eventType); ?>"><?php echo h($eventType); ?></option>
              <?php endforeach; ?>
            </select>
            <input type="date" name="event_date" required>
            <input type="time" name="event_time">

            <div class="full custom-package-location-row">
              <input name="event_location" maxlength="255" placeholder="Event location (auto-detect or type manually)" data-custom-location-input>
              <button type="button" class="custom-location-btn" data-custom-location-btn>Use Current Location</button>
            </div>
            <p class="full custom-location-status" data-custom-location-status aria-live="polite"></p>

            <input type="number" min="1" max="5000" name="guest_count" placeholder="Number of Guests" required>
            <select name="budget_range" required>
              <option value="">Estimated Budget</option>
              <?php foreach ($customPackageBudgetRanges as $budgetRange): ?>
                <option value="<?php echo h($budgetRange); ?>"><?php echo h($budgetRange); ?></option>
              <?php endforeach; ?>
            </select>

            <div class="full custom-dish-picker">
              <h3>Menu Selection</h3>
              <p class="muted">Pick dishes from the list. You can also add custom menu requests below.</p>
              <div class="custom-dish-groups">
                <?php foreach ($customPackageDishCatalog as $dishCategory => $dishItems): ?>
                  <fieldset class="custom-dish-group">
                    <legend><?php echo h((string) $dishCategory); ?></legend>
                    <div class="custom-dish-list">
                      <?php foreach ($dishItems as $dishName): ?>
                        <label class="custom-dish-option">
                          <input type="checkbox" name="selected_dishes[]" value="<?php echo h((string) $dishName); ?>">
                          <span><?php echo h((string) $dishName); ?></span>
                        </label>
                      <?php endforeach; ?>
                    </div>
                  </fieldset>
                <?php endforeach; ?>
              </div>
            </div>

            <textarea class="full" name="menu_notes" placeholder="Custom menu requests or notes (optional)"></textarea>
            <textarea class="full" name="special_instructions" placeholder="Special instructions (dietary needs, setup preferences, etc.)"></textarea>
            <button class="full" type="submit">Submit Package</button>
          </form>
        </div>
        <div class="section">
          <h2>My Custom Package Requests</h2>
          <?php if (empty($customerCustomPackages)): ?>
            <p class="muted">No custom package requests yet.</p>
          <?php else: ?>
            <div class="custom-package-table-wrap">
              <table>
                <thead><tr><th>Package</th><th>Event Details</th><th>Menu + Notes</th><th>Budget</th><th>Status</th><th>Review</th></tr></thead>
                <tbody>
                  <?php foreach ($customerCustomPackages as $request): ?>
                    <?php
                      $selectedDishes = decode_custom_package_dishes((string) ($request['selected_dishes_json'] ?? ''));
                      $statusValue = (string) ($request['status'] ?? 'pending');
                      $linkedBookingId = (int) ($request['converted_booking_id'] ?? 0);
                      $bookingTotalAmount = (float) ($request['booking_total_amount'] ?? ($request['approved_price'] ?? 0));
                      $bookingPaidAmount = (float) ($request['booking_paid_amount'] ?? 0);
                      $bookingRemainingAmount = max(0, round($bookingTotalAmount - $bookingPaidAmount, 2));
                    ?>
                    <tr>
                      <td>
                        <strong><?php echo h((string) ($request['package_name'] ?? '-')); ?></strong>
                        <br><span class="muted">Submitted: <?php echo h(format_datetime_ampm((string) ($request['created_at'] ?? ''))); ?></span>
                      </td>
                      <td>
                        <?php echo h((string) ($request['event_type'] ?? '-')); ?>
                        <br><?php echo h((string) ($request['event_date'] ?? '-')); ?><?php if (!empty($request['event_time'])): ?><br><?php echo h(format_time_ampm((string) $request['event_time'])); ?><?php endif; ?>
                        <br><span class="muted"><?php echo (int) ($request['guest_count'] ?? 0); ?> guests</span>
                      </td>
                      <td>
                        <?php if (!empty($selectedDishes)): ?>
                          <?php echo h(implode(', ', $selectedDishes)); ?>
                        <?php else: ?>
                          <span class="muted">No preselected dishes</span>
                        <?php endif; ?>
                        <?php if (!empty($request['menu_notes'])): ?>
                          <br><span class="muted">Notes: <?php echo h((string) $request['menu_notes']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($request['special_instructions'])): ?>
                          <br><span class="muted">Special: <?php echo h((string) $request['special_instructions']); ?></span>
                        <?php endif; ?>
                      </td>
                      <td><?php echo h((string) ($request['budget_range'] ?? '-')); ?></td>
                      <td>
                        <span class="badge status-<?php echo h($statusValue); ?>"><?php echo h(custom_package_status_label($statusValue)); ?></span>
                        <?php if ($linkedBookingId > 0): ?>
                          <br><span class="muted">Booking #<?php echo $linkedBookingId; ?></span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php if (!empty($request['admin_adjustments'])): ?>
                          <div><strong>Admin Notes:</strong> <?php echo h((string) $request['admin_adjustments']); ?></div>
                        <?php endif; ?>
                        <?php if ($statusValue === 'approved' && $request['approved_price'] !== null): ?>
                          <div><strong>Approved Price:</strong> $<?php echo number_format((float) $request['approved_price'], 2); ?></div>
                        <?php endif; ?>
                        <?php if ($statusValue === 'approved' && $linkedBookingId > 0): ?>
                          <div><strong>Paid:</strong> $<?php echo number_format($bookingPaidAmount, 2); ?></div>
                          <div><strong>Remaining:</strong> $<?php echo number_format($bookingRemainingAmount, 2); ?></div>
                          <?php if ($bookingRemainingAmount > 0): ?>
                            <div><a href="dashboard.php?feature=payments-online">Go to Payments</a></div>
                          <?php else: ?>
                            <div class="muted">Fully paid.</div>
                          <?php endif; ?>
                        <?php endif; ?>
                        <?php if ($statusValue === 'rejected' && !empty($request['rejection_reason'])): ?>
                          <div><strong>Reason:</strong> <?php echo h((string) $request['rejection_reason']); ?></div>
                        <?php endif; ?>
                        <?php if (!empty($request['reviewed_at'])): ?>
                          <div class="muted">Reviewed: <?php echo h(format_datetime_ampm((string) $request['reviewed_at'])); ?></div>
                        <?php else: ?>
                          <span class="muted">Waiting for admin review.</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      <?php elseif ($selectedFeature === 'status-tracking'): ?>
        <div class="section">
          <h2>Booking Status Tracking</h2>
          <table>
            <thead><tr><th>Booking</th><th>Event Details</th><th>Package</th><th>Status</th><th>Update / Cancel</th></tr></thead>
            <tbody>
              <?php foreach ($customerBookingRows as $b): ?>
                <tr>
                  <td>#<?php echo (int) $b['id']; ?></td>
                  <td>
                    <?php echo h((string) $b['event_date']); ?><?php if (!empty($b['event_time'])): ?><br><?php echo h(format_time_ampm((string) $b['event_time'])); ?><?php endif; ?>
                    <br><?php echo h((string) ($b['location'] ?? '-')); ?>
                    <br><?php echo (int) $b['guest_count']; ?> guests
                    <?php if (!empty($b['theme'])): ?><br>Theme: <?php echo h((string) $b['theme']); ?><?php endif; ?>
                  </td>
                  <td><?php echo h((string) ($b['package_name'] ?? 'Custom')); ?></td>
                  <td><span class="badge"><?php echo h(booking_status_label((string) $b['status'])); ?></span></td>
                  <td>
                    <?php if (in_array((string) $b['status'], ['pending', 'approved'], true)): ?>
                      <?php if ((string) $b['status'] === 'pending'): ?>
                        <form class="inline-actions" method="post">
                          <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                          <input type="hidden" name="action" value="customer_booking_update">
                          <input type="hidden" name="booking_id" value="<?php echo (int) $b['id']; ?>">
                          <input type="date" name="event_date" value="<?php echo h((string) $b['event_date']); ?>" required>
                          <input type="time" name="event_time" value="<?php echo h((string) ($b['event_time'] ?? '')); ?>">
                          <input name="location" value="<?php echo h((string) ($b['location'] ?? '')); ?>" required>
                          <input type="number" name="guest_count" min="1" value="<?php echo (int) $b['guest_count']; ?>" required>
                          <input name="theme" value="<?php echo h((string) ($b['theme'] ?? '')); ?>">
                          <input name="additional_services" value="<?php echo h((string) ($b['additional_services'] ?? '')); ?>">
                          <input name="notes" value="<?php echo h((string) ($b['notes'] ?? '')); ?>">
                          <button type="submit">Save Changes</button>
                        </form>
                      <?php endif; ?>
                      <form class="inline-actions" method="post" onsubmit="return confirm('Cancel this booking? Paid amounts will be refunded automatically.');">
                        <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                        <input type="hidden" name="action" value="customer_booking_cancel">
                        <input type="hidden" name="booking_id" value="<?php echo (int) $b['id']; ?>">
                        <input
                          type="text"
                          name="cancel_reason"
                          minlength="5"
                          maxlength="240"
                          placeholder="Reason for cancellation"
                          required
                        >
                        <button type="submit">Cancel Booking</button>
                      </form>
                    <?php else: ?>
                      <span class="muted">Locked once reviewed by admin.</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php elseif ($selectedFeature === 'order-history'): ?>
        <div class="section">
          <h2>Order History</h2>
          <table>
            <thead><tr><th>Booking</th><th>Date / Time</th><th>Total</th><th>Status</th><th>Created</th></tr></thead>
            <tbody>
              <?php foreach ($customerBookingRows as $b): ?>
                <tr>
                  <td>#<?php echo (int) $b['id']; ?> - <?php echo h((string) ($b['package_name'] ?? 'Custom')); ?></td>
                  <td><?php echo h((string) $b['event_date']); ?><?php if (!empty($b['event_time'])): ?><br><?php echo h(format_time_ampm((string) $b['event_time'])); ?><?php endif; ?></td>
                  <td>$<?php echo number_format((float) $b['total_amount'], 2); ?></td>
                  <td><span class="badge"><?php echo h(booking_status_label((string) $b['status'])); ?></span></td>
                  <td><?php echo h((string) $b['created_at']); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php elseif ($selectedFeature === 'payments-online'): ?>
        <div class="section">
          <h2>Easy Payments</h2>
          <table>
            <thead><tr><th>Booking</th><th>Total</th><th>Paid</th><th>Deposit Needed</th><th>Remaining</th><th>Quick Pay</th></tr></thead>
            <tbody>
              <?php foreach ($customerBookingRows as $b): ?>
                <?php
                  $bookingId = (int) $b['id'];
                  $paymentSummary = $customerBookingPaymentSummary[$bookingId] ?? [
                    'total' => 0.0,
                    'paid' => 0.0,
                    'remaining' => 0.0,
                    'required_deposit' => 0.0,
                    'deposit_due' => 0.0,
                  ];
                  $remaining = (float) $paymentSummary['remaining'];
                  $depositDue = (float) $paymentSummary['deposit_due'];
                  $isPayable = !in_array((string) $b['status'], ['rejected'], true) && $remaining > 0;
                ?>
                <tr>
                  <td>
                    #<?php echo $bookingId; ?> - <?php echo h((string) $b['event_date']); ?>
                    <br><span class="badge"><?php echo h(booking_status_label((string) $b['status'])); ?></span>
                  </td>
                  <td>$<?php echo number_format((float) $paymentSummary['total'], 2); ?></td>
                  <td>$<?php echo number_format((float) $paymentSummary['paid'], 2); ?></td>
                  <td>$<?php echo number_format((float) $paymentSummary['required_deposit'], 2); ?><br><span class="muted">Due: $<?php echo number_format($depositDue, 2); ?></span></td>
                  <td>$<?php echo number_format($remaining, 2); ?></td>
                  <td>
                    <?php if ($isPayable): ?>
                      <?php if ($depositDue > 0): ?>
                        <form method="post">
                          <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                          <input type="hidden" name="payment_submit_token" value="<?php echo h($paymentSubmitToken); ?>">
                          <input type="hidden" name="action" value="customer_payment_add">
                          <input type="hidden" name="booking_id" value="<?php echo $bookingId; ?>">
                          <input type="hidden" name="amount_mode" value="deposit">
                          <button type="submit">Pay Deposit</button>
                        </form>
                      <?php endif; ?>
                      <form method="post">
                        <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                        <input type="hidden" name="payment_submit_token" value="<?php echo h($paymentSubmitToken); ?>">
                        <input type="hidden" name="action" value="customer_payment_add">
                        <input type="hidden" name="booking_id" value="<?php echo $bookingId; ?>">
                        <input type="hidden" name="amount_mode" value="remaining">
                        <button type="submit">Pay Remaining</button>
                      </form>
                      <form method="post">
                        <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                        <input type="hidden" name="payment_submit_token" value="<?php echo h($paymentSubmitToken); ?>">
                        <input type="hidden" name="action" value="customer_payment_add">
                        <input type="hidden" name="booking_id" value="<?php echo $bookingId; ?>">
                        <input type="hidden" name="amount_mode" value="full">
                        <button type="submit">Pay Full</button>
                      </form>
                      <form class="inline-actions" method="post">
                        <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                        <input type="hidden" name="payment_submit_token" value="<?php echo h($paymentSubmitToken); ?>">
                        <input type="hidden" name="action" value="customer_payment_add">
                        <input type="hidden" name="booking_id" value="<?php echo $bookingId; ?>">
                        <input type="hidden" name="amount_mode" value="custom">
                        <input type="hidden" name="payment_type" value="partial">
                        <input type="number" name="amount" step="0.01" min="0.01" max="<?php echo h((string) number_format($remaining, 2, '.', '')); ?>" placeholder="Custom amount" required>
                        <button type="submit">Pay Custom</button>
                      </form>
                    <?php else: ?>
                      <span class="muted"><?php echo $remaining <= 0 ? 'Fully paid' : 'Not payable'; ?></span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="section">
          <h2>Payment History</h2>
          <table>
            <thead><tr><th>Booking</th><th>Amount</th><th>Type</th><th>Status</th><th>Reference</th><th>Paid At</th></tr></thead>
            <tbody>
              <?php foreach ($customerPayments as $p): ?>
                <tr>
                  <td>#<?php echo (int) $p['booking_id']; ?></td>
                  <td>$<?php echo number_format((float) $p['amount'], 2); ?></td>
                  <td><?php echo h((string) $p['payment_type']); ?></td>
                  <td><span class="badge"><?php echo h((string) $p['status']); ?></span></td>
                  <td><?php echo h((string) ($p['transaction_ref'] ?? '-')); ?></td>
                  <td><?php echo h(format_datetime_ampm((string) ($p['paid_at'] ?? $p['created_at'] ?? ''))); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php elseif ($selectedFeature === 'contact-inquiry'): ?>
        <div class="contact-inquiry-layout">
          <div class="section contact-inquiry-form-card" id="customerInquiryFormSection">
            <div class="contact-inquiry-head">
              <h2>Contact / Inquiry Form</h2>
              <span class="contact-response-pill">Response within 24h</span>
            </div>
            <form class="contact-inquiry-form" method="post" id="customerInquiryForm">
              <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
              <input type="hidden" name="action" value="customer_inquiry_add">

              <div class="contact-form-grid">
                <label class="contact-form-field contact-field-full" for="contactInquiryMessage">
                  <span>Message</span>
                  <textarea id="contactInquiryMessage" name="message_text" placeholder="Type your question or message here..." required></textarea>
                </label>
              </div>

              <div class="contact-form-actions">
                <button class="contact-inquiry-submit" type="submit">Send Inquiry</button>
              </div>
              <p class="contact-form-note muted">Your inquiry is sent directly to Admin support.</p>
            </form>
          </div>

          <div class="section contact-inquiry-history-card">
            <div class="contact-inquiry-head">
              <h2>Inquiry History</h2>
              <a class="contact-continue-link" href="#customerInquiryQuickReply">Delete Conversation</a>
            </div>
            <?php if (empty($customerInquiries)): ?>
              <p class="muted">No inquiries yet. Send your first message above.</p>
            <?php else: ?>
              <?php
                $latestInquiry = $customerInquiries[0];
                $inquiryTimeline = array_reverse($customerInquiries);
                $latestCustomerTimestamp = 0;
                $latestAdminReplyTimestamp = 0;
                foreach ($inquiryTimeline as $timelineEntry) {
                  $timelineCreatedAt = strtotime((string) ($timelineEntry['created_at'] ?? ''));
                  if ($timelineCreatedAt !== false && $timelineCreatedAt > $latestCustomerTimestamp) {
                    $latestCustomerTimestamp = $timelineCreatedAt;
                  }

                  if (trim((string) ($timelineEntry['admin_reply'] ?? '')) !== '') {
                    $timelineReplyAt = strtotime((string) ($timelineEntry['replied_at'] ?? $timelineEntry['resolved_at'] ?? ''));
                    if ($timelineReplyAt !== false && $timelineReplyAt > $latestAdminReplyTimestamp) {
                      $latestAdminReplyTimestamp = $timelineReplyAt;
                    }
                  }
                }

                $hasNewAdminReply = $latestAdminReplyTimestamp > $latestCustomerTimestamp;
                $latestInquiryHasAdminReply = trim((string) ($latestInquiry['admin_reply'] ?? '')) !== '';
                $latestInquiryStatus = 'pending';
                if ((string) ($latestInquiry['inquiry_status'] ?? '') === 'resolved') {
                  $latestInquiryStatus = 'resolved';
                } elseif ($latestInquiryHasAdminReply) {
                  $latestInquiryStatus = 'open';
                }

                $latestInquiryStatusLabel = ucfirst($latestInquiryStatus);
              ?>

              <div class="contact-history-summary">
                <span class="contact-inquiry-status status-<?php echo h($latestInquiryStatus); ?>"><?php echo h($latestInquiryStatusLabel); ?></span>
                <span class="contact-summary-meta">Latest update: <?php echo h(format_datetime_ampm((string) ($latestInquiry['resolved_at'] ?? $latestInquiry['replied_at'] ?? $latestInquiry['created_at'] ?? ''))); ?></span>
                <?php if ($hasNewAdminReply): ?>
                  <span class="contact-new-reply-pill">New Reply</span>
                <?php endif; ?>
              </div>

              <div class="contact-history-toolbar">
                <label class="contact-history-search" for="customerInquirySearch">
                  <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"></circle><path d="m16 16 4.5 4.5"></path></svg>
                  <input id="customerInquirySearch" type="search" placeholder="Search in inquiry history">
                </label>
                <label class="contact-history-filter" for="customerInquiryStatusFilter">
                  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"></path></svg>
                  <select id="customerInquiryStatusFilter">
                    <option value="all">All Status</option>
                    <option value="open">Open</option>
                    <option value="pending">Pending</option>
                    <option value="resolved">Resolved</option>
                  </select>
                </label>
              </div>

              <article class="chat-thread-card contact-inquiry-thread">
                <div class="chat-stream contact-history-stream" data-chat-stream id="customerInquiryHistoryStream">
                  <?php foreach ($inquiryTimeline as $inq): ?>
                    <?php
                      $inquiryHasAdminReply = trim((string) ($inq['admin_reply'] ?? '')) !== '';
                      $inquiryStatus = 'pending';
                      if ((string) ($inq['inquiry_status'] ?? '') === 'resolved') {
                        $inquiryStatus = 'resolved';
                      } elseif ($inquiryHasAdminReply) {
                        $inquiryStatus = 'open';
                      }
                      $inquiryStatusLabel = ucfirst($inquiryStatus);

                      $adminReplyAt = (string) ($inq['replied_at'] ?? $inq['resolved_at'] ?? $inq['created_at'] ?? '');
                      $adminReplyTimestamp = strtotime($adminReplyAt);
                      $isNewestAdminReply = $inquiryHasAdminReply
                        && $hasNewAdminReply
                        && $adminReplyTimestamp !== false
                        && $adminReplyTimestamp === $latestAdminReplyTimestamp;

                      $historySearchText = strtolower(trim(implode(' ', [
                        (string) ($inq['message_text'] ?? ''),
                        (string) ($inq['admin_reply'] ?? ''),
                      ])));
                    ?>
                    <div
                      class="contact-inquiry-entry"
                      data-customer-inquiry-entry="1"
                      data-customer-inquiry-status="<?php echo h($inquiryStatus); ?>"
                      data-customer-inquiry-search="<?php echo h($historySearchText); ?>"
                    >
                      <div class="contact-entry-meta-row">
                        <span class="contact-entry-date"><?php echo h(date('M d, Y', strtotime((string) ($inq['created_at'] ?? 'now')))); ?></span>
                        <div class="contact-entry-actions">
                          <span class="contact-inquiry-status status-<?php echo h($inquiryStatus); ?>"><?php echo h($inquiryStatusLabel); ?></span>
                          <form method="post" data-confirm-message="Delete this inquiry entry?">
                            <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                            <input type="hidden" name="action" value="customer_inquiry_delete">
                            <input type="hidden" name="inquiry_id" value="<?php echo (int) ($inq['id'] ?? 0); ?>">
                            <button type="submit" class="contact-inquiry-delete-btn">Delete</button>
                          </form>
                        </div>
                      </div>

                      <div class="chat-bubble mine contact-bubble contact-bubble-customer">
                        <div class="chat-bubble-head">
                          <span class="chat-sender"><span class="chat-avatar">YOU</span>You</span>
                          <span><?php echo h(format_datetime_ampm((string) ($inq['created_at'] ?? ''))); ?></span>
                        </div>
                        <p><?php echo h((string) ($inq['message_text'] ?? '')); ?></p>
                      </div>

                      <?php if ($inquiryHasAdminReply): ?>
                        <div class="chat-bubble theirs contact-bubble contact-bubble-admin <?php echo $isNewestAdminReply ? 'has-new-reply' : ''; ?>">
                          <div class="chat-bubble-head">
                            <span class="chat-sender"><span class="chat-avatar">AD</span>Admin</span>
                            <span><?php echo h(format_datetime_ampm($adminReplyAt)); ?></span>
                          </div>
                          <?php if ($isNewestAdminReply): ?>
                            <span class="contact-new-reply-inline">New</span>
                          <?php endif; ?>
                          <p><?php echo h((string) ($inq['admin_reply'] ?? '')); ?></p>
                        </div>
                      <?php endif; ?>
                    </div>
                  <?php endforeach; ?>

                  <?php if (trim((string) ($latestInquiry['admin_reply'] ?? '')) === ''): ?>
                    <div class="chat-bubble neutral contact-bubble contact-bubble-pending">
                      <div class="chat-bubble-head">
                        <span class="chat-sender"><span class="chat-avatar">AD</span>Admin</span>
                        <span>Pending</span>
                      </div>
                      <p>Waiting for admin response.</p>
                    </div>
                  <?php endif; ?>
                </div>
                <p id="customerInquiryHistoryEmpty" class="muted contact-history-empty" hidden>No inquiries match the current search/filter.</p>

                <form class="chat-composer contact-quick-reply" method="post" id="customerInquiryQuickReply">
                  <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                  <input type="hidden" name="action" value="customer_inquiry_add">
                  <input type="hidden" name="category" value="<?php echo h((string) ($latestInquiry['category'] ?? '')); ?>">
                  <textarea name="message_text" placeholder="Continue this conversation..." required></textarea>
                  <button type="submit">Send</button>
                </form>
              </article>
            <?php endif; ?>
          </div>
        </div>
        <div class="section">
          <h2>Staff Coordination Chat</h2>
          <?php if (empty($customerAssignedStaff)): ?>
            <p class="muted">No assigned staff available yet for your bookings.</p>
          <?php else: ?>
            <form class="grid" method="post" enctype="multipart/form-data">
              <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
              <input type="hidden" name="action" value="customer_add_message">
              <select name="booking_id" required>
                <option value="">Your Booking</option>
                <?php foreach ($customerAssignedStaff as $entry): ?>
                  <option value="<?php echo (int) $entry['booking_id']; ?>">#<?php echo (int) $entry['booking_id']; ?> - <?php echo h((string) $entry['event_date']); ?></option>
                <?php endforeach; ?>
              </select>
              <select name="staff_id" required>
                <option value="">Assigned Staff</option>
                <?php foreach ($customerAssignedStaff as $entry): ?>
                  <option value="<?php echo (int) $entry['staff_id']; ?>"><?php echo h((string) $entry['staff_name']); ?> (Booking #<?php echo (int) $entry['booking_id']; ?>)</option>
                <?php endforeach; ?>
              </select>
              <textarea class="full" name="message_text" placeholder="Reply to staff coordination message..."></textarea>
              <input class="full" type="file" name="attachment_file" accept="image/*,.pdf,.doc,.docx,.txt">
              <button class="full" type="submit">Send Reply to Staff</button>
            </form>
          <?php endif; ?>
          <?php if (empty($customerChatThreads)): ?>
            <p class="muted">No staff coordination messages yet. Start the conversation with your assigned team.</p>
          <?php else: ?>
            <div class="staff-messenger-app" data-staff-messenger-app="1">
              <aside class="staff-messenger-sidebar">
                <div class="staff-messenger-sidebar-head">
                  <strong>Conversations</strong>
                  <span>
                    <?php
                      $customerConversationCount = (int) count($customerChatThreads);
                      echo $customerConversationCount . ' ' . ($customerConversationCount === 1 ? 'conversation' : 'conversations');
                    ?>
                  </span>
                </div>
                <label class="staff-messenger-search" for="customerMessengerSearchInput">
                  <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"></circle><path d="m16 16 4.5 4.5"></path></svg>
                  <input id="customerMessengerSearchInput" type="search" placeholder="Search staff name" data-staff-messenger-search>
                </label>

                <div class="staff-messenger-list" data-staff-messenger-list>
                  <?php foreach ($customerChatThreads as $thread): ?>
                    <?php
                      $threadMessages = (array) ($thread['messages'] ?? []);
                      $lastMessage = !empty($threadMessages) ? $threadMessages[count($threadMessages) - 1] : null;
                      $lastPreview = trim((string) ($lastMessage['message_body'] ?? ''));
                      if ($lastPreview === '') {
                        $lastAttachmentName = trim((string) ($lastMessage['attachment_name'] ?? ''));
                        $lastAttachmentPath = trim((string) ($lastMessage['attachment_path'] ?? ''));
                        if ($lastAttachmentName !== '') {
                          $lastPreview = '[Attachment] ' . $lastAttachmentName;
                        } elseif ($lastAttachmentPath !== '') {
                          $lastPreview = '[Attachment] ' . basename($lastAttachmentPath);
                        } else {
                          $lastPreview = 'No messages yet';
                        }
                      }
                      if (strlen($lastPreview) > 56) {
                        $lastPreview = substr($lastPreview, 0, 56) . '...';
                      }

                      $lastTime = format_datetime_ampm((string) ($lastMessage['created_at'] ?? ''));
                      $threadId = 'customer-thread-' . (int) ($thread['booking_id'] ?? 0);
                      $staffName = trim((string) ($thread['staff_name'] ?? 'Staff'));
                      $searchName = strtolower($staffName !== '' ? $staffName : 'staff');
                      $avatarSeed = strtoupper(substr($staffName !== '' ? $staffName : 'ST', 0, 2));
                    ?>
                    <button
                      type="button"
                      class="staff-messenger-item"
                      data-staff-thread-target="<?php echo h($threadId); ?>"
                      data-staff-search="<?php echo h($searchName); ?>"
                    >
                      <span class="staff-messenger-item-avatar"><?php echo h($avatarSeed); ?></span>
                      <span class="staff-messenger-item-copy">
                        <strong><?php echo h($staffName); ?></strong>
                        <span>Booking #<?php echo (int) ($thread['booking_id'] ?? 0); ?></span>
                        <small><?php echo h($lastPreview); ?></small>
                      </span>
                      <time><?php echo h($lastTime); ?></time>
                    </button>
                  <?php endforeach; ?>
                </div>
              </aside>

              <section class="staff-messenger-stage">
                <?php foreach ($customerChatThreads as $thread): ?>
                  <?php
                    $threadId = 'customer-thread-' . (int) ($thread['booking_id'] ?? 0);
                    $staffName = trim((string) ($thread['staff_name'] ?? 'Staff'));
                  ?>
                  <article class="chat-thread-card staff-messenger-thread" id="<?php echo h($threadId); ?>" data-staff-thread-panel="1">
                    <div class="chat-thread-head staff-messenger-thread-head">
                      <div class="staff-messenger-thread-title">
                        <strong><?php echo h($staffName); ?></strong>
                        <span class="muted">Booking #<?php echo (int) ($thread['booking_id'] ?? 0); ?> • <?php echo h((string) ($thread['event_date'] ?? '')); ?></span>
                        <span class="staff-typing-indicator" data-staff-typing-indicator hidden>Typing...</span>
                      </div>
                      <form class="chat-thread-delete" method="post" onsubmit="return confirm('Delete this conversation thread?');">
                        <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                        <input type="hidden" name="action" value="customer_delete_conversation">
                        <input type="hidden" name="booking_id" value="<?php echo (int) ($thread['booking_id'] ?? 0); ?>">
                        <button type="submit">Delete</button>
                      </form>
                    </div>

                    <div class="chat-stream staff-messenger-stream" data-chat-stream>
                      <?php foreach ((array) ($thread['messages'] ?? []) as $msg): ?>
                        <?php
                          $senderRole = (string) ($msg['sender_role'] ?? 'unknown');
                          $isCustomerMessage = $senderRole === 'customer';
                          $bubbleClass = $isCustomerMessage ? 'mine' : 'theirs';
                          $senderLabel = $isCustomerMessage
                            ? ((string) ($thread['customer_name'] ?? '') !== '' ? (string) $thread['customer_name'] . ' (You)' : 'You')
                            : ($staffName !== '' ? $staffName : 'Staff/Admin');
                          $avatarLabel = $isCustomerMessage ? 'YO' : 'ST';
                          $messageBody = trim((string) ($msg['message_body'] ?? ''));
                          $attachmentPath = trim((string) ($msg['attachment_path'] ?? ''));
                          $attachmentName = trim((string) ($msg['attachment_name'] ?? ''));
                          $attachmentMime = strtolower(trim((string) ($msg['attachment_mime'] ?? '')));
                          $attachmentCanRender = $attachmentPath !== '' && preg_match('/^uploads\/messages\//', $attachmentPath);
                          $attachmentLabel = $attachmentName !== '' ? $attachmentName : basename($attachmentPath);
                          $attachmentIsImage = $attachmentCanRender && strpos($attachmentMime, 'image/') === 0;
                        ?>
                        <div class="chat-bubble <?php echo h($bubbleClass); ?>" data-message-role="<?php echo h($senderRole); ?>">
                          <div class="chat-bubble-head">
                            <span class="chat-sender"><span class="chat-avatar"><?php echo h($avatarLabel); ?></span><?php echo h($senderLabel); ?></span>
                            <span><?php echo h(format_datetime_ampm((string) ($msg['created_at'] ?? ''))); ?></span>
                          </div>
                          <?php if ($messageBody !== ''): ?>
                            <p><?php echo h($messageBody); ?></p>
                          <?php endif; ?>
                          <?php if ($attachmentCanRender): ?>
                            <div class="chat-attachment">
                              <?php if ($attachmentIsImage): ?>
                                <a class="chat-attachment-image-link" href="<?php echo h($attachmentPath); ?>" target="_blank" rel="noopener noreferrer">
                                  <img class="chat-attachment-image" src="<?php echo h($attachmentPath); ?>" alt="<?php echo h($attachmentLabel); ?>">
                                </a>
                              <?php else: ?>
                                <a class="chat-attachment-file" href="<?php echo h($attachmentPath); ?>" target="_blank" rel="noopener noreferrer">Download <?php echo h($attachmentLabel); ?></a>
                              <?php endif; ?>
                            </div>
                          <?php endif; ?>
                          <?php if ($isCustomerMessage): ?>
                            <span class="chat-message-status" data-message-status>Sent</span>
                          <?php endif; ?>
                        </div>
                      <?php endforeach; ?>
                    </div>

                    <form class="chat-composer staff-messenger-composer" method="post" enctype="multipart/form-data" data-staff-composer="1">
                      <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                      <input type="hidden" name="action" value="customer_add_message">
                      <input type="hidden" name="booking_id" value="<?php echo (int) ($thread['booking_id'] ?? 0); ?>">
                      <input type="hidden" name="staff_id" value="<?php echo (int) ($thread['staff_id'] ?? 0); ?>">

                      <div class="staff-messenger-compose-tools">
                        <label class="staff-messenger-attach-btn">
                          <input type="file" name="attachment_file" class="staff-messenger-attach-input" accept="image/*,.pdf,.doc,.docx,.txt" data-staff-attach-input>
                          <span>Attach File</span>
                        </label>
                        <span class="staff-messenger-attach-name" data-staff-attach-name>No attachment</span>
                      </div>

                      <textarea name="message_text" placeholder="Type a message..." data-staff-message-input></textarea>
                      <button type="submit">Send</button>
                    </form>
                  </article>
                <?php endforeach; ?>
              </section>
            </div>
          <?php endif; ?>
        </div>
      <?php elseif ($selectedFeature === 'feedback-ratings'): ?>
        <div class="section">
          <h2>Submit Feedback & Rating</h2>
          <form class="grid" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
            <input type="hidden" name="action" value="customer_feedback_add">
            <input type="hidden" name="booking_id" value="0">
            <p class="muted full">Booking is selected automatically from your latest completed event.</p>
            <select name="rating" required>
              <option value="5">5 - Excellent</option>
              <option value="4">4 - Very Good</option>
              <option value="3">3 - Good</option>
              <option value="2">2 - Fair</option>
              <option value="1">1 - Poor</option>
            </select>
            <textarea class="full" name="comments" placeholder="Share your experience..."></textarea>
            <button class="full" type="submit">Submit Feedback</button>
          </form>
        </div>
        <div class="section">
          <h2>Your Feedback History</h2>
          <table>
            <thead><tr><th>Booking</th><th>Rating</th><th>Comments</th><th>Created</th></tr></thead>
            <tbody>
              <?php foreach ($customerFeedback as $fb): ?>
                <tr>
                  <td>#<?php echo (int) $fb['booking_id']; ?></td>
                  <td><?php echo (int) $fb['rating']; ?>/5</td>
                  <td><?php echo h((string) ($fb['comments'] ?? '-')); ?></td>
                  <td><?php echo h((string) $fb['created_at']); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php elseif ($selectedFeature === 'settings'): ?>
        <div class="section client-settings-shell">
          <div class="client-settings-top">
            <div class="client-settings-copy">
              <p class="client-settings-kicker">Client Account Center</p>
              <h2>Settings</h2>
              <p class="sub">Manage your full name, username, password, and profile picture from one secure workspace.</p>
            </div>
            <div class="client-settings-status" aria-hidden="true">
              <span class="client-settings-badge">Profile Security</span>
              <p>Keep your identity details current so bookings, receipts, and notifications always stay accurate.</p>
            </div>
          </div>

          <form method="post" enctype="multipart/form-data" class="profile-settings-form profile-settings-inline client-settings-form" id="adminProfileSettingsForm">
            <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
            <input type="hidden" name="action" value="customer_profile_settings_update">

            <div class="client-settings-grid">
              <section class="profile-settings-section client-settings-card client-card-identity">
                <h3>Full Name</h3>
                <label for="adminProfileFullName">Full name</label>
                <input
                  id="adminProfileFullName"
                  name="full_name"
                  type="text"
                  value="<?php echo h($accountDisplayName); ?>"
                  minlength="2"
                  maxlength="120"
                  autocomplete="name"
                  required
                >
                <p class="profile-helper">Use your complete name as you want it displayed across your dashboard.</p>
                <p class="profile-error" id="adminFullNameError" hidden></p>
              </section>

              <section class="profile-settings-section client-settings-card client-card-username">
                <h3>Username</h3>
                <label for="adminProfileUsername">Username</label>
                <input
                  id="adminProfileUsername"
                  name="username"
                  type="text"
                  value="<?php echo h($accountUsername); ?>"
                  minlength="3"
                  maxlength="30"
                  autocomplete="username"
                  spellcheck="false"
                  pattern="[a-z0-9][a-z0-9._-]{2,29}"
                  required
                >
                <p class="profile-helper">Use 3-30 characters. Allowed: lowercase letters, numbers, dot, underscore, hyphen.</p>
                <p class="profile-error" id="adminUsernameError" hidden></p>
              </section>

              <section class="profile-settings-section client-settings-card client-card-password">
                <h3>Change Password</h3>
                <label for="adminCurrentPassword">Current password</label>
                <input id="adminCurrentPassword" name="current_password" type="password" autocomplete="current-password">

                <label for="adminNewPassword">New password</label>
                <input id="adminNewPassword" name="new_password" type="password" autocomplete="new-password">

                <label for="adminConfirmPassword">Confirm new password</label>
                <input id="adminConfirmPassword" name="confirm_password" type="password" autocomplete="new-password">

                <p class="profile-helper">Password must be at least 8 characters and include at least one letter and one number.</p>
                <p class="profile-error" id="adminPasswordError" hidden></p>
              </section>

              <section class="profile-settings-section client-settings-card client-settings-card-wide client-card-avatar">
                <h3>Profile Picture</h3>
                <div class="profile-picture-editor">
                  <div class="profile-picture-preview <?php echo $accountProfileImageUrl !== null ? 'has-image' : ''; ?>" id="adminProfilePreview" data-initial="<?php echo h($accountInitial); ?>">
                    <img
                      id="adminProfilePreviewImage"
                      src="<?php echo $accountProfileImageUrl !== null ? h($accountProfileImageUrl) : ''; ?>"
                      alt="Profile preview"
                      <?php echo $accountProfileImageUrl !== null ? '' : 'hidden'; ?>
                    >
                    <span class="profile-picture-fallback"><?php echo h($accountInitial); ?></span>
                  </div>

                  <div class="profile-picture-controls">
                    <input id="adminProfileImage" name="profile_image" type="file" accept="image/jpeg,image/png,image/webp,image/gif" hidden>
                    <label class="profile-upload-dropzone" id="adminProfileDropzone" for="adminProfileImage">
                      <strong>Upload image</strong>
                      <span>Click to browse or drag and drop JPG, PNG, WEBP, or GIF (max 3MB).</span>
                    </label>
                    <p class="profile-error" id="adminProfileImageError" hidden></p>
                  </div>
                </div>
              </section>
            </div>

            <div class="profile-settings-actions">
              <p class="client-settings-note">Changes are applied instantly after you save.</p>
              <button type="submit" class="profile-settings-save" data-loading-label="Saving changes...">Save Changes</button>
            </div>
          </form>
        </div>
      <?php elseif ($selectedFeature === 'customers'): ?>
        <div class="section customer-management-section">
          <div class="customer-management-hero">
            <div class="customer-management-head">
              <p class="customer-management-kicker">Customer operations</p>
              <h2>Manage Customers</h2>
              <p class="sub">Search, segment, and update customer accounts from a single command surface.</p>
            </div>
            <div class="customer-management-hero-actions">
              <button type="button" class="customer-create-button" data-open-customer-modal="create">Add Customer</button>
              <p class="customer-management-help muted">Use bulk actions for status changes and safe removals.</p>
            </div>
          </div>

          <div class="customer-metrics-grid">
            <article class="customer-metric-card">
              <span class="customer-metric-label">Total customers</span>
              <strong class="customer-metric-value"><?php echo number_format($customerStats['total']); ?></strong>
              <span class="customer-metric-note">All non-system customer accounts</span>
            </article>
            <article class="customer-metric-card customer-metric-card-success">
              <span class="customer-metric-label">Active accounts</span>
              <strong class="customer-metric-value"><?php echo number_format($customerStats['active']); ?></strong>
              <span class="customer-metric-note">Ready to book and sign in</span>
            </article>
            <article class="customer-metric-card customer-metric-card-muted">
              <span class="customer-metric-label">Inactive accounts</span>
              <strong class="customer-metric-value"><?php echo number_format($customerStats['inactive']); ?></strong>
              <span class="customer-metric-note">Temporarily suspended access</span>
            </article>
            <article class="customer-metric-card customer-metric-card-accent">
              <span class="customer-metric-label">Recent signups</span>
              <strong class="customer-metric-value"><?php echo number_format($customerStats['recent']); ?></strong>
              <span class="customer-metric-note">Created in the last 30 days</span>
            </article>
          </div>

          <div class="customer-management-toolbar">
            <label class="customer-management-search" for="customerManagementSearch">
              <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"></circle><path d="m16 16 4.5 4.5"></path></svg>
              <input id="customerManagementSearch" type="search" placeholder="Search name, email, or ID">
            </label>
            <select id="customerStatusFilter" class="customer-management-filter">
              <option value="all">All statuses</option>
              <option value="active">Active only</option>
              <option value="inactive">Inactive only</option>
            </select>
            <select id="customerCreatedFilter" class="customer-management-filter">
              <option value="all">Any join date</option>
              <option value="30">Last 30 days</option>
              <option value="90">Last 90 days</option>
              <option value="365">Last 12 months</option>
            </select>
            <select id="customerSortSelect" class="customer-management-filter">
              <option value="created-desc">Newest first</option>
              <option value="created-asc">Oldest first</option>
              <option value="name-asc">Name A-Z</option>
              <option value="name-desc">Name Z-A</option>
            </select>
          </div>

          <div class="customer-management-bulkbar">
            <div class="customer-management-bulkcopy">
              <strong id="customerSelectionCount" aria-live="polite">0 selected</strong>
              <span class="muted">Select rows to enable bulk status updates or removal.</span>
            </div>
            <form id="customerBulkStatusForm" class="inline-actions customer-bulk-form" method="post">
              <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
              <input type="hidden" name="action" value="customer_bulk_update_status">
              <input type="hidden" name="customer_ids" value="" data-customer-bulk-ids="status">
              <select name="is_active" required>
                <option value="1">Set selected active</option>
                <option value="0">Set selected inactive</option>
              </select>
              <button type="submit">Apply Status</button>
            </form>
            <form
              id="customerBulkDeleteForm"
              class="inline-actions customer-bulk-form"
              method="post"
              data-confirm-message="Delete the selected customers? This cannot be undone."
            >
              <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
              <input type="hidden" name="action" value="customer_bulk_delete">
              <input type="hidden" name="customer_ids" value="" data-customer-bulk-ids="delete">
              <button type="submit" class="customer-danger-button">Delete Selected</button>
            </form>
          </div>

          <div class="customer-management-table-wrap">
            <table class="customer-management-table">
              <thead>
                <tr>
                  <th class="customer-select-col"><input type="checkbox" id="customerSelectAll" aria-label="Select all customers"></th>
                  <th>Customer</th>
                  <th>Login</th>
                  <th>Status</th>
                  <th>Joined</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="customerManagementTableBody">
                <?php foreach ($customers as $c): ?>
                  <?php
                    $customerStatus = (int) $c['is_active'] === 1 ? 'active' : 'inactive';
                    $customerCreatedAt = (string) ($c['created_at'] ?? '');
                    $customerCreatedTs = strtotime($customerCreatedAt) ?: 0;
                    $customerCreatedLabel = $customerCreatedTs > 0 ? date('M j, Y', $customerCreatedTs) : '-';
                    $nameParts = preg_split('/\s+/', trim((string) ($c['full_name'] ?? '')));
                    $customerInitials = '';
                    if (is_array($nameParts)) {
                      foreach (array_slice($nameParts, 0, 2) as $part) {
                        $part = trim((string) $part);
                        if ($part !== '') {
                          $customerInitials .= strtoupper(substr($part, 0, 1));
                        }
                      }
                    }
                    if ($customerInitials === '') {
                      $customerInitials = 'CU';
                    }
                    $customerSearch = strtolower(trim(implode(' ', [
                      (string) ($c['full_name'] ?? ''),
                      (string) ($c['email'] ?? ''),
                      (string) ($c['id'] ?? ''),
                      $customerStatus,
                      $customerCreatedLabel,
                    ])));
                  ?>
                  <tr
                    data-customer-row="1"
                    data-customer-search="<?php echo h($customerSearch); ?>"
                    data-customer-status="<?php echo h($customerStatus); ?>"
                    data-customer-created-at="<?php echo h($customerCreatedAt); ?>"
                    data-customer-name="<?php echo h((string) $c['full_name']); ?>"
                    data-customer-email="<?php echo h((string) $c['email']); ?>"
                  >
                    <td>
                      <input
                        type="checkbox"
                        class="customer-row-checkbox"
                        value="<?php echo (int) $c['id']; ?>"
                        aria-label="Select customer #<?php echo (int) $c['id']; ?>"
                      >
                    </td>
                    <td>
                      <div class="customer-row-identity">
                        <span class="customer-row-avatar" aria-hidden="true"><?php echo h($customerInitials); ?></span>
                        <div>
                          <strong><?php echo h((string) $c['full_name']); ?></strong>
                          <span class="muted">Customer #<?php echo (int) $c['id']; ?></span>
                        </div>
                      </div>
                    </td>
                    <td>
                      <div class="customer-row-login">
                        <strong><?php echo h((string) $c['email']); ?></strong>
                        <span class="muted"><?php echo $customerCreatedLabel !== '-' ? h($customerCreatedLabel) : 'Join date unavailable'; ?></span>
                      </div>
                    </td>
                    <td>
                      <span class="badge customer-status-badge status-<?php echo h($customerStatus); ?>"><?php echo strtoupper($customerStatus); ?></span>
                    </td>
                    <td><?php echo h($customerCreatedLabel); ?></td>
                    <td>
                      <div class="customer-row-actions">
                        <button
                          type="button"
                          class="customer-row-edit"
                          data-open-customer-modal="edit"
                          data-customer-id="<?php echo (int) $c['id']; ?>"
                          data-customer-name="<?php echo h((string) $c['full_name']); ?>"
                          data-customer-email="<?php echo h((string) $c['email']); ?>"
                          data-customer-status="<?php echo (int) $c['is_active'] === 1 ? '1' : '0'; ?>"
                          data-customer-created-at="<?php echo h($customerCreatedAt); ?>"
                        >
                          Edit
                        </button>
                        <form method="post" data-confirm-message="Delete this customer account? This cannot be undone.">
                          <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                          <input type="hidden" name="action" value="customer_delete">
                          <input type="hidden" name="customer_id" value="<?php echo (int) $c['id']; ?>">
                          <button type="submit" class="customer-danger-button">Delete</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <p id="customerManagementEmpty" class="muted customer-management-empty" hidden>No customers match the current filters.</p>
          </div>
        </div>
      <?php elseif ($selectedFeature === 'staff'): ?>
        <div class="section">
          <h2>Create Staff Account</h2>
          <form class="grid" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
            <input type="hidden" name="action" value="staff_create">
            <input name="full_name" placeholder="Staff Full Name" required>
            <input name="username" placeholder="Username (e.g. staffjane)" required>
            <input name="password" type="password" minlength="8" placeholder="Password" required>
            <label><input type="checkbox" name="is_active" checked> Active Account</label>
            <button type="submit">Create Staff</button>
          </form>
        </div>
        <div class="section">
          <h2>Staff Accounts</h2>
          <table>
            <thead><tr><th>ID</th><th>Name</th><th>Email/Login</th><th>Status</th><th>Created</th></tr></thead>
            <tbody>
              <?php foreach ($staffAccounts as $s): ?>
                <tr>
                  <td><?php echo (int) $s['id']; ?></td>
                  <td><?php echo h((string) $s['full_name']); ?></td>
                  <td><?php echo h((string) $s['email']); ?></td>
                  <td><span class="badge"><?php echo (int) $s['is_active'] === 1 ? 'ACTIVE' : 'INACTIVE'; ?></span></td>
                  <td><?php echo h((string) $s['created_at']); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php elseif ($selectedFeature === 'packages'): ?>
        <div class="section">
          <h2>Add Package</h2>
          <form class="grid" method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
            <input type="hidden" name="action" value="package_add">
            <input name="package_name" placeholder="Package Name" required>
            <input name="price" type="number" step="0.01" min="0" placeholder="Price" required>
            <input class="full" name="description" placeholder="Description">
            <input class="full" name="package_image" type="file" accept="image/jpeg,image/png,image/webp,image/gif">
            <button class="full" type="submit">Add Package</button>
          </form>
        </div>
        <div class="section">
          <h2>Existing Packages</h2>
          <?php if (empty($packages)): ?>
            <p class="muted">No packages yet. Add your first package above.</p>
          <?php else: ?>
            <div class="admin-package-showcase">
              <?php foreach ($packages as $p): ?>
                <article class="admin-package-item">
                  <div class="admin-package-image-wrap">
                    <?php if (!empty($p['package_image'])): ?>
                      <img class="admin-package-image" src="<?php echo h((string) $p['package_image']); ?>" alt="<?php echo h((string) $p['package_name']); ?>">
                    <?php else: ?>
                      <div class="admin-package-image admin-package-image-fallback">No image</div>
                    <?php endif; ?>
                  </div>
                  <div class="admin-package-info">
                    <h3><?php echo h((string) $p['package_name']); ?></h3>
                    <p><?php echo h((string) ($p['description'] ?? 'No description')); ?></p>
                    <div class="admin-package-meta">
                      <span class="admin-package-price">$<?php echo number_format((float) $p['price'], 2); ?></span>
                      <span class="admin-package-tag">Existing Package</span>
                    </div>
                  </div>
                  <div class="admin-package-actions">
                    <details class="admin-package-editor">
                      <summary>Edit</summary>
                      <form class="admin-package-form" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                        <input type="hidden" name="action" value="package_update">
                        <input type="hidden" name="package_id" value="<?php echo (int) $p['id']; ?>">
                        <input name="package_name" value="<?php echo h((string) $p['package_name']); ?>" required>
                        <input name="description" value="<?php echo h((string) ($p['description'] ?? '')); ?>">
                        <input name="price" type="number" min="0" step="0.01" value="<?php echo h((string) $p['price']); ?>" required>
                        <input name="package_image" type="file" accept="image/jpeg,image/png,image/webp,image/gif">
                        <button type="submit">Update</button>
                      </form>
                    </details>
                    <form method="post" onsubmit="return confirm('Delete package?');">
                      <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                      <input type="hidden" name="action" value="package_delete">
                      <input type="hidden" name="package_id" value="<?php echo (int) $p['id']; ?>">
                      <button class="admin-package-delete-btn" type="submit">Delete</button>
                    </form>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php elseif ($selectedFeature === 'incoming-packages'): ?>
        <div class="section">
          <h2>Incoming Custom Packages</h2>
          <p class="sub">Review customer-built package requests and send approval decisions.</p>
          <?php if (empty($incomingCustomPackages)): ?>
            <p class="muted">No custom package requests submitted yet.</p>
          <?php else: ?>
            <div class="custom-package-table-wrap">
              <table>
                <thead><tr><th>Customer</th><th>Package</th><th>Event Details</th><th>Menu + Notes</th><th>Budget</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                  <?php foreach ($incomingCustomPackages as $request): ?>
                    <?php
                      $selectedDishes = decode_custom_package_dishes((string) ($request['selected_dishes_json'] ?? ''));
                      $statusValue = (string) ($request['status'] ?? 'pending');
                      $linkedBookingId = (int) ($request['converted_booking_id'] ?? 0);
                      $bookingTotalAmount = (float) ($request['booking_total_amount'] ?? ($request['approved_price'] ?? 0));
                      $bookingPaidAmount = (float) ($request['booking_paid_amount'] ?? 0);
                      $bookingRemainingAmount = max(0, round($bookingTotalAmount - $bookingPaidAmount, 2));
                      $assignedStaffCount = (int) ($request['assigned_staff_count'] ?? 0);
                      $assignedStaffNames = trim((string) ($request['assigned_staff_names'] ?? ''));
                      $bookingNotesText = (string) ($request['booking_notes'] ?? '');
                      $cancelReasonText = '';
                      $cancelReasonLabel = 'Cancellation reason:';
                      $cancelReasonPos = stripos($bookingNotesText, $cancelReasonLabel);
                      if ($cancelReasonPos !== false) {
                        $cancelReasonRaw = trim(substr($bookingNotesText, $cancelReasonPos + strlen($cancelReasonLabel)));
                        $cancelReasonText = trim((string) preg_split('/\r\n|\r|\n/', $cancelReasonRaw)[0]);
                      }
                      $isCanceledByCustomer = strtolower((string) ($request['booking_status'] ?? '')) === 'rejected' && stripos($bookingNotesText, 'Canceled by customer') !== false;
                    ?>
                    <tr>
                      <td>
                        <strong><?php echo h((string) ($request['customer_name'] ?? 'Customer')); ?></strong>
                        <br><span class="muted">ID #<?php echo (int) ($request['customer_id'] ?? 0); ?></span>
                      </td>
                      <td>
                        <strong><?php echo h((string) ($request['package_name'] ?? '-')); ?></strong>
                        <br><span class="muted">Request #<?php echo (int) ($request['id'] ?? 0); ?></span>
                        <br><span class="muted">Submitted: <?php echo h(format_datetime_ampm((string) ($request['created_at'] ?? ''))); ?></span>
                      </td>
                      <td>
                        <?php echo h((string) ($request['event_type'] ?? '-')); ?>
                        <br><?php echo h((string) ($request['event_date'] ?? '-')); ?><?php if (!empty($request['event_time'])): ?><br><?php echo h(format_time_ampm((string) $request['event_time'])); ?><?php endif; ?>
                        <br><span class="muted"><?php echo (int) ($request['guest_count'] ?? 0); ?> guests</span>
                      </td>
                      <td>
                        <?php if (!empty($selectedDishes)): ?>
                          <?php echo h(implode(', ', $selectedDishes)); ?>
                        <?php else: ?>
                          <span class="muted">No preselected dishes</span>
                        <?php endif; ?>
                        <?php if (!empty($request['menu_notes'])): ?>
                          <br><span class="muted">Notes: <?php echo h((string) $request['menu_notes']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($request['special_instructions'])): ?>
                          <br><span class="muted">Special: <?php echo h((string) $request['special_instructions']); ?></span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php echo h((string) ($request['budget_range'] ?? '-')); ?>
                        <?php if ($request['approved_price'] !== null): ?>
                          <br><span class="muted">Approved: $<?php echo number_format((float) $request['approved_price'], 2); ?></span>
                        <?php endif; ?>
                        <?php if ($linkedBookingId > 0): ?>
                          <br><span class="muted">Paid: $<?php echo number_format($bookingPaidAmount, 2); ?></span>
                          <br><span class="muted">Remaining: $<?php echo number_format($bookingRemainingAmount, 2); ?></span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <span class="badge status-<?php echo h($statusValue); ?>"><?php echo h(custom_package_status_label($statusValue)); ?></span>
                        <?php if ($linkedBookingId > 0): ?>
                          <br><span class="muted">Booking #<?php echo $linkedBookingId; ?><?php if (!empty($request['booking_status'])): ?> (<?php echo h(booking_status_label((string) $request['booking_status'])); ?>)<?php endif; ?></span>
                          <br><span class="muted">Staff: <?php echo $assignedStaffCount > 0 ? h($assignedStaffNames) : 'Not assigned'; ?></span>
                          <?php if ($isCanceledByCustomer): ?>
                            <br><span class="muted">Customer canceled<?php if ($cancelReasonText !== ''): ?>: <?php echo h($cancelReasonText); ?><?php endif; ?></span>
                          <?php endif; ?>
                        <?php endif; ?>
                        <?php if (!empty($request['rejection_reason'])): ?>
                          <br><span class="muted">Reason: <?php echo h((string) $request['rejection_reason']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($request['reviewed_at'])): ?>
                          <br><span class="muted">Reviewed: <?php echo h(format_datetime_ampm((string) $request['reviewed_at'])); ?><?php if (!empty($request['reviewed_by_name'])): ?> by <?php echo h((string) $request['reviewed_by_name']); ?><?php endif; ?></span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php if ($statusValue === 'pending'): ?>
                          <form class="custom-package-review-form" method="post">
                            <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                            <input type="hidden" name="action" value="custom_package_review">
                            <input type="hidden" name="request_id" value="<?php echo (int) $request['id']; ?>">
                            <input type="hidden" name="decision" value="approved" data-review-decision-input>
                            <textarea name="admin_adjustments" placeholder="Optional menu or setup adjustments"></textarea>
                            <input type="number" name="approved_price" step="0.01" min="0.01" placeholder="Approved price (required for approve)" data-approved-price-input>
                            <input type="text" name="rejection_reason" minlength="5" maxlength="255" placeholder="Reason (required for reject)" data-reject-reason-input>
                            <div class="custom-package-action-row">
                              <button type="submit" class="custom-package-approve-btn" data-review-decision="approved">Approve</button>
                              <button type="submit" class="custom-package-reject-btn" data-review-decision="rejected">Reject</button>
                            </div>
                          </form>
                        <?php else: ?>
                          <span class="muted">Reviewed</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      <?php elseif ($selectedFeature === 'bookings'): ?>
        <?php
          $bookingStatusCounts = [
            'pending' => 0,
            'approved' => 0,
            'completed' => 0,
            'rejected' => 0,
          ];
          foreach ($bookings as $bookingRow) {
            $statusKey = (string) ($bookingRow['status'] ?? '');
            if (isset($bookingStatusCounts[$statusKey])) {
              $bookingStatusCounts[$statusKey]++;
            }
          }
        ?>
        <div class="section booking-management-overview">
          <h2>Booking Management</h2>
          <p class="sub">Monitor booking flow, event details, and status progress in one view.</p>
          <div class="booking-kpi-grid">
            <article class="booking-kpi-card">
              <span class="booking-kpi-label">Total</span>
              <strong class="booking-kpi-value"><?php echo count($bookings); ?></strong>
            </article>
            <article class="booking-kpi-card">
              <span class="booking-kpi-label">Pending</span>
              <strong class="booking-kpi-value"><?php echo (int) $bookingStatusCounts['pending']; ?></strong>
            </article>
            <article class="booking-kpi-card">
              <span class="booking-kpi-label">Approved</span>
              <strong class="booking-kpi-value"><?php echo (int) $bookingStatusCounts['approved']; ?></strong>
            </article>
            <article class="booking-kpi-card">
              <span class="booking-kpi-label">Completed</span>
              <strong class="booking-kpi-value"><?php echo (int) $bookingStatusCounts['completed']; ?></strong>
            </article>
          </div>
        </div>
        <div class="section booking-management-compact">
          <div class="booking-toolbar">
            <div class="booking-status-tabs" role="tablist" aria-label="Quick booking status filter">
              <button type="button" class="booking-status-tab is-active" data-booking-status-tab="" aria-pressed="true">All Orders</button>
              <button type="button" class="booking-status-tab" data-booking-status-tab="pending" aria-pressed="false">Pending</button>
              <button type="button" class="booking-status-tab" data-booking-status-tab="approved" aria-pressed="false">Approved</button>
              <button type="button" class="booking-status-tab" data-booking-status-tab="completed" aria-pressed="false">Completed</button>
            </div>
            <label class="booking-toolbar-search" for="bookingTableSearch">
              <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.6-3.6"></path></svg>
              <input id="bookingTableSearch" type="search" placeholder="Search customer, location, package">
            </label>
            <label class="booking-toolbar-filter" for="bookingStatusFilter">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16l-6 7v6l-4 1v-7z"></path></svg>
              <select id="bookingStatusFilter" aria-label="Filter booking status">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="completed">Completed</option>
                <option value="rejected">Canceled</option>
              </select>
            </label>
          </div>
          <div class="booking-table-wrap">
            <table class="booking-management-table">
              <thead>
                <tr>
                  <th><input type="checkbox" aria-label="Select all bookings" disabled></th>
                  <th>Customer</th>
                  <th>ID Number</th>
                  <th>Event Date</th>
                  <th>Package</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($bookings as $b): ?>
                  <?php
                    $bookingStatus = strtolower((string) ($b['status'] ?? ''));
                    $bookingSearchIndex = strtolower(trim(implode(' ', [
                      (string) ($b['customer_name'] ?? ''),
                      (string) ($b['location'] ?? ''),
                      (string) ($b['package_name'] ?? 'Custom'),
                      (string) ($b['event_date'] ?? ''),
                      (string) ($b['event_time'] ?? ''),
                      (string) ($b['theme'] ?? ''),
                      (string) ($b['additional_services'] ?? ''),
                      (string) ($b['notes'] ?? ''),
                      (string) ($b['id'] ?? ''),
                    ])));
                  ?>
                  <tr data-booking-row="1" data-booking-status="<?php echo h($bookingStatus); ?>" data-booking-search="<?php echo h($bookingSearchIndex); ?>">
                    <td><input type="checkbox" aria-label="Select booking #<?php echo (int) $b['id']; ?>" disabled></td>
                    <td>
                      <strong><?php echo h((string) $b['customer_name']); ?></strong>
                      <br><span class="muted"><?php echo (int) $b['guest_count']; ?> guests</span>
                    </td>
                    <td>#<?php echo (int) $b['id']; ?></td>
                    <td>
                      <?php echo h((string) $b['event_date']); ?>
                      <?php if (!empty($b['event_time'])): ?><br><span class="muted"><?php echo h(format_time_ampm((string) $b['event_time'])); ?></span><?php endif; ?>
                      <br><span class="muted"><?php echo !empty($b['location']) ? h((string) $b['location']) : '-'; ?></span>
                    </td>
                    <td>
                      <?php echo h((string) ($b['package_name'] ?? 'Custom')); ?>
                      <br><span class="muted">$<?php echo number_format((float) $b['total_amount'], 2); ?></span>
                    </td>
                    <td>
                      <span class="badge status-<?php echo h((string) $b['status']); ?>"><?php echo h(booking_status_label((string) $b['status'])); ?></span>
                      <?php
                        $bookingNotesText = (string) ($b['notes'] ?? '');
                        $cancelReasonLabel = 'Cancellation reason:';
                        $cancelReasonPos = stripos($bookingNotesText, $cancelReasonLabel);
                        $cancelReasonText = '';
                        if ($cancelReasonPos !== false) {
                          $cancelReasonRaw = trim(substr($bookingNotesText, $cancelReasonPos + strlen($cancelReasonLabel)));
                          $cancelReasonText = trim((string) preg_split('/\r\n|\r|\n/', $cancelReasonRaw)[0]);
                        }
                      ?>
                      <?php if ($cancelReasonText !== ''): ?>
                        <br><span class="muted">Reason: <?php echo h($cancelReasonText); ?></span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div class="booking-actions-compact">
                        <details class="booking-edit-panel">
                          <summary>Edit</summary>
                          <form class="inline-actions booking-inline-actions" method="post">
                            <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                            <input type="hidden" name="action" value="booking_update">
                            <input type="hidden" name="booking_id" value="<?php echo (int) $b['id']; ?>">
                            <input type="date" name="event_date" value="<?php echo h((string) $b['event_date']); ?>" required>
                            <input type="time" name="event_time" value="<?php echo h((string) ($b['event_time'] ?? '')); ?>">
                            <input name="location" value="<?php echo h((string) ($b['location'] ?? '')); ?>" placeholder="Location">
                            <input type="number" name="guest_count" min="1" value="<?php echo (int) $b['guest_count']; ?>" required>
                            <input type="number" step="0.01" min="0" name="total_amount" value="<?php echo h((string) $b['total_amount']); ?>" required>
                            <select name="status">
                              <?php foreach (['pending','approved','rejected','completed'] as $s): ?>
                                <option value="<?php echo $s; ?>" <?php echo $b['status'] === $s ? 'selected' : ''; ?>><?php echo strtoupper(booking_status_label($s)); ?></option>
                              <?php endforeach; ?>
                            </select>
                            <input name="notes" value="<?php echo h((string) ($b['notes'] ?? '')); ?>" placeholder="Notes">
                            <button type="submit">Save</button>
                          </form>
                        </details>
                        <?php if (!empty($b['theme']) || !empty($b['additional_services']) || !empty($b['notes'])): ?>
                          <details class="booking-edit-panel booking-more-panel">
                            <summary>More</summary>
                            <div class="booking-extra-notes">
                              <?php if (!empty($b['theme'])): ?><p><strong>Theme:</strong> <?php echo h((string) $b['theme']); ?></p><?php endif; ?>
                              <?php if (!empty($b['additional_services'])): ?><p><strong>Customization:</strong> <?php echo h((string) $b['additional_services']); ?></p><?php endif; ?>
                              <?php if (!empty($b['notes'])): ?><p><strong>Details:</strong> <?php echo h((string) $b['notes']); ?></p><?php endif; ?>
                            </div>
                          </details>
                        <?php endif; ?>
                        <form class="booking-delete-form" method="post" onsubmit="return confirm('Delete booking?');">
                          <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                          <input type="hidden" name="action" value="booking_delete">
                          <input type="hidden" name="booking_id" value="<?php echo (int) $b['id']; ?>">
                          <button type="submit">Delete</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php elseif ($selectedFeature === 'staff-assignment'): ?>
        <?php
          $assignmentStaffLookup = [];
          $assignmentBookingLookup = [];
          foreach ($assignments as $assignmentRow) {
            $assignmentStaffName = trim((string) ($assignmentRow['staff_name'] ?? ''));
            if ($assignmentStaffName !== '') {
              $assignmentStaffLookup[strtolower($assignmentStaffName)] = $assignmentStaffName;
            }

            $assignmentBookingId = (int) ($assignmentRow['booking_id'] ?? 0);
            if ($assignmentBookingId > 0) {
              $assignmentBookingLookup[$assignmentBookingId] = true;
            }
          }
          natcasesort($assignmentStaffLookup);
        ?>

        <div class="section staff-assignment-overview">
          <h2>Staff Assignment Management</h2>
          <p class="sub">Coordinate booking coverage and monitor assignment workload in one place.</p>
          <div class="staff-assignment-kpi-grid">
            <article class="staff-assignment-kpi-card">
              <span class="staff-assignment-kpi-label">Assignments</span>
              <strong class="staff-assignment-kpi-value"><?php echo count($assignments); ?></strong>
            </article>
            <article class="staff-assignment-kpi-card">
              <span class="staff-assignment-kpi-label">Assigned Staff</span>
              <strong class="staff-assignment-kpi-value"><?php echo count($assignmentStaffLookup); ?></strong>
            </article>
            <article class="staff-assignment-kpi-card">
              <span class="staff-assignment-kpi-label">Covered Bookings</span>
              <strong class="staff-assignment-kpi-value"><?php echo count($assignmentBookingLookup); ?></strong>
            </article>
            <article class="staff-assignment-kpi-card">
              <span class="staff-assignment-kpi-label">Available Staff</span>
              <strong class="staff-assignment-kpi-value"><?php echo count($staffUsers); ?></strong>
            </article>
          </div>
        </div>

        <div class="section staff-assignment-create">
          <h2>Assign Staff to Event</h2>
          <form class="grid staff-assignment-form" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
            <input type="hidden" name="action" value="assign_staff">
            <select name="booking_id" required>
              <option value="">Booking</option>
              <?php foreach ($bookings as $b): ?>
                <option value="<?php echo (int) $b['id']; ?>">#<?php echo (int) $b['id']; ?> - <?php echo h((string) $b['customer_name']); ?> (<?php echo h((string) $b['event_date']); ?>)</option>
              <?php endforeach; ?>
            </select>
            <select name="staff_id" required>
              <option value="">Staff</option>
              <?php foreach ($staffUsers as $s): ?>
                <option value="<?php echo (int) $s['id']; ?>"><?php echo h((string) $s['full_name']); ?></option>
              <?php endforeach; ?>
            </select>
            <button type="submit">Assign</button>
          </form>
        </div>

        <div class="section staff-assignment-list">
          <div class="staff-assignment-head">
            <h2>Current Assignments</h2>
            <p class="muted">Search and filter assignments quickly.</p>
          </div>

          <div class="staff-assignment-toolbar">
            <label class="staff-assignment-search" for="staffAssignmentSearch">
              <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.6-3.6"></path></svg>
              <input id="staffAssignmentSearch" type="search" placeholder="Search booking, customer, staff">
            </label>
            <label class="staff-assignment-filter" for="staffAssignmentStaffFilter">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16l-6 7v6l-4 1v-7z"></path></svg>
              <select id="staffAssignmentStaffFilter" aria-label="Filter by staff member">
                <option value="">All Staff</option>
                <?php foreach ($assignmentStaffLookup as $staffKey => $staffName): ?>
                  <option value="<?php echo h((string) $staffKey); ?>"><?php echo h((string) $staffName); ?></option>
                <?php endforeach; ?>
              </select>
            </label>
          </div>

          <div class="staff-assignment-table-wrap">
            <table class="staff-assignment-table">
              <thead><tr><th>Booking</th><th>Customer</th><th>Staff</th><th>Assigned</th><th>Action</th></tr></thead>
              <tbody>
                <?php if (empty($assignments)): ?>
                  <tr class="staff-assignment-empty-row">
                    <td colspan="5"><span class="muted">No assignments yet.</span></td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($assignments as $a): ?>
                    <?php
                      $assignmentStaffName = trim((string) ($a['staff_name'] ?? ''));
                      $assignmentStaffKey = strtolower($assignmentStaffName);
                      $assignmentSearchText = strtolower(trim(implode(' ', [
                        (string) ($a['booking_id'] ?? ''),
                        (string) ($a['event_date'] ?? ''),
                        (string) ($a['customer_name'] ?? ''),
                        (string) ($a['staff_name'] ?? ''),
                        (string) ($a['assigned_at'] ?? ''),
                      ])));
                    ?>
                    <tr data-assignment-row="1" data-assignment-staff="<?php echo h($assignmentStaffKey); ?>" data-assignment-search="<?php echo h($assignmentSearchText); ?>">
                      <td><strong>#<?php echo (int) $a['booking_id']; ?></strong><br><span class="muted"><?php echo h((string) $a['event_date']); ?></span></td>
                      <td><?php echo h((string) $a['customer_name']); ?></td>
                      <td><?php echo h((string) $a['staff_name']); ?></td>
                      <td><?php echo h(format_datetime_ampm((string) ($a['assigned_at'] ?? ''))); ?></td>
                      <td>
                        <form method="post">
                          <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                          <input type="hidden" name="action" value="remove_assignment">
                          <input type="hidden" name="assignment_id" value="<?php echo (int) $a['id']; ?>">
                          <button type="submit" class="assignment-remove-btn">Remove</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php elseif ($selectedFeature === 'payments'): ?>
        <?php
          $paymentTotalAmount = 0.0;
          $paymentStatusCounts = [
            'paid' => 0,
            'pending' => 0,
            'failed' => 0,
          ];
          $paymentTypeOptions = [];

          foreach ($payments as $paymentRow) {
            $paymentTotalAmount += (float) ($paymentRow['amount'] ?? 0);
            $paymentStatusKey = strtolower(trim((string) ($paymentRow['status'] ?? 'pending')));
            $paymentTypeKey = strtolower(trim((string) ($paymentRow['payment_type'] ?? '')));
            if (isset($paymentStatusCounts[$paymentStatusKey])) {
              $paymentStatusCounts[$paymentStatusKey]++;
            }
            if ($paymentTypeKey !== '') {
              $paymentTypeOptions[$paymentTypeKey] = (string) ($paymentRow['payment_type'] ?? $paymentTypeKey);
            }
          }

          ksort($paymentTypeOptions);
        ?>

        <div class="section payment-management-overview">
          <h2>Payment Management</h2>
          <p class="sub">Track payment flow, review transaction status, and keep records clean.</p>
          <div class="payment-kpi-grid">
            <article class="payment-kpi-card">
              <span class="payment-kpi-label">Records</span>
              <strong class="payment-kpi-value"><?php echo count($payments); ?></strong>
            </article>
            <article class="payment-kpi-card">
              <span class="payment-kpi-label">Paid</span>
              <strong class="payment-kpi-value"><?php echo (int) $paymentStatusCounts['paid']; ?></strong>
            </article>
            <article class="payment-kpi-card">
              <span class="payment-kpi-label">Pending</span>
              <strong class="payment-kpi-value"><?php echo (int) $paymentStatusCounts['pending']; ?></strong>
            </article>
            <article class="payment-kpi-card">
              <span class="payment-kpi-label">Total Amount</span>
              <strong class="payment-kpi-value">$<?php echo number_format($paymentTotalAmount, 2); ?></strong>
            </article>
          </div>
        </div>

        <div class="section payment-records-section">
          <div class="payment-toolbar">
            <label class="payment-toolbar-search" for="paymentTableSearch">
              <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.6-3.6"></path></svg>
              <input id="paymentTableSearch" type="search" placeholder="Search customer, transaction, booking #">
            </label>
            <label class="payment-toolbar-filter" for="paymentStatusFilter">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16l-6 7v6l-4 1v-7z"></path></svg>
              <select id="paymentStatusFilter" aria-label="Filter payment status">
                <option value="">All Status</option>
                <option value="paid">Paid</option>
                <option value="pending">Pending</option>
                <option value="failed">Failed</option>
              </select>
            </label>
            <label class="payment-toolbar-filter" for="paymentTypeFilter">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16l-6 7v6l-4 1v-7z"></path></svg>
              <select id="paymentTypeFilter" aria-label="Filter payment type">
                <option value="">All Types</option>
                <?php foreach ($paymentTypeOptions as $paymentTypeKey => $paymentTypeLabel): ?>
                  <option value="<?php echo h($paymentTypeKey); ?>"><?php echo h($paymentTypeLabel); ?></option>
                <?php endforeach; ?>
              </select>
            </label>
          </div>

          <div class="payment-records-table-wrap">
            <table class="payment-management-table">
              <thead><tr><th>Booking</th><th>Customer</th><th>Amount</th><th>Type</th><th>Status</th><th>Transaction</th><th>Date &amp; Time</th><th>Action</th></tr></thead>
              <tbody>
                <?php foreach ($payments as $p): ?>
                  <?php
                    $paymentStatus = strtolower(trim((string) ($p['status'] ?? 'pending')));
                    $paymentType = strtolower(trim((string) ($p['payment_type'] ?? '')));
                    $paymentStatusClass = preg_replace('/[^a-z0-9_-]+/', '-', $paymentStatus);
                    $paymentSearchText = strtolower(trim(implode(' ', [
                      (string) ($p['booking_id'] ?? ''),
                      (string) ($p['customer_name'] ?? ''),
                      (string) ($p['transaction_ref'] ?? ''),
                      (string) ($p['payment_type'] ?? ''),
                      (string) ($p['status'] ?? ''),
                      (string) ($p['paid_at'] ?? $p['created_at'] ?? ''),
                    ])));
                  ?>
                  <tr data-payment-row="1" data-payment-status="<?php echo h($paymentStatus); ?>" data-payment-type="<?php echo h($paymentType); ?>" data-payment-search="<?php echo h($paymentSearchText); ?>">
                    <td>#<?php echo (int) $p['booking_id']; ?></td>
                    <td><strong><?php echo h((string) $p['customer_name']); ?></strong></td>
                    <td><strong>$<?php echo number_format((float) $p['amount'], 2); ?></strong></td>
                    <td><?php echo h((string) $p['payment_type']); ?></td>
                    <td><span class="badge payment-status-badge status-<?php echo h((string) $paymentStatusClass); ?>"><?php echo h((string) $p['status']); ?></span></td>
                    <td><?php echo h((string) ($p['transaction_ref'] ?? '-')); ?></td>
                    <td><?php echo h(format_datetime_ampm((string) ($p['paid_at'] ?? $p['created_at'] ?? ''))); ?></td>
                    <td>
                      <form method="post" onsubmit="return confirm('Delete payment record?');">
                        <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                        <input type="hidden" name="action" value="payment_delete">
                        <input type="hidden" name="payment_id" value="<?php echo (int) $p['id']; ?>">
                        <button type="submit">Delete</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php elseif ($selectedFeature === 'inventory'): ?>
        <?php
          $inventoryTotalItems = count($inventory);
          $inventoryLowStockItems = 0;
          $inventoryInStockItems = 0;
          $inventoryTrackedUnits = 0.0;

          foreach ($inventory as $inventoryRow) {
            $rowQuantity = (float) ($inventoryRow['quantity'] ?? 0);
            $rowThreshold = (float) ($inventoryRow['low_stock_threshold'] ?? 0);
            $inventoryTrackedUnits += $rowQuantity;
            if ($rowQuantity <= $rowThreshold) {
              $inventoryLowStockItems++;
            } else {
              $inventoryInStockItems++;
            }
          }
        ?>

        <div class="section inventory-management-overview">
          <h2>Inventory Management</h2>
          <p class="sub">Monitor stock health, update records, and resolve low-stock risks quickly.</p>
          <div class="inventory-kpi-grid">
            <article class="inventory-kpi-card">
              <span class="inventory-kpi-label">Items</span>
              <strong class="inventory-kpi-value"><?php echo (int) $inventoryTotalItems; ?></strong>
            </article>
            <article class="inventory-kpi-card">
              <span class="inventory-kpi-label">Low Stock</span>
              <strong class="inventory-kpi-value"><?php echo (int) $inventoryLowStockItems; ?></strong>
            </article>
            <article class="inventory-kpi-card">
              <span class="inventory-kpi-label">In Stock</span>
              <strong class="inventory-kpi-value"><?php echo (int) $inventoryInStockItems; ?></strong>
            </article>
            <article class="inventory-kpi-card">
              <span class="inventory-kpi-label">Tracked Units</span>
              <strong class="inventory-kpi-value"><?php echo h(format_stock_quantity($inventoryTrackedUnits)); ?></strong>
            </article>
          </div>
        </div>

        <div class="inventory-top-grid">
          <div class="section">
            <div class="inventory-section-head">
              <h2>Low Stock Alerts</h2>
              <span class="inventory-alert-pill"><?php echo (int) count($lowStockItems); ?> flagged</span>
            </div>
            <?php if (empty($lowStockItems)): ?>
              <p class="muted">No low-stock items right now.</p>
            <?php else: ?>
              <div class="inventory-table-wrap">
                <table class="inventory-table">
                  <thead><tr><th>Item</th><th>Category</th><th>Current Stock</th><th>Unit</th><th>Threshold</th><th>Status</th></tr></thead>
                  <tbody>
                    <?php foreach ($lowStockItems as $alert): ?>
                      <?php
                        $alertUnit = trim((string) ($alert['unit'] ?? 'pcs'));
                        if ($alertUnit === '') {
                          $alertUnit = 'pcs';
                        }
                      ?>
                      <tr>
                        <td><strong><?php echo h((string) $alert['item_name']); ?></strong></td>
                        <td><?php echo h((string) ($alert['category'] ?? '-')); ?></td>
                        <td><?php echo h(format_stock_quantity((float) $alert['quantity'])); ?></td>
                        <td><?php echo h($alertUnit); ?></td>
                        <td><?php echo h(format_stock_quantity((float) $alert['low_stock_threshold'])); ?></td>
                        <td><span class="inventory-status inventory-status-low">Low</span></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          </div>

          <div class="section">
            <div class="inventory-section-head">
              <h2>Add Inventory Item</h2>
            </div>
            <form class="grid inventory-add-form" method="post">
              <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
              <input type="hidden" name="action" value="inventory_add">
              <input name="item_name" placeholder="Item Name" required>
              <input name="category" placeholder="Category">
              <input type="number" step="0.01" min="0" name="quantity" placeholder="Quantity" required>
              <input name="unit" placeholder="Unit (e.g., pcs, kg, tray)" required>
              <input type="number" step="0.01" min="0" name="low_stock_threshold" placeholder="Low Stock Threshold" required>
              <button class="full inventory-primary-btn" type="submit">Add Item</button>
            </form>
          </div>
        </div>

        <div class="section inventory-list-section">
          <div class="inventory-section-head">
            <h2>Inventory List</h2>
            <p class="muted">Search, filter, and edit stock records with a cleaner workflow.</p>
          </div>

          <div class="inventory-toolbar">
            <label class="inventory-search-wrap" for="inventorySearchInput">
              <span>Search</span>
              <input id="inventorySearchInput" type="search" placeholder="Search item, category, or unit">
            </label>
            <label for="inventoryStatusFilter">
              <span>Status</span>
              <select id="inventoryStatusFilter">
                <option value="all">All</option>
                <option value="in-stock">In Stock</option>
                <option value="low">Low</option>
              </select>
            </label>
            <label for="inventorySortSelect">
              <span>Sort</span>
              <select id="inventorySortSelect">
                <option value="name-asc">Name (A-Z)</option>
                <option value="stock-desc">Stock (High-Low)</option>
                <option value="stock-asc">Stock (Low-High)</option>
                <option value="threshold-asc">Threshold (Low-High)</option>
                <option value="threshold-desc">Threshold (High-Low)</option>
              </select>
            </label>
          </div>

          <div class="inventory-table-wrap">
            <table class="inventory-table" id="inventoryListTable">
              <thead><tr><th>Item</th><th>Category</th><th>Stock</th><th>Unit</th><th>Threshold</th><th>Status</th><th>Actions</th></tr></thead>
              <tbody id="inventoryListBody">
                <?php foreach ($inventory as $i): ?>
                  <?php
                    $itemName = trim((string) ($i['item_name'] ?? 'Item'));
                    $itemCategory = trim((string) ($i['category'] ?? ''));
                    $itemUnit = trim((string) ($i['unit'] ?? 'pcs'));
                    if ($itemUnit === '') {
                      $itemUnit = 'pcs';
                    }
                    $itemStock = (float) ($i['quantity'] ?? 0);
                    $itemThreshold = (float) ($i['low_stock_threshold'] ?? 0);
                    $isLowStock = $itemStock <= $itemThreshold;
                    $stockStatusKey = $isLowStock ? 'low' : 'in-stock';
                  ?>
                  <tr
                    data-inventory-row="1"
                    data-item-name="<?php echo h($itemName); ?>"
                    data-category="<?php echo h($itemCategory); ?>"
                    data-unit="<?php echo h($itemUnit); ?>"
                    data-stock="<?php echo h((string) $itemStock); ?>"
                    data-threshold="<?php echo h((string) $itemThreshold); ?>"
                    data-status="<?php echo h($stockStatusKey); ?>"
                  >
                    <td class="inventory-col-item"><strong><?php echo h($itemName); ?></strong></td>
                    <td><?php echo h($itemCategory !== '' ? $itemCategory : '-'); ?></td>
                    <td><?php echo h(format_stock_quantity($itemStock)); ?></td>
                    <td><?php echo h($itemUnit); ?></td>
                    <td><?php echo h(format_stock_quantity($itemThreshold)); ?></td>
                    <td>
                      <span class="inventory-status <?php echo $isLowStock ? 'inventory-status-low' : 'inventory-status-ok'; ?>">
                        <?php echo $isLowStock ? 'Low' : 'In Stock'; ?>
                      </span>
                    </td>
                    <td>
                      <div class="inventory-action-group">
                        <button
                          type="button"
                          class="inventory-action-btn inventory-edit-btn"
                          data-open-inventory-edit="1"
                          data-item-id="<?php echo (int) $i['id']; ?>"
                          data-item-name="<?php echo h($itemName); ?>"
                          data-category="<?php echo h($itemCategory); ?>"
                          data-quantity="<?php echo h((string) $itemStock); ?>"
                          data-unit="<?php echo h($itemUnit); ?>"
                          data-threshold="<?php echo h((string) $itemThreshold); ?>"
                        >
                          Edit
                        </button>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
                <tr id="inventoryListEmptyRow" class="inventory-empty-row" <?php echo empty($inventory) ? '' : 'hidden'; ?>>
                  <td colspan="7">
                    <span class="muted"><?php echo empty($inventory) ? 'No inventory items yet. Add your first item above.' : 'No inventory items match the current search/filter.'; ?></span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="inventory-edit-backdrop" id="inventoryEditBackdrop" hidden>
          <div class="inventory-edit-modal" role="dialog" aria-modal="true" aria-labelledby="inventoryEditTitle">
            <div class="inventory-edit-head">
              <div>
                <h2 id="inventoryEditTitle">Edit Inventory Item</h2>
                <p>Update stock values without cluttering the list view.</p>
              </div>
              <button type="button" class="inventory-edit-close" id="inventoryEditCloseBtn" aria-label="Close edit panel">Close</button>
            </div>
            <form method="post" class="inventory-edit-form" id="inventoryEditForm">
              <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
              <input type="hidden" name="action" value="inventory_update">
              <input type="hidden" name="item_id" id="inventoryEditItemId" value="0">

              <div class="inventory-edit-grid">
                <label for="inventoryEditItemName">Item Name</label>
                <input id="inventoryEditItemName" name="item_name" required>

                <label for="inventoryEditCategory">Category</label>
                <input id="inventoryEditCategory" name="category" placeholder="Category">

                <label for="inventoryEditQuantity">Quantity</label>
                <input id="inventoryEditQuantity" type="number" step="0.01" min="0" name="quantity" required>

                <label for="inventoryEditUnit">Unit</label>
                <input id="inventoryEditUnit" name="unit" placeholder="Unit (e.g., pcs, kg, tray)" required>

                <label for="inventoryEditThreshold">Low Stock Threshold</label>
                <input id="inventoryEditThreshold" type="number" step="0.01" min="0" name="low_stock_threshold" required>
              </div>

              <div class="inventory-edit-actions">
                <button type="button" class="inventory-secondary-btn" id="inventoryEditCancelBtn">Cancel</button>
                <button type="submit" class="inventory-primary-btn">Save Changes</button>
                <button
                  type="submit"
                  class="inventory-action-btn inventory-delete-btn inventory-modal-delete-btn"
                  name="action"
                  value="inventory_delete"
                  formnovalidate
                  onclick="return confirm('Delete inventory item?');"
                >
                  Delete Item
                </button>
              </div>
            </form>
          </div>
        </div>

        <div class="section">
          <h2>Stock Movement History</h2>
          <?php if (empty($inventoryMovements)): ?>
            <p class="muted">No inventory movement logs yet.</p>
          <?php else: ?>
            <div class="inventory-table-wrap">
              <table class="inventory-table">
                <thead><tr><th>Time</th><th>Item</th><th>Type</th><th>Change</th><th>Before</th><th>After</th><th>Actor</th><th>Note</th></tr></thead>
              <tbody>
                <?php foreach ($inventoryMovements as $movement): ?>
                  <tr>
                    <td><?php echo h(format_datetime_ampm((string) $movement['created_at'])); ?></td>
                    <td><?php echo h((string) ($movement['item_name'] ?? ('Item#' . (string) ($movement['inventory_item_id'] ?? 'N/A')))); ?></td>
                    <td><span class="badge"><?php echo h(strtoupper((string) $movement['movement_type'])); ?></span></td>
                    <td><?php echo h(format_stock_quantity((float) $movement['quantity_change'])); ?></td>
                    <td><?php echo $movement['quantity_before'] === null ? '-' : h(format_stock_quantity((float) $movement['quantity_before'])); ?></td>
                    <td><?php echo $movement['quantity_after'] === null ? '-' : h(format_stock_quantity((float) $movement['quantity_after'])); ?></td>
                    <td><?php echo h((string) ($movement['actor_name'] ?? ('User#' . (string) ($movement['actor_user_id'] ?? 'system')))); ?></td>
                    <td><?php echo h((string) ($movement['movement_note'] ?? '-')); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      <?php elseif ($selectedFeature === 'reports'): ?>
        <?php
          $reportTotalBookings = 0;
          foreach ($reportStatus as $statusRow) {
            $reportTotalBookings += (int) ($statusRow['total'] ?? 0);
          }

          $reportLatestRevenue = 0.0;
          if (!empty($reportRevenue)) {
            $reportLatestRevenue = (float) ($reportRevenue[0]['revenue'] ?? 0);
          }

          $reportTotalTrackedRevenue = 0.0;
          foreach ($reportRevenue as $revenueRow) {
            $reportTotalTrackedRevenue += (float) ($revenueRow['revenue'] ?? 0);
          }

          $reportTopCustomerName = !empty($reportTopCustomers)
            ? (string) ($reportTopCustomers[0]['full_name'] ?? 'N/A')
            : 'N/A';

          $reportCurrentMonthKey = date('Y-m');
          $reportPreviousMonthKey = date('Y-m', strtotime('-1 month'));

          $reportBookingsCurrentMonth = 0;
          $reportBookingsPreviousMonth = 0;
          $reportTopCustomerCurrentMonth = 0;
          $reportTopCustomerPreviousMonth = 0;

          $reportPaymentsCurrentMonth = 0.0;
          $reportPaymentsPreviousMonth = 0.0;

          $reportingBookingDataset = [];
          $reportingPaymentDataset = [];
          $reportingCustomerOptions = [];

          foreach ($bookings as $bookingRow) {
            $bookingDate = trim((string) ($bookingRow['event_date'] ?? ''));
            $bookingCustomerName = trim((string) ($bookingRow['customer_name'] ?? 'Customer'));
            if ($bookingCustomerName === '') {
              $bookingCustomerName = 'Customer';
            }

            if ($bookingDate !== '') {
              $reportingBookingDataset[] = [
                'date' => $bookingDate,
                'customer' => $bookingCustomerName,
                'amount' => (float) ($bookingRow['total_amount'] ?? 0),
                'status' => (string) ($bookingRow['status'] ?? ''),
              ];

              $bookingMonthKey = date('Y-m', strtotime($bookingDate));
              if ($bookingMonthKey === $reportCurrentMonthKey) {
                $reportBookingsCurrentMonth++;
                if ($bookingCustomerName === $reportTopCustomerName) {
                  $reportTopCustomerCurrentMonth++;
                }
              } elseif ($bookingMonthKey === $reportPreviousMonthKey) {
                $reportBookingsPreviousMonth++;
                if ($bookingCustomerName === $reportTopCustomerName) {
                  $reportTopCustomerPreviousMonth++;
                }
              }
            }

            $reportingCustomerOptions[$bookingCustomerName] = true;
          }

          foreach ($payments as $paymentRow) {
            $paymentDateRaw = trim((string) ($paymentRow['paid_at'] ?? $paymentRow['created_at'] ?? ''));
            $paymentCustomerName = trim((string) ($paymentRow['customer_name'] ?? 'Customer'));
            if ($paymentCustomerName === '') {
              $paymentCustomerName = 'Customer';
            }

            if ($paymentDateRaw === '') {
              continue;
            }

            $reportingPaymentDataset[] = [
              'date' => $paymentDateRaw,
              'customer' => $paymentCustomerName,
              'amount' => (float) ($paymentRow['amount'] ?? 0),
              'status' => (string) ($paymentRow['status'] ?? ''),
              'payment_type' => (string) ($paymentRow['payment_type'] ?? 'deposit'),
            ];

            $paymentMonthKey = date('Y-m', strtotime($paymentDateRaw));
            if ((string) ($paymentRow['status'] ?? '') === 'paid') {
              if ($paymentMonthKey === $reportCurrentMonthKey) {
                $reportPaymentsCurrentMonth += (float) ($paymentRow['amount'] ?? 0);
              } elseif ($paymentMonthKey === $reportPreviousMonthKey) {
                $reportPaymentsPreviousMonth += (float) ($paymentRow['amount'] ?? 0);
              }
            }

            $reportingCustomerOptions[$paymentCustomerName] = true;
          }

          $reportingCustomerList = array_keys($reportingCustomerOptions);
          natcasesort($reportingCustomerList);

          $reportTrendSummary = static function (float $currentValue, float $previousValue, string $suffix = 'this month'): array {
            if ($currentValue <= 0.0 && $previousValue <= 0.0) {
              return ['class' => 'flat', 'text' => 'No change ' . $suffix];
            }

            if ($previousValue <= 0.0) {
              return ['class' => 'up', 'text' => '+100.0% ' . $suffix];
            }

            $change = (($currentValue - $previousValue) / $previousValue) * 100;
            if ($change > 0.05) {
              return ['class' => 'up', 'text' => '+' . number_format($change, 1) . '% ' . $suffix];
            }

            if ($change < -0.05) {
              return ['class' => 'down', 'text' => number_format($change, 1) . '% ' . $suffix];
            }

            return ['class' => 'flat', 'text' => 'No change ' . $suffix];
          };

          $reportBookingsTrend = $reportTrendSummary((float) $reportBookingsCurrentMonth, (float) $reportBookingsPreviousMonth);
          $reportLatestRevenueTrend = $reportTrendSummary($reportPaymentsCurrentMonth, $reportPaymentsPreviousMonth);
          $reportTrackedRevenueTrend = $reportTrendSummary($reportTotalTrackedRevenue, max($reportTotalTrackedRevenue - $reportLatestRevenue, 0.0), 'in tracked period');
          $reportTopCustomerTrend = $reportTrendSummary((float) $reportTopCustomerCurrentMonth, (float) $reportTopCustomerPreviousMonth);

          $reportingDatasetPayload = [
            'bookings' => array_values($reportingBookingDataset),
            'payments' => array_values($reportingPaymentDataset),
          ];

          $reportingDatasetJson = json_encode(
            $reportingDatasetPayload,
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
          );
          if (!is_string($reportingDatasetJson) || $reportingDatasetJson === '') {
            $reportingDatasetJson = '{"bookings":[],"payments":[]}';
          }

          $reportFilterDateFrom = date('Y-m-d', strtotime('-180 days'));
          $reportFilterDateTo = date('Y-m-d');
        ?>

        <div class="section report2-dashboard" data-reporting-dashboard="1">
          <div class="report2-head">
            <div class="report2-head-copy">
              <p class="report2-kicker">Performance Analytics</p>
              <h2>Reporting Dashboard</h2>
              <p class="sub">Track bookings, revenue patterns, and customer performance with clean visual summaries and filter controls.</p>
            </div>
            <div class="report2-head-actions">
              <button type="button" id="report2ExportCsvBtn" class="report2-export-btn">Export CSV</button>
              <button type="button" id="report2ExportPdfBtn" class="report2-export-btn">Export PDF</button>
            </div>
          </div>

          <div class="report2-filter-grid" aria-label="Reporting filters">
            <label class="report2-filter-field" for="report2DateFrom">
              <span>Date from</span>
              <input id="report2DateFrom" type="date" value="<?php echo h($reportFilterDateFrom); ?>">
            </label>
            <label class="report2-filter-field" for="report2DateTo">
              <span>Date to</span>
              <input id="report2DateTo" type="date" value="<?php echo h($reportFilterDateTo); ?>">
            </label>
            <label class="report2-filter-field" for="report2CustomerFilter">
              <span>Customer</span>
              <select id="report2CustomerFilter">
                <option value="all">All customers</option>
                <?php foreach ($reportingCustomerList as $customerName): ?>
                  <option value="<?php echo h((string) $customerName); ?>"><?php echo h((string) $customerName); ?></option>
                <?php endforeach; ?>
              </select>
            </label>
            <label class="report2-filter-field" for="report2RevenueTypeFilter">
              <span>Revenue type</span>
              <select id="report2RevenueTypeFilter">
                <option value="all">All types</option>
                <option value="deposit">Deposit</option>
                <option value="partial">Partial</option>
                <option value="full">Full</option>
              </select>
            </label>
          </div>

          <div class="report2-grid">
            <article class="report2-kpi-card tone-bookings" title="All bookings in current filter scope.">
              <div class="report2-kpi-head">
                <span class="report2-kpi-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="14" rx="2"></rect><path d="M8 3v4M16 3v4M4 10h16"></path></svg>
                </span>
                <span class="report2-kpi-label">Total Bookings</span>
              </div>
              <strong class="report2-kpi-value" id="report2KpiBookingsValue"><?php echo (int) $reportTotalBookings; ?></strong>
              <span class="report2-kpi-trend trend-<?php echo h((string) $reportBookingsTrend['class']); ?>" id="report2KpiBookingsTrend"><?php echo h((string) $reportBookingsTrend['text']); ?></span>
            </article>

            <article class="report2-kpi-card tone-revenue" title="Paid revenue for the most recent month in the current filter.">
              <div class="report2-kpi-head">
                <span class="report2-kpi-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24"><path d="M12 3v18M17 7.5c0-1.9-2.2-3.5-5-3.5S7 5.6 7 7.5 9.2 11 12 11s5 1.6 5 3.5S14.8 18 12 18s-5-1.6-5-3.5"></path></svg>
                </span>
                <span class="report2-kpi-label">Latest Month Revenue</span>
              </div>
              <strong class="report2-kpi-value" id="report2KpiLatestRevenueValue">$<?php echo number_format($reportLatestRevenue, 2); ?></strong>
              <span class="report2-kpi-trend trend-<?php echo h((string) $reportLatestRevenueTrend['class']); ?>" id="report2KpiLatestRevenueTrend"><?php echo h((string) $reportLatestRevenueTrend['text']); ?></span>
            </article>

            <article class="report2-kpi-card tone-tracked" title="Total tracked paid revenue in scope.">
              <div class="report2-kpi-head">
                <span class="report2-kpi-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24"><path d="M4 18h16"></path><path d="M7 18V9"></path><path d="M12 18V5"></path><path d="M17 18v-7"></path></svg>
                </span>
                <span class="report2-kpi-label">Tracked Revenue</span>
              </div>
              <strong class="report2-kpi-value" id="report2KpiTrackedRevenueValue">$<?php echo number_format($reportTotalTrackedRevenue, 2); ?></strong>
              <span class="report2-kpi-trend trend-<?php echo h((string) $reportTrackedRevenueTrend['class']); ?>" id="report2KpiTrackedRevenueTrend"><?php echo h((string) $reportTrackedRevenueTrend['text']); ?></span>
            </article>

            <article class="report2-kpi-card tone-customer" title="Customer with highest booking volume in the current filter.">
              <div class="report2-kpi-head">
                <span class="report2-kpi-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24"><circle cx="12" cy="9" r="3.2"></circle><path d="M6 19a6 6 0 0 1 12 0"></path></svg>
                </span>
                <span class="report2-kpi-label">Top Customer</span>
              </div>
              <strong class="report2-kpi-value report2-kpi-text" id="report2KpiTopCustomerValue"><?php echo h($reportTopCustomerName); ?></strong>
              <span class="report2-kpi-trend trend-<?php echo h((string) $reportTopCustomerTrend['class']); ?>" id="report2KpiTopCustomerTrend"><?php echo h((string) $reportTopCustomerTrend['text']); ?></span>
            </article>

            <section class="report2-chart-card chart-line">
              <div class="report2-chart-head">
                <h3>Revenue Over Time</h3>
                <p>Monthly paid revenue trend</p>
              </div>
              <div class="report2-line-wrap">
                <svg id="report2RevenueLineSvg" viewBox="0 0 640 240" preserveAspectRatio="none" role="img" aria-label="Revenue line chart">
                  <path id="report2RevenueAreaPath" class="report2-line-area" d=""></path>
                  <path id="report2RevenueLinePath" class="report2-line-path" d=""></path>
                  <g id="report2RevenuePoints"></g>
                </svg>
              </div>
              <div class="report2-line-labels" id="report2RevenueLineLabels"></div>
            </section>

            <section class="report2-chart-card chart-bars">
              <div class="report2-chart-head">
                <h3>Bookings by Weekday</h3>
                <p>Distribution of scheduled events</p>
              </div>
              <div class="report2-week-bars" id="report2WeekBars"></div>
            </section>

            <section class="report2-chart-card chart-donut">
              <div class="report2-chart-head">
                <h3>Revenue Distribution</h3>
                <p>By payment type</p>
              </div>
              <div class="report2-donut-wrap">
                <svg id="report2DonutSvg" viewBox="0 0 180 180" role="img" aria-label="Revenue distribution donut chart"></svg>
                <div class="report2-donut-center" id="report2DonutCenterText">$0.00</div>
              </div>
              <div class="report2-donut-legend" id="report2DonutLegend"></div>
            </section>

            <section class="report2-customer-card">
              <div class="report2-chart-head">
                <h3>Customer Performance</h3>
                <p>Top customers by bookings and tracked value</p>
              </div>
              <div class="report2-customer-table-wrap">
                <table class="report2-customer-table">
                  <thead>
                    <tr><th>Customer</th><th>Bookings</th><th>Revenue</th><th>Share</th></tr>
                  </thead>
                  <tbody id="report2CustomerTableBody">
                    <?php foreach (array_slice($reportTopCustomers, 0, 6) as $customerRow): ?>
                      <?php
                        $customerBookings = (int) ($customerRow['bookings_count'] ?? 0);
                        $customerValue = (float) ($customerRow['booking_value'] ?? 0);
                        $customerShare = $reportTotalBookings > 0 ? ($customerBookings / $reportTotalBookings) * 100 : 0.0;
                      ?>
                      <tr>
                        <td><?php echo h((string) ($customerRow['full_name'] ?? 'Customer')); ?></td>
                        <td><?php echo $customerBookings; ?></td>
                        <td>$<?php echo number_format($customerValue, 2); ?></td>
                        <td><?php echo number_format($customerShare, 1); ?>%</td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <p class="report2-customer-empty" id="report2CustomerEmptyState" hidden>No customers match the current filters.</p>
            </section>
          </div>

          <script id="reportingDataset" type="application/json"><?php echo $reportingDatasetJson; ?></script>
        </div>
      <?php elseif ($selectedFeature === 'audit-logs'): ?>
        <?php
          $auditTodayPrefix = date('Y-m-d');
          $auditTodayCount = 0;
          $auditRoleLookup = [];
          $auditActorLookup = [];

          foreach ($adminAuditLogs as $log) {
            $auditCreatedAt = (string) ($log['created_at'] ?? '');
            if ($auditCreatedAt !== '' && strpos($auditCreatedAt, $auditTodayPrefix) === 0) {
              $auditTodayCount++;
            }

            $auditRoleKey = strtolower(trim((string) ($log['user_role'] ?? 'system')));
            if ($auditRoleKey === '') {
              $auditRoleKey = 'system';
            }
            $auditRoleLabel = trim((string) ($log['user_role'] ?? 'System'));
            if ($auditRoleLabel === '') {
              $auditRoleLabel = 'System';
            }
            $auditRoleLookup[$auditRoleKey] = $auditRoleLabel;

            $auditActorKey = trim((string) ($log['user_id'] ?? '')) . ':' . trim((string) ($log['actor_name'] ?? ''));
            $auditActorLookup[$auditActorKey] = true;
          }

          natcasesort($auditRoleLookup);
        ?>

        <div class="section audit-logs-overview">
          <h2>System Audit Logs</h2>
          <p class="sub">Trace critical activity records and quickly filter operational events.</p>
          <div class="audit-kpi-grid">
            <article class="audit-kpi-card">
              <span class="audit-kpi-label">Total Logs</span>
              <strong class="audit-kpi-value"><?php echo count($adminAuditLogs); ?></strong>
            </article>
            <article class="audit-kpi-card">
              <span class="audit-kpi-label">Today</span>
              <strong class="audit-kpi-value"><?php echo (int) $auditTodayCount; ?></strong>
            </article>
            <article class="audit-kpi-card">
              <span class="audit-kpi-label">Roles</span>
              <strong class="audit-kpi-value"><?php echo count($auditRoleLookup); ?></strong>
            </article>
            <article class="audit-kpi-card">
              <span class="audit-kpi-label">Actors</span>
              <strong class="audit-kpi-value"><?php echo count($auditActorLookup); ?></strong>
            </article>
          </div>
        </div>

        <div class="section audit-logs-section">
          <div class="audit-logs-toolbar">
            <label class="audit-logs-search" for="auditLogSearchInput">
              <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.6-3.6"></path></svg>
              <input id="auditLogSearchInput" type="search" placeholder="Search actor, action, entity, meta">
            </label>
            <label class="audit-logs-filter" for="auditLogRoleFilter">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16l-6 7v6l-4 1v-7z"></path></svg>
              <select id="auditLogRoleFilter" aria-label="Filter by actor role">
                <option value="">All Roles</option>
                <?php foreach ($auditRoleLookup as $auditRoleKey => $auditRoleLabel): ?>
                  <option value="<?php echo h($auditRoleKey); ?>"><?php echo h($auditRoleLabel); ?></option>
                <?php endforeach; ?>
              </select>
            </label>
          </div>

          <div class="audit-logs-table-wrap">
            <table class="audit-logs-table">
              <thead><tr><th>Time</th><th>Actor</th><th>Role</th><th>Action</th><th>Entity</th><th>Meta</th></tr></thead>
              <tbody>
                <?php if (empty($adminAuditLogs)): ?>
                  <tr class="audit-logs-empty-row">
                    <td colspan="6"><span class="muted">No audit logs found.</span></td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($adminAuditLogs as $log): ?>
                    <?php
                      $auditRoleKey = strtolower(trim((string) ($log['user_role'] ?? 'system')));
                      if ($auditRoleKey === '') {
                        $auditRoleKey = 'system';
                      }

                      $auditSearchText = strtolower(trim(implode(' ', [
                        (string) ($log['created_at'] ?? ''),
                        (string) ($log['actor_name'] ?? ''),
                        (string) ($log['actor_email'] ?? ''),
                        (string) ($log['user_role'] ?? ''),
                        (string) ($log['action_name'] ?? ''),
                        (string) ($log['entity_name'] ?? ''),
                        (string) ($log['entity_id'] ?? ''),
                        (string) ($log['meta_json'] ?? ''),
                      ])));
                    ?>
                    <tr data-audit-row="1" data-audit-role="<?php echo h($auditRoleKey); ?>" data-audit-search="<?php echo h($auditSearchText); ?>">
                      <td><?php echo h(format_datetime_ampm((string) ($log['created_at'] ?? ''))); ?></td>
                      <td>
                        <?php echo h((string) ($log['actor_name'] ?? ('User#' . (string) ($log['user_id'] ?? 'system')))); ?>
                        <?php if (!empty($log['actor_email'])): ?><br><span class="muted"><?php echo h((string) $log['actor_email']); ?></span><?php endif; ?>
                      </td>
                      <td><span class="badge audit-role-badge"><?php echo h((string) ($log['user_role'] ?? 'System')); ?></span></td>
                      <td><?php echo h((string) $log['action_name']); ?></td>
                      <td>
                        <?php echo h((string) $log['entity_name']); ?>
                        <?php if (!empty($log['entity_id'])): ?><br><span class="muted">ID: <?php echo (int) $log['entity_id']; ?></span><?php endif; ?>
                      </td>
                      <td><span class="muted"><?php echo h((string) ($log['meta_json'] ?? '-')); ?></span></td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php elseif ($selectedFeature === 'inquiries'): ?>
        <div class="section">
          <h2>Customer Inquiries</h2>
          <?php if (empty($adminInquiries)): ?>
            <p class="muted">No customer inquiries yet.</p>
          <?php else: ?>
            <?php
              $adminInquiryThreads = [];
              foreach ($adminInquiries as $inq) {
                $threadKey = (string) ($inq['customer_id'] ?? $inq['customer_email']);
                if (!isset($adminInquiryThreads[$threadKey])) {
                  $adminInquiryThreads[$threadKey] = [
                    'customer_name' => (string) ($inq['customer_name'] ?? 'Customer'),
                    'customer_email' => (string) ($inq['customer_email'] ?? '-'),
                    'latest_inquiry' => $inq,
                    'latest_unresolved_inquiry' => null,
                    'open_inquiries' => 0,
                    'total_inquiries' => 0,
                    'timeline' => [],
                  ];
                }

                $adminInquiryThreads[$threadKey]['total_inquiries']++;
                if ((string) ($inq['inquiry_status'] ?? '') !== 'resolved') {
                  $adminInquiryThreads[$threadKey]['open_inquiries']++;
                }

                if ($adminInquiryThreads[$threadKey]['latest_unresolved_inquiry'] === null && (string) ($inq['inquiry_status'] ?? '') !== 'resolved') {
                  $adminInquiryThreads[$threadKey]['latest_unresolved_inquiry'] = $inq;
                }
                $adminInquiryThreads[$threadKey]['timeline'][] = $inq;
              }

              $adminInquiryThreadList = array_values($adminInquiryThreads);
              usort($adminInquiryThreadList, function ($a, $b) {
                $aHasOpen = ($a['open_inquiries'] ?? 0) > 0 ? 1 : 0;
                $bHasOpen = ($b['open_inquiries'] ?? 0) > 0 ? 1 : 0;
                if ($aHasOpen !== $bHasOpen) {
                  return $bHasOpen - $aHasOpen;
                }

                $aTime = (string) ($a['latest_inquiry']['resolved_at'] ?? $a['latest_inquiry']['replied_at'] ?? $a['latest_inquiry']['created_at'] ?? '');
                $bTime = (string) ($b['latest_inquiry']['resolved_at'] ?? $b['latest_inquiry']['replied_at'] ?? $b['latest_inquiry']['created_at'] ?? '');
                return strcmp($bTime, $aTime);
              });

            ?>

            <div class="inquiries-dashboard">
              <div class="staff-messenger-app inquiry-messenger-app" data-staff-messenger-app="1">
                <aside class="staff-messenger-sidebar">
                  <div class="staff-messenger-sidebar-head">
                    <strong>Conversations</strong>
                    <span>
                      <?php
                        $adminInquiryConversationCount = (int) count($adminInquiryThreadList);
                        echo $adminInquiryConversationCount . ' ' . ($adminInquiryConversationCount === 1 ? 'conversation' : 'conversations');
                      ?>
                    </span>
                  </div>
                  <label class="staff-messenger-search" for="adminInquiryMessengerSearchInput">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"></circle><path d="m16 16 4.5 4.5"></path></svg>
                    <input id="adminInquiryMessengerSearchInput" type="search" placeholder="Search customer or email" data-staff-messenger-search>
                  </label>

                  <div class="staff-messenger-list" data-staff-messenger-list>
                    <?php foreach ($adminInquiryThreadList as $threadIndex => $thread): ?>
                      <?php
                        $latestInquiry = $thread['latest_inquiry'];
                        $latestAtRaw = (string) ($latestInquiry['resolved_at'] ?? $latestInquiry['replied_at'] ?? $latestInquiry['created_at'] ?? '');
                        $lastPreview = trim((string) ($latestInquiry['admin_reply'] ?? ''));
                        if ($lastPreview === '') {
                          $lastPreview = trim((string) ($latestInquiry['message_text'] ?? ''));
                        }
                        if ($lastPreview === '') {
                          $lastPreview = 'No messages yet';
                        }
                        if (strlen($lastPreview) > 56) {
                          $lastPreview = substr($lastPreview, 0, 56) . '...';
                        }

                        $threadId = 'admin-inquiry-thread-' . (int) $threadIndex;
                        $customerName = trim((string) ($thread['customer_name'] ?? 'Customer'));
                        $customerEmail = trim((string) ($thread['customer_email'] ?? '-'));
                        $searchText = strtolower(trim($customerName . ' ' . $customerEmail . ' ' . $lastPreview));
                        $avatarSeed = strtoupper(substr($customerName !== '' ? $customerName : 'CU', 0, 2));
                      ?>
                      <button
                        type="button"
                        class="staff-messenger-item"
                        data-staff-thread-target="<?php echo h($threadId); ?>"
                        data-staff-search="<?php echo h($searchText); ?>"
                      >
                        <span class="staff-messenger-item-avatar"><?php echo h($avatarSeed); ?></span>
                        <span class="staff-messenger-item-copy">
                          <strong><?php echo h($customerName); ?></strong>
                          <span><?php echo h($customerEmail); ?></span>
                          <small><?php echo h($lastPreview); ?></small>
                        </span>
                        <time><?php echo h(format_datetime_ampm($latestAtRaw)); ?></time>
                      </button>
                    <?php endforeach; ?>
                  </div>
                </aside>

                <section class="staff-messenger-stage">
                  <?php foreach ($adminInquiryThreadList as $threadIndex => $thread): ?>
                    <?php
                      $latestInquiry = $thread['latest_inquiry'];
                      $latestUnresolvedInquiry = $thread['latest_unresolved_inquiry'];
                      $replyTargetInquiry = $latestUnresolvedInquiry ?? $latestInquiry;
                      $threadTimeline = array_reverse($thread['timeline']);
                      $threadOpenCount = (int) ($thread['open_inquiries'] ?? 0);
                      $threadTotalCount = (int) ($thread['total_inquiries'] ?? 0);
                      $threadStatus = $threadOpenCount > 0 ? 'open' : 'resolved';
                      $threadId = 'admin-inquiry-thread-' . (int) $threadIndex;
                      $customerName = trim((string) ($thread['customer_name'] ?? 'Customer'));
                      $customerEmail = trim((string) ($thread['customer_email'] ?? '-'));
                    ?>
                    <article class="chat-thread-card staff-messenger-thread" id="<?php echo h($threadId); ?>" data-staff-thread-panel="1">
                      <div class="chat-thread-head staff-messenger-thread-head">
                        <div class="staff-messenger-thread-title">
                          <strong><?php echo h($customerName); ?></strong>
                          <span class="muted"><?php echo h($customerEmail); ?> • Open: <?php echo (int) $threadOpenCount; ?> of <?php echo (int) $threadTotalCount; ?> inquiry(ies)</span>
                          <span class="staff-typing-indicator" data-staff-typing-indicator hidden>Typing...</span>
                        </div>
                        <form class="inquiry-thread-delete-form" method="post" onsubmit="return confirm('Delete this customer inquiry thread?');">
                          <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                          <input type="hidden" name="action" value="inquiry_thread_delete">
                          <input type="hidden" name="customer_id" value="<?php echo (int) ($latestInquiry['customer_id'] ?? 0); ?>">
                          <button type="submit" class="inquiry-thread-status status-delete inquiry-thread-delete-btn">Delete</button>
                        </form>
                      </div>

                      <div class="chat-stream staff-messenger-stream" data-chat-stream>
                        <?php foreach ($threadTimeline as $inq): ?>
                          <div class="chat-bubble theirs" data-message-role="customer">
                            <div class="chat-bubble-head">
                              <span class="chat-sender"><span class="chat-avatar">CU</span><?php echo h((string) ($inq['customer_name'] ?? 'Customer')); ?></span>
                              <span><?php echo h(format_datetime_ampm((string) ($inq['created_at'] ?? ''))); ?></span>
                            </div>
                            <p><?php echo h((string) ($inq['message_text'] ?? '')); ?></p>
                            <form class="inquiry-inline-delete" method="post" data-confirm-message="Delete this inquiry entry?">
                              <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                              <input type="hidden" name="action" value="customer_inquiry_delete">
                              <input type="hidden" name="inquiry_id" value="<?php echo (int) ($inq['id'] ?? 0); ?>">
                              <button type="submit">Delete Inquiry</button>
                            </form>
                          </div>

                          <?php if (trim((string) ($inq['admin_reply'] ?? '')) !== ''): ?>
                            <div class="chat-bubble mine" data-message-role="admin">
                              <div class="chat-bubble-head">
                                <span class="chat-sender"><span class="chat-avatar">AD</span><?php echo h((string) ($inq['resolved_by_name'] ?? 'Admin')); ?></span>
                                <span><?php echo h(format_datetime_ampm((string) ($inq['replied_at'] ?? $inq['resolved_at'] ?? $inq['created_at'] ?? ''))); ?></span>
                              </div>
                              <p><?php echo h((string) ($inq['admin_reply'] ?? '')); ?></p>
                              <span class="chat-message-status" data-message-status>Sent</span>
                            </div>
                          <?php endif; ?>
                        <?php endforeach; ?>

                        <?php if ($latestUnresolvedInquiry !== null): ?>
                          <div class="chat-bubble neutral" data-message-role="system">
                            <div class="chat-bubble-head">
                              <span class="chat-sender"><span class="chat-avatar">SY</span>System</span>
                              <span>Pending</span>
                            </div>
                            <p>Waiting for response on this customer thread.</p>
                          </div>
                        <?php endif; ?>
                      </div>

                      <form class="chat-composer staff-messenger-composer" method="post" data-staff-composer="1">
                        <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                        <input type="hidden" name="action" value="inquiry_reply">
                        <input type="hidden" name="inquiry_id" value="<?php echo (int) ($replyTargetInquiry['id'] ?? 0); ?>">
                        <textarea name="admin_reply" placeholder="Write your reply..." data-staff-message-input required></textarea>
                        <button type="submit">Reply</button>
                      </form>

                    </article>
                  <?php endforeach; ?>
                </section>
              </div>
            </div>
          <?php endif; ?>
        </div>
        <div class="section">
          <h2>Staff-Client Coordination Monitor</h2>
          <?php if (empty($adminChatThreads)): ?>
            <p class="muted">No staff-client chats yet.</p>
          <?php else: ?>
            <div class="chat-thread-list admin-monitor wa-chat-layout" data-chat-app="1">
              <?php foreach ($adminChatThreads as $thread): ?>
                <article class="chat-thread-card">
                  <div class="chat-thread-head">
                    <strong>Booking #<?php echo (int) $thread['booking_id']; ?> • <?php echo h((string) $thread['customer_name']); ?></strong>
                    <span class="muted"><?php echo h((string) $thread['event_date']); ?> • Staff: <?php echo h((string) $thread['staff_name']); ?> • Status: <?php echo h((string) strtoupper((string) $thread['booking_status'])); ?></span>
                    <form class="chat-thread-delete" method="post" onsubmit="return confirm('Delete this conversation thread?');">
                      <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                      <input type="hidden" name="action" value="admin_delete_conversation">
                      <input type="hidden" name="booking_id" value="<?php echo (int) $thread['booking_id']; ?>">
                      <button type="submit">Delete Conversation</button>
                    </form>
                  </div>
                  <div class="chat-stream" data-chat-stream>
                    <?php foreach ($thread['messages'] as $msg): ?>
                      <?php
                        $senderRole = (string) ($msg['sender_role'] ?? 'unknown');
                        $bubbleClass = $senderRole === 'customer' ? 'mine' : ($senderRole === 'staff' ? 'theirs' : 'neutral');
                        $senderLabel = $senderRole === 'customer'
                          ? ((string) $thread['customer_name'] !== '' ? (string) $thread['customer_name'] : 'Customer')
                          : ($senderRole === 'staff'
                            ? ((string) $thread['staff_name'] !== '' ? (string) $thread['staff_name'] : 'Staff')
                            : 'Message');
                        $avatarLabel = $senderRole === 'customer' ? 'CU' : ($senderRole === 'staff' ? 'ST' : 'MS');
                        $messageBody = trim((string) ($msg['message_body'] ?? ''));
                        $attachmentPath = trim((string) ($msg['attachment_path'] ?? ''));
                        $attachmentName = trim((string) ($msg['attachment_name'] ?? ''));
                        $attachmentMime = strtolower(trim((string) ($msg['attachment_mime'] ?? '')));
                        $attachmentCanRender = $attachmentPath !== '' && preg_match('/^uploads\/messages\//', $attachmentPath);
                        $attachmentLabel = $attachmentName !== '' ? $attachmentName : basename($attachmentPath);
                        $attachmentIsImage = $attachmentCanRender && strpos($attachmentMime, 'image/') === 0;
                      ?>
                      <div class="chat-bubble <?php echo $bubbleClass; ?>">
                        <div class="chat-bubble-head">
                          <span class="chat-sender"><span class="chat-avatar"><?php echo h($avatarLabel); ?></span><?php echo h($senderLabel); ?></span>
                          <span><?php echo h((string) $msg['created_at']); ?></span>
                        </div>
                        <?php if ($messageBody !== ''): ?>
                          <p><?php echo h($messageBody); ?></p>
                        <?php endif; ?>
                        <?php if ($attachmentCanRender): ?>
                          <div class="chat-attachment">
                            <?php if ($attachmentIsImage): ?>
                              <a class="chat-attachment-image-link" href="<?php echo h($attachmentPath); ?>" target="_blank" rel="noopener noreferrer">
                                <img class="chat-attachment-image" src="<?php echo h($attachmentPath); ?>" alt="<?php echo h($attachmentLabel); ?>">
                              </a>
                            <?php else: ?>
                              <a class="chat-attachment-file" href="<?php echo h($attachmentPath); ?>" target="_blank" rel="noopener noreferrer">Download <?php echo h($attachmentLabel); ?></a>
                            <?php endif; ?>
                          </div>
                        <?php endif; ?>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php elseif ($selectedFeature === 'staff-issues'): ?>
        <div class="section staff-issues-section" data-staff-issues-dashboard="1">
          <div class="staff-issues-head">
            <div>
              <h2>Staff Issue Reports</h2>
              <p>Monitor reported incidents, track progress, and resolve issues quickly.</p>
            </div>
            <span class="staff-issues-count"><?php echo (int) count($adminIssueReports); ?> issue(s)</span>
          </div>

          <?php
            $staffIssuesTotal = (int) count($adminIssueReports);
            $staffIssuesResolvedCount = 0;
            foreach ($adminIssueReports as $issueMetric) {
              if (strtolower(trim((string) ($issueMetric['issue_status'] ?? ''))) === 'resolved') {
                $staffIssuesResolvedCount++;
              }
            }
            $staffIssuesOpenCount = max(0, $staffIssuesTotal - $staffIssuesResolvedCount);
            $staffIssuesResolutionRate = $staffIssuesTotal > 0
              ? (($staffIssuesResolvedCount / $staffIssuesTotal) * 100)
              : 0;
            $staffIssuesResolutionRateLabel = rtrim(rtrim(number_format($staffIssuesResolutionRate, 1, '.', ''), '0'), '.') . '%';
          ?>

          <div class="staff-issues-kpis" aria-label="Staff issue summary metrics">
            <article class="staff-issues-kpi status-open" title="Current unresolved issue reports">
              <span class="staff-issues-kpi-label">Open</span>
              <strong class="staff-issues-kpi-value"><?php echo (int) $staffIssuesOpenCount; ?></strong>
            </article>
            <article class="staff-issues-kpi status-resolved" title="Issue reports marked resolved">
              <span class="staff-issues-kpi-label">Resolved</span>
              <strong class="staff-issues-kpi-value"><?php echo (int) $staffIssuesResolvedCount; ?></strong>
            </article>
            <article class="staff-issues-kpi status-rate" title="Resolved divided by total issue reports">
              <span class="staff-issues-kpi-label">Resolution Rate</span>
              <strong class="staff-issues-kpi-value"><?php echo h($staffIssuesResolutionRateLabel); ?></strong>
            </article>
          </div>

          <div class="staff-issues-toolbar">
            <label class="staff-issues-search" for="staffIssuesSearchInput">
              <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"></circle><path d="m16 16 4.5 4.5"></path></svg>
              <input id="staffIssuesSearchInput" type="search" placeholder="Search booking, staff, customer, or issue details">
            </label>

            <label class="staff-issues-filter" for="staffIssuesStatusFilter">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M8 12h8M10 18h4"></path></svg>
              <select id="staffIssuesStatusFilter">
                <option value="all">All Status</option>
                <option value="open">Open</option>
                <option value="resolved">Resolved</option>
              </select>
            </label>

            <label class="staff-issues-filter" for="staffIssuesDateSort">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3v3M17 3v3M4 8h16M6 12h5M6 16h8"></path><rect x="4" y="5" width="16" height="15" rx="2"></rect></svg>
              <select id="staffIssuesDateSort">
                <option value="newest">Newest First</option>
                <option value="oldest">Oldest First</option>
              </select>
            </label>
          </div>

          <div class="staff-issues-table-wrap">
            <table class="staff-issues-table">
              <thead>
                <tr>
                  <th>Issue</th>
                  <th>Booking</th>
                  <th>Staff</th>
                  <th>Customer</th>
                  <th>Status</th>
                  <th>Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="staffIssuesTableBody">
                <?php foreach ($adminIssueReports as $issue): ?>
                  <?php
                    $issueStatus = strtolower(trim((string) ($issue['issue_status'] ?? 'open')));
                    if (!in_array($issueStatus, ['open', 'resolved'], true)) {
                      $issueStatus = 'open';
                    }

                    $createdAtRaw = trim((string) ($issue['created_at'] ?? ''));
                    $createdAtReadable = format_datetime_readable($createdAtRaw);
                    $resolvedAtRaw = trim((string) ($issue['resolved_at'] ?? ''));
                    $resolvedAtReadable = $resolvedAtRaw !== '' ? format_datetime_readable($resolvedAtRaw) : '-';
                    $resolvedByName = trim((string) ($issue['resolved_by_name'] ?? ''));
                    $staffName = trim((string) ($issue['staff_name'] ?? ''));
                    $customerName = trim((string) ($issue['customer_name'] ?? ''));
                    $issueDetails = trim((string) ($issue['issue_details'] ?? ''));

                    $searchTokens = [
                      (string) ($issue['booking_id'] ?? ''),
                      $staffName,
                      $customerName,
                      $issueDetails,
                      $issueStatus,
                    ];
                    $issueSearchText = strtolower(trim(implode(' ', $searchTokens)));
                  ?>
                  <tr
                    class="staff-issue-row"
                    data-staff-issue-row="1"
                    data-status="<?php echo h($issueStatus); ?>"
                    data-created-at="<?php echo h($createdAtRaw); ?>"
                    data-search="<?php echo h($issueSearchText); ?>"
                    data-issue-id="<?php echo (int) ($issue['id'] ?? 0); ?>"
                    data-booking-id="<?php echo (int) ($issue['booking_id'] ?? 0); ?>"
                    data-staff-name="<?php echo h($staffName); ?>"
                    data-customer-name="<?php echo h($customerName); ?>"
                    data-issue-details="<?php echo h($issueDetails); ?>"
                    data-created-readable="<?php echo h($createdAtReadable); ?>"
                    data-resolved-readable="<?php echo h($resolvedAtReadable); ?>"
                    data-resolved-by="<?php echo h($resolvedByName !== '' ? $resolvedByName : '-'); ?>"
                  >
                    <td class="staff-issue-main-cell">
                      <span class="staff-issue-cell-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 3 2.8 19h18.4L12 3Z"></path><path d="M12 9v5M12 17h.01"></path></svg>
                      </span>
                      <span class="staff-issue-main-text"><?php echo h($issueDetails !== '' ? $issueDetails : 'No issue details provided.'); ?></span>
                    </td>
                    <td>#<?php echo (int) ($issue['booking_id'] ?? 0); ?></td>
                    <td><?php echo h($staffName !== '' ? $staffName : '-'); ?></td>
                    <td><?php echo h($customerName !== '' ? $customerName : '-'); ?></td>
                    <td>
                      <span class="staff-issue-status status-<?php echo h($issueStatus); ?>">
                        <?php echo h($issueStatus === 'resolved' ? 'Resolved' : 'Open'); ?>
                      </span>
                    </td>
                    <td>
                      <?php echo h($createdAtReadable); ?>
                      <?php if ($issueStatus === 'resolved' && $resolvedByName !== ''): ?>
                        <br><span class="muted">Resolved by <?php echo h($resolvedByName); ?></span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div class="staff-issue-actions">
                        <button type="button" class="staff-issue-action-btn is-view" data-open-staff-issue-modal="view">
                          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"></path><circle cx="12" cy="12" r="2.5"></circle></svg>
                          <span>View</span>
                        </button>
                        <?php if ($issueStatus !== 'resolved'): ?>
                          <button type="button" class="staff-issue-action-btn is-resolve" data-open-staff-issue-modal="resolve">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7 9 18l-5-5"></path></svg>
                            <span>Resolve</span>
                          </button>
                        <?php endif; ?>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
                <tr id="staffIssuesEmptyRow" class="staff-issues-empty-row" hidden>
                  <td colspan="7">No issues match your search and filter criteria.</td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="staff-issue-modal-backdrop" id="staffIssueModalBackdrop" hidden>
            <div class="staff-issue-modal" id="staffIssueModal" role="dialog" aria-modal="true" aria-labelledby="staffIssueModalTitle">
              <div class="staff-issue-modal-head">
                <div>
                  <span class="staff-issue-modal-kicker">Issue Details</span>
                  <h3 id="staffIssueModalTitle">Staff Issue</h3>
                </div>
                <button type="button" class="staff-issue-modal-close" id="staffIssueModalCloseBtn" aria-label="Close issue modal">Close</button>
              </div>

              <div class="staff-issue-modal-body">
                <div class="staff-issue-modal-grid">
                  <div class="staff-issue-modal-field"><span>Booking</span><strong id="staffIssueModalBooking">-</strong></div>
                  <div class="staff-issue-modal-field"><span>Status</span><strong id="staffIssueModalStatus">-</strong></div>
                  <div class="staff-issue-modal-field"><span>Staff</span><strong id="staffIssueModalStaff">-</strong></div>
                  <div class="staff-issue-modal-field"><span>Customer</span><strong id="staffIssueModalCustomer">-</strong></div>
                  <div class="staff-issue-modal-field"><span>Created</span><strong id="staffIssueModalCreated">-</strong></div>
                  <div class="staff-issue-modal-field"><span>Resolved At</span><strong id="staffIssueModalResolvedAt">-</strong></div>
                  <div class="staff-issue-modal-field staff-issue-modal-field-full"><span>Resolved By</span><strong id="staffIssueModalResolvedBy">-</strong></div>
                </div>

                <div class="staff-issue-modal-details">
                  <h4>Issue Description</h4>
                  <p id="staffIssueModalDetails">-</p>
                </div>
              </div>

              <div class="staff-issue-modal-actions">
                <button type="button" class="staff-issue-modal-cancel" id="staffIssueModalCancelBtn">Close</button>
                <form method="post" id="staffIssueResolveForm" class="staff-issue-modal-resolve-form" hidden>
                  <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                  <input type="hidden" name="action" value="staff_issue_resolve">
                  <input type="hidden" name="issue_id" id="staffIssueResolveIssueId" value="0">
                  <button type="submit" class="staff-issue-action-btn is-resolve">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7 9 18l-5-5"></path></svg>
                    <span>Mark as Resolved</span>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      <?php elseif ($selectedFeature === 'assigned-events'): ?>
        <div class="section">
          <h2>Assigned Events</h2>
          <table>
            <thead><tr><th>Booking</th><th>Customer</th><th>Event Date</th><th>Location</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach ($staffAssignedEvents as $evt): ?>
                <tr>
                  <td>#<?php echo (int) $evt['booking_id']; ?></td>
                  <td><?php echo h((string) $evt['customer_name']); ?><br><span class="muted"><?php echo h((string) $evt['customer_email']); ?></span></td>
                  <td><?php echo h((string) $evt['event_date']); ?><?php if (!empty($evt['event_time'])): ?><br><?php echo h(format_time_ampm((string) $evt['event_time'])); ?><?php endif; ?></td>
                  <td><?php echo h((string) ($evt['location'] ?? 'Not specified')); ?></td>
                  <td><span class="badge"><?php echo h((string) $evt['progress_status']); ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php elseif ($selectedFeature === 'event-details'): ?>
        <div class="section">
          <h2>Event Preparation Details</h2>
          <table>
            <thead><tr><th>Booking</th><th>Menu Package</th><th>Location</th><th>Guests</th><th>Event Schedule</th><th>Notes</th></tr></thead>
            <tbody>
              <?php foreach ($staffAssignedEvents as $evt): ?>
                <tr>
                  <td>#<?php echo (int) $evt['booking_id']; ?> / <?php echo h((string) $evt['customer_name']); ?></td>
                  <td><?php echo h((string) ($evt['package_name'] ?? 'Custom Menu')); ?></td>
                  <td><?php echo h((string) ($evt['location'] ?? 'Not specified')); ?></td>
                  <td><?php echo (int) $evt['guest_count']; ?></td>
                  <td><?php echo h((string) $evt['event_date']); ?><?php if (!empty($evt['event_time'])): ?><br><?php echo h(format_time_ampm((string) $evt['event_time'])); ?><?php endif; ?></td>
                  <td>
                    <?php if (!empty($evt['additional_services'])): ?>
                      <strong>Menu:</strong> <?php echo h((string) $evt['additional_services']); ?><br>
                    <?php endif; ?>
                    <?php echo h((string) ($evt['notes'] ?? '-')); ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php elseif ($selectedFeature === 'custom-package-menu'): ?>
        <div class="section">
          <h2>Custom Package Menu</h2>
          <?php if (empty($staffCustomPackages)): ?>
            <p class="muted">No approved custom package menus are assigned to you yet.</p>
          <?php else: ?>
            <table>
              <thead><tr><th>Booking</th><th>Customer</th><th>Event</th><th>Selected Menu</th><th>Instructions</th><th>Approved Price</th></tr></thead>
              <tbody>
                <?php foreach ($staffCustomPackages as $pkg): ?>
                  <?php $staffSelectedDishes = decode_custom_package_dishes((string) ($pkg['selected_dishes_json'] ?? '')); ?>
                  <tr>
                    <td>#<?php echo (int) ($pkg['converted_booking_id'] ?? 0); ?></td>
                    <td><?php echo h((string) ($pkg['customer_name'] ?? 'Customer')); ?></td>
                    <td>
                      <?php echo h((string) ($pkg['event_type'] ?? '-')); ?>
                      <br><?php echo h((string) ($pkg['event_date'] ?? '-')); ?><?php if (!empty($pkg['event_time'])): ?><br><?php echo h(format_time_ampm((string) $pkg['event_time'])); ?><?php endif; ?>
                      <br><span class="muted"><?php echo (int) ($pkg['guest_count'] ?? 0); ?> guests<?php if (!empty($pkg['location'])): ?> • <?php echo h((string) $pkg['location']); ?><?php endif; ?></span>
                    </td>
                    <td>
                      <?php if (!empty($staffSelectedDishes)): ?>
                        <?php echo h(implode(', ', $staffSelectedDishes)); ?>
                      <?php else: ?>
                        <span class="muted">No selected dishes</span>
                      <?php endif; ?>
                      <?php if (!empty($pkg['menu_notes'])): ?>
                        <br><span class="muted">Menu notes: <?php echo h((string) $pkg['menu_notes']); ?></span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if (!empty($pkg['special_instructions'])): ?>
                        <div><strong>Special:</strong> <?php echo h((string) $pkg['special_instructions']); ?></div>
                      <?php endif; ?>
                      <?php if (!empty($pkg['admin_adjustments'])): ?>
                        <div><strong>Admin:</strong> <?php echo h((string) $pkg['admin_adjustments']); ?></div>
                      <?php endif; ?>
                      <?php if (empty($pkg['special_instructions']) && empty($pkg['admin_adjustments'])): ?>
                        <span class="muted">No extra instructions.</span>
                      <?php endif; ?>
                    </td>
                    <td>$<?php echo number_format((float) ($pkg['approved_price'] ?? 0), 2); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </div>
      <?php elseif ($selectedFeature === 'event-status'): ?>
        <div class="section">
          <h2>Update Event Status</h2>
          <table>
            <thead><tr><th>Booking</th><th>Customer</th><th>Current Progress</th><th>Update</th></tr></thead>
            <tbody>
              <?php foreach ($staffAssignedEvents as $evt): ?>
                <tr>
                  <td>#<?php echo (int) $evt['booking_id']; ?> (<?php echo h((string) $evt['event_date']); ?>)</td>
                  <td><?php echo h((string) $evt['customer_name']); ?></td>
                  <td><span class="badge"><?php echo h((string) $evt['progress_status']); ?></span></td>
                  <td>
                    <form class="inline-actions" method="post">
                      <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                      <input type="hidden" name="action" value="staff_update_status">
                      <input type="hidden" name="assignment_id" value="<?php echo (int) $evt['assignment_id']; ?>">
                      <select name="progress_status">
                        <?php foreach (['preparing', 'on-going', 'completed'] as $statusValue): ?>
                          <option value="<?php echo $statusValue; ?>" <?php echo $evt['progress_status'] === $statusValue ? 'selected' : ''; ?>><?php echo strtoupper($statusValue); ?></option>
                        <?php endforeach; ?>
                      </select>
                      <button type="submit">Save Progress</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php elseif ($selectedFeature === 'inventory-check'): ?>
        <div class="section">
          <h2>Inventory Check</h2>
          <table>
            <thead><tr><th>Item</th><th>Category</th><th>Stock</th><th>Threshold</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach ($inventory as $item): ?>
                <?php $isLowStock = (float) $item['quantity'] <= (float) $item['low_stock_threshold']; ?>
                <tr>
                  <td><?php echo h((string) $item['item_name']); ?></td>
                  <td><?php echo h((string) ($item['category'] ?? '-')); ?></td>
                  <td><?php echo number_format((float) $item['quantity'], 2); ?> <?php echo h((string) $item['unit']); ?></td>
                  <td><?php echo number_format((float) $item['low_stock_threshold'], 2); ?></td>
                  <td><span class="badge"><?php echo $isLowStock ? 'LOW STOCK' : 'AVAILABLE'; ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php elseif ($selectedFeature === 'customer-coordination'): ?>
        <div class="section">
          <h2>Customer Coordination Chat</h2>
          <form class="grid" method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
            <input type="hidden" name="action" value="staff_add_message">
            <select name="booking_id" required>
              <option value="">Assigned Booking</option>
              <?php foreach ($staffAssignedEvents as $evt): ?>
                <option value="<?php echo (int) $evt['booking_id']; ?>">#<?php echo (int) $evt['booking_id']; ?> - <?php echo h((string) $evt['customer_name']); ?></option>
              <?php endforeach; ?>
            </select>
            <textarea class="full" name="message_text" placeholder="Write coordination update for customer setup..."></textarea>
            <input class="full" type="file" name="attachment_file" accept="image/*,.pdf,.doc,.docx,.txt">
            <button class="full" type="submit">Send Message</button>
          </form>
        </div>
        <div class="section">
          <h2>Conversation Threads</h2>
          <?php if (empty($staffChatThreads)): ?>
            <p class="muted">No messages yet. Start with a quick update to your assigned customer.</p>
          <?php else: ?>
            <div class="staff-messenger-app" data-staff-messenger-app="1">
              <aside class="staff-messenger-sidebar">
                <div class="staff-messenger-sidebar-head">
                  <strong>Conversations</strong>
                  <span><?php echo (int) count($staffChatThreads); ?> customer(s)</span>
                </div>
                <label class="staff-messenger-search" for="staffMessengerSearchInput">
                  <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"></circle><path d="m16 16 4.5 4.5"></path></svg>
                  <input id="staffMessengerSearchInput" type="search" placeholder="Search customer name" data-staff-messenger-search>
                </label>

                <div class="staff-messenger-list" data-staff-messenger-list>
                  <?php foreach ($staffChatThreads as $thread): ?>
                    <?php
                      $threadMessages = (array) ($thread['messages'] ?? []);
                      $lastMessage = !empty($threadMessages) ? $threadMessages[count($threadMessages) - 1] : null;
                      $lastPreview = trim((string) ($lastMessage['message_body'] ?? ''));
                      if ($lastPreview === '') {
                        $lastAttachmentName = trim((string) ($lastMessage['attachment_name'] ?? ''));
                        $lastAttachmentPath = trim((string) ($lastMessage['attachment_path'] ?? ''));
                        if ($lastAttachmentName !== '') {
                          $lastPreview = '[Attachment] ' . $lastAttachmentName;
                        } elseif ($lastAttachmentPath !== '') {
                          $lastPreview = '[Attachment] ' . basename($lastAttachmentPath);
                        } else {
                          $lastPreview = 'No messages yet';
                        }
                      }
                      if (strlen($lastPreview) > 56) {
                        $lastPreview = substr($lastPreview, 0, 56) . '...';
                      }

                      $lastTime = format_datetime_ampm((string) ($lastMessage['created_at'] ?? ''));
                      $threadId = 'staff-thread-' . (int) ($thread['booking_id'] ?? 0);
                      $customerName = trim((string) ($thread['customer_name'] ?? 'Customer'));
                      $searchName = strtolower($customerName !== '' ? $customerName : 'customer');
                      $avatarSeed = strtoupper(substr($customerName !== '' ? $customerName : 'CU', 0, 2));
                    ?>
                    <button
                      type="button"
                      class="staff-messenger-item"
                      data-staff-thread-target="<?php echo h($threadId); ?>"
                      data-staff-search="<?php echo h($searchName); ?>"
                    >
                      <span class="staff-messenger-item-avatar"><?php echo h($avatarSeed); ?></span>
                      <span class="staff-messenger-item-copy">
                        <strong><?php echo h($customerName); ?></strong>
                        <span>Booking #<?php echo (int) ($thread['booking_id'] ?? 0); ?></span>
                        <small><?php echo h($lastPreview); ?></small>
                      </span>
                      <time><?php echo h($lastTime); ?></time>
                    </button>
                  <?php endforeach; ?>
                </div>
              </aside>

              <section class="staff-messenger-stage">
                <?php foreach ($staffChatThreads as $thread): ?>
                  <?php
                    $threadId = 'staff-thread-' . (int) ($thread['booking_id'] ?? 0);
                    $customerName = trim((string) ($thread['customer_name'] ?? 'Customer'));
                  ?>
                  <article class="chat-thread-card staff-messenger-thread" id="<?php echo h($threadId); ?>" data-staff-thread-panel="1">
                    <div class="chat-thread-head staff-messenger-thread-head">
                      <div class="staff-messenger-thread-title">
                        <strong><?php echo h($customerName); ?></strong>
                        <span class="muted">Booking #<?php echo (int) ($thread['booking_id'] ?? 0); ?> • <?php echo h((string) ($thread['event_date'] ?? '')); ?></span>
                        <span class="staff-typing-indicator" data-staff-typing-indicator hidden>Typing...</span>
                      </div>
                      <form class="chat-thread-delete" method="post" onsubmit="return confirm('Delete this conversation thread?');">
                        <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                        <input type="hidden" name="action" value="staff_delete_conversation">
                        <input type="hidden" name="booking_id" value="<?php echo (int) ($thread['booking_id'] ?? 0); ?>">
                        <button type="submit">Delete</button>
                      </form>
                    </div>

                    <div class="chat-stream staff-messenger-stream" data-chat-stream>
                      <?php foreach ((array) ($thread['messages'] ?? []) as $msg): ?>
                        <?php
                          $senderRole = (string) ($msg['sender_role'] ?? 'unknown');
                          $isStaffMessage = $senderRole === 'staff';
                          $bubbleClass = $isStaffMessage ? 'mine' : 'theirs';
                          $senderLabel = $isStaffMessage
                            ? ((string) ($thread['staff_name'] ?? '') !== '' ? (string) $thread['staff_name'] . ' (You)' : 'You')
                            : ($customerName !== '' ? $customerName : 'Customer/Admin');
                          $avatarLabel = $isStaffMessage ? 'ST' : 'CU';
                          $messageBody = trim((string) ($msg['message_body'] ?? ''));
                          $attachmentPath = trim((string) ($msg['attachment_path'] ?? ''));
                          $attachmentName = trim((string) ($msg['attachment_name'] ?? ''));
                          $attachmentMime = strtolower(trim((string) ($msg['attachment_mime'] ?? '')));
                          $attachmentCanRender = $attachmentPath !== '' && preg_match('/^uploads\/messages\//', $attachmentPath);
                          $attachmentLabel = $attachmentName !== '' ? $attachmentName : basename($attachmentPath);
                          $attachmentIsImage = $attachmentCanRender && strpos($attachmentMime, 'image/') === 0;
                        ?>
                        <div class="chat-bubble <?php echo h($bubbleClass); ?>" data-message-role="<?php echo h($senderRole); ?>">
                          <div class="chat-bubble-head">
                            <span class="chat-sender"><span class="chat-avatar"><?php echo h($avatarLabel); ?></span><?php echo h($senderLabel); ?></span>
                            <span><?php echo h(format_datetime_ampm((string) ($msg['created_at'] ?? ''))); ?></span>
                          </div>
                          <?php if ($messageBody !== ''): ?>
                            <p><?php echo h($messageBody); ?></p>
                          <?php endif; ?>
                          <?php if ($attachmentCanRender): ?>
                            <div class="chat-attachment">
                              <?php if ($attachmentIsImage): ?>
                                <a class="chat-attachment-image-link" href="<?php echo h($attachmentPath); ?>" target="_blank" rel="noopener noreferrer">
                                  <img class="chat-attachment-image" src="<?php echo h($attachmentPath); ?>" alt="<?php echo h($attachmentLabel); ?>">
                                </a>
                              <?php else: ?>
                                <a class="chat-attachment-file" href="<?php echo h($attachmentPath); ?>" target="_blank" rel="noopener noreferrer">Download <?php echo h($attachmentLabel); ?></a>
                              <?php endif; ?>
                            </div>
                          <?php endif; ?>
                          <?php if ($isStaffMessage): ?>
                            <span class="chat-message-status" data-message-status>Sent</span>
                          <?php endif; ?>
                        </div>
                      <?php endforeach; ?>
                    </div>

                    <form class="chat-composer staff-messenger-composer" method="post" enctype="multipart/form-data" data-staff-composer="1">
                      <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                      <input type="hidden" name="action" value="staff_add_message">
                      <input type="hidden" name="booking_id" value="<?php echo (int) ($thread['booking_id'] ?? 0); ?>">

                      <div class="staff-messenger-compose-tools">
                        <label class="staff-messenger-attach-btn">
                          <input type="file" name="attachment_file" class="staff-messenger-attach-input" accept="image/*,.pdf,.doc,.docx,.txt" data-staff-attach-input>
                          <span>Attach File</span>
                        </label>
                        <span class="staff-messenger-attach-name" data-staff-attach-name>No attachment</span>
                      </div>

                      <textarea name="message_text" placeholder="Type a message..." data-staff-message-input></textarea>
                      <button type="submit">Send</button>
                    </form>
                  </article>
                <?php endforeach; ?>
              </section>
            </div>
          <?php endif; ?>
        </div>
      <?php elseif ($selectedFeature === 'report-issues'): ?>
        <div class="section">
          <h2>Report Issues</h2>
          <form class="grid" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
            <input type="hidden" name="action" value="staff_report_issue">
            <select name="booking_id" required>
              <option value="">Assigned Booking</option>
              <?php foreach ($staffAssignedEvents as $evt): ?>
                <option value="<?php echo (int) $evt['booking_id']; ?>">#<?php echo (int) $evt['booking_id']; ?> - <?php echo h((string) $evt['customer_name']); ?></option>
              <?php endforeach; ?>
            </select>
            <textarea class="full" name="issue_details" placeholder="Describe problem during preparation or service..." required></textarea>
            <button class="full" type="submit">Submit Issue</button>
          </form>
        </div>
        <div class="section">
          <h2>Reported Issues</h2>
          <table>
            <thead><tr><th>Booking</th><th>Customer</th><th>Issue</th><th>Status</th><th>Created</th></tr></thead>
            <tbody>
              <?php foreach ($staffIssueLogs as $issue): ?>
                <tr>
                  <td>#<?php echo (int) $issue['booking_id']; ?></td>
                  <td><?php echo h((string) $issue['customer_name']); ?></td>
                  <td><?php echo h((string) $issue['issue_details']); ?></td>
                  <td><span class="badge"><?php echo h((string) $issue['issue_status']); ?></span></td>
                  <td><?php echo h((string) $issue['created_at']); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php elseif ($selectedFeature === 'feedback'): ?>
        <div class="section feedback-dashboard-section" data-feedback-dashboard="1">
          <?php
            $feedbackTotalCount = (int) count($feedbackRows);
            $feedbackRatingSum = 0;
            $feedbackGrouped = [];

            foreach ($feedbackRows as $feedbackEntry) {
              $entryRating = max(1, min(5, (int) ($feedbackEntry['rating'] ?? 0)));
              $feedbackRatingSum += $entryRating;

              $customerId = (int) ($feedbackEntry['customer_id'] ?? 0);
              $customerName = trim((string) ($feedbackEntry['customer_name'] ?? 'Customer'));
              if ($customerName === '') {
                $customerName = 'Customer';
              }

              $groupKey = $customerId > 0
                ? 'id-' . (string) $customerId
                : 'name-' . strtolower($customerName);

              if (!isset($feedbackGrouped[$groupKey])) {
                $feedbackGrouped[$groupKey] = [
                  'customer_id' => $customerId,
                  'customer_name' => $customerName,
                  'entry_count' => 0,
                  'rating_sum' => 0,
                  'latest_created_at' => '',
                  'entries' => [],
                ];
              }

              $feedbackGrouped[$groupKey]['entries'][] = $feedbackEntry;
              $feedbackGrouped[$groupKey]['entry_count']++;
              $feedbackGrouped[$groupKey]['rating_sum'] += $entryRating;

              $entryCreatedAt = trim((string) ($feedbackEntry['created_at'] ?? ''));
              $currentLatest = trim((string) ($feedbackGrouped[$groupKey]['latest_created_at'] ?? ''));
              $entryTimestamp = strtotime($entryCreatedAt);
              $latestTimestamp = strtotime($currentLatest);
              if ($entryTimestamp !== false && ($latestTimestamp === false || $entryTimestamp > $latestTimestamp)) {
                $feedbackGrouped[$groupKey]['latest_created_at'] = $entryCreatedAt;
              }
            }

            $feedbackUniqueCustomers = (int) count($feedbackGrouped);
            $feedbackAverageRating = $feedbackTotalCount > 0
              ? round($feedbackRatingSum / $feedbackTotalCount, 1)
              : 0.0;
            $feedbackAverageRounded = (int) round($feedbackAverageRating);
          ?>

          <div class="feedback-dashboard-head">
            <div>
              <h2>Customer Feedback</h2>
              <p>Track client sentiment, review comments, and manage feedback records with clarity.</p>
            </div>
            <span class="feedback-dashboard-count"><?php echo $feedbackTotalCount; ?> feedback(s)</span>
          </div>

          <div class="feedback-summary-grid" aria-label="Feedback summary insights">
            <article class="feedback-summary-card">
              <span class="feedback-summary-label">Average Rating</span>
              <strong class="feedback-summary-value"><?php echo h(number_format($feedbackAverageRating, 1)); ?>/5</strong>
              <span class="feedback-stars" aria-label="Average rating <?php echo h(number_format($feedbackAverageRating, 1)); ?> out of 5">
                <?php for ($star = 1; $star <= 5; $star++): ?>
                  <span class="feedback-star <?php echo $star <= $feedbackAverageRounded ? 'is-filled' : ''; ?>">&#9733;</span>
                <?php endfor; ?>
              </span>
            </article>
            <article class="feedback-summary-card">
              <span class="feedback-summary-label">Total Feedback</span>
              <strong class="feedback-summary-value"><?php echo $feedbackTotalCount; ?></strong>
              <span class="feedback-summary-sub">Across all bookings</span>
            </article>
            <article class="feedback-summary-card">
              <span class="feedback-summary-label">Unique Customers</span>
              <strong class="feedback-summary-value"><?php echo $feedbackUniqueCustomers; ?></strong>
              <span class="feedback-summary-sub">Grouped conversation view</span>
            </article>
          </div>

          <div class="feedback-toolbar">
            <label class="feedback-search" for="feedbackSearchInput">
              <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"></circle><path d="m16 16 4.5 4.5"></path></svg>
              <input id="feedbackSearchInput" type="search" placeholder="Search customer name or comments">
            </label>

            <label class="feedback-filter" for="feedbackRatingFilter">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M8 12h8M10 18h4"></path></svg>
              <select id="feedbackRatingFilter">
                <option value="all">All Ratings</option>
                <option value="5">5 Stars</option>
                <option value="4">4 Stars</option>
                <option value="3">3 Stars</option>
                <option value="2">2 Stars</option>
                <option value="1">1 Star</option>
              </select>
            </label>

            <label class="feedback-filter" for="feedbackSortSelect">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 6h10M8 12h8M8 18h6"></path><path d="M4 7V4m0 0 2 2M4 4 2 6"></path><path d="M4 17v3m0 0 2-2M4 20l-2-2"></path></svg>
              <select id="feedbackSortSelect">
                <option value="date-desc">Date: Newest</option>
                <option value="date-asc">Date: Oldest</option>
                <option value="rating-desc">Rating: High to Low</option>
                <option value="rating-asc">Rating: Low to High</option>
              </select>
            </label>

            <label class="feedback-filter feedback-date-filter" for="feedbackDateFrom">
              <span>From</span>
              <input id="feedbackDateFrom" type="date">
            </label>

            <label class="feedback-filter feedback-date-filter" for="feedbackDateTo">
              <span>To</span>
              <input id="feedbackDateTo" type="date">
            </label>
          </div>

          <div class="feedback-group-list" id="feedbackGroupList">
            <?php foreach ($feedbackGrouped as $group): ?>
              <?php
                $groupEntryCount = (int) ($group['entry_count'] ?? 0);
                $groupRatingSum = (int) ($group['rating_sum'] ?? 0);
                $groupAverageRating = $groupEntryCount > 0 ? round($groupRatingSum / $groupEntryCount, 1) : 0.0;
                $groupAverageRounded = (int) round($groupAverageRating);
                $groupCustomerName = trim((string) ($group['customer_name'] ?? 'Customer'));
                $groupLatestCreatedAt = trim((string) ($group['latest_created_at'] ?? ''));
                $groupInitialsSource = preg_replace('/[^A-Za-z0-9]/', '', $groupCustomerName) ?: 'CU';
                $groupInitials = strtoupper(substr((string) $groupInitialsSource, 0, 2));
              ?>
              <article
                class="feedback-group-card"
                data-feedback-group="1"
                data-customer-name="<?php echo h($groupCustomerName); ?>"
                data-group-avg-rating="<?php echo h(number_format($groupAverageRating, 2, '.', '')); ?>"
                data-group-latest-created="<?php echo h($groupLatestCreatedAt); ?>"
              >
                <header class="feedback-group-head">
                  <button type="button" class="feedback-group-toggle" data-feedback-group-toggle="1" aria-expanded="true">
                    <span class="feedback-group-avatar"><?php echo h($groupInitials !== '' ? $groupInitials : 'CU'); ?></span>
                    <span class="feedback-group-meta">
                      <strong><?php echo h($groupCustomerName); ?></strong>
                      <small>
                        <span data-feedback-group-count="1"><?php echo $groupEntryCount; ?></span>
                        entr<?php echo $groupEntryCount === 1 ? 'y' : 'ies'; ?>
                      </small>
                    </span>
                    <span class="feedback-group-rating" data-feedback-group-rating="1">
                      <?php echo h(number_format($groupAverageRating, 1)); ?>/5
                    </span>
                    <span class="feedback-group-chevron" aria-hidden="true">&#9662;</span>
                  </button>
                </header>

                <div class="feedback-group-body" data-feedback-group-body="1">
                  <div class="feedback-entry-list">
                    <?php foreach ((array) ($group['entries'] ?? []) as $entry): ?>
                      <?php
                        $entryId = (int) ($entry['id'] ?? 0);
                        $entryRating = max(1, min(5, (int) ($entry['rating'] ?? 0)));
                        $entryComments = trim((string) ($entry['comments'] ?? ''));
                        $entryCreatedAtRaw = trim((string) ($entry['created_at'] ?? ''));
                        $entryCreatedAtReadable = format_datetime_readable($entryCreatedAtRaw);

                        $entryEventDateRaw = trim((string) ($entry['event_date'] ?? ''));
                        $entryEventDateTimestamp = strtotime($entryEventDateRaw);
                        $entryEventDateReadable = ($entryEventDateRaw !== '' && $entryEventDateTimestamp !== false)
                          ? date('M d, Y', $entryEventDateTimestamp)
                          : '-';

                        $entryBookingId = (int) ($entry['booking_id'] ?? 0);
                        $entrySearchText = strtolower(trim(implode(' ', [
                          $groupCustomerName,
                          (string) $entryBookingId,
                          $entryEventDateRaw,
                          $entryComments,
                          (string) $entryRating,
                          $entryCreatedAtRaw,
                        ])));
                      ?>
                      <article
                        class="feedback-entry-row"
                        data-feedback-entry="1"
                        data-rating="<?php echo $entryRating; ?>"
                        data-created-at="<?php echo h($entryCreatedAtRaw); ?>"
                        data-search="<?php echo h($entrySearchText); ?>"
                      >
                        <div class="feedback-entry-main">
                          <div class="feedback-entry-meta">
                            <span class="feedback-entry-booking">Booking #<?php echo $entryBookingId; ?> &#8226; Event <?php echo h($entryEventDateReadable); ?></span>
                            <span class="feedback-entry-created"><?php echo h($entryCreatedAtReadable); ?></span>
                          </div>
                          <div class="feedback-entry-rating" aria-label="Rating <?php echo $entryRating; ?> out of 5">
                            <span class="feedback-stars" aria-hidden="true">
                              <?php for ($star = 1; $star <= 5; $star++): ?>
                                <span class="feedback-star <?php echo $star <= $entryRating ? 'is-filled' : ''; ?>">&#9733;</span>
                              <?php endfor; ?>
                            </span>
                            <span class="feedback-rating-value"><?php echo $entryRating; ?>/5</span>
                          </div>
                          <p class="feedback-entry-comment"><?php echo h($entryComments !== '' ? $entryComments : 'No comment provided.'); ?></p>
                        </div>

                        <div class="feedback-entry-actions">
                          <form method="post" class="feedback-delete-form" data-confirm-message="Delete this feedback entry? This cannot be undone.">
                            <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
                            <input type="hidden" name="action" value="feedback_delete">
                            <input type="hidden" name="feedback_id" value="<?php echo $entryId; ?>">
                            <button type="submit" class="feedback-delete-btn" aria-label="Delete feedback entry">
                              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16"></path><path d="M9 7V5h6v2"></path><path d="M8 7l1 12h6l1-12"></path><path d="M10 11v5M14 11v5"></path></svg>
                            </button>
                          </form>
                        </div>
                      </article>
                    <?php endforeach; ?>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          </div>

          <p class="feedback-empty-state" id="feedbackDashboardEmptyState" hidden>No feedback entries match your current search and filters.</p>

          <div class="feedback-pagination" id="feedbackPagination">
            <button type="button" id="feedbackPrevPageBtn">Previous</button>
            <span id="feedbackPageInfo">Showing 0-0 of 0 entries</span>
            <button type="button" id="feedbackNextPageBtn">Next</button>
          </div>
        </div>
      <?php endif; ?>
    </main>
  </div>
  <div class="customer-modal-backdrop" id="customerEditorBackdrop" hidden>
    <div class="customer-modal" role="dialog" aria-modal="true" aria-labelledby="customerEditorTitle">
      <div class="customer-modal-head">
        <div>
          <p class="customer-modal-kicker">Customer record</p>
          <h2 id="customerEditorTitle">Add Customer</h2>
          <p id="customerEditorSubtitle">Create a new customer account and control access in one place.</p>
        </div>
        <button type="button" class="customer-modal-close" id="closeCustomerEditorBtn">Close</button>
      </div>
      <form id="customerEditorForm" class="customer-modal-form" method="post">
        <input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
        <input type="hidden" name="action" value="customer_create" id="customerEditorAction">
        <input type="hidden" name="customer_id" value="0" id="customerEditorCustomerId">
        <div class="customer-modal-grid">
          <label class="customer-modal-field">
            <span>Full name</span>
            <input id="customerEditorFullName" name="full_name" type="text" maxlength="120" placeholder="Enter customer full name" required>
          </label>
          <label class="customer-modal-field">
            <span>Email or username</span>
            <input id="customerEditorLogin" name="email" type="text" maxlength="190" placeholder="customer name or email" required>
          </label>
          <label class="customer-modal-field">
            <span>Temporary password</span>
            <input id="customerEditorPassword" name="password" type="password" minlength="8" placeholder="Set a login password" required>
          </label>
          <label class="customer-modal-field customer-modal-inline-check">
            <input id="customerEditorActive" name="is_active" type="checkbox" checked>
            <span>Account active</span>
          </label>
        </div>
        <p class="customer-modal-note" id="customerEditorHint">Leave the password blank only when editing an existing customer.</p>
        <div class="customer-modal-actions">
          <button type="button" class="customer-secondary-button" id="cancelCustomerEditorBtn">Cancel</button>
          <button type="submit" id="customerEditorSubmitBtn">Create Customer</button>
        </div>
      </form>
    </div>
  </div>

  <div class="customer-confirm-backdrop" id="customerConfirmBackdrop" hidden>
    <div class="customer-confirm-modal" role="dialog" aria-modal="true" aria-labelledby="customerConfirmTitle">
      <div class="customer-confirm-head">
        <div>
          <p class="customer-modal-kicker">Confirm action</p>
          <h2 id="customerConfirmTitle">Are you sure?</h2>
        </div>
        <button type="button" class="customer-modal-close" id="customerConfirmCancelBtn">Close</button>
      </div>
      <p class="customer-confirm-message" id="customerConfirmMessage">This action cannot be undone.</p>
      <div class="customer-confirm-actions">
        <button type="button" class="customer-secondary-button" id="customerConfirmDismissBtn">Cancel</button>
        <button type="button" id="customerConfirmProceedBtn">Continue</button>
      </div>
    </div>
  </div>
  <script src="assets/dashboard.js?v=<?php echo urlencode($dashboardJsVersion); ?>"></script>
</body>
</html>
