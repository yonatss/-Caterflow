<?php

declare(strict_types=1);

return [
    'features' => [
        'overview' => 'Dashboard Overview',
        'customers' => 'Manage Customers',
        'staff' => 'Manage Staff',
        'packages' => 'Manage Catering Packages',
        'incoming-packages' => 'Incoming Packages',
        'bookings' => 'Booking Management',
        'staff-assignment' => 'Staff Assignment',
        'payments' => 'Payment Management',
        'inventory' => 'Inventory Management',
        'reports' => 'Reports & Analytics',
        'audit-logs' => 'Audit Logs',
        'inquiries' => 'Customer Inquiries',
        'staff-issues' => 'Staff Issue Reports',
        'feedback' => 'Feedback Management',
    ],
    'allowed_actions' => [
        'customer_create', 'customer_update', 'customer_delete', 'package_add', 'package_update', 'package_delete',
        'customer_bulk_update_status', 'customer_bulk_delete',
        'staff_create',
        'booking_add', 'booking_update', 'booking_delete', 'assign_staff', 'remove_assignment',
        'quote_create', 'quote_update', 'quote_send', 'quote_convert', 'custom_package_review',
        'payment_add', 'payment_delete', 'inventory_add', 'inventory_update', 'inventory_delete',
        'feedback_delete', 'customer_inquiry_delete', 'inquiry_resolve', 'inquiry_reply', 'inquiry_thread_delete', 'staff_issue_resolve',
        'notification_mark_read', 'notification_mark_all_read', 'admin_delete_conversation',
    ],
];
