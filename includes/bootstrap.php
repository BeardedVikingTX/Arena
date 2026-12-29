<?php
declare(strict_types=1);
/**
 * ARENA request lifecycle: configuration, headers, session, PDO and view helpers.
 * Include once at the top of every route, before any response body.
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit;
}
define('ARENA_ENTRY', true);
// Never expose PHP errors or exception details in web responses.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
$config = require dirname(__DIR__) . '/config.php';

// Fail quietly when the private settings file is not yet installed. Public pages still render.
$privatePath = $config['private_config_path'];
$resolvedPrivate = is_file($privatePath) ? realpath($privatePath) : false;
$documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: dirname(__DIR__);
$settings = $resolvedPrivate && !str_starts_with($resolvedPrivate, rtrim($documentRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR)
    && !str_starts_with($resolvedPrivate, dirname(__DIR__) . DIRECTORY_SEPARATOR) ? require $resolvedPrivate : [];
if (!is_array($settings)) {
    $settings = [];
}

require_once __DIR__ . '/seals.php';

function e(string|int $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function secure_transport(): bool
{
    return !empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off';
}

// Never trust arbitrary forwarded scheme or identity headers from clients.
header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header("Content-Security-Policy: default-src 'self'; script-src 'self' https://cdn.jsdelivr.net; style-src 'self' https://cdn.jsdelivr.net https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data:; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
header('Cache-Control: no-store');

// The session cookie is host-only and unavailable to JavaScript. HTTPS is mandatory for writes.
ini_set('session.use_only_cookies', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_trans_sid', '0');
session_name('arena_session');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax']);
if (!session_start()) {
    http_response_code(503);
    exit('Session service unavailable.');
}

// Expire authenticated sessions after 30 minutes idle or 12 hours total.
$now = time();
if (isset($_SESSION['uid']) && ($now - (int) ($_SESSION['last_seen'] ?? 0) > 1800 ||
    $now - (int) ($_SESSION['signed_in_at'] ?? 0) > 43200)) {
    $_SESSION = [];
    session_regenerate_id(true);
}
if (isset($_SESSION['uid'])) {
    $_SESSION['last_seen'] = $now;
}
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

// These helpers keep the views free of database configuration and HTTP boilerplate.
function csrf_field(): void
{
    echo '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function post_value(string $key): string
{
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

function verify_post(): void
{
    if (!is_post() || !secure_transport() || !hash_equals($_SESSION['csrf'], post_value('csrf'))) {
        http_response_code(403);
        exit('Request rejected. Use the HTTPS site and reload the form.');
    }
}

function configured(): bool
{
    global $settings;
    return extension_loaded('pdo_mysql') && defined('PASSWORD_ARGON2ID') &&
        !empty($settings['db_name']) && !empty($settings['db_user']) &&
        is_string($settings['db_password'] ?? null) && $settings['db_password'] !== '' &&
        is_string($settings['rate_limit_key'] ?? null) && preg_match('/^[a-f0-9]{64}$/D', $settings['rate_limit_key']) === 1;
}

function db(): PDO
{
    global $settings;
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    if (!configured()) {
        throw new RuntimeException('Portal not configured');
    }
    $dsn = 'mysql:host=' . $settings['db_host'] . ';port=' . (int) $settings['db_port'] . ';dbname=' . $settings['db_name'] . ';charset=utf8mb4';
    $pdo = new PDO($dsn, $settings['db_user'], $settings['db_password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    $pdo->exec("SET time_zone = '+00:00'");
    return $pdo;
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function redirect(string $route): never
{
    // Called only with hard-coded local routes, never request-supplied URLs.
    header('Location: ' . $route, true, 303);
    exit;
}

function require_player(): int
{
    if (!isset($_SESSION['uid'])) {
        flash('Sign in to access your player profile.', 'notice');
        redirect('login.php');
    }
    return (int) $_SESSION['uid'];
}

function current_player(int $id): ?array
{
    $query = db()->prepare('SELECT id, handle, display_name, bio, created_at FROM arena_users WHERE id = ?');
    $query->execute([$id]);
    return $query->fetch() ?: null;
}

function auth_start(int $id, string $handle): void
{
    session_regenerate_id(true);
    $_SESSION = [
        'uid' => $id, 'handle' => $handle, 'csrf' => bin2hex(random_bytes(32)),
        'signed_in_at' => time(), 'last_seen' => time(),
    ];
}

/**
 * Persistent per-source, per-route fixed-window throttle.
 * Hashing source IPs avoids storing raw IPs in this table; the host may separately log requests.
 * DB failure is fail-closed for actions that require this check.
 */
function rate_allow(string $action, int $limit, int $window): bool
{
    global $settings;
    $windowStart = intdiv(time(), $window) * $window;
    $source = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $key = hash_hmac('sha256', $action . '|' . $windowStart . '|' . $source, $settings['rate_limit_key']);
    $expires = gmdate('Y-m-d H:i:s', $windowStart + $window);
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $write = $pdo->prepare('INSERT INTO arena_limits (bucket_key, attempts, expires_at) VALUES (?, 1, ?) ON DUPLICATE KEY UPDATE attempts = LEAST(attempts + 1, 1000000)');
        $write->execute([$key, $expires]);
        $read = $pdo->prepare('SELECT attempts FROM arena_limits WHERE bucket_key = ?');
        $read->execute([$key]);
        $count = (int) $read->fetchColumn();
        $pdo->commit();
        return $count <= $limit;
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}

function player_solves(int $id): array
{
    $q = db()->prepare('SELECT challenge_id, awarded_points, solved_at FROM arena_solves WHERE user_id = ? ORDER BY solved_at DESC');
    $q->execute([$id]);
    return $q->fetchAll();
}

// Old ranks remain intact; new lifetime milestones extend the ladder.
function rank_ladder(): array {
    return [0=>'Initiate',150=>'Shieldbearer',300=>'Runesmith',500=>'Jarl',1000=>'Einherjar',1800=>'Realmwarden',2300=>'Allfather'];
}

function player_rank(int $points): string {
    $rank='Initiate';
    foreach (rank_ladder() as $min=>$name) {
        if ($points >= $min) { $rank=$name; }
    }
    return $rank;
}

// Error messages remain generic; never echo a connection exception or sensitive input.
function unavailable_message(): string
{
    return 'The player services are temporarily unavailable. Please try again later or contact Valhalla.';
}

function page_start(string $title, string $description, string $route, bool $indexable = true): void
{
    global $config;
    require __DIR__ . '/header.php';
    require __DIR__ . '/nav.php';
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="shell global-message"><div class="notice ' . ($f['type'] === 'success' ? 'notice-good' : '') . '" role="status">' . e($f['message']) . '</div></div>';
    }
}

function page_end(): void
{
    global $config;
    require __DIR__ . '/footer.php';
}

function error_notice(string $message): void
{
    if ($message !== '') {
        echo '<div class="notice notice-error" role="alert">' . e($message) . '</div>';
    }
}
