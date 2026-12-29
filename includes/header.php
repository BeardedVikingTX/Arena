<?php
declare(strict_types=1);
if (!defined('ARENA_ENTRY')) {
    http_response_code(404);
    exit;
}

// Only canonical public content is indexable; accounts and forms remain noindex.
header('X-Robots-Tag: ' . ($indexable ? 'index, follow' : 'noindex, nofollow'));
?>
<!doctype html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#070d15">
    <meta name="description" content="<?= e($description) ?>">
    <meta name="robots" content="<?= $indexable ? 'index,follow' : 'noindex,nofollow' ?>">
    <title><?= e($title) ?> | ARENA · <?= e($config['organization']) ?></title>
    <link rel="canonical" href="<?= e($config['url'] . ($route === 'index.php' ? '' : $route)) ?>">
    <link rel="icon" href="assets/img/arena-icon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700;800&amp;family=JetBrains+Mono:wght@400;600&amp;family=Noto+Sans+Runic&amp;family=Orbitron:wght@500;700;900&amp;family=Oxanium:wght@400;600;700&amp;family=Space+Grotesk:wght@400;500;600;700&amp;display=swap">
    <link rel="stylesheet" href="<?= e($config['bootstrap']['css']) ?>" integrity="<?= e($config['bootstrap']['css_integrity']) ?>" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/gui.css?v=0.3.1">
</head>
<body>
<a class="skip-link" href="#main-content">Skip to content</a>
<canvas id="starfield" class="starfield" aria-hidden="true"></canvas>
