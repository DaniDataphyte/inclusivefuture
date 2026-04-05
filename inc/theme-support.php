<?php
/**
 * Additional theme support configuration.
 *
 * @package InclusiveFuture
 */

if (! defined('ABSPATH')) {
    exit;
}

function inclusivefuture_additional_theme_support(): void
{
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
    add_theme_support('custom-spacing');
    add_theme_support('custom-line-height');
    add_post_type_support('page', 'excerpt');
}
add_action('after_setup_theme', 'inclusivefuture_additional_theme_support', 20);

function inclusivefuture_content_width(): void
{
    $GLOBALS['content_width'] = apply_filters('inclusivefuture_content_width', 800);
}
add_action('after_setup_theme', 'inclusivefuture_content_width', 0);
