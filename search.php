<?php
/**
 * Search results template.
 *
 * @package InclusiveFuture
 */

get_header();
?>
<main class="mx-auto max-w-6xl px-6 py-16">
    <header class="mb-10 space-y-3">
        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-cyan-700">
            <?php esc_html_e('Search', 'inclusivefuture'); ?>
        </p>
        <h1 class="text-4xl font-semibold tracking-tight text-slate-950">
            <?php
            printf(
                esc_html__('Results for: %s', 'inclusivefuture'),
                '<span>' . esc_html(get_search_query()) . '</span>'
            );
            ?>
        </h1>
    </header>

    <?php get_template_part('template-parts/loops/posts', 'grid'); ?>
</main>
<?php
get_footer();
