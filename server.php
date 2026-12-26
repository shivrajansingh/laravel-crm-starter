<?php

/**
 * Router script for the PHP built-in web server (`php artisan serve`).
 *
 * Laravel's serve command changes the working directory to public/ and passes
 * this file as the router script, so static assets are served from public/ and
 * every other request is handled by the framework.
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);

if ($uri !== '/' && file_exists(__DIR__.'/public'.$uri) && !is_dir(__DIR__.'/public'.$uri)) {
    return false;
}

require_once __DIR__.'/public/index.php';
