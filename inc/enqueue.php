<?php
/**
 * Asset loading.
 *
 * @package InclusiveFuture
 */

if (! defined('ABSPATH')) {
    exit;
}

function inclusivefuture_enqueue_assets(): void
{
    $inclusivefuture_version = wp_get_theme()->get('Version');

    wp_enqueue_style(
        'inclusivefuture-fonts',
        'https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300;0,400;0,600;0,700;0,800;0,900;1,700&display=swap',
        [],
        null
    );

    if (inclusivefuture_should_use_vite_dev_server()) {
        wp_enqueue_script('inclusivefuture-vite-client', inclusivefuture_get_vite_dev_server_url() . '/@vite/client', [], null, false);
        wp_script_add_data('inclusivefuture-vite-client', 'type', 'module');

        wp_enqueue_script('inclusivefuture-app', inclusivefuture_get_vite_dev_server_url() . '/assets/src/js/app.js', [], null, true);
        wp_script_add_data('inclusivefuture-app', 'type', 'module');
    } else {
        $inclusivefuture_entry = inclusivefuture_get_vite_entry('assets/src/js/app.js');

        if (! empty($inclusivefuture_entry['css']) && is_array($inclusivefuture_entry['css'])) {
            foreach ($inclusivefuture_entry['css'] as $inclusivefuture_index => $inclusivefuture_css_file) {
                wp_enqueue_style(
                    'inclusivefuture-app-' . $inclusivefuture_index,
                    get_theme_file_uri('/assets/build/' . $inclusivefuture_css_file),
                    [],
                    $inclusivefuture_version
                );
            }
        }

        if (! empty($inclusivefuture_entry['file'])) {
            wp_enqueue_script(
                'inclusivefuture-app',
                get_theme_file_uri('/assets/build/' . $inclusivefuture_entry['file']),
                [],
                $inclusivefuture_version,
                true
            );
            wp_script_add_data('inclusivefuture-app', 'type', 'module');
        } else {
            wp_enqueue_style('inclusivefuture-fallback', get_stylesheet_uri(), [], $inclusivefuture_version);
        }
    }

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'inclusivefuture_enqueue_assets');
