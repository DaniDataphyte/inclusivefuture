<?php
/**
 * Programmes page template.
 *
 * @package InclusiveFuture
 */

get_header();

while (have_posts()) :
    the_post();
    get_template_part('template-parts/pages/ifi', 'programmes');
endwhile;

get_footer();
