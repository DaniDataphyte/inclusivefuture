<?php
/**
 * Template tags.
 *
 * @package InclusiveFuture
 */

if (! defined('ABSPATH')) {
    exit;
}

function inclusivefuture_posted_on(): void
{
    $inclusivefuture_time_string = sprintf(
        '<time class="entry-date published updated" datetime="%1$s">%2$s</time>',
        esc_attr(get_the_date(DATE_W3C)),
        esc_html(get_the_date())
    );

    echo wp_kses_post($inclusivefuture_time_string);
}

function inclusivefuture_posted_by(): void
{
    printf(
        esc_html__('By %s', 'inclusivefuture'),
        esc_html(get_the_author())
    );
}
