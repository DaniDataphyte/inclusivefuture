<?php
/**
 * Page content template.
 *
 * @package InclusiveFuture
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('space-y-8'); ?>>
    <header class="space-y-4">
        <h1 class="text-4xl font-semibold tracking-tight text-slate-950"><?php the_title(); ?></h1>
        <?php if (has_excerpt()) : ?>
            <div class="max-w-3xl text-lg leading-8 text-slate-600">
                <?php the_excerpt(); ?>
            </div>
        <?php endif; ?>
    </header>

    <div class="prose prose-slate max-w-none">
        <?php the_content(); ?>
    </div>
</article>
