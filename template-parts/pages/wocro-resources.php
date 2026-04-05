<?php
/**
 * WOCRO resources page content.
 *
 * @package InclusiveFuture
 */

$inclusivefuture_contact_url = inclusivefuture_get_page_url('contact');

$inclusivefuture_resource_tabs = [
    [
        'filter' => 'all',
        'label'  => __('All Resources', 'inclusivefuture'),
    ],
    [
        'filter' => 're',
        'label'  => __('Research & Reports', 'inclusivefuture'),
    ],
    [
        'filter' => 'da',
        'label'  => __('Data & Tools', 'inclusivefuture'),
    ],
    [
        'filter' => 'ec',
        'label'  => __('Ecosystem Insights', 'inclusivefuture'),
    ],
    [
        'filter' => 'po',
        'label'  => __('Policy Briefs', 'inclusivefuture'),
    ],
    [
        'filter' => 'co',
        'label'  => __('Convening Outputs', 'inclusivefuture'),
    ],
];

$inclusivefuture_resources = [
    [
        'category' => 're',
        'label'    => __('Research & Reports', 'inclusivefuture'),
        'title'    => __('Women\'s Rights in Nigeria: Baseline Study 2024', 'inclusivefuture'),
        'summary'  => __('Foundational research establishing shared understanding of women\'s rights systems and structural gaps across Nigeria.', 'inclusivefuture'),
        'date'     => __('Dec 2024', 'inclusivefuture'),
        'image'    => 'img_data_woman.jpeg',
        'tone'     => 'navy',
    ],
    [
        'category' => 'po',
        'label'    => __('Policy Brief', 'inclusivefuture'),
        'title'    => __('Evidence to Action: Translating Research into Rights-Informed Policy', 'inclusivefuture'),
        'summary'  => __('A practitioner guide for policymakers and civil society on bridging evidence generation and policy application.', 'inclusivefuture'),
        'date'     => __('Nov 2024', 'inclusivefuture'),
        'image'    => 'img_speaking.jpeg',
        'tone'     => 'coral',
    ],
    [
        'category' => 'ec',
        'label'    => __('Ecosystem Insight', 'inclusivefuture'),
        'title'    => __('Mapping the Women & Children\'s Rights Ecosystem in Nigeria', 'inclusivefuture'),
        'summary'  => __('An analysis of key actors, funding flows, and collaboration gaps across the rights ecosystem.', 'inclusivefuture'),
        'date'     => __('Oct 2024', 'inclusivefuture'),
        'image'    => 'img_women_group.jpeg',
        'tone'     => 'green',
    ],
    [
        'category' => 'da',
        'label'    => __('Data & Tools', 'inclusivefuture'),
        'title'    => __('Rights Ecosystem Data Dashboard', 'inclusivefuture'),
        'summary'  => __('Interactive dataset tracking indicators related to women and children\'s rights outcomes across Nigerian states.', 'inclusivefuture'),
        'date'     => __('Coming Soon', 'inclusivefuture'),
        'image'    => 'img_girl_leaves.jpeg',
        'tone'     => 'muted',
    ],
    [
        'category' => 're',
        'label'    => __('Research & Reports', 'inclusivefuture'),
        'title'    => __('Children\'s Rights Baseline Study: State-Level Findings', 'inclusivefuture'),
        'summary'  => __('State-disaggregated findings from the 2024 baseline series, highlighting regional variation and priority areas.', 'inclusivefuture'),
        'date'     => __('Jan 2025', 'inclusivefuture'),
        'image'    => 'img_baby.jpeg',
        'tone'     => 'navy',
    ],
    [
        'category' => 'co',
        'label'    => __('Convening Output', 'inclusivefuture'),
        'title'    => __('WoCRO Roundtable: Shared Learning on Narrative Change', 'inclusivefuture'),
        'summary'  => __('Key takeaways and recommendations from the inaugural WoCRO convening for civil society and media practitioners.', 'inclusivefuture'),
        'date'     => __('Feb 2025', 'inclusivefuture'),
        'image'    => 'img_women_sitting.jpeg',
        'tone'     => 'navy',
    ],
];

$inclusivefuture_collections = [
    [
        'title'       => __('Baseline Research Series', 'inclusivefuture'),
        'description' => __('Foundational research establishing shared understanding of women and children\'s rights in Nigeria.', 'inclusivefuture'),
        'items'       => [
            [
                'title'  => __('Women\'s Rights Baseline Study - Full Report', 'inclusivefuture'),
                'meta'   => __('Research & Reports - Dec 2024', 'inclusivefuture'),
                'action' => __('Access ->', 'inclusivefuture'),
                'tone'   => 'navy',
            ],
            [
                'title'  => __('Children\'s Rights Baseline Study - Full Report', 'inclusivefuture'),
                'meta'   => __('Research & Reports - Jan 2025', 'inclusivefuture'),
                'action' => __('Access ->', 'inclusivefuture'),
                'tone'   => 'navy',
            ],
            [
                'title'  => __('Baseline Methodology Note', 'inclusivefuture'),
                'meta'   => __('Research & Reports - Nov 2024', 'inclusivefuture'),
                'action' => __('Access ->', 'inclusivefuture'),
                'tone'   => 'navy',
            ],
        ],
    ],
    [
        'title'       => __('Ecosystem Data & Tools', 'inclusivefuture'),
        'description' => __('Tools and datasets that help actors identify connections, gaps, and opportunities for collaboration.', 'inclusivefuture'),
        'items'       => [
            [
                'title'  => __('Rights Ecosystem Dashboard', 'inclusivefuture'),
                'meta'   => __('Data & Tools', 'inclusivefuture'),
                'status' => __('Coming Soon', 'inclusivefuture'),
            ],
            [
                'title'  => __('Actor Mapping Dataset - Nigeria', 'inclusivefuture'),
                'meta'   => __('Data & Tools', 'inclusivefuture'),
                'status' => __('Coming Soon', 'inclusivefuture'),
            ],
        ],
    ],
];
?>
<main id="page-resources" class="wocro-page page-resources page">
    <section class="rh">
        <div class="rh-bg" aria-hidden="true"></div>
        <div class="rh-ov" aria-hidden="true"></div>
        <div class="rh-pattern" aria-hidden="true"></div>
        <div class="wocro-container rh-in">
            <div data-aos="fade-up">
                <span class="eyebrow"><?php esc_html_e('Resources', 'inclusivefuture'); ?></span>
                <h1><?php esc_html_e('Resources & Research', 'inclusivefuture'); ?></h1>
                <p><?php esc_html_e('Our research, analysis, and ecosystem insights are openly shared to strengthen understanding, support narrative change, and enable collaborative action across the rights ecosystem.', 'inclusivefuture'); ?></p>
            </div>
        </div>
    </section>

    <section class="res-filters">
        <div class="wocro-container">
            <div class="ftabs" data-resource-filters data-aos="fade-up">
                <?php foreach ($inclusivefuture_resource_tabs as $inclusivefuture_index => $inclusivefuture_tab) : ?>
                    <?php $inclusivefuture_is_active = 0 === $inclusivefuture_index; ?>
                    <button
                        class="ftab<?php echo $inclusivefuture_is_active ? ' is-active on' : ''; ?>"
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
        <div class="wocro-container">
            <h2 class="res-title" data-aos="fade-up"><?php esc_html_e('Latest from WoCRO', 'inclusivefuture'); ?></h2>
            <div class="res-grid" id="res-grid">
                <?php foreach ($inclusivefuture_resources as $inclusivefuture_index => $inclusivefuture_resource) : ?>
                    <article
                        class="rc"
                        data-resource-card
                        data-category="<?php echo esc_attr($inclusivefuture_resource['category']); ?>"
                        data-aos="fade-up"
                        data-aos-delay="<?php echo esc_attr((string) (($inclusivefuture_index % 3) * 40)); ?>"
                    >
                        <div class="rc-img">
                            <img src="<?php echo esc_url(inclusivefuture_wocro_image_uri($inclusivefuture_resource['image'])); ?>" alt="<?php echo esc_attr($inclusivefuture_resource['title']); ?>" loading="lazy">
                        </div>
                        <div class="rc-body">
                            <span class="rtag t-<?php echo esc_attr($inclusivefuture_resource['category']); ?>">
                                <?php echo esc_html($inclusivefuture_resource['label']); ?>
                            </span>
                            <h4><?php echo esc_html($inclusivefuture_resource['title']); ?></h4>
                            <p><?php echo esc_html($inclusivefuture_resource['summary']); ?></p>
                            <div class="rc-foot">
                                <span class="rc-date"><?php echo esc_html($inclusivefuture_resource['date']); ?></span>
                                <button class="lnk lnk--<?php echo esc_attr($inclusivefuture_resource['tone']); ?>" type="button">
                                    <?php echo 'da' === $inclusivefuture_resource['category'] ? esc_html__('Notify me', 'inclusivefuture') : esc_html__('Access ->', 'inclusivefuture'); ?>
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <h2 class="res-title" data-aos="fade-up"><?php esc_html_e('Collections', 'inclusivefuture'); ?></h2>
            <?php foreach ($inclusivefuture_collections as $inclusivefuture_index => $inclusivefuture_collection) : ?>
                <div class="coll" data-aos="fade-up" data-aos-delay="<?php echo esc_attr((string) ($inclusivefuture_index * 50)); ?>">
                    <div class="coll-in">
                        <div class="coll-l">
                            <h3><?php echo esc_html($inclusivefuture_collection['title']); ?></h3>
                            <p><?php echo esc_html($inclusivefuture_collection['description']); ?></p>
                        </div>
                        <div class="coll-rows">
                            <?php foreach ($inclusivefuture_collection['items'] as $inclusivefuture_item) : ?>
                                <div class="crow">
                                    <div>
                                        <strong><?php echo esc_html($inclusivefuture_item['title']); ?></strong>
                                        <span><?php echo esc_html($inclusivefuture_item['meta']); ?></span>
                                    </div>
                                    <?php if (! empty($inclusivefuture_item['status'])) : ?>
                                        <span class="rtag t-cs"><?php echo esc_html($inclusivefuture_item['status']); ?></span>
                                    <?php else : ?>
                                        <button class="lnk lnk--<?php echo esc_attr($inclusivefuture_item['tone']); ?>" type="button">
                                            <?php echo esc_html($inclusivefuture_item['action']); ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="gcta">
        <div class="wocro-container">
            <h2><?php esc_html_e('Stay connected', 'inclusivefuture'); ?></h2>
            <p><?php esc_html_e('Whether you work in research, advocacy, policy, media, or funding - there\'s a place for you in this work.', 'inclusivefuture'); ?></p>
            <div class="gcta-btns">
                <a class="btn btn-white" href="<?php echo esc_url($inclusivefuture_contact_url); ?>">
                    <?php esc_html_e('Get in Touch', 'inclusivefuture'); ?>
                </a>
                <a class="btn btn-ghost-white" href="<?php echo esc_url($inclusivefuture_contact_url); ?>">
                    <?php esc_html_e('Stay Informed', 'inclusivefuture'); ?>
                </a>
            </div>
        </div>
    </section>
</main>
