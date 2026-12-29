<?php
declare(strict_types=1);
if (!defined('ARENA_ENTRY')) { http_response_code(404); exit; }

function archive_image(array $item): string {
    $path = (string)($item['image_path'] ?? '');
    // Only local, shipped image assets. No arbitrary URL, file read or remote fetch.
    if (!preg_match('~^assets/img/[a-z0-9-]+\.webp$~D',$path) || !is_file(dirname(__DIR__) . '/' . $path)) {
        return 'assets/img/arena-hero.webp';
    }
    return $path;
}

function selected_slug(): string {
    $value = is_string($_GET['slug'] ?? null) ? $_GET['slug'] : '';
    return $value;
}
