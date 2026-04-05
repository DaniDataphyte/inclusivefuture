<?php
/**
 * Archive template.
 *
 * @package InclusiveFuture
 */

get_header();
?>
<main class="mx-auto max-w-6xl px-6 py-16">
    <header class="mb-10 border-b border-slate-200 pb-6">
        <?php the_archive_title('<h1 class="text-4xl font-semibold tracking-tight text-slate-950">', '</h1>'); ?>
        <?php the_archive_description('<div class="mt-4 max-w-3xl text-slate-600">', '</div>'); ?>
    </header>

    <?php get_template_part('template-parts/loops/posts', 'grid'); ?>
</main>
<?php
get_footer();
