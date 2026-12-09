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
    register_taxonomy(
        'resource_category',
        ['wocro_resource'],
        [
            'labels' => [
                'name'          => __('Resource Categories', 'inclusivefuture'),
                'singular_name' => __('Resource Category', 'inclusivefuture'),
                'menu_name'     => __('Categories', 'inclusivefuture'),
            ],
            'public'            => true,
            'hierarchical'      => true,
            'show_in_rest'      => true,
            'rewrite'           => [
                'slug'       => 'resource-category',
                'with_front' => false,
            ],
            'show_admin_column' => true,
        ]
    );

    register_taxonomy(
        'resource_collection',
        ['wocro_resource'],
        [
            'labels' => [
                'name'          => __('Resource Collections', 'inclusivefuture'),
                'singular_name' => __('Resource Collection', 'inclusivefuture'),
                'menu_name'     => __('Collections', 'inclusivefuture'),
            ],
            'public'            => true,
            'hierarchical'      => true,
            'show_in_rest'      => true,
            'rewrite'           => [
                'slug'       => 'resource-collection',
                'with_front' => false,
            ],
            'show_admin_column' => true,
        ]
    );
}
add_action('init', 'inclusivefuture_register_taxonomies');
