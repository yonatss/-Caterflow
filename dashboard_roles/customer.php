<?php

declare(strict_types=1);

return [
    'features' => [
        'overview' => 'Customer Dashboard',
        'browse-packages' => 'Browse Catering Packages',
        'book-service' => 'Book Catering Service',
        'custom-package' => 'Create Custom Package',
        'status-tracking' => 'Booking Status Tracking',
        'order-history' => 'Order History',
        'payments-online' => 'Online Payment / Reservation Fee',
        'contact-inquiry' => 'Contact / Inquiry Form',
        'feedback-ratings' => 'Feedback & Ratings',
        'settings' => 'Settings',
    ],
    'allowed_actions' => [
        'customer_booking_add', 'customer_booking_update', 'customer_booking_cancel', 'customer_custom_package_add',
        'customer_payment_add', 'customer_add_message', 'customer_delete_conversation', 'customer_inquiry_add', 'customer_inquiry_delete', 'customer_feedback_add', 'notification_mark_read', 'notification_mark_all_read',
        'customer_profile_settings_update',
    ],
];
