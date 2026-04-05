<?php
/**
 * Template Name: WOCRO Contact
 * Contact page template.
 *
 * @package InclusiveFuture
 */

get_header();

while (have_posts()) :
    the_post();
    get_template_part('template-parts/pages/wocro', 'contact');
endwhile;

get_footer();
