<?php
/**
 * Carbon Fields bootstrapping.
 *
 * @package InclusiveFuture
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

if (! defined('ABSPATH')) {
    exit;
}

function inclusivefuture_boot_carbon_fields(): void
{
    if (class_exists('\Carbon_Fields\Carbon_Fields')) {
        \Carbon_Fields\Carbon_Fields::boot();
    }
}
add_action('after_setup_theme', 'inclusivefuture_boot_carbon_fields');

function inclusivefuture_register_carbon_fields(): void
{
    if (! class_exists(Container::class) || ! class_exists(Field::class)) {
        return;
    }

    Container::make('theme_options', __('Theme Options', 'inclusivefuture'))
        ->set_page_parent('themes.php')
        ->add_fields(
            [
                Field::make('text', 'if_site_cta_label', __('Header CTA Label', 'inclusivefuture')),
                Field::make('text', 'if_site_cta_url', __('Header CTA URL', 'inclusivefuture')),
            ]
        );

    Container::make('post_meta', __('Hero Section', 'inclusivefuture'))
        ->where('post_type', '=', 'page')
        ->add_fields(
            [
                Field::make('text', 'if_hero_eyebrow', __('Hero Eyebrow', 'inclusivefuture')),
                Field::make('text', 'if_hero_heading', __('Hero Heading', 'inclusivefuture')),
                Field::make('textarea', 'if_hero_body', __('Hero Body', 'inclusivefuture')),
                Field::make('text', 'if_hero_button_label', __('Hero Button Label', 'inclusivefuture')),
                Field::make('text', 'if_hero_button_url', __('Hero Button URL', 'inclusivefuture')),
            ]
        );
}
add_action('carbon_fields_register_fields', 'inclusivefuture_register_carbon_fields');
