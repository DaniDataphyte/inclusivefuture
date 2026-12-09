<?php
/**
 * Theme helper functions.
 *
 * @package InclusiveFuture
 */

if (! defined('ABSPATH')) {
    exit;
}

function inclusivefuture_get_vite_dev_server_url(): string
{
    return 'http://127.0.0.1:5173';
}

function inclusivefuture_is_vite_dev_server_running(): bool
{
    static $inclusivefuture_is_running = null;

    if (null !== $inclusivefuture_is_running) {
        return $inclusivefuture_is_running;
    }

    $inclusivefuture_parts = wp_parse_url(inclusivefuture_get_vite_dev_server_url());
    $inclusivefuture_host  = $inclusivefuture_parts['host'] ?? '127.0.0.1';
    $inclusivefuture_port  = (int) ($inclusivefuture_parts['port'] ?? 5173);
    $inclusivefuture_conn  = @fsockopen($inclusivefuture_host, $inclusivefuture_port, $inclusivefuture_errno, $inclusivefuture_errstr, 0.2);

    if (is_resource($inclusivefuture_conn)) {
        fclose($inclusivefuture_conn);
        $inclusivefuture_is_running = true;
        return true;
    }

    $inclusivefuture_is_running = false;

    return false;
}

function inclusivefuture_should_use_vite_dev_server(): bool
{
    $inclusivefuture_dev_mode_enabled = defined('INCLUSIVEFUTURE_VITE_DEV_SERVER')
        ? (bool) INCLUSIVEFUTURE_VITE_DEV_SERVER
        : false;

    /**
     * Filters whether the theme should use the Vite dev server.
     *
     * Dev mode is opt-in so unrelated processes on port 5173 do not prevent
     * the compiled frontend styles from loading.
     */
    $inclusivefuture_dev_mode_enabled = (bool) apply_filters(
        'inclusivefuture_use_vite_dev_server',
        $inclusivefuture_dev_mode_enabled
    );

    return $inclusivefuture_dev_mode_enabled && inclusivefuture_is_vite_dev_server_running();
}

function inclusivefuture_get_vite_manifest(): array
{
    static $inclusivefuture_manifest = null;

    if (null !== $inclusivefuture_manifest) {
        return $inclusivefuture_manifest;
    }

    $inclusivefuture_manifest_path = get_theme_file_path('/assets/build/.vite/manifest.json');

    if (! file_exists($inclusivefuture_manifest_path)) {
        $inclusivefuture_manifest = [];
        return $inclusivefuture_manifest;
    }

    $inclusivefuture_manifest_contents = file_get_contents($inclusivefuture_manifest_path);
    $inclusivefuture_manifest          = json_decode($inclusivefuture_manifest_contents ?: '[]', true);

    return is_array($inclusivefuture_manifest) ? $inclusivefuture_manifest : [];
}

function inclusivefuture_get_vite_entry(string $entry): array
{
    $inclusivefuture_manifest = inclusivefuture_get_vite_manifest();

    return isset($inclusivefuture_manifest[$entry]) && is_array($inclusivefuture_manifest[$entry])
        ? $inclusivefuture_manifest[$entry]
        : [];
}

function inclusivefuture_carbon_get_post_meta(string $key, ?int $post_id = null, $default = '')
{
    if (function_exists('carbon_get_post_meta')) {
        $inclusivefuture_value = carbon_get_post_meta($post_id ?: get_the_ID(), $key);

        if ('' !== $inclusivefuture_value && null !== $inclusivefuture_value) {
            return $inclusivefuture_value;
        }
    }

    return $default;
}

function inclusivefuture_carbon_get_theme_option(string $key, $default = '')
{
    if (function_exists('carbon_get_theme_option')) {
        $inclusivefuture_value = carbon_get_theme_option($key);

        if ('' !== $inclusivefuture_value && null !== $inclusivefuture_value) {
            return $inclusivefuture_value;
        }
    }

    return $default;
}

function inclusivefuture_carbon_get_term_meta(int $term_id, string $key, $default = '')
{
    if (function_exists('carbon_get_term_meta')) {
        $inclusivefuture_value = carbon_get_term_meta($term_id, $key);

        if ('' !== $inclusivefuture_value && null !== $inclusivefuture_value) {
            return $inclusivefuture_value;
        }
    }

    return $default;
}

function inclusivefuture_asset_uri(string $path): string
{
    return get_theme_file_uri('/assets/' . ltrim($path, '/'));
}

function inclusivefuture_wocro_image_uri(string $filename): string
{
    return inclusivefuture_asset_uri('images/wocro/' . ltrim($filename, '/'));
}

function inclusivefuture_get_page_url($paths): string
{
    $inclusivefuture_paths = (array) $paths;

    foreach ($inclusivefuture_paths as $inclusivefuture_path) {
        $inclusivefuture_page = get_page_by_path($inclusivefuture_path);

        if ($inclusivefuture_page instanceof WP_Post) {
            return get_permalink($inclusivefuture_page);
        }
    }

    $inclusivefuture_fallback = $inclusivefuture_paths[0] ?? '';

    return home_url($inclusivefuture_fallback ? '/' . trim($inclusivefuture_fallback, '/') . '/' : '/');
}

function inclusivefuture_is_page_slug($slugs): bool
{
    $inclusivefuture_slugs = array_filter((array) $slugs);

    if (is_front_page()) {
        return in_array('home', $inclusivefuture_slugs, true) || in_array('front-page', $inclusivefuture_slugs, true);
    }

    if (! is_page()) {
        return false;
    }

    return is_page($inclusivefuture_slugs);
}

function inclusivefuture_nav_link_class($slugs): string
{
    return inclusivefuture_is_page_slug($slugs) ? 'is-active' : '';
}

function inclusivefuture_get_social_platforms(): array
{
    return [
        'facebook' => [
            'label' => __('Facebook', 'inclusivefuture'),
            'key'   => 'if_social_facebook',
        ],
        'instagram' => [
            'label' => __('Instagram', 'inclusivefuture'),
            'key'   => 'if_social_instagram',
        ],
        'x' => [
            'label' => __('X', 'inclusivefuture'),
            'key'   => 'if_social_x',
        ],
        'linkedin' => [
            'label' => __('LinkedIn', 'inclusivefuture'),
            'key'   => 'if_social_linkedin',
        ],
        'youtube' => [
            'label' => __('YouTube', 'inclusivefuture'),
            'key'   => 'if_social_youtube',
        ],
        'tiktok' => [
            'label' => __('TikTok', 'inclusivefuture'),
            'key'   => 'if_social_tiktok',
        ],
        'whatsapp' => [
            'label' => __('WhatsApp', 'inclusivefuture'),
            'key'   => 'if_social_whatsapp',
        ],
    ];
}

function inclusivefuture_get_theme_social_links(): array
{
    $inclusivefuture_links = [];

    foreach (inclusivefuture_get_social_platforms() as $inclusivefuture_platform => $inclusivefuture_config) {
        $inclusivefuture_url = trim((string) inclusivefuture_carbon_get_theme_option($inclusivefuture_config['key']));

        if (! $inclusivefuture_url) {
            continue;
        }

        $inclusivefuture_links[$inclusivefuture_platform] = [
            'label' => $inclusivefuture_config['label'],
            'url'   => $inclusivefuture_url,
        ];
    }

    return $inclusivefuture_links;
}

function inclusivefuture_get_social_icon_svg(string $platform): string
{
    $icons = [
        'facebook' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.9.3-1.6 1.7-1.6H16V4.8c-.3 0-.9-.1-1.8-.1-1.8 0-3.1 1.1-3.1 3.4V11H9v3h2.3v7h2.2Z"/></svg>',
        'instagram' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M7.5 3h9A4.5 4.5 0 0 1 21 7.5v9a4.5 4.5 0 0 1-4.5 4.5h-9A4.5 4.5 0 0 1 3 16.5v-9A4.5 4.5 0 0 1 7.5 3Zm0 1.8A2.7 2.7 0 0 0 4.8 7.5v9a2.7 2.7 0 0 0 2.7 2.7h9a2.7 2.7 0 0 0 2.7-2.7v-9a2.7 2.7 0 0 0-2.7-2.7h-9Zm9.6 1.35a1.05 1.05 0 1 1 0 2.1 1.05 1.05 0 0 1 0-2.1ZM12 7.5A4.5 4.5 0 1 1 7.5 12 4.5 4.5 0 0 1 12 7.5Zm0 1.8A2.7 2.7 0 1 0 14.7 12 2.7 2.7 0 0 0 12 9.3Z"/></svg>',
        'x' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M18.9 3H21l-6.5 7.4L22 21h-5.9l-4.6-6-5.2 6H4.2l7-8-7.2-10h6l4.2 5.5L18.9 3Zm-1 16.2h1.2L8.6 4.7H7.3l10.6 14.5Z"/></svg>',
        'linkedin' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M6.4 8.3A1.9 1.9 0 1 1 6.4 4.5a1.9 1.9 0 0 1 0 3.8ZM4.8 9.8h3.2V19H4.8V9.8Zm5.1 0H13v1.3h.1c.4-.8 1.5-1.6 3.1-1.6 3.3 0 3.8 2.1 3.8 4.9V19h-3.2v-4.1c0-1 0-2.3-1.4-2.3s-1.6 1.1-1.6 2.2V19H9.9V9.8Z"/></svg>',
        'youtube' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M21.6 7.2a2.9 2.9 0 0 0-2-2C17.8 4.7 12 4.7 12 4.7s-5.8 0-7.6.5a2.9 2.9 0 0 0-2 2A30.8 30.8 0 0 0 1.9 12a30.8 30.8 0 0 0 .5 4.8 2.9 2.9 0 0 0 2 2c1.8.5 7.6.5 7.6.5s5.8 0 7.6-.5a2.9 2.9 0 0 0 2-2 30.8 30.8 0 0 0 .5-4.8 30.8 30.8 0 0 0-.5-4.8ZM10 15.5v-7l6 3.5-6 3.5Z"/></svg>',
        'tiktok' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M14.4 3c.2 1.6 1.1 3 2.5 3.9.8.5 1.8.8 2.8.8V11a7.7 7.7 0 0 1-3.6-.9v5.2a5.3 5.3 0 1 1-5.3-5.3c.3 0 .7 0 1 .1v3.2a2.4 2.4 0 1 0 1.8 2.3V3h2.8Z"/></svg>',
        'whatsapp' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2.6a9.3 9.3 0 0 1 8 14l1.3 4.8-4.9-1.3A9.3 9.3 0 1 1 12 2.6Zm0 1.8a7.5 7.5 0 0 0-6.4 11.5l.3.4-.8 2.8 2.9-.7.4.2A7.5 7.5 0 1 0 12 4.4Zm4.4 9.7c-.2-.1-1.2-.6-1.4-.6-.2-.1-.3-.1-.5.1l-.7.8c-.1.1-.3.2-.4.1-.2-.1-.8-.3-1.5-1-.6-.5-1-1.2-1.1-1.4-.1-.2 0-.3.1-.4l.3-.3.2-.3.1-.3c0-.1 0-.3 0-.4l-.6-1.4c-.1-.2-.2-.2-.4-.2h-.4c-.1 0-.4.1-.6.3-.2.2-.8.8-.8 1.9 0 1.1.8 2.2 1 2.3.1.2 1.5 2.4 3.8 3.2.5.2 1 .3 1.3.4.5.1 1 .1 1.4.1.4-.1 1.2-.5 1.3-1 .2-.5.2-.9.1-1-.1-.1-.3-.2-.5-.3Z"/></svg>',
    ];

    return $icons[$platform] ?? '';
}
