<?php
/**
 * Custom taxonomy registration.
 *
 * @package InclusiveFuture
 */

if (! defined('ABSPATH')) {
    exit;
}

function inclusivefuture_register_taxonomies(): void
{
}
add_action('init', 'inclusivefuture_register_taxonomies');
