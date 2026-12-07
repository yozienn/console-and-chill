<?php
return [
    'notifications_email' => getenv('ADMIN_NOTIFICATIONS_EMAIL') ?: 'admin@example.com',
    'contact_email' => getenv('CONTACT_EMAIL') ?: 'contact@example.com',
];