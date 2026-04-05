<?php
/**
 * Custom post type registration.
 *
 * @package InclusiveFuture
 */

if (! defined('ABSPATH')) {
    exit;
}

function inclusivefuture_register_post_types(): void
{
}
add_action('init', 'inclusivefuture_register_post_types');
