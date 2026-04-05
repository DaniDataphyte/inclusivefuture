<?php
/**
 * Page template.
 *
 * @package InclusiveFuture
 */

get_header();
?>
<main class="mx-auto max-w-4xl px-6 py-16">
    <?php
    while (have_posts()) :
        the_post();
        get_template_part('template-parts/content/content', 'page');
    endwhile;
    ?>
</main>
<?php
get_footer();
