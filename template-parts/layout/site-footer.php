<?php
/**
 * Site footer layout.
 *
 * @package InclusiveFuture
 */

$inclusivefuture_home_url      = home_url('/');
$inclusivefuture_about_url     = inclusivefuture_get_page_url(['about-us', 'about']);
$inclusivefuture_resources_url = inclusivefuture_get_page_url('resources');
$inclusivefuture_contact_url   = inclusivefuture_get_page_url('contact');
$inclusivefuture_privacy_url   = inclusivefuture_get_page_url('privacy-policy');
$inclusivefuture_social_links  = inclusivefuture_get_theme_social_links();
$inclusivefuture_opportunities_url = inclusivefuture_opportunities_url();
?>
<footer class="wocro-site-footer">
    <div class="wocro-container wocro-footer-grid">
        <div class="wocro-footer-copy">
            <p class="wocro-footer-kicker"><?php esc_html_e('Inclusive Futures Initiative', 'inclusivefuture'); ?></p>
            <p>&copy; <?php echo esc_html(gmdate('Y')); ?> <?php esc_html_e('Inclusive Futures Initiative (IFI).', 'inclusivefuture'); ?></p>
            <p><?php esc_html_e('RC: 9544290', 'inclusivefuture'); ?></p>
            <?php if (! empty($inclusivefuture_social_links)) : ?>
                <div class="wocro-footer-social" aria-label="<?php esc_attr_e('Social media links', 'inclusivefuture'); ?>">
                    <?php foreach ($inclusivefuture_social_links as $inclusivefuture_social_platform => $inclusivefuture_social_link) :
                        $inclusivefuture_social_url = trim((string) ($inclusivefuture_social_link['url'] ?? ''));

                        if (! $inclusivefuture_social_url) {
                            continue;
                        }
                        ?>
                        <a
                            class="wocro-footer-social-link"
                            href="<?php echo esc_url($inclusivefuture_social_url); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="<?php echo esc_attr($inclusivefuture_social_link['label']); ?>"
                        >
                            <?php echo inclusivefuture_get_social_icon_svg($inclusivefuture_social_platform); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <nav class="wocro-footer-nav" aria-label="<?php esc_attr_e('Footer navigation', 'inclusivefuture'); ?>">
            <a href="<?php echo esc_url($inclusivefuture_home_url); ?>"><?php esc_html_e('Home', 'inclusivefuture'); ?></a>
            <a href="<?php echo esc_url($inclusivefuture_about_url); ?>"><?php esc_html_e('About Us', 'inclusivefuture'); ?></a>
            <a href="<?php echo esc_url($inclusivefuture_resources_url); ?>"><?php esc_html_e('Resources', 'inclusivefuture'); ?></a>
            <?php if ($inclusivefuture_opportunities_url) : ?>
                <a href="<?php echo esc_url($inclusivefuture_opportunities_url); ?>"><?php esc_html_e('Opportunities', 'inclusivefuture'); ?></a>
            <?php endif; ?>
            <a href="<?php echo esc_url($inclusivefuture_contact_url); ?>"><?php esc_html_e('Contact', 'inclusivefuture'); ?></a>
            <a href="<?php echo esc_url($inclusivefuture_privacy_url); ?>"><?php esc_html_e('Privacy Policy', 'inclusivefuture'); ?></a>
        </nav>
    </div>
</footer>
