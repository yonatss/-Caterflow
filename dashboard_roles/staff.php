<?php

declare(strict_types=1);

return [
    'features' => [
        'overview' => 'Staff Dashboard',
        'assigned-events' => 'View Assigned Events',
        'event-details' => 'Event Preparation Details',
        'custom-package-menu' => 'Custom Package Menu',
        'event-status' => 'Update Event Status',
        'inventory-check' => 'Inventory Check',
        'customer-coordination' => 'Customer Coordination',
        'report-issues' => 'Report Issues',
    ],
    'allowed_actions' => ['staff_update_status', 'staff_add_message', 'staff_report_issue', 'staff_delete_conversation', 'notification_mark_read', 'notification_mark_all_read'],
];
