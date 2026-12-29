<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
// Current-session avatar only. No user/filename/URL parameter is accepted.
header('X-Robots-Tag: noindex, nofollow');
if (!isset($_SESSION['uid']) || !secure_transport() || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') { http_response_code(404); exit; }
try {
    $q = db()->prepare('SELECT image_data FROM arena_avatars WHERE user_id = ? AND OCTET_LENGTH(image_data) > 0');
    $q->execute([(int)$_SESSION['uid']]);
    $blob = $q->fetchColumn();
    if (!is_string($blob) || $blob === '') { http_response_code(404); exit; }
    header('Content-Type: image/jpeg');
    header('Content-Disposition: inline; filename="avatar.jpg"');
    header('Cache-Control: private, no-store');
    echo $blob;
} catch (Throwable $ex) { http_response_code(503); }
