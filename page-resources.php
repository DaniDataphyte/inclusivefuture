<?php
/**
 * Template Name: WOCRO Resources
 * Resources page template.
 *
 * @package InclusiveFuture
 */

get_header();

while (have_posts()) :
    the_post();
    get_template_part('template-parts/pages/wocro', 'resources');
endwhile;

get_footer();
