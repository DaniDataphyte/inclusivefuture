<?php
/**
 * Shared WOCRO call to action.
 *
 * @package InclusiveFuture
 */

$inclusivefuture_contact_url = inclusivefuture_get_page_url('contact');
?>
<section class="wocro-cta-band">
    <div class="wocro-container wocro-cta-band__inner">
        <div class="wocro-cta-band__copy">
            <span class="wocro-eyebrow"><?php esc_html_e('Stay connected', 'inclusivefuture'); ?></span>
            <h2><?php esc_html_e('There is a place for you in this work.', 'inclusivefuture'); ?></h2>
            <p>
                <?php esc_html_e('Whether you work in research, advocacy, policy, media, or funding, WoCRO exists to connect evidence with collective action.', 'inclusivefuture'); ?>
            </p>
        </div>

        <div class="wocro-cta-band__actions">
            <a class="wocro-button wocro-button--light" href="<?php echo esc_url($inclusivefuture_contact_url); ?>">
                <?php esc_html_e('Get in Touch', 'inclusivefuture'); ?>
            </a>
            <a class="wocro-button wocro-button--outline-light" href="<?php echo esc_url($inclusivefuture_contact_url); ?>">
                <?php esc_html_e('Stay Informed', 'inclusivefuture'); ?>
            </a>
        </div>
    </div>
</section>
