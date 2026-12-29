<?php
declare(strict_types=1);

/*
 * Copy to settings.php OUTSIDE the web document root.
 * Never commit the populated file or put it in public_html.
 * Use a new, dedicated MariaDB account with SELECT/INSERT/UPDATE only.
 */
return [
    'db_host' => 'localhost',
    'db_port' => 3306,
    'db_name' => 'CPANEL_ARENA',
    'db_user' => 'CPANEL_ARENA_APP',
    'db_password' => '',
    // Generate each secret separately with: openssl rand -hex 32
    'rate_limit_key' => '',
    // New in 0.3.1: a DIFFERENT random 64-character hex key for discovery codes.
    'hunt_key' => '',
    'mail_enabled' => false, // Enable only after confirming PHP mail and sender on cPanel.
    'mail_from' => 'info@valhallasecuritylabs.com',
];
