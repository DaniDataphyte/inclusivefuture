<?php
/**
 * Site header layout.
 *
 * @package InclusiveFuture
 */

$inclusivefuture_home_url      = home_url('/');
$inclusivefuture_about_url     = inclusivefuture_get_page_url(['about-us', 'about']);
$inclusivefuture_resources_url = inclusivefuture_get_page_url('resources');
$inclusivefuture_contact_url   = inclusivefuture_get_page_url('contact');
?>
<header class="wocro-site-header" x-data="{ open: false }">
    <div class="wocro-container wocro-header-inner">
        <a class="wocro-brand" href="<?php echo esc_url($inclusivefuture_home_url); ?>">
            <span class="wocro-brand-mark" aria-hidden="true">IFI</span>
            <span class="wocro-brand-copy">
                <strong><?php esc_html_e('Inclusive Futures', 'inclusivefuture'); ?></strong>
                <span><?php esc_html_e('Initiative', 'inclusivefuture'); ?></span>
            </span>
        </a>

        <button
            class="wocro-menu-toggle"
            type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="wocro-primary-nav"
        >
            <span class="sr-only"><?php esc_html_e('Toggle navigation', 'inclusivefuture'); ?></span>
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div
            id="wocro-primary-nav"
            class="wocro-header-panel"
            :class="open ? 'is-open' : ''"
        >
            <nav class="wocro-primary-nav" aria-label="<?php esc_attr_e('Primary navigation', 'inclusivefuture'); ?>">
                <a class="<?php echo esc_attr(inclusivefuture_nav_link_class(['home', 'front-page'])); ?>" href="<?php echo esc_url($inclusivefuture_home_url); ?>">
                    <?php esc_html_e('Home', 'inclusivefuture'); ?>
                </a>
                <a class="<?php echo esc_attr(inclusivefuture_nav_link_class(['about-us', 'about'])); ?>" href="<?php echo esc_url($inclusivefuture_about_url); ?>">
                    <?php esc_html_e('About Us', 'inclusivefuture'); ?>
                </a>
                <a class="<?php echo esc_attr(inclusivefuture_nav_link_class('resources')); ?>" href="<?php echo esc_url($inclusivefuture_resources_url); ?>">
                    <?php esc_html_e('Resources', 'inclusivefuture'); ?>
                </a>
            </nav>

            <a class="wocro-button wocro-button--secondary wocro-header-cta" href="<?php echo esc_url($inclusivefuture_contact_url); ?>">
                <?php esc_html_e('Get in Touch', 'inclusivefuture'); ?>
            </a>
        </div>
    </div>
</header>
