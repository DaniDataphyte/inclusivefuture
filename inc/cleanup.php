<?php
/**
 * Front-end cleanup.
 *
 * @package InclusiveFuture
 */

if (! defined('ABSPATH')) {
    exit;
}

function inclusivefuture_disable_emoji_assets(): void
{
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
}
add_action('init', 'inclusivefuture_disable_emoji_assets');
