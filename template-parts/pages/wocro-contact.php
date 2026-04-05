<?php
/**
 * WOCRO contact page content.
 *
 * @package InclusiveFuture
 */

$inclusivefuture_resources_url = inclusivefuture_get_page_url('resources');
$inclusivefuture_contact_content = trim((string) get_the_content());
?>
<main class="wocro-page">
    <section class="wocro-hero wocro-hero--contact">
        <div class="wocro-container wocro-hero__grid">
            <div class="wocro-hero__content" data-aos="fade-up">
                <span class="wocro-eyebrow"><?php esc_html_e('Contact WoCRO', 'inclusivefuture'); ?></span>
                <h1><?php esc_html_e('Let\'s connect research, narrative, and action together.', 'inclusivefuture'); ?></h1>
                <p class="wocro-lead">
                    <?php esc_html_e('We welcome conversations with researchers, advocates, media partners, ecosystem builders, and funders working on women\'s and children\'s rights.', 'inclusivefuture'); ?>
                </p>
            </div>

            <div class="wocro-hero__media" data-aos="fade-left">
                <div class="wocro-hero__image-card">
                    <img src="<?php echo esc_url(inclusivefuture_wocro_image_uri('img_women_sitting.jpeg')); ?>" alt="<?php esc_attr_e('Women sitting together outdoors', 'inclusivefuture'); ?>">
                </div>
            </div>
        </div>
    </section>

    <section class="wocro-section">
        <div class="wocro-container">
            <div class="wocro-section__intro" data-aos="fade-up">
                <span class="wocro-eyebrow"><?php esc_html_e('Ways to reach us', 'inclusivefuture'); ?></span>
                <h2><?php esc_html_e('Bring the right conversation to the right door', 'inclusivefuture'); ?></h2>
            </div>

            <div class="wocro-card-grid wocro-card-grid--two">
                <article class="wocro-contact-card" data-aos="fade-up" data-aos-delay="50">
                    <h3><?php esc_html_e('Research & Insight', 'inclusivefuture'); ?></h3>
                    <p><?php esc_html_e('Use this route for baseline studies, evidence synthesis, ecosystem mapping, and learning partnerships.', 'inclusivefuture'); ?></p>
                </article>
                <article class="wocro-contact-card" data-aos="fade-up" data-aos-delay="100">
                    <h3><?php esc_html_e('Narrative & Media', 'inclusivefuture'); ?></h3>
                    <p><?php esc_html_e('Reach out for media conversations, message framing, public engagement, and narrative collaboration.', 'inclusivefuture'); ?></p>
                </article>
                <article class="wocro-contact-card" data-aos="fade-up" data-aos-delay="150">
                    <h3><?php esc_html_e('Partnerships & Convenings', 'inclusivefuture'); ?></h3>
                    <p><?php esc_html_e('This is the best fit for coalition work, convenings, ecosystem learning, and aligned campaigns.', 'inclusivefuture'); ?></p>
                </article>
                <article class="wocro-contact-card" data-aos="fade-up" data-aos-delay="200">
                    <h3><?php esc_html_e('Funding & Strategy', 'inclusivefuture'); ?></h3>
                    <p><?php esc_html_e('Use this path for institutional partnerships, funding conversations, and strategic collaboration.', 'inclusivefuture'); ?></p>
                </article>
            </div>
        </div>
    </section>

    <section class="wocro-section wocro-section--soft">
        <div class="wocro-container">
            <div class="wocro-card-grid wocro-card-grid--two">
                <article class="wocro-focus-card" data-aos="fade-up" data-aos-delay="50">
                    <span class="wocro-focus-card__kicker"><?php esc_html_e('What to include', 'inclusivefuture'); ?></span>
                    <h3><?php esc_html_e('Help us respond quickly', 'inclusivefuture'); ?></h3>
                    <p><?php esc_html_e('Share who you are, what you are working on, your timeline, and the type of partnership or response you need.', 'inclusivefuture'); ?></p>
                </article>
                <article class="wocro-focus-card" data-aos="fade-up" data-aos-delay="100">
                    <span class="wocro-focus-card__kicker"><?php esc_html_e('Resources first', 'inclusivefuture'); ?></span>
                    <h3><?php esc_html_e('Looking for published work?', 'inclusivefuture'); ?></h3>
                    <p><?php esc_html_e('Explore the current research and ecosystem insight library while the structured resource archive is being built.', 'inclusivefuture'); ?></p>
                    <a class="wocro-text-link" href="<?php echo esc_url($inclusivefuture_resources_url); ?>">
                        <?php esc_html_e('Browse resources', 'inclusivefuture'); ?>
                    </a>
                </article>
            </div>
        </div>
    </section>

    <section class="wocro-section">
        <div class="wocro-container">
            <div class="wocro-editor-card" data-aos="fade-up">
                <span class="wocro-eyebrow"><?php esc_html_e('Contact form area', 'inclusivefuture'); ?></span>
                <h2><?php esc_html_e('Add your live contact form or direct details here.', 'inclusivefuture'); ?></h2>
                <?php if ($inclusivefuture_contact_content) : ?>
                    <div class="wocro-editor-content">
                        <?php echo wp_kses_post(apply_filters('the_content', $inclusivefuture_contact_content)); ?>
                    </div>
                <?php else : ?>
                    <p>
                        <?php esc_html_e('This section is ready for a block-based contact form, shortcode, or direct contact details from the WordPress editor.', 'inclusivefuture'); ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>
