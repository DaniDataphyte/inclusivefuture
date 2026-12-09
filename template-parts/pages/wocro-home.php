<?php
/**
 * Inclusive Futures home page content.
 *
 * @package InclusiveFuture
 */

$inclusivefuture_home_field = static function (string $key): string {
    return trim((string) inclusivefuture_carbon_get_post_meta($key));
};
$inclusivefuture_featured_insights = inclusivefuture_get_featured_insights();
$inclusivefuture_home_pillars = inclusivefuture_carbon_get_post_meta('if_home_pillars', null, []);

if (! is_array($inclusivefuture_home_pillars)) {
    $inclusivefuture_home_pillars = [];
}

$inclusivefuture_home_hero_image = $inclusivefuture_home_field('if_home_hero_image');
$inclusivefuture_home_hero_line_one = $inclusivefuture_home_field('if_home_hero_line_one');
$inclusivefuture_home_hero_line_one_emphasis = $inclusivefuture_home_field('if_home_hero_line_one_emphasis');
$inclusivefuture_home_hero_line_two_emphasis = $inclusivefuture_home_field('if_home_hero_line_two_emphasis');
$inclusivefuture_home_hero_line_two = $inclusivefuture_home_field('if_home_hero_line_two');
$inclusivefuture_home_hero_line_two_accent = $inclusivefuture_home_field('if_home_hero_line_two_accent');
$inclusivefuture_home_hero_body = $inclusivefuture_home_field('if_home_hero_body');
$inclusivefuture_home_hero_button_label = $inclusivefuture_home_field('if_home_hero_button_label');
$inclusivefuture_home_hero_button_url = $inclusivefuture_home_field('if_home_hero_button_url');
$inclusivefuture_home_insights_heading = $inclusivefuture_home_field('if_home_insights_heading');
$inclusivefuture_home_insights_body = $inclusivefuture_home_field('if_home_insights_body');
$inclusivefuture_home_approach_eyebrow = $inclusivefuture_home_field('if_home_approach_eyebrow');
$inclusivefuture_home_approach_heading = $inclusivefuture_home_field('if_home_approach_heading');
$inclusivefuture_home_approach_body = $inclusivefuture_home_field('if_home_approach_body');
$inclusivefuture_home_programmes_eyebrow = $inclusivefuture_home_field('if_home_programmes_eyebrow');
$inclusivefuture_home_programmes_heading = $inclusivefuture_home_field('if_home_programmes_heading');
$inclusivefuture_home_programmes_body = $inclusivefuture_home_field('if_home_programmes_body');
$inclusivefuture_home_programme_image = $inclusivefuture_home_field('if_home_programme_image');
$inclusivefuture_home_programme_label = $inclusivefuture_home_field('if_home_programme_label');
$inclusivefuture_home_programme_heading = $inclusivefuture_home_field('if_home_programme_heading');
$inclusivefuture_home_programme_body = $inclusivefuture_home_field('if_home_programme_body');
$inclusivefuture_home_programme_link_label = $inclusivefuture_home_field('if_home_programme_link_label');
$inclusivefuture_home_programme_link_url = $inclusivefuture_home_field('if_home_programme_link_url');
$inclusivefuture_home_cta_image = $inclusivefuture_home_field('if_home_cta_image');
$inclusivefuture_home_cta_heading = $inclusivefuture_home_field('if_home_cta_heading');
$inclusivefuture_home_cta_body = $inclusivefuture_home_field('if_home_cta_body');
$inclusivefuture_home_cta_primary_label = $inclusivefuture_home_field('if_home_cta_primary_label');
$inclusivefuture_home_cta_primary_url = $inclusivefuture_home_field('if_home_cta_primary_url');
$inclusivefuture_home_cta_secondary_label = $inclusivefuture_home_field('if_home_cta_secondary_label');
$inclusivefuture_home_cta_secondary_url = $inclusivefuture_home_field('if_home_cta_secondary_url');
?>
<main class="wocro-page">
    <div id="page-home" class="page page-home active">
        <section class="hero"<?php if ($inclusivefuture_home_hero_image) : ?> style="--page-home-hero-image: url('<?php echo esc_url($inclusivefuture_home_hero_image); ?>');"<?php endif; ?>>
            <div class="hero-bg"></div><div class="hero-pattern"></div><div class="hero-overlay"></div><div class="hero-arc"></div><div class="hero-arc2"></div>
            <div class="wocro-container hero-inner" data-aos="fade-up">
                <?php if ($inclusivefuture_home_hero_line_one || $inclusivefuture_home_hero_line_one_emphasis || $inclusivefuture_home_hero_line_two_emphasis || $inclusivefuture_home_hero_line_two || $inclusivefuture_home_hero_line_two_accent) : ?>
                    <h1 class="hero-title">
                        <span class="hero-title__line"><?php echo esc_html($inclusivefuture_home_hero_line_one); ?> <?php if ($inclusivefuture_home_hero_line_one_emphasis) : ?><em><?php echo esc_html($inclusivefuture_home_hero_line_one_emphasis); ?></em><?php endif; ?></span>
                        <span class="hero-title__line"><?php if ($inclusivefuture_home_hero_line_two_emphasis) : ?><em><?php echo esc_html($inclusivefuture_home_hero_line_two_emphasis); ?></em><?php endif; ?> <?php echo esc_html($inclusivefuture_home_hero_line_two); ?> <?php if ($inclusivefuture_home_hero_line_two_accent) : ?><span class="c"><?php echo esc_html($inclusivefuture_home_hero_line_two_accent); ?></span><?php endif; ?></span>
                    </h1>
                <?php endif; ?>
                <?php if ($inclusivefuture_home_hero_body) : ?><p class="hero-sub"><?php echo esc_html($inclusivefuture_home_hero_body); ?></p><?php endif; ?>
                <?php if ($inclusivefuture_home_hero_button_label && $inclusivefuture_home_hero_button_url) : ?><div class="hero-btns"><a class="btn btn-gold" href="<?php echo esc_url($inclusivefuture_home_hero_button_url); ?>"><?php echo esc_html($inclusivefuture_home_hero_button_label); ?> <span aria-hidden="true">&rarr;</span></a></div><?php endif; ?>
            </div>
        </section>

        <?php if ($inclusivefuture_home_insights_heading || $inclusivefuture_home_insights_body || $inclusivefuture_featured_insights) : ?>
            <section class="ifi-featured-insights"><div class="wocro-container">
                <?php if ($inclusivefuture_home_insights_heading || $inclusivefuture_home_insights_body) : ?><div class="ifi-section-heading">
                    <?php if ($inclusivefuture_home_insights_heading) : ?><h2><?php echo esc_html($inclusivefuture_home_insights_heading); ?></h2><?php endif; ?>
                    <?php if ($inclusivefuture_home_insights_body) : ?><p><?php echo esc_html($inclusivefuture_home_insights_body); ?></p><?php endif; ?>
                </div><?php endif; ?>
                <div class="ifi-insight-grid">
                    <?php foreach ($inclusivefuture_featured_insights as $inclusivefuture_insight) : ?>
                        <?php $inclusivefuture_insight_id = (int) $inclusivefuture_insight->ID; $inclusivefuture_insight_image = inclusivefuture_get_resource_image_url($inclusivefuture_insight_id); $inclusivefuture_insight_type = inclusivefuture_get_resource_category_presentation($inclusivefuture_insight_id); ?>
                        <a class="ifi-insight-card" href="<?php echo esc_url(get_permalink($inclusivefuture_insight_id)); ?>"><div class="ifi-insight-card__image"><img src="<?php echo esc_url($inclusivefuture_insight_image); ?>" alt="" loading="lazy"><h3><?php echo esc_html(get_the_title($inclusivefuture_insight_id)); ?></h3></div><div class="ifi-insight-card__body"><span><?php echo esc_html($inclusivefuture_insight_type['badge_label']); ?></span><strong><?php esc_html_e('View Resource', 'inclusivefuture'); ?> &rarr;</strong></div></a>
                    <?php endforeach; ?>
                </div>
            </div></section>
        <?php endif; ?>

        <?php if ($inclusivefuture_home_approach_eyebrow || $inclusivefuture_home_approach_heading || $inclusivefuture_home_approach_body || $inclusivefuture_home_pillars) : ?>
            <section class="approach"><div class="wocro-container">
                <div class="ifi-approach-heading"><div>
                    <?php if ($inclusivefuture_home_approach_eyebrow) : ?><span class="eyebrow"><?php echo esc_html($inclusivefuture_home_approach_eyebrow); ?></span><?php endif; ?>
                    <?php if ($inclusivefuture_home_approach_heading) : ?><h2><?php echo esc_html($inclusivefuture_home_approach_heading); ?></h2><?php endif; ?>
                </div><?php if ($inclusivefuture_home_approach_body) : ?><p class="sub"><?php echo esc_html($inclusivefuture_home_approach_body); ?></p><?php endif; ?></div>
                <div class="pillars-row">
                    <?php foreach ($inclusivefuture_home_pillars as $inclusivefuture_index => $inclusivefuture_pillar) : ?>
                        <?php $inclusivefuture_pillar = is_array($inclusivefuture_pillar) ? $inclusivefuture_pillar : []; $inclusivefuture_pillar_image = trim((string) ($inclusivefuture_pillar['image'] ?? '')); if (! $inclusivefuture_pillar_image && empty($inclusivefuture_pillar['heading'])) { continue; } ?>
                        <a class="pc" href="<?php echo esc_url((string) ($inclusivefuture_pillar['link_url'] ?? '')); ?>">
                            <?php if ($inclusivefuture_pillar_image) : ?><div class="pc-img"><img src="<?php echo esc_url($inclusivefuture_pillar_image); ?>" alt="<?php echo esc_attr((string) ($inclusivefuture_pillar['image_alt'] ?? '')); ?>" loading="lazy"><div class="pc-img-ov"></div></div><?php endif; ?>
                            <div class="pc-body"><div class="pc-num"><?php echo esc_html(str_pad((string) ($inclusivefuture_index + 1), 2, '0', STR_PAD_LEFT)); ?></div><?php if (! empty($inclusivefuture_pillar['label'])) : ?><div class="pc-name"><?php echo esc_html((string) $inclusivefuture_pillar['label']); ?></div><?php endif; ?><?php if (! empty($inclusivefuture_pillar['heading'])) : ?><h3><?php echo esc_html((string) $inclusivefuture_pillar['heading']); ?></h3><?php endif; ?><?php if (! empty($inclusivefuture_pillar['body'])) : ?><p><?php echo esc_html((string) $inclusivefuture_pillar['body']); ?></p><?php endif; ?><?php if (! empty($inclusivefuture_pillar['link_label'])) : ?><span class="pc-link"><?php echo esc_html((string) $inclusivefuture_pillar['link_label']); ?> &rarr;</span><?php endif; ?></div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div></section>
        <?php endif; ?>

        <?php if ($inclusivefuture_home_programmes_eyebrow || $inclusivefuture_home_programmes_heading || $inclusivefuture_home_programmes_body || $inclusivefuture_home_programme_heading) : ?>
            <section class="ifi-programmes"><div class="wocro-container">
                <?php if ($inclusivefuture_home_programmes_eyebrow) : ?><span class="eyebrow"><?php echo esc_html($inclusivefuture_home_programmes_eyebrow); ?></span><?php endif; ?>
                <?php if ($inclusivefuture_home_programmes_heading) : ?><h2><?php echo esc_html($inclusivefuture_home_programmes_heading); ?></h2><?php endif; ?>
                <?php if ($inclusivefuture_home_programmes_body) : ?><p class="ifi-programmes__intro"><?php echo esc_html($inclusivefuture_home_programmes_body); ?></p><?php endif; ?>
                <?php if ($inclusivefuture_home_programme_image || $inclusivefuture_home_programme_heading || $inclusivefuture_home_programme_body) : ?><article class="ifi-programme-feature">
                    <?php if ($inclusivefuture_home_programme_image) : ?><div class="ifi-programme-feature__visual" style="background-image: linear-gradient(160deg, rgba(18,48,91,.9), rgba(18,48,91,.72)), url('<?php echo esc_url($inclusivefuture_home_programme_image); ?>');"><?php if ($inclusivefuture_home_programme_label) : ?><span><?php echo esc_html($inclusivefuture_home_programme_label); ?></span><?php endif; ?><?php if ($inclusivefuture_home_programme_heading) : ?><h3><?php echo esc_html($inclusivefuture_home_programme_heading); ?></h3><?php endif; ?></div><?php endif; ?>
                    <div class="ifi-programme-feature__copy"><?php if ($inclusivefuture_home_programme_body) : ?><p><?php echo esc_html($inclusivefuture_home_programme_body); ?></p><?php endif; ?><?php if ($inclusivefuture_home_programme_link_label && $inclusivefuture_home_programme_link_url) : ?><a href="<?php echo esc_url($inclusivefuture_home_programme_link_url); ?>"><?php echo esc_html($inclusivefuture_home_programme_link_label); ?> &rarr;</a><?php endif; ?></div>
                </article><?php endif; ?>
            </div></section>
        <?php endif; ?>

        <?php if ($inclusivefuture_home_cta_heading || $inclusivefuture_home_cta_body || $inclusivefuture_home_cta_primary_label || $inclusivefuture_home_cta_secondary_label) : ?>
            <section class="wocro-cta-band"<?php if ($inclusivefuture_home_cta_image) : ?> style="--wocro-cta-image: url('<?php echo esc_url($inclusivefuture_home_cta_image); ?>');"<?php endif; ?>><div class="wocro-cta-band__image" aria-hidden="true"></div><div class="wocro-cta-band__overlay" aria-hidden="true"></div><div class="wocro-container wocro-cta-band__inner"><div class="wocro-cta-band__copy"><?php if ($inclusivefuture_home_cta_heading) : ?><h2><?php echo esc_html($inclusivefuture_home_cta_heading); ?></h2><?php endif; ?><?php if ($inclusivefuture_home_cta_body) : ?><p><?php echo esc_html($inclusivefuture_home_cta_body); ?></p><?php endif; ?></div><div class="wocro-cta-band__actions"><?php if ($inclusivefuture_home_cta_primary_label && $inclusivefuture_home_cta_primary_url) : ?><a class="wocro-button wocro-button--light" href="<?php echo esc_url($inclusivefuture_home_cta_primary_url); ?>"><?php echo esc_html($inclusivefuture_home_cta_primary_label); ?></a><?php endif; ?><?php if ($inclusivefuture_home_cta_secondary_label && $inclusivefuture_home_cta_secondary_url) : ?><a class="wocro-button wocro-button--outline-light" href="<?php echo esc_url($inclusivefuture_home_cta_secondary_url); ?>"><?php echo esc_html($inclusivefuture_home_cta_secondary_label); ?></a><?php endif; ?></div></div></section>
        <?php endif; ?>
    </div>
</main>
