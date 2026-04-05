<?php
/**
 * Default content card.
 *
 * @package InclusiveFuture
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('content-card'); ?> data-aos="fade-up">
    <?php $inclusivefuture_post_type_object = get_post_type_object(get_post_type()); ?>
    <p class="text-sm font-semibold uppercase tracking-[0.24em] text-cyan-700">
        <?php echo esc_html($inclusivefuture_post_type_object->labels->singular_name ?? __('Post', 'inclusivefuture')); ?>
    </p>
    <h2 class="mt-4 text-2xl font-semibold tracking-tight text-slate-950">
        <a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
    </h2>
    <div class="mt-4 text-slate-600">
        <?php the_excerpt(); ?>
    </div>
    <a class="mt-6 inline-flex items-center text-sm font-semibold text-cyan-700" href="<?php the_permalink(); ?>">
        <?php esc_html_e('Read more', 'inclusivefuture'); ?>
    </a>
</article>
