<?php
/**
 * Gutenberg-first Programmes page migration.
 *
 * @package InclusiveFuture
 */

function inclusivefuture_programmes_editor_value(string $key, string $default = ''): string
{
    $page = get_page_by_path('programmes');
    $value = $page instanceof \WP_Post ? inclusivefuture_carbon_get_post_meta($key, $page->ID, '') : '';

    return is_string($value) && '' !== trim($value) ? trim($value) : $default;
}

function inclusivefuture_get_programmes_editor_blocks(): string
{
    $image = static fn (string $file): string => get_theme_file_uri('/assets/images/wocro/' . $file);
    $home_url = static fn (string $path): string => home_url('/' . trim($path, '/') . '/');

    $hero_eyebrow = inclusivefuture_programmes_editor_value('if_programmes_hero_eyebrow', 'Our Programmes');
    $hero_heading = inclusivefuture_programmes_editor_value('if_programmes_hero_heading', "Turning IFI's strategy into focused action");
    $hero_body = inclusivefuture_programmes_editor_value('if_programmes_hero_body', "IFI delivers its mission through a portfolio of programmes that generate evidence, shape narratives and strengthen collaboration around the rights of women, children and young people. Each programme responds to a defined set of ecosystem needs while applying IFI's shared strategic approach.");
    $hero_image = inclusivefuture_programmes_editor_value('if_programmes_hero_image', $image('Prog_Hero.jpg'));
    $hero_alt = inclusivefuture_programmes_editor_value('if_programmes_hero_image_alt', 'IFI programme team in a working session');
    $flagship_eyebrow = inclusivefuture_programmes_editor_value('if_programmes_flagship_eyebrow', 'Flagship Programme');
    $flagship_heading = inclusivefuture_programmes_editor_value('if_programmes_flagship_heading', "Women and Children's Rights Observatory (WoCRO)");
    $flagship_body = inclusivefuture_programmes_editor_value('if_programmes_flagship_body', "WoCRO is Inclusive Futures Initiative's flagship observatory programme. It monitors, maps and makes sense of the rights ecosystem, transforming fragmented information into accessible evidence and practical insight for decision-makers, practitioners and communities.");
    $observatory_image = inclusivefuture_programmes_editor_value('if_programmes_observatory_image', $image('25721111500_4a4cd94412_o.jpg'));
    $observatory_alt = inclusivefuture_programmes_editor_value('if_programmes_observatory_image_alt', 'Observatory team in discussion');
    $observatory_eyebrow = inclusivefuture_programmes_editor_value('if_programmes_observatory_eyebrow', 'About the Observatory');
    $observatory_heading = inclusivefuture_programmes_editor_value('if_programmes_observatory_heading', 'Understanding the ecosystem. Strengthening decision-making.');
    $observatory_body = inclusivefuture_programmes_editor_value('if_programmes_observatory_body', 'Effective action begins with a clear understanding of the systems we seek to change. WoCRO brings together research, data, policy developments, actors and emerging trends to build a more complete picture of the rights ecosystem. By making knowledge more visible, connected and accessible, the Observatory supports more informed decisions, stronger coordination and better outcomes for women, children and young people.');
    $observatory_second_body = inclusivefuture_programmes_editor_value('if_programmes_observatory_second_body', "WoCRO is a rights observatory. It monitors, maps and synthesises evidence from across the women's, children's and young people's rights ecosystem, making complex information more accessible to those working to strengthen policy, practice and collaboration.");
    $observatory_link_label = inclusivefuture_programmes_editor_value('if_programmes_observatory_link_label', 'Visit the Knowledge Hub');
    $observatory_link_url = inclusivefuture_programmes_editor_value('if_programmes_observatory_link_url', $home_url('resources'));
    $cta_heading = inclusivefuture_programmes_editor_value('if_programmes_cta_heading', 'Stay connected');
    $cta_body = inclusivefuture_programmes_editor_value('if_programmes_cta_body', "Whether you work in research, civil society, policy, media, philanthropy, technology and innovation, or development, there's a place for you in strengthening rights through evidence, narrative and collaboration.");
    $cta_label = inclusivefuture_programmes_editor_value('if_programmes_cta_label', 'Get in Touch');
    $cta_url = inclusivefuture_programmes_editor_value('if_programmes_cta_url', $home_url('contact'));

    return str_replace('\\n', "\n", sprintf(
        '<!-- wp:group {"align":"full","className":"ifi-programmes-editor__hero"} --><div class="wp-block-group alignfull ifi-programmes-editor__hero"><!-- wp:columns {"className":"wocro-container ifi-programmes-editor__hero-grid"} --><div class="wp-block-columns wocro-container ifi-programmes-editor__hero-grid"><!-- wp:column {"className":"ifi-programmes-editor__hero-copy"} --><div class="wp-block-column ifi-programmes-editor__hero-copy"><!-- wp:paragraph {"className":"ifi-programmes-editor__eyebrow"} --><p class="ifi-programmes-editor__eyebrow">%1$s</p><!-- /wp:paragraph --><!-- wp:heading {"level":1} --><h1 class="wp-block-heading">%2$s</h1><!-- /wp:heading --><!-- wp:paragraph --><p>%3$s</p><!-- /wp:paragraph --></div><!-- /wp:column --><!-- wp:column {"className":"ifi-programmes-editor__hero-media"} --><div class="wp-block-column ifi-programmes-editor__hero-media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} --><figure class="wp-block-image size-full"><img src="%4$s" alt="%5$s"/></figure><!-- /wp:image --></div><!-- /wp:column --></div><!-- /wp:columns --></div><!-- /wp:group -->\n\n<!-- wp:group {"align":"full","className":"ifi-programmes-editor__flagship"} --><div class="wp-block-group alignfull ifi-programmes-editor__flagship"><!-- wp:group {"className":"wocro-container"} --><div class="wp-block-group wocro-container"><!-- wp:paragraph {"className":"ifi-programmes-editor__eyebrow"} --><p class="ifi-programmes-editor__eyebrow">%6$s</p><!-- /wp:paragraph --><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">%7$s</h2><!-- /wp:heading --><!-- wp:paragraph --><p>%8$s</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->\n\n<!-- wp:group {"align":"full","className":"ifi-programmes-editor__observatory"} --><div class="wp-block-group alignfull ifi-programmes-editor__observatory"><!-- wp:columns {"className":"ifi-programmes-editor__observatory-grid"} --><div class="wp-block-columns ifi-programmes-editor__observatory-grid"><!-- wp:column {"className":"ifi-programmes-editor__observatory-media"} --><div class="wp-block-column ifi-programmes-editor__observatory-media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} --><figure class="wp-block-image size-full"><img src="%9$s" alt="%10$s"/></figure><!-- /wp:image --></div><!-- /wp:column --><!-- wp:column {"className":"ifi-programmes-editor__observatory-copy"} --><div class="wp-block-column ifi-programmes-editor__observatory-copy"><!-- wp:paragraph {"className":"ifi-programmes-editor__eyebrow"} --><p class="ifi-programmes-editor__eyebrow">%11$s</p><!-- /wp:paragraph --><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">%12$s</h2><!-- /wp:heading --><!-- wp:paragraph --><p>%13$s</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>%14$s</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"ifi-programmes-editor__text-link"} --><p class="ifi-programmes-editor__text-link"><a href="%15$s">%16$s →</a></p><!-- /wp:paragraph --></div><!-- /wp:column --></div><!-- /wp:columns --></div><!-- /wp:group -->\n\n<!-- wp:group {"align":"full","className":"ifi-programmes-editor__cta"} --><div class="wp-block-group alignfull ifi-programmes-editor__cta"><!-- wp:group {"className":"wocro-container"} --><div class="wp-block-group wocro-container"><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">%17$s</h2><!-- /wp:heading --><!-- wp:paragraph --><p>%18$s</p><!-- /wp:paragraph --><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="%19$s">%20$s</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:group --></div><!-- /wp:group -->',
        esc_html($hero_eyebrow), esc_html($hero_heading), esc_html($hero_body), esc_url($hero_image), esc_attr($hero_alt),
        esc_html($flagship_eyebrow), esc_html($flagship_heading), esc_html($flagship_body),
        esc_url($observatory_image), esc_attr($observatory_alt), esc_html($observatory_eyebrow), esc_html($observatory_heading), esc_html($observatory_body), esc_html($observatory_second_body), esc_url($observatory_link_url), esc_html($observatory_link_label),
        esc_html($cta_heading), esc_html($cta_body), esc_url($cta_url), esc_html($cta_label)
    ));
}

function inclusivefuture_migrate_programmes_to_editor(): void
{
    // Never alter content during an editor load or Gutenberg REST save.
    if (is_admin() || (defined('REST_REQUEST') && REST_REQUEST)) {
        return;
    }

    $page = get_page_by_path('programmes');

    if (! $page instanceof \WP_Post) {
        return;
    }

    if (get_post_meta($page->ID, '_inclusivefuture_programmes_editor_migrated', true)) {
        $content = (string) $page->post_content;
        $normalised_content = str_replace('\\n', "\n", $content);
        $normalised_content = preg_replace('/\s*<p>nn<\/p>\s*/', "\n\n", $normalised_content) ?: $normalised_content;

        if ($normalised_content !== $content) {
            wp_update_post([
                'ID'           => $page->ID,
                'post_content' => $normalised_content,
            ]);
        }

        return;
    }

    $existing_content = trim((string) $page->post_content);
    $content = inclusivefuture_get_programmes_editor_blocks();

    if ('' !== $existing_content) {
        $content .= "\n\n<!-- wp:group {\"align\":\"full\",\"className\":\"ifi-programmes-editor__custom-content\"} --><div class=\"wp-block-group alignfull ifi-programmes-editor__custom-content\">" . $existing_content . '</div><!-- /wp:group -->';
    }

    wp_update_post([
        'ID'           => $page->ID,
        'post_content' => $content,
    ]);

    update_post_meta($page->ID, '_inclusivefuture_programmes_editor_migrated', '1');
}
add_action('init', 'inclusivefuture_migrate_programmes_to_editor', 40);
