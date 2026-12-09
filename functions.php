<?php
/**
 * Theme bootstrap.
 *
 * @package InclusiveFuture
 */

$inclusivefuture_autoload = __DIR__ . '/vendor/autoload.php';

if (file_exists($inclusivefuture_autoload)) {
    require_once $inclusivefuture_autoload;
}

$inclusivefuture_includes = [
    'helpers.php',
    'setup.php',
    'theme-support.php',
    'cleanup.php',
    'enqueue.php',
    'carbon-fields.php',
    'about-editor.php',
    'programmes-editor.php',
    'post-types.php',
    'taxonomies.php',
    'resources.php',
    'opportunities.php',
    'template-tags.php',
];

foreach ($inclusivefuture_includes as $inclusivefuture_file) {
    $inclusivefuture_path = __DIR__ . '/inc/' . $inclusivefuture_file;

    if (file_exists($inclusivefuture_path)) {
        require_once $inclusivefuture_path;
    }
}
