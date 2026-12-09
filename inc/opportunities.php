<?php
/**
 * Opportunities category, editorial fields, and presentation helpers.
 *
 * @package InclusiveFuture
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

function inclusivefuture_opportunities_routes(): array
{
    return [
        '^opportunities/page/([1-9][0-9]*)/?$' => 'index.php?category_name=opportunities&paged=$matches[1]',
        '^opportunities/?$' => 'index.php?category_name=opportunities',
    ];
}

function inclusivefuture_opportunities_has_page_conflict(): bool
{
    $page = get_page_by_path('opportunities');

    return $page instanceof WP_Post && is_post_publicly_viewable($page);
}

function inclusivefuture_register_opportunities_routes(): void
{
    foreach (inclusivefuture_opportunities_routes() as $pattern => $query) {
        add_rewrite_rule($pattern, $query, 'top');
    }
}
add_action('init', 'inclusivefuture_register_opportunities_routes');

function inclusivefuture_keep_existing_opportunities_page(array $rules): array
{
    if (inclusivefuture_opportunities_has_page_conflict()) {
        return array_diff_key($rules, inclusivefuture_opportunities_routes());
    }

    return $rules;
}
add_filter('rewrite_rules_array', 'inclusivefuture_keep_existing_opportunities_page');

function inclusivefuture_opportunities_setup(): ?WP_Error
{
    // Increment this version when the deployment setup or archive routes change.
    $version = 1;
    $option  = 'inclusivefuture_opportunities_setup_version';

    if ((int) get_option($option, 0) >= $version) {
        return null;
    }

    if (get_option('permalink_structure') && inclusivefuture_opportunities_has_page_conflict()) {
        return new WP_Error('opportunities_page_conflict', __('A published page already uses the Opportunities slug. Rename that page before setting up the Opportunities archive.', 'inclusivefuture'));
    }

    if (! get_category_by_slug('opportunities')) {
        $result = wp_insert_term(__('Opportunities', 'inclusivefuture'), 'category', [
            'slug' => 'opportunities',
            'description' => __('Explore opportunities to work with Inclusive Futures Initiative.', 'inclusivefuture'),
        ]);

        if (is_wp_error($result) && ! get_category_by_slug('opportunities')) {
            return $result;
        }
    }

    if (get_option('permalink_structure')) {
        $expected = inclusivefuture_opportunities_routes();
        if (array_intersect_assoc($expected, (array) get_option('rewrite_rules')) !== $expected) {
            flush_rewrite_rules(false);

            if (array_intersect_assoc($expected, (array) get_option('rewrite_rules')) !== $expected) {
                return new WP_Error('opportunities_rewrite_failed', __('WordPress did not save the Opportunities rewrite rules.', 'inclusivefuture'));
            }
        }
    }

    if (! update_option($option, $version, false) && (int) get_option($option, 0) < $version) {
        return new WP_Error('opportunities_setup_not_saved', __('WordPress could not record the Opportunities setup as complete.', 'inclusivefuture'));
    }

    return null;
}

function inclusivefuture_maybe_setup_opportunities(): void
{
    if (wp_doing_ajax() || wp_doing_cron() || is_network_admin() || ! current_user_can('manage_options')) {
        return;
    }

    $error = inclusivefuture_opportunities_setup();
    if (is_wp_error($error)) {
        add_action('admin_notices', static function () use ($error): void {
            printf(
                '<div class="notice notice-error"><p>%s</p></div>',
                esc_html(sprintf(__('Opportunities setup is pending: %s', 'inclusivefuture'), $error->get_error_message()))
            );
        });
    }
}
add_action('admin_init', 'inclusivefuture_maybe_setup_opportunities');

function inclusivefuture_opportunities_term_link(string $url, WP_Term $term, string $taxonomy): string
{
    if ('category' === $taxonomy && 'opportunities' === $term->slug && get_option('permalink_structure') && ! inclusivefuture_opportunities_has_page_conflict()) {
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
