<?php
/**
 * Gutenberg-first About page migration.
 *
 * @package InclusiveFuture
 */

function inclusivefuture_about_editor_value(string $key, string $default = ''): string
{
    $page = get_page_by_path('about-us');
    $value = $page instanceof \WP_Post ? inclusivefuture_carbon_get_post_meta($key, $page->ID, '') : '';

    return is_scalar($value) && '' !== trim((string) $value) ? trim((string) $value) : $default;
}

function inclusivefuture_about_editor_image(string $key, string $fallback = ''): string
{
    $value = inclusivefuture_about_editor_value($key);

    if (ctype_digit($value)) {
        $attachment_url = wp_get_attachment_image_url((int) $value, 'full');

        if (is_string($attachment_url) && '' !== $attachment_url) {
            return $attachment_url;
        }
    }

    return '' !== $value ? $value : $fallback;
}

function inclusivefuture_about_editor_block(string $name, array $attributes, string $html): string
{
    $json = [] === $attributes ? '' : ' ' . wp_json_encode($attributes);

    return sprintf('<!-- wp:%1$s%2$s -->', $name, $json)
        . "\n" . $html . "\n"
        . sprintf('<!-- /wp:%1$s -->', $name);
}

function inclusivefuture_about_editor_group(string $class_name, string $content, bool $full_width = false): string
{
    $attributes = ['className' => $class_name];
    $classes = 'wp-block-group ' . $class_name;

    if ($full_width) {
        $attributes['align'] = 'full';
        $classes .= ' alignfull';
    }

    return inclusivefuture_about_editor_block('group', $attributes, '<div class="' . esc_attr($classes) . '">' . $content . '</div>');
}

function inclusivefuture_about_editor_column(string $class_name, string $content): string
{
    return inclusivefuture_about_editor_block('column', ['className' => $class_name], '<div class="wp-block-column ' . esc_attr($class_name) . '">' . $content . '</div>');
}

function inclusivefuture_about_editor_columns(string $class_name, array $columns): string
{
    return inclusivefuture_about_editor_block(
        'columns',
        ['className' => $class_name],
        '<div class="wp-block-columns ' . esc_attr($class_name) . '">' . implode("\n", $columns) . '</div>'
    );
}

function inclusivefuture_about_editor_paragraph(string $content, string $class_name = ''): string
{
    $attributes = '' === $class_name ? [] : ['className' => $class_name];
    $class = '' === $class_name ? '' : ' class="' . esc_attr($class_name) . '"';

    return inclusivefuture_about_editor_block('paragraph', $attributes, '<p' . $class . '>' . esc_html($content) . '</p>');
}

function inclusivefuture_about_editor_heading(string $content, int $level = 2): string
{
    $tag = 'h' . $level;

    return inclusivefuture_about_editor_block('heading', ['level' => $level], '<' . $tag . ' class="wp-block-heading">' . esc_html($content) . '</' . $tag . '>');
}

function inclusivefuture_about_editor_image_block(string $src, string $alt): string
{
    return inclusivefuture_about_editor_block(
        'image',
        ['sizeSlug' => 'full', 'linkDestination' => 'none'],
        '<figure class="wp-block-image size-full"><img src="' . esc_url($src) . '" alt="' . esc_attr($alt) . '"/></figure>'
    );
}

function inclusivefuture_about_editor_pillar_blocks(int $page_id): string
{
    $pillars = inclusivefuture_carbon_get_post_meta('if_about_pillars', $page_id, []);

    if (! is_array($pillars)) {
        return '';
    }

    $variants = ['ifi-about-editor__pillar--navy', 'ifi-about-editor__pillar--ivory', 'ifi-about-editor__pillar--coral', 'ifi-about-editor__pillar--navy'];
    $blocks = '';

    foreach ($pillars as $index => $pillar) {
        if (! is_array($pillar)) {
            continue;
        }

        $image = trim((string) ($pillar['image'] ?? ''));
        $heading = trim((string) ($pillar['heading'] ?? ''));
        $body = trim((string) ($pillar['body'] ?? ''));

        if ('' === $image && '' === $heading && '' === $body) {
            continue;
        }

        $number = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
        $copy = inclusivefuture_about_editor_paragraph($number, 'ifi-about-editor__pillar-number');
        $copy .= inclusivefuture_about_editor_paragraph((string) ($pillar['label'] ?? ''), 'ifi-about-editor__eyebrow');
        $copy .= inclusivefuture_about_editor_heading($heading, 3);
        $copy .= inclusivefuture_about_editor_paragraph((string) ($pillar['subtitle'] ?? ''), 'ifi-about-editor__pillar-subtitle');
        $copy .= inclusivefuture_about_editor_paragraph($body);

        if (! empty($pillar['includes_label']) || ! empty($pillar['includes_body'])) {
            $copy .= inclusivefuture_about_editor_block(
                'paragraph',
                ['className' => 'ifi-about-editor__pillar-includes'],
                '<p class="ifi-about-editor__pillar-includes"><strong>' . esc_html((string) ($pillar['includes_label'] ?? '')) . '</strong> ' . esc_html((string) ($pillar['includes_body'] ?? '')) . '</p>'
            );
        }

        $blocks .= inclusivefuture_about_editor_columns(
            'ifi-about-editor__pillar ' . $variants[$index % count($variants)],
            [
                inclusivefuture_about_editor_column(
                    'ifi-about-editor__pillar-media',
                    inclusivefuture_about_editor_image_block($image, (string) ($pillar['image_alt'] ?? ''))
                ),
                inclusivefuture_about_editor_column('ifi-about-editor__pillar-copy', $copy),
            ]
        );
    }

    return $blocks;
}

function inclusivefuture_get_about_editor_blocks(): string
{
    $page = get_page_by_path('about-us');
    $page_id = $page instanceof \WP_Post ? $page->ID : 0;
    $image = static fn (string $file): string => get_theme_file_uri('/assets/images/wocro/' . $file);
    $home_url = static fn (string $path): string => home_url('/' . trim($path, '/') . '/');

    $hero = inclusivefuture_about_editor_group(
        'ifi-about-editor__hero',
        inclusivefuture_about_editor_group(
            'wocro-container ifi-about-editor__hero-inner',
            inclusivefuture_about_editor_paragraph(inclusivefuture_about_editor_value('if_about_hero_eyebrow', 'About Inclusive Futures Africa'), 'ifi-about-editor__eyebrow')
            . inclusivefuture_about_editor_heading(inclusivefuture_about_editor_value('if_about_hero_heading', 'Strengthening systems for the rights of women, children and young people'), 1)
        ),
        true
    );
    $hero = str_replace(
        'class="wp-block-group ifi-about-editor__hero alignfull"',
        'class="wp-block-group ifi-about-editor__hero alignfull" style="--ifi-about-hero-image:url(' . esc_url(inclusivefuture_about_editor_image('if_about_hero_image', $image('img_women_group.jpeg'))) . ')"',
        $hero
    );

    $who = inclusivefuture_about_editor_columns(
        'ifi-about-editor__who',
        [
            inclusivefuture_about_editor_column(
                'ifi-about-editor__who-media',
                inclusivefuture_about_editor_image_block(
                    inclusivefuture_about_editor_image('if_about_who_image', $image('img_girl_leaves.jpeg')),
                    inclusivefuture_about_editor_value('if_about_who_image_alt', 'Girl wearing a gele and smiling')
                )
            ),
            inclusivefuture_about_editor_column(
                'ifi-about-editor__who-copy',
                inclusivefuture_about_editor_paragraph(inclusivefuture_about_editor_value('if_about_who_eyebrow', 'Who We Are'), 'ifi-about-editor__eyebrow')
                . inclusivefuture_about_editor_paragraph(inclusivefuture_about_editor_value('if_about_who_body', "Inclusive Futures Initiative (IFI) strengthens evidence generation, narrative framing, and ecosystem collaboration across Africa's women, children and young people's rights ecosystem."))
            ),
        ]
    );

    $vision = inclusivefuture_about_editor_group(
        'ifi-about-editor__vision',
        inclusivefuture_about_editor_group(
            'wocro-container',
            inclusivefuture_about_editor_heading(inclusivefuture_about_editor_value('if_about_vision_mission_heading', 'Vision & Mission'))
            . inclusivefuture_about_editor_columns(
                'ifi-about-editor__vision-grid',
                [
                    inclusivefuture_about_editor_column(
                        'ifi-about-editor__vision-card ifi-about-editor__vision-card--dark',
                        inclusivefuture_about_editor_paragraph(inclusivefuture_about_editor_value('if_about_vision_label', 'Vision'), 'ifi-about-editor__eyebrow')
                        . inclusivefuture_about_editor_paragraph(inclusivefuture_about_editor_value('if_about_vision_body', 'An Africa where decisions affecting women, children and young people are shaped by evidence, shared learning and coordinated action grounded in lived realities.'))
                    ),
                    inclusivefuture_about_editor_column(
                        'ifi-about-editor__vision-card ifi-about-editor__vision-card--light',
                        inclusivefuture_about_editor_paragraph(inclusivefuture_about_editor_value('if_about_mission_label', 'Mission'), 'ifi-about-editor__eyebrow')
                        . inclusivefuture_about_editor_paragraph(inclusivefuture_about_editor_value('if_about_mission_body', 'To strengthen systems that advance the rights of women, children and young people by generating and translating evidence, shaping narratives, and enabling collaboration for long-term accountability.'))
                    ),
                ]
            )
        ),
        true
    );

    $delivery = inclusivefuture_about_editor_group(
        'ifi-about-editor__delivery',
        inclusivefuture_about_editor_group(
            'wocro-container ifi-about-editor__delivery-inner',
            inclusivefuture_about_editor_paragraph(inclusivefuture_about_editor_value('if_about_delivery_eyebrow', 'How We Deliver Our Mission'), 'ifi-about-editor__eyebrow')
            . inclusivefuture_about_editor_paragraph(inclusivefuture_about_editor_value('if_about_delivery_body', 'Inclusive Futures Initiative delivers its mission through a portfolio of programmes. Across every programme, we apply the same strategic approach: Evidence & Insight, Narrative Change and Ecosystem Collaboration, enabled by Technology and Digital Innovation.'))
        ),
        true
    );

    $approach = inclusivefuture_about_editor_group(
        'ifi-about-editor__approach',
        inclusivefuture_about_editor_group(
            'wocro-container',
            inclusivefuture_about_editor_paragraph(inclusivefuture_about_editor_value('if_about_approach_eyebrow', 'Our Approach'), 'ifi-about-editor__eyebrow')
            . inclusivefuture_about_editor_heading(inclusivefuture_about_editor_value('if_about_approach_heading', 'Strategic Pillars'))
            . inclusivefuture_about_editor_paragraph(inclusivefuture_about_editor_value('if_about_approach_body', 'Across every IFI programme, our strategic pillars work together to deliver our mission, from generating evidence and insight to driving narrative change and strengthening ecosystem collaboration.'), 'ifi-about-editor__approach-intro')
            . inclusivefuture_about_editor_pillar_blocks($page_id)
        ),
        true
    );

    $quote = inclusivefuture_about_editor_group(
        'ifi-about-editor__quote',
        inclusivefuture_about_editor_group(
            'wocro-container',
            inclusivefuture_about_editor_paragraph(inclusivefuture_about_editor_value('if_about_quote', 'Evidence. Narrative. Collaboration. These pillars work in sequence and in relationship, creating the conditions for stronger systems and more coordinated action.'))
        ),
        true
    );

    $where = inclusivefuture_about_editor_columns(
        'ifi-about-editor__where',
        [
            inclusivefuture_about_editor_column(
                'ifi-about-editor__where-media',
                inclusivefuture_about_editor_image_block(
                    inclusivefuture_about_editor_image('if_about_where_image', $image('img_baby.jpeg')),
                    inclusivefuture_about_editor_value('if_about_where_image_alt', 'Children in Nigeria')
                )
                . inclusivefuture_about_editor_paragraph(inclusivefuture_about_editor_value('if_about_where_tag', 'Nigeria - Starting point'), 'ifi-about-editor__where-tag')
            ),
            inclusivefuture_about_editor_column(
                'ifi-about-editor__where-copy',
                inclusivefuture_about_editor_paragraph(inclusivefuture_about_editor_value('if_about_where_eyebrow', 'Where We Work'), 'ifi-about-editor__eyebrow')
                . inclusivefuture_about_editor_heading(inclusivefuture_about_editor_value('if_about_where_heading', 'Starting in Nigeria'))
                . inclusivefuture_about_editor_paragraph(inclusivefuture_about_editor_value('if_about_where_body', "Nigeria's scale and complexity provide a strong foundation for developing models and learning that can support broader regional collaboration over time."))
            ),
        ]
    );

    $primary_url = inclusivefuture_about_editor_value('if_about_cta_primary_url', $home_url('contact'));
    $secondary_url = inclusivefuture_about_editor_value('if_about_cta_secondary_url', $home_url('contact'));
    $buttons = inclusivefuture_about_editor_block(
        'buttons',
        ['layout' => ['type' => 'flex', 'justifyContent' => 'center']],
        '<div class="wp-block-buttons">'
        . inclusivefuture_about_editor_block('button', [], '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url($primary_url) . '">' . esc_html(inclusivefuture_about_editor_value('if_about_cta_primary_label', 'Get in Touch')) . '</a></div>')
        . inclusivefuture_about_editor_block('button', ['className' => 'is-style-outline'], '<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="' . esc_url($secondary_url) . '">' . esc_html(inclusivefuture_about_editor_value('if_about_cta_secondary_label', 'Stay Informed')) . '</a></div>')
        . '</div>'
    );
    $cta = inclusivefuture_about_editor_group(
        'ifi-about-editor__cta',
        inclusivefuture_about_editor_group(
            'wocro-container',
            inclusivefuture_about_editor_heading(inclusivefuture_about_editor_value('if_about_cta_heading', 'Stay connected'))
            . inclusivefuture_about_editor_paragraph(inclusivefuture_about_editor_value('if_about_cta_body', "Whether you work in research, advocacy, policy, media, or funding, there's a place for you in this work."))
            . $buttons
        ),
        true
    );

    return implode("\n\n", [$hero, $who, $vision, $delivery, $approach, $quote, $where, $cta]);
}

function inclusivefuture_migrate_about_to_editor(): void
{
    // Never alter content during an editor load or Gutenberg REST save.
    if (is_admin() || (defined('REST_REQUEST') && REST_REQUEST)) {
        return;
    }

    $page = get_page_by_path('about-us');

    if (! $page instanceof \WP_Post || get_post_meta($page->ID, '_inclusivefuture_about_editor_migrated', true)) {
        return;
    }

    $content = inclusivefuture_get_about_editor_blocks();

    wp_update_post([
        'ID'           => $page->ID,
        'post_content' => $content,
    ]);

    update_post_meta($page->ID, '_inclusivefuture_about_editor_migrated', '1');
}
add_action('init', 'inclusivefuture_migrate_about_to_editor', 40);

/**
 * Removes the legacy page blocks appended by the first editor migration.
 */
function inclusivefuture_cleanup_legacy_about_content(): void
{
    if (is_admin() || (defined('REST_REQUEST') && REST_REQUEST)) {
        return;
    }

    $page = get_page_by_path('about-us');

    if (! $page instanceof \WP_Post || get_post_meta($page->ID, '_inclusivefuture_about_editor_cleanup_v2', true)) {
        return;
    }

    $blocks = parse_blocks((string) $page->post_content);
    $filtered_blocks = array_values(array_filter($blocks, static function (array $block): bool {
        $class_name = (string) ($block['attrs']['className'] ?? '');

        return ! str_contains($class_name, 'ifi-about-editor__custom-content');
    }));

    if (count($filtered_blocks) !== count($blocks)) {
        wp_update_post([
            'ID'           => $page->ID,
            'post_content' => serialize_blocks($filtered_blocks),
        ]);
    }

    update_post_meta($page->ID, '_inclusivefuture_about_editor_cleanup_v2', '1');
}
add_action('init', 'inclusivefuture_cleanup_legacy_about_content', 41);
