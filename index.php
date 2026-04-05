<?php
/**
 * Main fallback template.
 *
 * @package InclusiveFuture
 */

get_header();
?>
<main class="mx-auto max-w-6xl px-6 py-16">
    <?php if (have_posts()) : ?>
        <div class="grid gap-8 md:grid-cols-2 xl:grid-cols-3">
            <?php
            while (have_posts()) :
                the_post();
                get_template_part('template-parts/content/content', get_post_type());
            endwhile;
            ?>
        </div>

        <div class="mt-10">
            <?php the_posts_pagination(); ?>
        </div>
    <?php else : ?>
        <?php get_template_part('template-parts/content/content', 'none'); ?>
    <?php endif; ?>
</main>
<?php
get_footer();
