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
    // Generate a unique 64-character hex value: php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'
    'rate_limit_key' => '',
    'mail_enabled' => false, // Enable only after confirming PHP mail and sender on cPanel.
    'mail_from' => 'info@valhallasecuritylabs.com',
];
