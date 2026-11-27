<?php
/**
 * Serves index.html with the admin-set site name in <title>, so link
 * previews (Messages, etc.), which don't run JavaScript, show it. index.html
 * stays static. On any problem the file is served unchanged.
 */

$html = file_get_contents(__DIR__ . '/index.html');

if (is_file(__DIR__ . '/config.php')) {
    try {
        require_once __DIR__ . '/auth.php';
        $name = htmlspecialchars(mp_site_name(), ENT_QUOTES, 'UTF-8');
        $html = str_replace('<title>MPlayer</title>', "<title>$name</title>", $html);
    } catch (Throwable $e) {
    }
}

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: public, max-age=300');
echo $html;
