<?php
/**
 * Opportunities category archive.
 *
 * @package InclusiveFuture
 */

get_header();
?>
<main class="bg-[var(--wocro-ivory)] text-[var(--wocro-navy)]">
    <header class="border-b-4 border-[var(--wocro-gold)] bg-[var(--wocro-navy)] py-14 text-white md:py-20">
        <div class="wocro-container">
            <p class="mb-4 text-xs font-bold uppercase tracking-[.18em] text-[var(--wocro-gold)]"><?php esc_html_e('Inclusive Futures Initiative', 'inclusivefuture'); ?></p>
            <h1 class="text-4xl font-black tracking-tight md:text-6xl"><?php single_cat_title(); ?></h1>
            <?php if (category_description()) : ?>
                <div class="mt-4 max-w-2xl text-lg text-white/85"><?php echo wp_kses_post(category_description()); ?></div>
            <?php endif; ?>
        </div>
    </header>
    <div class="wocro-container py-12 md:py-16">
        <?php if (have_posts()) : ?>
            <div class="grid gap-6 md:grid-cols-2">
                <?php while (have_posts()) : the_post();
                    $opportunity = inclusivefuture_get_opportunity(get_the_ID());
                    ?>
                    <article <?php post_class('flex flex-col border border-slate-200 border-t-4 border-t-[var(--wocro-coral)] bg-white p-6 md:p-8'); ?>>
                        <div class="mb-4 flex flex-wrap items-center gap-3 text-xs font-bold uppercase tracking-wider">
                            <span class="bg-slate-100 px-2.5 py-1"><?php echo esc_html($opportunity['closed'] ? __('Closed', 'inclusivefuture') : __('Open', 'inclusivefuture')); ?></span>
                            <span><?php echo esc_html($opportunity['type']); ?></span>
                        </div>
                        <h2 class="text-2xl font-extrabold"><a class="hover:underline" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <?php if ($opportunity['facts']) : ?>
                            <p class="mt-3 text-sm font-semibold"><?php echo esc_html(implode(' / ', $opportunity['facts'])); ?></p>
                        <?php endif; ?>
                        <p class="mb-5 mt-4 leading-relaxed text-slate-700"><?php echo esc_html(wp_html_excerpt(wp_strip_all_tags(get_the_excerpt()), 180, '…')); ?></p>
                        <?php if ($opportunity['deadline']) : ?>
                            <p class="mb-4 text-sm"><?php echo esc_html(sprintf(__('Closes: %s', 'inclusivefuture'), $opportunity['deadline'])); ?></p>
                        <?php endif; ?>
                        <a class="mt-auto self-start font-bold underline underline-offset-4" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(sprintf(__('View opportunity: %s', 'inclusivefuture'), get_the_title())); ?>"><?php esc_html_e('View opportunity', 'inclusivefuture'); ?> <span aria-hidden="true">&rarr;</span></a>
                    </article>
                <?php endwhile; ?>
            </div>
            <div class="mt-8 [&_.page-numbers]:mr-3 [&_a]:underline"><?php the_posts_pagination(); ?></div>
        <?php else : ?>
            <p class="border border-slate-200 bg-white p-8"><?php esc_html_e('No opportunities have been published yet. Check back for future openings.', 'inclusivefuture'); ?></p>
        <?php endif; ?>
    </div>
</main>
<?php get_footer(); ?>
