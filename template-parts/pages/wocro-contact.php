<?php
/**
 * WOCRO contact page content.
 *
 * @package InclusiveFuture
 */

$inclusivefuture_resources_url = inclusivefuture_get_page_url('resources');
$inclusivefuture_contact_content = trim((string) get_the_content());
$inclusivefuture_contact_form_shortcode = trim((string) inclusivefuture_carbon_get_post_meta('if_contact_form_shortcode'));
$inclusivefuture_contact_address = trim((string) inclusivefuture_carbon_get_post_meta('if_contact_address'));
$inclusivefuture_contact_primary_email = trim((string) inclusivefuture_carbon_get_post_meta('if_contact_primary_email'));
$inclusivefuture_contact_secondary_email = trim((string) inclusivefuture_carbon_get_post_meta('if_contact_secondary_email'));
$inclusivefuture_contact_phone = trim((string) inclusivefuture_carbon_get_post_meta('if_contact_phone'));
$inclusivefuture_contact_map_embed_code = trim((string) inclusivefuture_carbon_get_post_meta('if_contact_map_embed_code'));
$inclusivefuture_contact_social_links = inclusivefuture_get_theme_social_links();
$inclusivefuture_contact_form_markup = '';
$inclusivefuture_contact_phone_link = preg_replace('/[^0-9+]/', '', $inclusivefuture_contact_phone);
$inclusivefuture_contact_map_url = $inclusivefuture_contact_address
    ? sprintf(
        'https://www.google.com/maps?q=%s&z=16&output=embed',
        rawurlencode($inclusivefuture_contact_address)
    )
    : '';
$inclusivefuture_contact_map_allowed_html = [
    'iframe' => [
        'allow' => true,
        'allowfullscreen' => true,
        'class' => true,
        'frameborder' => true,
        'height' => true,
        'loading' => true,
        'referrerpolicy' => true,
        'src' => true,
        'style' => true,
        'title' => true,
        'width' => true,
    ],
];

if (shortcode_exists('contact-form-7') && $inclusivefuture_contact_form_shortcode) {
    $inclusivefuture_contact_form_markup = do_shortcode($inclusivefuture_contact_form_shortcode);
}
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
            <div class="wocro-contact-split">
                <div class="wocro-editor-card" data-aos="fade-up">
                    <span class="wocro-eyebrow"><?php esc_html_e('Contact Us', 'inclusivefuture'); ?></span>
                    <h2><?php esc_html_e('Send us a message', 'inclusivefuture'); ?></h2>

                    <?php if ($inclusivefuture_contact_form_markup) : ?>
                        <div class="wocro-editor-content">
                            <?php echo $inclusivefuture_contact_form_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </div>
                    <?php else : ?>
                        <p>
                            <?php esc_html_e('Install Contact Form 7, then paste this form\'s shortcode in the Contact Form Settings for this page to display it here.', 'inclusivefuture'); ?>
                        </p>
                    <?php endif; ?>
                </div>

                <aside class="wocro-contact-sidebar-card" data-aos="fade-up" data-aos-delay="100">
                    <span class="wocro-eyebrow"><?php esc_html_e('Contact details', 'inclusivefuture'); ?></span>
                    <h2><?php esc_html_e('Other ways to reach us', 'inclusivefuture'); ?></h2>

                    <?php if ($inclusivefuture_contact_content) : ?>
                        <div class="wocro-editor-content wocro-editor-content--compact">
                            <?php echo wp_kses_post(apply_filters('the_content', $inclusivefuture_contact_content)); ?>
                        </div>
                    <?php endif; ?>

                    <div class="wocro-contact-detail-list">
                        <div class="wocro-contact-detail-item">
                            <div class="wocro-contact-detail-head">
                                <span class="wocro-contact-detail-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" focusable="false"><path fill="currentColor" d="M12 2.8a6.2 6.2 0 0 0-6.2 6.2c0 4.1 4.8 9.9 5 10.1a1.6 1.6 0 0 0 2.4 0c.2-.2 5-6 5-10.1A6.2 6.2 0 0 0 12 2.8Zm0 8.7A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
                                </span>
                                <h3><?php esc_html_e('Address', 'inclusivefuture'); ?></h3>
                            </div>
                            <?php if ($inclusivefuture_contact_address) : ?>
                                <p><?php echo nl2br(esc_html($inclusivefuture_contact_address)); ?></p>
                            <?php else : ?>
                                <p><?php esc_html_e('Add the organisation address in the Contact page settings.', 'inclusivefuture'); ?></p>
                            <?php endif; ?>
                        </div>

                        <?php if ($inclusivefuture_contact_map_embed_code || $inclusivefuture_contact_map_url) : ?>
                            <div class="wocro-contact-detail-item wocro-contact-detail-item--map">
                                <div class="wocro-contact-detail-head">
                                    <h3><?php esc_html_e('Find us', 'inclusivefuture'); ?></h3>
                                </div>
                                <div class="wocro-contact-map">
                                    <?php if ($inclusivefuture_contact_map_embed_code) : ?>
                                        <?php echo wp_kses($inclusivefuture_contact_map_embed_code, $inclusivefuture_contact_map_allowed_html); ?>
                                    <?php else : ?>
                                        <iframe
                                            src="<?php echo esc_url($inclusivefuture_contact_map_url); ?>"
                                            title="<?php esc_attr_e('Inclusive Futures Initiative location', 'inclusivefuture'); ?>"
                                            loading="lazy"
                                            referrerpolicy="no-referrer-when-downgrade"
                                        ></iframe>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="wocro-contact-detail-item">
                            <div class="wocro-contact-detail-head">
                                <span class="wocro-contact-detail-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" focusable="false"><path fill="currentColor" d="M3.8 5.4h16.4A1.8 1.8 0 0 1 22 7.2v9.6a1.8 1.8 0 0 1-1.8 1.8H3.8A1.8 1.8 0 0 1 2 16.8V7.2a1.8 1.8 0 0 1 1.8-1.8Zm0 1.8v.2l8.2 5.9 8.2-5.9v-.2H3.8Zm16.4 9.6v-7.2l-7.7 5.6a.9.9 0 0 1-1 0L3.8 9.6v7.2h16.4Z"/></svg>
                                </span>
                                <h3><?php esc_html_e('Email', 'inclusivefuture'); ?></h3>
                            </div>
                            <?php if ($inclusivefuture_contact_primary_email || $inclusivefuture_contact_secondary_email) : ?>
                                <div class="wocro-contact-links">
                                    <?php if ($inclusivefuture_contact_primary_email) : ?>
                                        <a href="mailto:<?php echo antispambot(esc_attr($inclusivefuture_contact_primary_email)); ?>">
                                            <?php echo esc_html(antispambot($inclusivefuture_contact_primary_email)); ?>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($inclusivefuture_contact_secondary_email) : ?>
                                        <a href="mailto:<?php echo antispambot(esc_attr($inclusivefuture_contact_secondary_email)); ?>">
                                            <?php echo esc_html(antispambot($inclusivefuture_contact_secondary_email)); ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php else : ?>
                                <p><?php esc_html_e('Add one or more email addresses in the Contact page settings.', 'inclusivefuture'); ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="wocro-contact-detail-item">
                            <div class="wocro-contact-detail-head">
                                <span class="wocro-contact-detail-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" focusable="false"><path fill="currentColor" d="M7.2 4.2h2c.4 0 .7.2.8.6l.9 3.5c.1.4 0 .8-.3 1l-1.5 1.5a13.3 13.3 0 0 0 4.1 4.1l1.5-1.5c.3-.3.7-.4 1-.3l3.5.9c.4.1.6.4.6.8v2a1.7 1.7 0 0 1-1.7 1.7A14.4 14.4 0 0 1 4.5 5.9 1.7 1.7 0 0 1 6.2 4.2Zm1.4 1.8H7.2A12.6 12.6 0 0 0 18 16.8v-1.4l-2.4-.6-1.7 1.7a.9.9 0 0 1-1 .2A15.1 15.1 0 0 1 7.3 11a.9.9 0 0 1 .2-1l1.7-1.7-.6-2.3Z"/></svg>
                                </span>
                                <h3><?php esc_html_e('Phone', 'inclusivefuture'); ?></h3>
                            </div>
                            <?php if ($inclusivefuture_contact_phone) : ?>
                                <?php if ($inclusivefuture_contact_phone_link) : ?>
                                    <a href="tel:<?php echo esc_attr($inclusivefuture_contact_phone_link); ?>" class="wocro-contact-plain-link">
                                        <?php echo esc_html($inclusivefuture_contact_phone); ?>
                                    </a>
                                <?php else : ?>
                                    <p><?php echo esc_html($inclusivefuture_contact_phone); ?></p>
                                <?php endif; ?>
                            <?php else : ?>
                                <p><?php esc_html_e('Add the main phone number in the Contact page settings.', 'inclusivefuture'); ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="wocro-contact-detail-item">
                            <div class="wocro-contact-detail-head">
                                <h3><?php esc_html_e('Follow us on Social Media', 'inclusivefuture'); ?></h3>
                            </div>
                            <?php if (! empty($inclusivefuture_contact_social_links)) : ?>
                                <div class="wocro-contact-social-row">
                                    <?php foreach ($inclusivefuture_contact_social_links as $inclusivefuture_social_platform => $inclusivefuture_social_link) :
                                        $inclusivefuture_social_url = trim((string) ($inclusivefuture_social_link['url'] ?? ''));
                                        if (! $inclusivefuture_social_url) {
                                            continue;
                                        }
                                        ?>
                                        <a
                                            class="wocro-contact-social-link"
                                            href="<?php echo esc_url($inclusivefuture_social_url); ?>"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="<?php echo esc_attr($inclusivefuture_social_link['label']); ?>"
                                        >
                                            <span class="wocro-contact-social-icon" aria-hidden="true">
                                                <?php echo inclusivefuture_get_social_icon_svg($inclusivefuture_social_platform); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                            </span>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php else : ?>
                                <p><?php esc_html_e('Add social media links in Theme Options to show the platform icons here and in the footer.', 'inclusivefuture'); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</main>
