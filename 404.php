<?php
/**
 * 404 template.
 *
 * @package InclusiveFuture
 */

get_header();
?>
<main class="mx-auto flex min-h-[60vh] max-w-3xl flex-col items-start justify-center px-6 py-16">
    <p class="text-sm font-semibold uppercase tracking-[0.24em] text-cyan-700">
        <?php esc_html_e('404', 'inclusivefuture'); ?>
    </p>
    <h1 class="mt-4 text-4xl font-semibold tracking-tight text-slate-950">
        <?php esc_html_e('That page could not be found.', 'inclusivefuture'); ?>
    </h1>
    <p class="mt-4 max-w-2xl text-lg text-slate-600">
        <?php esc_html_e('Try searching for what you need or head back to the homepage.', 'inclusivefuture'); ?>
    </p>
    <div class="mt-8">
        <?php get_search_form(); ?>
    </div>
</main>
<?php
get_footer();
