<?php
/**
 * WOCRO resources page content.
 *
 * @package InclusiveFuture
 */

$inclusivefuture_contact_url       = inclusivefuture_get_page_url('contact');
$inclusivefuture_resource_map      = inclusivefuture_resource_category_map();
$inclusivefuture_featured_resources = inclusivefuture_get_featured_resources();
$inclusivefuture_collection_terms  = inclusivefuture_get_resource_collection_terms();
$inclusivefuture_feedback          = inclusivefuture_resource_interest_feedback();
$inclusivefuture_resources_hero_image = trim((string) inclusivefuture_carbon_get_post_meta('if_resources_hero_image'));
$inclusivefuture_featured_insights = inclusivefuture_get_featured_insights();
$inclusivefuture_hero_eyebrow  = trim((string) inclusivefuture_carbon_get_post_meta('if_resources_hero_eyebrow'));
$inclusivefuture_hero_heading  = trim((string) inclusivefuture_carbon_get_post_meta('if_resources_hero_heading'));
$inclusivefuture_hero_kicker   = trim((string) inclusivefuture_carbon_get_post_meta('if_resources_hero_kicker'));
$inclusivefuture_hero_body     = trim((string) inclusivefuture_carbon_get_post_meta('if_resources_hero_body'));
$inclusivefuture_tabs              = [
    [
        'filter' => 'all',
        'label'  => __('All Resources', 'inclusivefuture'),
    ],
];

foreach ($inclusivefuture_resource_map as $inclusivefuture_config) {
    $inclusivefuture_tabs[] = [
        'filter' => $inclusivefuture_config['filter'],
        'label'  => $inclusivefuture_config['tab_label'],
    ];
}
?>
<main
    id="page-resources"
    class="page-resources"
    x-data="{ modalOpen: false, modalResourceId: null, modalResourceTitle: '' }"
>
    <section class="rh"<?php if ($inclusivefuture_resources_hero_image) : ?> style="--resources-hero-image: url('<?php echo esc_url($inclusivefuture_resources_hero_image); ?>');"<?php endif; ?>>
        <div class="rh-bg" aria-hidden="true"></div>
        <div class="rh-ov" aria-hidden="true"></div>
        <div class="rh-pattern" aria-hidden="true"></div>
        <div class="wocro-container rh-in">
            <div>
                <?php if ('' !== $inclusivefuture_hero_eyebrow) : ?>
                    <span class="eyebrow"><?php echo esc_html($inclusivefuture_hero_eyebrow); ?></span>
                <?php endif; ?>
                <?php if ('' !== $inclusivefuture_hero_heading) : ?>
                    <h1><?php echo esc_html($inclusivefuture_hero_heading); ?></h1>
                <?php endif; ?>
                <?php if ('' !== $inclusivefuture_hero_kicker) : ?>
                    <p class="rh-kicker"><?php echo esc_html($inclusivefuture_hero_kicker); ?></p>
                <?php endif; ?>
                <?php if ('' !== $inclusivefuture_hero_body) : ?>
                    <p><?php echo esc_html($inclusivefuture_hero_body); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="res-filters">
        <div class="wocro-container">
            <div class="ftabs" data-resource-filters>
                <?php foreach ($inclusivefuture_tabs as $inclusivefuture_index => $inclusivefuture_tab) : ?>
                    <?php $inclusivefuture_is_active = 0 === $inclusivefuture_index; ?>
                    <button
                        class="ftab<?php echo $inclusivefuture_is_active ? ' on' : ''; ?>"
                        type="button"
                        data-resource-tab
                        data-filter="<?php echo esc_attr($inclusivefuture_tab['filter']); ?>"
                        aria-pressed="<?php echo $inclusivefuture_is_active ? 'true' : 'false'; ?>"
                    >
                        <?php echo esc_html($inclusivefuture_tab['label']); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="res-body">
        <div>
            <?php if ('success' === $inclusivefuture_feedback) : ?>
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">
                    <?php esc_html_e('Thanks. We saved your interest and will notify you when that resource becomes available.', 'inclusivefuture'); ?>
                </div>
            <?php elseif ('error' === $inclusivefuture_feedback) : ?>
                <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm font-medium text-rose-800">
                    <?php esc_html_e('The request could not be submitted. Check the email address and try again.', 'inclusivefuture'); ?>
                </div>
            <?php endif; ?>

            <section class="ifi-featured-insights ifi-resource-insights" aria-labelledby="resource-insights-title">
                <div class="ifi-section-heading">
                    <h2 id="resource-insights-title"><?php esc_html_e('Featured Insights', 'inclusivefuture'); ?></h2>
                    <p><?php esc_html_e("Explore research, analysis and interactive resources generated through IFI's programmes.", 'inclusivefuture'); ?></p>
                </div>
                <div class="ifi-insight-grid">
                    <?php foreach ($inclusivefuture_featured_insights as $inclusivefuture_insight) : ?>
                        <?php
                        $inclusivefuture_insight_id    = (int) $inclusivefuture_insight->ID;
                        $inclusivefuture_insight_image = inclusivefuture_get_resource_image_url($inclusivefuture_insight_id);
                        $inclusivefuture_insight_type  = inclusivefuture_get_resource_category_presentation($inclusivefuture_insight_id);
                        ?>
                        <a
                            class="ifi-insight-card"
                            href="<?php echo esc_url(get_permalink($inclusivefuture_insight_id)); ?>"
                        >
                            <div class="ifi-insight-card__image">
                                <img src="<?php echo esc_url($inclusivefuture_insight_image); ?>" alt="" loading="lazy">
                                <h3><?php echo esc_html(get_the_title($inclusivefuture_insight_id)); ?></h3>
                            </div>
                            <div class="ifi-insight-card__body">
                                <span><?php echo esc_html($inclusivefuture_insight_type['badge_label']); ?></span>
                                <strong><?php esc_html_e('View Resource', 'inclusivefuture'); ?> &rarr;</strong>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>

            <div class="res-section">
                <h2 class="res-title"><?php esc_html_e('Latest from WoCRO', 'inclusivefuture'); ?></h2>

                <?php if (empty($inclusivefuture_featured_resources)) : ?>
                    <div class="res-empty">
                        <?php esc_html_e('No resources are published yet.', 'inclusivefuture'); ?>
                    </div>
                <?php else : ?>
                    <div class="res-grid">
                        <?php foreach ($inclusivefuture_featured_resources as $inclusivefuture_resource) : ?>
                            <?php
                            $inclusivefuture_resource_id   = (int) $inclusivefuture_resource->ID;
                            $inclusivefuture_presentation  = inclusivefuture_get_resource_category_presentation($inclusivefuture_resource_id);
                            $inclusivefuture_resource_date = inclusivefuture_get_resource_publication_label($inclusivefuture_resource_id);
                            $inclusivefuture_resource_img  = inclusivefuture_get_resource_image_url($inclusivefuture_resource_id);
                            ?>
                            <article
                                class="rc"
                                data-resource-card
                                data-category="<?php echo esc_attr($inclusivefuture_presentation['filter']); ?>"
                            >
                                <div class="rc-img">
                                    <?php if ('' !== $inclusivefuture_resource_img) : ?>
                                        <img
                                            src="<?php echo esc_url($inclusivefuture_resource_img); ?>"
                                            alt="<?php echo esc_attr(get_the_title($inclusivefuture_resource_id)); ?>"
                                            loading="lazy"
                                        >
                                    <?php endif; ?>
                                </div>
                                <div class="rc-body">
                                    <span class="rtag <?php echo esc_attr('t-' . $inclusivefuture_presentation['filter']); ?>">
                                        <?php echo esc_html($inclusivefuture_presentation['badge_label']); ?>
                                    </span>
                                    <h3><?php echo esc_html(get_the_title($inclusivefuture_resource_id)); ?></h3>
                                    <p><?php echo esc_html(inclusivefuture_get_resource_summary($inclusivefuture_resource_id)); ?></p>
                                    <div class="rc-foot">
                                        <span class="rc-date">
                                            <?php echo esc_html($inclusivefuture_resource_date); ?>
                                        </span>

                                        <a class="lnk lnk--navy" href="<?php echo esc_url(get_permalink($inclusivefuture_resource_id)); ?>">
                                            <?php esc_html_e('View Resource', 'inclusivefuture'); ?> &rarr;
                                        </a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="res-section">
                <h2 class="res-title"><?php esc_html_e('Collections', 'inclusivefuture'); ?></h2>

                <div class="collections-list">
                    <?php foreach ($inclusivefuture_collection_terms as $inclusivefuture_collection_term) : ?>
                        <?php
                        $inclusivefuture_collection_resources = inclusivefuture_get_collection_resources((int) $inclusivefuture_collection_term->term_id);

                        if (empty($inclusivefuture_collection_resources)) {
                            continue;
                        }
                        ?>
                        <section class="coll">
                            <div class="coll-in">
                            <div class="coll-l">
                                <h3>
                                    <?php echo esc_html($inclusivefuture_collection_term->name); ?>
                                </h3>
                                <p>
                                    <?php echo esc_html($inclusivefuture_collection_term->description); ?>
                                </p>
                            </div>

                            <div class="coll-rows">
                                <?php foreach ($inclusivefuture_collection_resources as $inclusivefuture_resource) : ?>
                                    <?php
                                    $inclusivefuture_resource_id  = (int) $inclusivefuture_resource->ID;
                                    $inclusivefuture_presentation = inclusivefuture_get_resource_category_presentation($inclusivefuture_resource_id);
                                    $inclusivefuture_resource_date = inclusivefuture_get_resource_publication_label($inclusivefuture_resource_id);
                                    $inclusivefuture_is_coming_soon = inclusivefuture_is_resource_coming_soon($inclusivefuture_resource_id);
                                    $inclusivefuture_meta_line    = $inclusivefuture_presentation['tab_label'];

                                    if (! $inclusivefuture_is_coming_soon && '' !== $inclusivefuture_resource_date) {
                                        $inclusivefuture_meta_line .= ' · ' . $inclusivefuture_resource_date;
                                    }
                                    ?>
                                    <div class="crow">
                                        <div>
                                            <strong>
                                                <?php echo esc_html(get_the_title($inclusivefuture_resource_id)); ?>
                                            </strong>
                                            <span>
                                                <?php echo esc_html($inclusivefuture_meta_line); ?>
                                            </span>
                                        </div>

                                        <a class="lnk lnk--navy" href="<?php echo esc_url(get_permalink($inclusivefuture_resource_id)); ?>">
                                            <?php echo $inclusivefuture_is_coming_soon ? esc_html__('Coming Soon', 'inclusivefuture') : esc_html__('View Resource', 'inclusivefuture'); ?> &rarr;
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            </div>
                        </section>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="gcta">
        <div class="wocro-container">
            <div>
                <h2>
                    <?php esc_html_e('Stay connected', 'inclusivefuture'); ?>
                </h2>
                <p>
                    <?php esc_html_e('Whether you work in research, advocacy, policy, media, or funding — there\'s a place for you in this work.', 'inclusivefuture'); ?>
                </p>
                <div class="gcta-btns">
                    <a
                        class="btn btn-white"
                        href="<?php echo esc_url($inclusivefuture_contact_url); ?>"
                    >
                        <?php esc_html_e('Get in Touch', 'inclusivefuture'); ?>
                    </a>
                    <a
                        class="btn btn-ghost-white"
                        href="<?php echo esc_url($inclusivefuture_contact_url); ?>"
                    >
                        <?php esc_html_e('Stay Informed', 'inclusivefuture'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div
        class="fixed inset-0 z-[100] flex items-center justify-center px-4"
        x-show="modalOpen"
        x-transition.opacity
        x-on:keydown.escape.window="modalOpen = false"
        x-on:click.self="modalOpen = false"
        style="display: none;"
    >
        <div class="absolute inset-0 bg-slate-950/55 backdrop-blur-sm"></div>
        <div class="relative z-10 w-full max-w-md rounded-[28px] bg-white p-7 shadow-[0_35px_120px_rgba(15,23,42,0.35)]">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#cf654d]">
                        <?php esc_html_e('Notify me', 'inclusivefuture'); ?>
                    </p>
                    <h3 class="mt-2 text-2xl font-semibold tracking-[-0.03em] text-slate-950" x-text="modalResourceTitle"></h3>
                </div>
                <button
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 text-slate-500 transition hover:border-slate-300 hover:text-slate-900"
                    type="button"
                    @click="modalOpen = false"
                    aria-label="<?php esc_attr_e('Close notify form', 'inclusivefuture'); ?>"
                >
                    <span aria-hidden="true">×</span>
                </button>
            </div>

            <p class="mt-4 text-sm leading-7 text-slate-600">
                <?php esc_html_e('Leave your email address and we will let you know when this resource is available.', 'inclusivefuture'); ?>
            </p>

            <form class="mt-6 space-y-4" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="inclusivefuture_resource_interest">
                <input type="hidden" name="resource_id" :value="modalResourceId">
                <input type="hidden" name="redirect_to" value="<?php echo esc_url(get_permalink()); ?>">
                <?php wp_nonce_field('inclusivefuture_resource_interest'); ?>

                <label class="block space-y-2">
                    <span class="text-sm font-medium text-slate-700"><?php esc_html_e('Email address', 'inclusivefuture'); ?></span>
                    <input
                        class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-[#17335f] focus:ring-4 focus:ring-[#17335f]/10"
                        type="email"
                        name="email"
                        required
                        placeholder="<?php esc_attr_e('you@example.com', 'inclusivefuture'); ?>"
                    >
                </label>

                <button
                    class="inline-flex w-full items-center justify-center rounded-full bg-[#17335f] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#102747]"
                    type="submit"
                >
                    <?php esc_html_e('Submit Interest', 'inclusivefuture'); ?>
                </button>
            </form>
        </div>
    </div>
</main>
