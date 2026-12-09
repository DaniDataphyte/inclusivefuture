<?php
/**
 * Single post template.
 *
 * @package InclusiveFuture
 */

if (is_singular('post') && has_category('opportunities', get_queried_object_id())) {
    get_template_part('template-parts/posts/opportunity');
    return;
}

get_header();
?>
<main class="mx-auto max-w-4xl px-6 py-16">
    <?php
    while (have_posts()) :
        the_post();
        ?>
        <article <?php post_class('space-y-8'); ?>>
            <header class="space-y-4 border-b border-slate-200 pb-8">
                <p class="text-sm font-medium uppercase tracking-[0.2em] text-cyan-700">
                    <?php inclusivefuture_posted_on(); ?>
                </p>
                <h1 class="text-4xl font-semibold tracking-tight text-slate-950"><?php the_title(); ?></h1>
                <div class="text-sm text-slate-500">
                    <?php inclusivefuture_posted_by(); ?>
                </div>
            </header>

            <div class="prose prose-slate max-w-none">
                <?php the_content(); ?>
            </div>
        </article>
        <?php
    endwhile;
    ?>
</main>
<?php
get_footer();
