<?php
/**
 * Opportunity detail for a standard WordPress post.
 *
 * @package InclusiveFuture
 */

get_header();
while (have_posts()) :
    the_post();
    $opportunity = inclusivefuture_get_opportunity(get_the_ID());
    ?>
    <main class="bg-[var(--wocro-ivory)] text-[var(--wocro-navy)]">
        <article <?php post_class(); ?>>
            <header class="border-b-4 border-[var(--wocro-gold)] bg-[var(--wocro-navy)] py-12 text-white md:py-16">
                <div class="wocro-container">
                    <a class="inline-block text-sm font-bold text-[var(--wocro-gold)] hover:underline" href="<?php echo esc_url(inclusivefuture_opportunities_url()); ?>">&larr; <?php esc_html_e('All opportunities', 'inclusivefuture'); ?></a>
                    <p class="mt-7 text-xs font-bold uppercase tracking-[.18em] text-[var(--wocro-gold)]"><?php echo esc_html($opportunity['type'] ?: __('Opportunity', 'inclusivefuture')); ?></p>
                    <h1 class="mt-3 max-w-4xl break-words text-4xl font-black tracking-tight md:text-6xl"><?php the_title(); ?></h1>
                    <?php if ($opportunity['facts']) : ?>
                        <ul class="mt-6 flex flex-wrap gap-2">
                            <?php foreach ($opportunity['facts'] as $fact) : ?>
                                <li class="border border-white/30 px-3 py-1.5 text-sm font-semibold"><?php echo esc_html($fact); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </header>
            <div class="wocro-container grid items-start gap-8 py-10 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)] lg:gap-12 lg:py-16">
                <?php if ($opportunity['closed'] || $opportunity['deadline'] || $opportunity['apply_url'] || $opportunity['instructions']) : ?>
                    <aside class="border border-slate-200 border-t-4 border-t-[var(--wocro-coral)] bg-white p-6 lg:col-start-2 lg:row-start-1" aria-labelledby="how-to-apply">
                        <h2 id="how-to-apply" class="text-xl font-extrabold"><?php esc_html_e('How to apply', 'inclusivefuture'); ?></h2>
                        <?php if ($opportunity['deadline']) : ?>
                            <p class="mt-3 text-sm font-semibold"><?php echo esc_html(sprintf(__('Closing date: %s', 'inclusivefuture'), $opportunity['deadline'])); ?></p>
                        <?php endif; ?>
                        <?php if ($opportunity['closed']) : ?>
                            <p class="mt-4"><?php esc_html_e('Applications are closed.', 'inclusivefuture'); ?></p>
                        <?php else : ?>
                            <?php if ($opportunity['instructions']) : ?>
                                <p class="mt-4 whitespace-pre-line"><?php echo esc_html($opportunity['instructions']); ?></p>
                            <?php endif; ?>
                            <?php if ($opportunity['apply_url']) : ?>
                                <a class="mt-5 inline-flex bg-[var(--wocro-gold)] px-5 py-3 font-extrabold hover:underline" href="<?php echo esc_url($opportunity['apply_url']); ?>"><?php esc_html_e('Apply here', 'inclusivefuture'); ?> <span class="ml-2" aria-hidden="true">&rarr;</span></a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </aside>
                <?php endif; ?>
                <div class="resource-single__editor min-w-0 [&_ol]:list-decimal [&_ul]:list-disc lg:col-start-1 lg:row-start-1">
                    <?php the_content(); ?>
                    <?php wp_link_pages(); ?>
                </div>
            </div>
        </article>
    </main>
<?php
endwhile;
get_footer();
