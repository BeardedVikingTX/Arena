<?php
declare(strict_types=1);
if (!defined('ARENA_ENTRY')) { http_response_code(404); exit; }

/**
 * Avatar uploads are not a vulnerability challenge. Accept only bounded raster images,
 * re-encode to a newly generated JPEG in memory, and never publish original bytes.
 * A patched GD extension and normal server request limits are required.
 */
function avatar_available(): bool {
    return extension_loaded('gd') && function_exists('imagecreatefromstring') && function_exists('imagejpeg') && function_exists('imagecreatetruecolor');
}

function encode_avatar(array $file): string {
    if (!avatar_available()) { throw new InvalidArgumentException('Avatar processing is unavailable on this server.'); }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_string($file['tmp_name'] ?? null) || !is_uploaded_file($file['tmp_name'])) {
        throw new InvalidArgumentException('Choose a JPEG, PNG or WebP image under 2 MB.');
    }
    $actual = filesize($file['tmp_name']);
    if ($actual === false || $actual < 1 || $actual > 2 * 1024 * 1024) { throw new InvalidArgumentException('Avatar must be under 2 MB.'); }
    $bytes = file_get_contents($file['tmp_name']);
    if ($bytes === false) { throw new InvalidArgumentException('Image could not be read.'); }
    $info = @getimagesizefromstring($bytes);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true) ||
        $info[0] < 1 || $info[1] < 1 || $info[0] > 2048 || $info[1] > 2048) {
        throw new InvalidArgumentException('Use a valid JPEG, PNG or WebP image no larger than 2048 × 2048.');
    }
    $source = @imagecreatefromstring($bytes);
    unset($bytes);
    if (!$source) { throw new InvalidArgumentException('Image could not be decoded.'); }
    $ratio = min(1, 512 / max($info[0],$info[1]));
    $w = max(1,(int)round($info[0]*$ratio));
    $h = max(1,(int)round($info[1]*$ratio));
    $canvas = imagecreatetruecolor($w,$h);
    if (!$canvas) { throw new RuntimeException('Image allocation unavailable'); }
    imagefill($canvas,0,0,imagecolorallocate($canvas,8,14,23));
    if (!imagecopyresampled($canvas,$source,0,0,0,0,$w,$h,$info[0],$info[1])) { throw new RuntimeException('Unable to resample image'); }
    ob_start();
    try {
        $ok = imagejpeg($canvas,null,86);
        $jpeg = ob_get_contents();
    } finally {
        ob_end_clean();
    }
    if (!$ok || !is_string($jpeg) || strlen($jpeg) > 1024*1024 || strlen($jpeg) < 4) {
        throw new InvalidArgumentException('Avatar processing failed. Try a different image.');
    }
    return $jpeg;
}
