<?php
/**
 * Evergreen Prime - Configuration Template
 * Copy to config.php on the server (config.php is gitignored).
 * Optionally override DB_* via environment variables.
 */
return [
    'mail' => [
        'smtp_host' => 'smtp.example.com',
        'smtp_port' => 587,
        'smtp_username' => 'your-smtp-username',
        'smtp_password' => 'your-smtp-password',
        'smtp_encryption' => 'tls',
        'from_email' => 'noreply@example.com',
        'from_name' => 'Evergreen Prime',
        'reply_to' => 'support@example.com',
    ],
    'email_verification' => [
        'expiry_hours' => 24,
        'secret' => 'generate-a-random-secret-key-here',
        'password_reset_expiry_minutes' => 60,
    ],
    'site' => [
        'name' => 'Evergreen Prime',
        'debug' => false,
        'timezone' => 'UTC',
    ],
    'db' => [
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'evergreen_prime',
        'user' => 'db_username',
        'pass' => 'db_password',
    ],
    'admin' => [
        'user_ids' => [1],
    ],
];
