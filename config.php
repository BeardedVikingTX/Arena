<?php
declare(strict_types=1);

/*
 * ARENA | Public landing-page configuration.
 * Public metadata and pinned frontend dependencies only.
 * Future secrets belong in a server-side configuration outside the document root.
 */
if (!defined('ARENA_ENTRY')) {
    http_response_code(404);
    exit;
}

return [
    'name' => 'ARENA',
    'organization' => 'Valhalla Security Labs',
    'tagline' => 'Where vulnerabilities are exposed and defenses are forged.',
    'url' => 'https://arena.valhallasecuritylabs.com/',
    'organization_url' => 'https://valhallasecuritylabs.com/',
    'version' => '0.3.0',
    'description' => 'Enter ARENA by Valhalla Security Labs: concealed capture-the-flag discoveries, Norse Easter eggs, player profiles, rankings, articles and responsible security research education.',
    'contact' => 'info@valhallasecuritylabs.com',
    // Override with an absolute path if the subdomain root cannot be a sibling of arena-private.
    'private_config_path' => dirname(__DIR__) . '/arena-private/settings.php',
    'bootstrap' => [
        'css' => 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css',
        'css_integrity' => 'sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX',
        'js' => 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js',
        'js_integrity' => 'sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu',
    ],
];
