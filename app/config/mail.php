<?php
return [
    'host' => getenv('SMTP_HOST') ?: 'localhost',  // Change to your SMTP server
    'port' => 587,
    'username' => getenv('SMTP_USER') ?: '', // Change to your email
    'password' => getenv('SMTP_PASS') ?: '', // Use app password for Gmail
    'encryption' => 'tls',
    'from_address' => getenv('SMTP_FROM') ?: 'noreply@example.com',
    'from_name' => 'Console and Chill',
    'reply_to' => getenv('SMTP_REPLY_TO') ?: 'noreply@example.com',
];