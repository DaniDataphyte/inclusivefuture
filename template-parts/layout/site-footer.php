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
?>
<footer class="wocro-site-footer">
    <div class="wocro-container wocro-footer-grid">
        <div class="wocro-footer-copy">
            <p class="wocro-footer-kicker"><?php esc_html_e('Women and Children\'s Rights Observatory', 'inclusivefuture'); ?></p>
            <p>&copy; <?php echo esc_html(gmdate('Y')); ?> <?php esc_html_e('WoCRO - A programme of Inclusive Futures Initiative (IFI).', 'inclusivefuture'); ?></p>
        </div>

        <nav class="wocro-footer-nav" aria-label="<?php esc_attr_e('Footer navigation', 'inclusivefuture'); ?>">
            <a href="<?php echo esc_url($inclusivefuture_home_url); ?>"><?php esc_html_e('Home', 'inclusivefuture'); ?></a>
            <a href="<?php echo esc_url($inclusivefuture_about_url); ?>"><?php esc_html_e('About Us', 'inclusivefuture'); ?></a>
            <a href="<?php echo esc_url($inclusivefuture_resources_url); ?>"><?php esc_html_e('Resources', 'inclusivefuture'); ?></a>
            <a href="<?php echo esc_url($inclusivefuture_contact_url); ?>"><?php esc_html_e('Contact', 'inclusivefuture'); ?></a>
            <a href="<?php echo esc_url($inclusivefuture_privacy_url); ?>"><?php esc_html_e('Privacy Policy', 'inclusivefuture'); ?></a>
        </nav>
    </div>
</footer>
