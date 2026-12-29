<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
// No GET logout and no session mutation until CSRF and HTTPS are verified.
verify_post();
$_SESSION = [];
session_regenerate_id(true);
$_SESSION['csrf'] = bin2hex(random_bytes(32));
flash('You have signed out.');
redirect('index.php');
