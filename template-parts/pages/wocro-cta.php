<?php
/**
 * Shared WOCRO call to action.
 *
 * @package InclusiveFuture
 */

$inclusivefuture_contact_url = inclusivefuture_get_page_url('contact');
?>
<section
    class="wocro-cta-band"
    style="--wocro-cta-image: url('<?php echo esc_url(inclusivefuture_wocro_image_uri('AdobeStock_2027292304.jpeg')); ?>');"
>
    <div class="wocro-cta-band__image" aria-hidden="true"></div>
    <div class="wocro-cta-band__overlay" aria-hidden="true"></div>
    <div class="wocro-container wocro-cta-band__inner">
        <div class="wocro-cta-band__copy">
            <h2><?php esc_html_e('Stay connected', 'inclusivefuture'); ?></h2>
            <p>
                <?php esc_html_e("Whether you work in research, civil society, policy, media, philanthropy, technology and innovation, or development, there's a place for you in strengthening rights through evidence, narrative and collaboration.", 'inclusivefuture'); ?>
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
