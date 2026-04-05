<?php
/**
 * Template Name: WOCRO About Us
 * About Us page template.
 *
 * @package InclusiveFuture
 */

get_header();

while (have_posts()) :
    the_post();
    get_template_part('template-parts/pages/wocro', 'about');
endwhile;

get_footer();
