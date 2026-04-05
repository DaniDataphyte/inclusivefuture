<?php
/**
 * Reusable button component.
 *
 * @package InclusiveFuture
 */

$inclusivefuture_label   = $args['label'] ?? '';
$inclusivefuture_url     = $args['url'] ?? '';
$inclusivefuture_variant = $args['variant'] ?? 'primary';

if (! $inclusivefuture_label || ! $inclusivefuture_url) {
    return;
}

$inclusivefuture_class = 'primary' === $inclusivefuture_variant ? 'button-primary' : 'button-secondary';
?>
<a class="<?php echo esc_attr($inclusivefuture_class); ?>" href="<?php echo esc_url($inclusivefuture_url); ?>">
    <?php echo esc_html($inclusivefuture_label); ?>
</a>
