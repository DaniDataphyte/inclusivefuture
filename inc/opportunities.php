<?php
/**
 * Opportunities category, editorial fields, and presentation helpers.
 *
 * @package InclusiveFuture
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

function inclusivefuture_register_opportunities_routes(): void
{
    add_rewrite_rule('^opportunities/page/([1-9][0-9]*)/?$', 'index.php?category_name=opportunities&paged=$matches[1]', 'top');
    add_rewrite_rule('^opportunities/?$', 'index.php?category_name=opportunities', 'top');
}
add_action('init', 'inclusivefuture_register_opportunities_routes');

function inclusivefuture_opportunities_term_link(string $url, WP_Term $term, string $taxonomy): string
{
    if ('category' === $taxonomy && 'opportunities' === $term->slug && get_option('permalink_structure')) {
        return home_url(user_trailingslashit('/opportunities', 'category'));
    }

    return $url;
}
add_filter('term_link', 'inclusivefuture_opportunities_term_link', 10, 3);

function inclusivefuture_order_opportunities(string $orderby, WP_Query $query): string
{
    if (is_admin() || ! $query->is_main_query() || ! $query->is_category('opportunities')) {
        return $orderby;
    }

    global $wpdb;
    // EXISTS includes older posts with no opportunity metadata and cannot duplicate archive rows.
    $closed_first = $wpdb->prepare(
        "EXISTS (SELECT 1 FROM {$wpdb->postmeta} AS opportunity_meta
         WHERE opportunity_meta.post_id = {$wpdb->posts}.ID
         AND ((opportunity_meta.meta_key = '_if_opportunity_status' AND opportunity_meta.meta_value = 'closed')
           OR (opportunity_meta.meta_key = '_if_opportunity_deadline'
             AND opportunity_meta.meta_value <> '' AND opportunity_meta.meta_value <= %s)))",
        current_datetime()->format('Y-m-d H:i:s')
    );

    return $closed_first . ' ASC, ' . ($orderby ?: "{$wpdb->posts}.post_date DESC") . ", {$wpdb->posts}.ID DESC";
}
add_filter('posts_orderby', 'inclusivefuture_order_opportunities', 10, 2);

function inclusivefuture_opportunities_url(): string
{
    $term = get_category_by_slug('opportunities');
    $url  = $term ? get_term_link($term) : null;

    return is_string($url) ? $url : '';
}

function inclusivefuture_opportunity_fields(): void
{
    Container::make('post_meta', __('Opportunity Details', 'inclusivefuture'))
        ->where('post_type', '=', 'post')
        ->where('post_term', '=', ['taxonomy' => 'category', 'field' => 'slug', 'value' => 'opportunities'])
        ->add_fields([
            Field::make('text', 'if_opportunity_type', __('Opportunity type', 'inclusivefuture'))
                ->set_help_text(__('For example: Job, fellowship, or grant.', 'inclusivefuture')),
            Field::make('text', 'if_opportunity_location', __('Location', 'inclusivefuture')),
            Field::make('text', 'if_opportunity_employment', __('Employment type', 'inclusivefuture')),
            Field::make('text', 'if_opportunity_arrangement', __('Work arrangement', 'inclusivefuture')),
            Field::make('select', 'if_opportunity_status', __('Application status', 'inclusivefuture'))
                ->set_options(['open' => __('Open', 'inclusivefuture'), 'closed' => __('Closed', 'inclusivefuture')])
                ->set_default_value('open'),
            Field::make('date_time', 'if_opportunity_deadline', __('Application deadline', 'inclusivefuture'))
                ->set_help_text(__('Optional. Enter the closing date and time in the WordPress site timezone.', 'inclusivefuture')),
            Field::make('text', 'if_opportunity_apply_url', __('Apply here URL', 'inclusivefuture'))
                ->set_attribute('type', 'url')
                ->set_help_text(__('Paste the full link to the application form. Leave blank to hide the button.', 'inclusivefuture')),
            Field::make('textarea', 'if_opportunity_instructions', __('Application instructions', 'inclusivefuture')),
        ]);
}
add_action('carbon_fields_register_fields', 'inclusivefuture_opportunity_fields');

function inclusivefuture_get_opportunity(int $post_id): array
{
    $read = static fn (string $field): string => trim((string) inclusivefuture_carbon_get_post_meta('if_opportunity_' . $field, $post_id));
    $deadline = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $read('deadline'), wp_timezone());
    if ($deadline && $deadline->format('Y-m-d H:i:s') !== $read('deadline')) {
        $deadline = false;
    }

    $url = $read('apply_url');
    $parts = wp_parse_url($url);

    return [
        'type' => $read('type'),
        'facts' => array_filter([$read('location'), $read('employment'), $read('arrangement')]),
        'closed' => 'closed' === $read('status') || ($deadline && $deadline <= current_datetime()),
        'deadline' => $deadline ? wp_date(get_option('date_format') . ', ' . get_option('time_format') . ' T', $deadline->getTimestamp()) : '',
        'apply_url' => ! empty($parts['host']) && in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true) ? $url : '',
        'instructions' => $read('instructions'),
    ];
}
