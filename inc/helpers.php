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
