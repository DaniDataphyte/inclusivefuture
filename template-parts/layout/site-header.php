<?php
/**
 * Site header layout.
 *
 * @package InclusiveFuture
 */

$inclusivefuture_home_url      = home_url('/');
$inclusivefuture_about_url     = inclusivefuture_get_page_url(['about-us', 'about']);
$inclusivefuture_programmes_url = inclusivefuture_get_page_url('programmes');
$inclusivefuture_resources_url = inclusivefuture_get_page_url('resources');
$inclusivefuture_contact_url   = inclusivefuture_get_page_url('contact');
$inclusivefuture_logo_dark_id  = absint(inclusivefuture_carbon_get_theme_option('if_site_logo_dark'));
$inclusivefuture_logo_light_id = absint(inclusivefuture_carbon_get_theme_option('if_site_logo_default'));
$inclusivefuture_logo_id       = $inclusivefuture_logo_dark_id ?: $inclusivefuture_logo_light_id;
?>
<header class="wocro-site-header" x-data="{ open: false }">
    <div class="wocro-container wocro-header-inner">
        <a class="wocro-brand" href="<?php echo esc_url($inclusivefuture_home_url); ?>">
            <?php if ($inclusivefuture_logo_id) : ?>
                <span class="wocro-brand-logo" aria-hidden="true">
                    <?php
                    echo wp_get_attachment_image(
                        $inclusivefuture_logo_id,
                        'full',
                        false,
                        [
                            'class'   => 'wocro-brand-logo-image',
                            'alt'     => get_bloginfo('name'),
                            'loading' => 'eager',
                        ]
                    );
                    ?>
                </span>
            <?php else : ?>
                <span class="wocro-brand-mark" aria-hidden="true">IFI</span>
                <span class="wocro-brand-copy">
                    <strong><?php esc_html_e('Inclusive Futures', 'inclusivefuture'); ?></strong>
                    <span><?php esc_html_e('Initiative', 'inclusivefuture'); ?></span>
                </span>
            <?php endif; ?>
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
                    <?php esc_html_e('About', 'inclusivefuture'); ?>
                </a>
                <a class="<?php echo esc_attr(inclusivefuture_nav_link_class('programmes')); ?>" href="<?php echo esc_url($inclusivefuture_programmes_url); ?>">
                    <?php esc_html_e('Programmes', 'inclusivefuture'); ?>
                </a>
                <a class="<?php echo esc_attr(inclusivefuture_nav_link_class('resources')); ?>" href="<?php echo esc_url($inclusivefuture_resources_url); ?>">
                    <?php esc_html_e('Knowledge Hub', 'inclusivefuture'); ?>
                </a>
            </nav>

            <a class="wocro-button wocro-button--secondary wocro-header-cta" href="<?php echo esc_url($inclusivefuture_contact_url); ?>">
                <?php esc_html_e('Get in Touch', 'inclusivefuture'); ?>
            </a>
        </div>
    </div>
</header>
