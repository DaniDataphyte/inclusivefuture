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
    register_post_type(
        'wocro_resource',
        [
            'labels' => [
                'name'               => __('Resources', 'inclusivefuture'),
                'singular_name'      => __('Resource', 'inclusivefuture'),
                'add_new_item'       => __('Add New Resource', 'inclusivefuture'),
                'edit_item'          => __('Edit Resource', 'inclusivefuture'),
                'new_item'           => __('New Resource', 'inclusivefuture'),
                'view_item'          => __('View Resource', 'inclusivefuture'),
                'search_items'       => __('Search Resources', 'inclusivefuture'),
                'not_found'          => __('No resources found.', 'inclusivefuture'),
                'not_found_in_trash' => __('No resources found in Trash.', 'inclusivefuture'),
                'menu_name'          => __('Resources', 'inclusivefuture'),
            ],
            'public'             => true,
            'show_in_rest'       => true,
            'has_archive'        => false,
            'menu_icon'          => 'dashicons-media-document',
            'rewrite'            => [
                'slug'       => 'resource',
                'with_front' => false,
            ],
            'supports'           => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'],
            'publicly_queryable' => true,
        ]
    );

    register_post_type(
        'wocro_resource_interest',
        [
            'labels' => [
                'name'          => __('Resource Interest', 'inclusivefuture'),
                'singular_name' => __('Resource Interest', 'inclusivefuture'),
                'menu_name'     => __('Interest Signups', 'inclusivefuture'),
            ],
            'public'             => false,
            'show_ui'            => true,
            'show_in_menu'       => 'edit.php?post_type=wocro_resource',
            'show_in_rest'       => false,
            'supports'           => ['title'],
            'capability_type'    => 'post',
            'map_meta_cap'       => true,
            'publicly_queryable' => false,
            'exclude_from_search' => true,
        ]
    );
}
add_action('init', 'inclusivefuture_register_post_types');

/**
 * Keep Resources in the standard WordPress block editor while Carbon Fields
 * provides the supplemental download and access settings below the content.
 */
function inclusivefuture_enable_resource_block_editor(): void
{
    add_post_type_support('wocro_resource', 'editor');
}
add_action('init', 'inclusivefuture_enable_resource_block_editor', 100);

function inclusivefuture_use_block_editor_for_resources(bool $use_block_editor, string $post_type): bool
{
    if ('wocro_resource' === $post_type) {
        return true;
    }

    return $use_block_editor;
}
add_filter('use_block_editor_for_post_type', 'inclusivefuture_use_block_editor_for_resources', 100, 2);
