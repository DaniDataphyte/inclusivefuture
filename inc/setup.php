<?php
/**
 * Theme setup hooks.
 *
 * @package InclusiveFuture
 */

if (! defined('ABSPATH')) {
    exit;
}

function inclusivefuture_setup(): void
{
    load_theme_textdomain('inclusivefuture', get_template_directory() . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support(
        'html5',
        [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'script',
            'style',
        ]
    );

    register_nav_menus(
        [
            'primary' => __('Primary Navigation', 'inclusivefuture'),
            'footer'  => __('Footer Navigation', 'inclusivefuture'),
        ]
    );
}
add_action('after_setup_theme', 'inclusivefuture_setup');

function inclusivefuture_widgets_init(): void
{
    register_sidebar(
        [
            'name'          => __('Sidebar', 'inclusivefuture'),
            'id'            => 'sidebar-1',
            'description'   => __('Add widgets here.', 'inclusivefuture'),
            'before_widget' => '<section id="%1$s" class="widget %2$s mb-6">',
            'after_widget'  => '</section>',
            'before_title'  => '<h2 class="mb-3 text-lg font-semibold text-slate-950">',
            'after_title'   => '</h2>',
        ]
    );
}
add_action('widgets_init', 'inclusivefuture_widgets_init');
