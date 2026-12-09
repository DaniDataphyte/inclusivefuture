<?php
/**
 * Resource library helpers and seed data.
 *
 * @package InclusiveFuture
 */

if (! defined('ABSPATH')) {
    exit;
}

function inclusivefuture_resource_category_map(): array
{
    return [
        'research-reports'   => [
            'filter'        => 're',
            'tab_label'     => __('Research & Reports', 'inclusivefuture'),
            'badge_label'   => __('Research & Reports', 'inclusivefuture'),
            'badge_classes' => 'bg-[#e8eef9] text-[#1d3764] ring-[#cad7ef]',
            'button_classes' => 'text-[#1d3764] hover:text-[#122443]',
        ],
        'data-tools'         => [
            'filter'        => 'da',
            'tab_label'     => __('Data & Tools', 'inclusivefuture'),
            'badge_label'   => __('Data & Tools', 'inclusivefuture'),
            'badge_classes' => 'bg-[#edf1f5] text-[#46556b] ring-[#d7dde6]',
            'button_classes' => 'text-[#46556b] hover:text-[#2d3848]',
        ],
        'ecosystem-insights' => [
            'filter'        => 'ec',
            'tab_label'     => __('Ecosystem Insights', 'inclusivefuture'),
            'badge_label'   => __('Ecosystem Insight', 'inclusivefuture'),
            'badge_classes' => 'bg-[#e8f6ef] text-[#1f6b46] ring-[#c9e7d6]',
            'button_classes' => 'text-[#1f6b46] hover:text-[#15492f]',
        ],
        'policy-briefs'      => [
            'filter'        => 'po',
            'tab_label'     => __('Policy Briefs', 'inclusivefuture'),
            'badge_label'   => __('Policy Brief', 'inclusivefuture'),
            'badge_classes' => 'bg-[#fde8e3] text-[#cf654d] ring-[#f3c2b6]',
            'button_classes' => 'text-[#cf654d] hover:text-[#a64b38]',
        ],
        'convening-outputs'  => [
            'filter'        => 'co',
            'tab_label'     => __('Convening Outputs', 'inclusivefuture'),
            'badge_label'   => __('Convening Output', 'inclusivefuture'),
            'badge_classes' => 'bg-[#f3ecff] text-[#6243c4] ring-[#decffb]',
            'button_classes' => 'text-[#6243c4] hover:text-[#4c34a0]',
        ],
    ];
}

function inclusivefuture_resource_collection_seed_data(): array
{
    return [
        'baseline-research-series' => [
            'name'        => __('Baseline Research Series', 'inclusivefuture'),
            'description' => __('Foundational research establishing shared understanding of women and children\'s rights in Nigeria.', 'inclusivefuture'),
            'sort_order'  => 10,
        ],
        'ecosystem-data-tools'     => [
            'name'        => __('Ecosystem Data & Tools', 'inclusivefuture'),
            'description' => __('Tools and datasets that help actors identify connections, gaps, and opportunities for collaboration.', 'inclusivefuture'),
            'sort_order'  => 20,
        ],
    ];
}

function inclusivefuture_resource_seed_data(): array
{
    return [
        [
            'slug'             => 'womens-rights-baseline-study-2024',
            'title'            => __('Women\'s Rights in Nigeria: Baseline Study 2024', 'inclusivefuture'),
            'excerpt'          => __('Foundational research establishing shared understanding of women\'s rights systems and structural gaps across Nigeria.', 'inclusivefuture'),
            'publication_date' => '2024-12-01',
            'availability'     => 'available',
            'theme_image'      => 'img_data_woman.jpeg',
            'featured_latest'  => true,
            'featured_insight' => true,
            'menu_order'       => 10,
            'category'         => 'research-reports',
            'collections'      => ['baseline-research-series'],
        ],
        [
            'slug'             => 'evidence-to-action-policy-brief',
            'title'            => __('Evidence to Action: Translating Research into Rights-Informed Policy', 'inclusivefuture'),
            'excerpt'          => __('A practitioner guide for policymakers and civil society on bridging evidence generation and policy application.', 'inclusivefuture'),
            'publication_date' => '2024-11-01',
            'availability'     => 'available',
            'theme_image'      => 'img_speaking.jpeg',
            'featured_latest'  => true,
            'featured_insight' => true,
            'menu_order'       => 20,
            'category'         => 'policy-briefs',
            'collections'      => [],
        ],
        [
            'slug'             => 'mapping-rights-ecosystem-in-nigeria',
            'title'            => __('Mapping the Women & Children\'s Rights Ecosystem in Nigeria', 'inclusivefuture'),
            'excerpt'          => __('An analysis of key actors, funding flows, and collaboration gaps across the rights ecosystem.', 'inclusivefuture'),
            'publication_date' => '2024-10-01',
            'availability'     => 'available',
            'theme_image'      => 'img_women_group.jpeg',
            'featured_latest'  => true,
            'featured_insight' => true,
            'menu_order'       => 30,
            'category'         => 'ecosystem-insights',
            'collections'      => [],
        ],
        [
            'slug'             => 'rights-ecosystem-data-dashboard',
            'title'            => __('Rights Ecosystem Data Dashboard', 'inclusivefuture'),
            'excerpt'          => __('Interactive dataset tracking indicators related to women and children\'s rights outcomes across Nigerian states.', 'inclusivefuture'),
            'publication_date' => '2025-02-01',
            'availability'     => 'coming_soon',
            'theme_image'      => 'img_girl_leaves.jpeg',
            'featured_latest'  => true,
            'featured_insight' => false,
            'menu_order'       => 40,
            'category'         => 'data-tools',
            'collections'      => ['ecosystem-data-tools'],
        ],
        [
            'slug'             => 'childrens-rights-baseline-state-findings',
            'title'            => __('Children\'s Rights Baseline Study: State-Level Findings', 'inclusivefuture'),
            'excerpt'          => __('State-disaggregated findings from the 2024 baseline series, highlighting regional variation and priority areas.', 'inclusivefuture'),
            'publication_date' => '2025-01-01',
            'availability'     => 'available',
            'theme_image'      => 'img_baby.jpeg',
            'featured_latest'  => true,
            'featured_insight' => true,
            'menu_order'       => 50,
            'category'         => 'research-reports',
            'collections'      => ['baseline-research-series'],
        ],
        [
            'slug'             => 'wocro-roundtable-narrative-change',
            'title'            => __('WoCRO Roundtable: Shared Learning on Narrative Change', 'inclusivefuture'),
            'excerpt'          => __('Key takeaways and recommendations from the inaugural WoCRO convening for civil society and media practitioners.', 'inclusivefuture'),
            'publication_date' => '2025-02-15',
            'availability'     => 'available',
            'theme_image'      => 'img_women_sitting.jpeg',
            'featured_latest'  => true,
            'featured_insight' => false,
            'menu_order'       => 60,
            'category'         => 'convening-outputs',
            'collections'      => [],
        ],
        [
            'slug'             => 'baseline-methodology-note',
            'title'            => __('Baseline Methodology Note', 'inclusivefuture'),
            'excerpt'          => __('Methodological summary for the baseline research series, covering sample design, analytical approach, and evidence limitations.', 'inclusivefuture'),
            'publication_date' => '2024-11-15',
            'availability'     => 'available',
            'theme_image'      => 'img_data_woman.jpeg',
            'featured_latest'  => false,
            'featured_insight' => false,
            'menu_order'       => 70,
            'category'         => 'research-reports',
            'collections'      => ['baseline-research-series'],
        ],
        [
            'slug'             => 'actor-mapping-dataset-nigeria',
            'title'            => __('Actor Mapping Dataset — Nigeria', 'inclusivefuture'),
            'excerpt'          => __('Dataset supporting ecosystem analysis with organisation, issue-area, and relationship mapping across the Nigerian rights landscape.', 'inclusivefuture'),
            'publication_date' => '2025-03-01',
            'availability'     => 'coming_soon',
            'theme_image'      => 'img_women_group.jpeg',
            'featured_latest'  => false,
            'featured_insight' => false,
            'menu_order'       => 80,
            'category'         => 'data-tools',
            'collections'      => ['ecosystem-data-tools'],
        ],
    ];
}

function inclusivefuture_resource_set_post_meta(int $post_id, string $key, $value): void
{
    if (function_exists('carbon_set_post_meta')) {
        carbon_set_post_meta($post_id, $key, $value);
        return;
    }

    update_post_meta($post_id, $key, $value);
}

function inclusivefuture_resource_set_term_meta(int $term_id, string $key, $value): void
{
    if (function_exists('carbon_set_term_meta')) {
        carbon_set_term_meta($term_id, $key, $value);
        return;
    }

    update_term_meta($term_id, $key, $value);
}

function inclusivefuture_resource_post_type(): string
{
    return 'wocro_resource';
}

function inclusivefuture_resource_interest_post_type(): string
{
    return 'wocro_resource_interest';
}

function inclusivefuture_seed_resource_terms(): array
{
    $category_terms   = [];
    $collection_terms = [];

    foreach (inclusivefuture_resource_category_map() as $slug => $config) {
        $existing_term = term_exists($slug, 'resource_category');

        if (! $existing_term) {
            $existing_term = wp_insert_term($config['tab_label'], 'resource_category', ['slug' => $slug]);
        }

        if (is_wp_error($existing_term)) {
            continue;
        }

        $category_terms[$slug] = (int) $existing_term['term_id'];
    }

    foreach (inclusivefuture_resource_collection_seed_data() as $slug => $config) {
        $existing_term = term_exists($slug, 'resource_collection');

        if (! $existing_term) {
            $existing_term = wp_insert_term(
                $config['name'],
                'resource_collection',
                [
                    'slug'        => $slug,
                    'description' => $config['description'],
                ]
            );
        }

        if (is_wp_error($existing_term)) {
            continue;
        }

        $term_id = (int) $existing_term['term_id'];

        wp_update_term(
            $term_id,
            'resource_collection',
            [
                'description' => $config['description'],
                'name'        => $config['name'],
            ]
        );

        inclusivefuture_resource_set_term_meta($term_id, 'if_collection_sort_order', (string) $config['sort_order']);
        $collection_terms[$slug] = $term_id;
    }

    return [
        'categories'  => $category_terms,
        'collections' => $collection_terms,
    ];
}

function inclusivefuture_find_resource_by_slug(string $slug): int
{
    $posts = get_posts(
        [
            'name'           => $slug,
            'post_type'      => inclusivefuture_resource_post_type(),
            'post_status'    => ['publish', 'draft', 'pending', 'future', 'private'],
            'numberposts'    => 1,
            'fields'         => 'ids',
            'suppress_filters' => false,
        ]
    );

    return isset($posts[0]) ? (int) $posts[0] : 0;
}

function inclusivefuture_upsert_seed_resource(array $seed): void
{
    $post_id = inclusivefuture_find_resource_by_slug($seed['slug']);

    $postarr = [
        'ID'           => $post_id,
        'post_type'    => inclusivefuture_resource_post_type(),
        'post_status'  => 'publish',
        'post_title'   => $seed['title'],
        'post_name'    => $seed['slug'],
        'post_excerpt' => $seed['excerpt'],
        'post_content' => wpautop($seed['excerpt']),
        'menu_order'   => (int) ($seed['menu_order'] ?? 0),
    ];

    $post_id = wp_insert_post(wp_slash($postarr), true);

    if (is_wp_error($post_id) || ! $post_id) {
        return;
    }

    wp_set_object_terms($post_id, [$seed['category']], 'resource_category', false);
    wp_set_object_terms($post_id, $seed['collections'], 'resource_collection', false);

    inclusivefuture_resource_set_post_meta($post_id, 'if_resource_publication_date', $seed['publication_date']);
    inclusivefuture_resource_set_post_meta($post_id, 'if_resource_availability', $seed['availability']);
    inclusivefuture_resource_set_post_meta($post_id, 'if_resource_theme_image', $seed['theme_image']);
    inclusivefuture_resource_set_post_meta($post_id, 'if_resource_featured_latest', $seed['featured_latest'] ? '1' : '');
    inclusivefuture_resource_set_post_meta($post_id, 'if_resource_featured_insight', ! empty($seed['featured_insight']) ? '1' : '');
    inclusivefuture_resource_set_post_meta($post_id, 'if_resource_external_url', $seed['external_url'] ?? '');
}

function inclusivefuture_maybe_seed_resources(): void
{
    if (get_option('inclusivefuture_resources_seeded_v1')) {
        return;
    }

    if (! post_type_exists(inclusivefuture_resource_post_type()) || ! taxonomy_exists('resource_category') || ! taxonomy_exists('resource_collection')) {
        return;
    }

    inclusivefuture_seed_resource_terms();

    foreach (inclusivefuture_resource_seed_data() as $seed) {
        inclusivefuture_upsert_seed_resource($seed);
    }

    update_option('inclusivefuture_resources_seeded_v1', 1, false);
}
add_action('init', 'inclusivefuture_maybe_seed_resources', 20);

function inclusivefuture_maybe_repair_seeded_resources(): void
{
    if (get_option('inclusivefuture_resources_repaired_v1')) {
        return;
    }

    if (! post_type_exists(inclusivefuture_resource_post_type())) {
        return;
    }

    foreach (inclusivefuture_resource_seed_data() as $seed) {
        $post_id = inclusivefuture_find_resource_by_slug($seed['slug']);

        if ($post_id <= 0) {
            continue;
        }

        if (empty(wp_get_post_terms($post_id, 'resource_category', ['fields' => 'ids']))) {
            wp_set_object_terms($post_id, [$seed['category']], 'resource_category', false);
        }

        if (! empty($seed['collections']) && empty(wp_get_post_terms($post_id, 'resource_collection', ['fields' => 'ids']))) {
            wp_set_object_terms($post_id, $seed['collections'], 'resource_collection', false);
        }

        if ('' === (string) inclusivefuture_carbon_get_post_meta('if_resource_publication_date', $post_id, '')) {
            inclusivefuture_resource_set_post_meta($post_id, 'if_resource_publication_date', $seed['publication_date']);
        }

        if ('' === (string) inclusivefuture_carbon_get_post_meta('if_resource_availability', $post_id, '')) {
            inclusivefuture_resource_set_post_meta($post_id, 'if_resource_availability', $seed['availability']);
        }

        if ('' === (string) inclusivefuture_carbon_get_post_meta('if_resource_theme_image', $post_id, '')) {
            inclusivefuture_resource_set_post_meta($post_id, 'if_resource_theme_image', $seed['theme_image']);
        }

        if (
            $seed['featured_latest'] &&
            '' === (string) inclusivefuture_carbon_get_post_meta('if_resource_featured_latest', $post_id, '')
        ) {
            inclusivefuture_resource_set_post_meta($post_id, 'if_resource_featured_latest', '1');
        }
    }

    update_option('inclusivefuture_resources_repaired_v1', 1, false);
}
add_action('init', 'inclusivefuture_maybe_repair_seeded_resources', 25);

function inclusivefuture_maybe_seed_featured_insights(): void
{
    if (get_option('inclusivefuture_featured_insights_seeded_v1')) {
        return;
    }

    $resources = inclusivefuture_get_all_resources();

    if (empty($resources)) {
        return;
    }

    foreach ($resources as $resource) {
        if (inclusivefuture_is_resource_featured_insight((int) $resource->ID)) {
            update_option('inclusivefuture_featured_insights_seeded_v1', 1, false);
            return;
        }
    }

    foreach (inclusivefuture_resource_seed_data() as $seed) {
        if (empty($seed['featured_insight'])) {
            continue;
        }

        $post_id = inclusivefuture_find_resource_by_slug($seed['slug']);

        if ($post_id > 0) {
            inclusivefuture_resource_set_post_meta($post_id, 'if_resource_featured_insight', '1');
        }
    }

    update_option('inclusivefuture_featured_insights_seeded_v1', 1, false);
}
add_action('init', 'inclusivefuture_maybe_seed_featured_insights', 30);

function inclusivefuture_get_all_resources(array $args = []): array
{
    $inclusivefuture_sort_by_publication_date = ! isset($args['orderby']);
    $query_args = wp_parse_args(
        $args,
        [
            'post_type'           => inclusivefuture_resource_post_type(),
            'post_status'         => 'publish',
            'posts_per_page'      => -1,
            'ignore_sticky_posts' => true,
            'orderby'             => [
                'menu_order' => 'ASC',
                'title'      => 'ASC',
            ],
            'suppress_filters'    => false,
        ]
    );

    $resources = get_posts($query_args);

    if (! $inclusivefuture_sort_by_publication_date) {
        return $resources;
    }

    usort(
        $resources,
        static function (WP_Post $left, WP_Post $right): int {
            $left_timestamp  = inclusivefuture_get_resource_publication_timestamp((int) $left->ID);
            $right_timestamp = inclusivefuture_get_resource_publication_timestamp((int) $right->ID);

            if ($left_timestamp !== $right_timestamp) {
                return $right_timestamp <=> $left_timestamp;
            }

            if ((int) $left->menu_order !== (int) $right->menu_order) {
                return (int) $left->menu_order <=> (int) $right->menu_order;
            }

            return strcmp($left->post_title, $right->post_title);
        }
    );

    return $resources;
}

function inclusivefuture_get_resource_summary(int $post_id): string
{
    $excerpt = trim((string) get_post_field('post_excerpt', $post_id));

    if ('' === $excerpt) {
        $excerpt = (string) get_post_field('post_content', $post_id);
    }

    $excerpt = wp_strip_all_tags(strip_shortcodes($excerpt), true);
    $excerpt = preg_replace('/\s+/', ' ', $excerpt) ?: '';

    return wp_html_excerpt($excerpt, 180, '...');
}

function inclusivefuture_is_resource_featured_latest(int $post_id): bool
{
    $value = inclusivefuture_carbon_get_post_meta('if_resource_featured_latest', $post_id, '');

    return in_array((string) $value, ['1', 'true', 'yes'], true) || true === $value;
}

function inclusivefuture_is_resource_featured_insight(int $post_id): bool
{
    $value = inclusivefuture_carbon_get_post_meta('if_resource_featured_insight', $post_id, '');

    return in_array((string) $value, ['1', 'true', 'yes'], true) || true === $value;
}

function inclusivefuture_get_featured_resources(): array
{
    $resources = inclusivefuture_get_all_resources();

    $featured_resources = array_values(
        array_filter(
            $resources,
            static function (WP_Post $resource): bool {
                return inclusivefuture_is_resource_featured_latest((int) $resource->ID);
            }
        )
    );

    if (! empty($featured_resources)) {
        return $featured_resources;
    }

    return array_slice($resources, 0, 6);
}

function inclusivefuture_get_featured_insights(): array
{
    $resources = inclusivefuture_get_all_resources();

    $featured_resources = array_values(
        array_filter(
            $resources,
            static function (WP_Post $resource): bool {
                return inclusivefuture_is_resource_featured_insight((int) $resource->ID);
            }
        )
    );

    return ! empty($featured_resources) ? $featured_resources : array_slice($resources, 0, 4);
}

function inclusivefuture_get_resource_collection_terms(): array
{
    $terms = get_terms(
        [
            'taxonomy'   => 'resource_collection',
            'hide_empty' => false,
        ]
    );

    if (is_wp_error($terms) || ! is_array($terms)) {
        return [];
    }

    usort(
        $terms,
        static function (WP_Term $left, WP_Term $right): int {
            $left_order  = (int) inclusivefuture_carbon_get_term_meta((int) $left->term_id, 'if_collection_sort_order', '0');
            $right_order = (int) inclusivefuture_carbon_get_term_meta((int) $right->term_id, 'if_collection_sort_order', '0');

            if ($left_order === $right_order) {
                return strcmp($left->name, $right->name);
            }

            return $left_order <=> $right_order;
        }
    );

    return $terms;
}

function inclusivefuture_get_collection_resources(int $term_id): array
{
    return inclusivefuture_get_all_resources(
        [
            'tax_query' => [
                [
                    'taxonomy' => 'resource_collection',
                    'field'    => 'term_id',
                    'terms'    => [$term_id],
                ],
            ],
            'meta_key'  => '',
            'orderby'   => [
                'menu_order' => 'ASC',
                'title'      => 'ASC',
            ],
        ]
    );
}

function inclusivefuture_get_resource_primary_category(int $post_id): ?WP_Term
{
    $terms = wp_get_post_terms($post_id, 'resource_category');

    if (is_wp_error($terms) || empty($terms)) {
        return null;
    }

    return $terms[0] instanceof WP_Term ? $terms[0] : null;
}

function inclusivefuture_get_resource_category_presentation(int $post_id): array
{
    $term = inclusivefuture_get_resource_primary_category($post_id);
    $map  = inclusivefuture_resource_category_map();

    if ($term instanceof WP_Term && isset($map[$term->slug])) {
        return $map[$term->slug];
    }

    return [
        'filter'         => 'all',
        'tab_label'      => __('All Resources', 'inclusivefuture'),
        'badge_label'    => __('Resource', 'inclusivefuture'),
        'badge_classes'  => 'bg-slate-100 text-slate-700 ring-slate-200',
        'button_classes' => 'text-slate-700 hover:text-slate-900',
    ];
}

function inclusivefuture_is_resource_coming_soon(int $post_id): bool
{
    return 'coming_soon' === inclusivefuture_carbon_get_post_meta('if_resource_availability', $post_id, 'available');
}

function inclusivefuture_get_resource_publication_timestamp(int $post_id): int
{
    $date = inclusivefuture_carbon_get_post_meta('if_resource_publication_date', $post_id, '');

    if (! is_string($date) || '' === $date) {
        return 0;
    }

    $timestamp = strtotime($date);

    return $timestamp ?: 0;
}

function inclusivefuture_get_resource_publication_label(int $post_id): string
{
    if (inclusivefuture_is_resource_coming_soon($post_id)) {
        return __('Coming Soon', 'inclusivefuture');
    }

    $date = inclusivefuture_carbon_get_post_meta('if_resource_publication_date', $post_id, '');

    if (! is_string($date) || '' === $date) {
        return '';
    }

    $timestamp = strtotime($date);

    return $timestamp ? wp_date('M Y', $timestamp) : $date;
}

function inclusivefuture_get_resource_image_url(int $post_id): string
{
    $featured_image = get_the_post_thumbnail_url($post_id, 'large');

    if (is_string($featured_image) && '' !== $featured_image) {
        return $featured_image;
    }

    $theme_image = inclusivefuture_carbon_get_post_meta('if_resource_theme_image', $post_id, '');

    return is_string($theme_image) && '' !== $theme_image
        ? inclusivefuture_wocro_image_uri($theme_image)
        : '';
}

function inclusivefuture_get_resource_downloads(int $post_id): array
{
    $downloads = [];
    $primary_file = inclusivefuture_carbon_get_post_meta('if_resource_file', $post_id, 0);
    $primary_file_id = is_numeric($primary_file) ? (int) $primary_file : 0;
    $primary_url = inclusivefuture_get_resource_file_url($primary_file);

    if ('' !== $primary_url) {
        $downloads[] = [
            // The primary download belongs to this resource, so present the resource title instead of a media filename.
            'title'       => get_the_title($post_id) ?: __('Download document', 'inclusivefuture'),
            'description' => '',
            'url'         => $primary_url,
        ];
    }

    $additional_downloads = inclusivefuture_carbon_get_post_meta('if_resource_downloads', $post_id, []);

    if (! is_array($additional_downloads)) {
        return $downloads;
    }

    foreach ($additional_downloads as $download) {
        if (! is_array($download)) {
            continue;
        }

        $file_value = $download['file'] ?? '';
        $file_id = is_numeric($file_value) ? (int) $file_value : 0;
        $file_url = inclusivefuture_get_resource_file_url($file_value);

        if ('' === $file_url) {
            continue;
        }

        $downloads[] = [
            'title'       => ! empty($download['title']) ? (string) $download['title'] : ($file_id > 0 ? (get_the_title($file_id) ?: __('Download document', 'inclusivefuture')) : inclusivefuture_get_resource_file_name($file_url)),
            'description' => ! empty($download['description']) ? (string) $download['description'] : '',
            'url'         => $file_url,
        ];
    }

    return $downloads;
}

/**
 * Normalise Carbon Fields file values saved as an attachment ID, URL, or file array.
 */
function inclusivefuture_get_resource_file_url($file): string
{
    if (is_array($file)) {
        $file = $file['url'] ?? $file['id'] ?? '';
    }

    if (is_numeric($file) && (int) $file > 0) {
        $url = wp_get_attachment_url((int) $file);

        return is_string($url) ? $url : '';
    }

    return is_string($file) ? esc_url_raw($file) : '';
}

function inclusivefuture_get_resource_file_name(string $url): string
{
    $path = wp_parse_url($url, PHP_URL_PATH);
    $name = is_string($path) ? wp_basename($path) : '';

    return '' !== $name ? urldecode($name) : __('Download document', 'inclusivefuture');
}

function inclusivefuture_get_resource_action(int $post_id): array
{
    if (inclusivefuture_is_resource_coming_soon($post_id)) {
        return [
            'type'  => 'notify',
            'label' => __('Notify me', 'inclusivefuture'),
            'url'   => '',
        ];
    }

    $file_id = (int) inclusivefuture_carbon_get_post_meta('if_resource_file', $post_id, 0);

    if ($file_id > 0) {
        $file_url = wp_get_attachment_url($file_id);

        if (is_string($file_url) && '' !== $file_url) {
            return [
                'type'  => 'link',
                'label' => __('Access →', 'inclusivefuture'),
                'url'   => $file_url,
            ];
        }
    }

    $external_url = inclusivefuture_carbon_get_post_meta('if_resource_external_url', $post_id, '');

    if (is_string($external_url) && '' !== $external_url) {
        return [
            'type'  => 'link',
            'label' => __('Access →', 'inclusivefuture'),
            'url'   => $external_url,
        ];
    }

    return [
        'type'  => 'link',
        'label' => __('Access →', 'inclusivefuture'),
        'url'   => add_query_arg(
            [
                'post_type' => inclusivefuture_resource_post_type(),
                'p'         => $post_id,
            ],
            home_url('/')
        ),
    ];
}

function inclusivefuture_resource_interest_feedback(): string
{
    $feedback = isset($_GET['resource_interest']) ? sanitize_key(wp_unslash($_GET['resource_interest'])) : '';

    return in_array($feedback, ['success', 'error'], true) ? $feedback : '';
}

function inclusivefuture_get_resource_interest_redirect(string $status): string
{
    $fallback = inclusivefuture_get_page_url(['resources', 'resource']);
    $redirect = wp_get_referer() ?: $fallback;

    if (isset($_POST['redirect_to'])) {
        $redirect = wp_validate_redirect(wp_unslash($_POST['redirect_to']), $redirect);
    }

    return add_query_arg(
        'resource_interest',
        $status,
        remove_query_arg('resource_interest', $redirect)
    );
}

function inclusivefuture_handle_resource_interest_submission(): void
{
    if (! isset($_POST['_wpnonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'inclusivefuture_resource_interest')) {
        wp_safe_redirect(inclusivefuture_get_resource_interest_redirect('error'));
        exit;
    }

    $resource_id = isset($_POST['resource_id']) ? absint(wp_unslash($_POST['resource_id'])) : 0;
    $email       = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';

    if (
        $resource_id <= 0 ||
        inclusivefuture_resource_post_type() !== get_post_type($resource_id) ||
        ! is_email($email)
    ) {
        wp_safe_redirect(inclusivefuture_get_resource_interest_redirect('error'));
        exit;
    }

    $interest_post = wp_insert_post(
        [
            'post_type'   => inclusivefuture_resource_interest_post_type(),
            'post_status' => 'publish',
            'post_title'  => sprintf(
                '%1$s — %2$s',
                $email,
                wp_strip_all_tags(get_the_title($resource_id))
            ),
        ],
        true
    );

    if (is_wp_error($interest_post) || ! $interest_post) {
        wp_safe_redirect(inclusivefuture_get_resource_interest_redirect('error'));
        exit;
    }

    update_post_meta($interest_post, '_if_interest_email', $email);
    update_post_meta($interest_post, '_if_interest_resource_id', $resource_id);
    update_post_meta($interest_post, '_if_interest_source', esc_url_raw(wp_get_referer() ?: ''));

    wp_safe_redirect(inclusivefuture_get_resource_interest_redirect('success'));
    exit;
}
add_action('admin_post_nopriv_inclusivefuture_resource_interest', 'inclusivefuture_handle_resource_interest_submission');
add_action('admin_post_inclusivefuture_resource_interest', 'inclusivefuture_handle_resource_interest_submission');
