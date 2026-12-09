<?php
/**
 * Carbon Fields bootstrapping.
 *
 * @package InclusiveFuture
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

if (! defined('ABSPATH')) {
    exit;
}

function inclusivefuture_boot_carbon_fields(): void
{
    if (class_exists('\Carbon_Fields\Carbon_Fields')) {
        \Carbon_Fields\Carbon_Fields::boot();
    }
}
add_action('after_setup_theme', 'inclusivefuture_boot_carbon_fields');

function inclusivefuture_register_carbon_fields(): void
{
    if (! class_exists(Container::class) || ! class_exists(Field::class)) {
        return;
    }

    $inclusivefuture_programmes_page = get_page_by_path('programmes');
    $inclusivefuture_about_page      = get_page_by_path('about-us');
    $inclusivefuture_resources_page  = get_page_by_path('resources');
    $inclusivefuture_home_page_id    = (int) get_option('page_on_front');

    Container::make('theme_options', __('Theme Options', 'inclusivefuture'))
        ->set_page_parent('themes.php')
        ->add_fields(
            [
                Field::make('image', 'if_site_logo_default', __('Logo (Default)', 'inclusivefuture'))
                    ->set_value_type('id')
                    ->set_help_text(__('Used on light backgrounds.', 'inclusivefuture')),
                Field::make('image', 'if_site_logo_dark', __('Logo (Dark Mode)', 'inclusivefuture'))
                    ->set_value_type('id')
                    ->set_help_text(__('Used on dark backgrounds or dark header states.', 'inclusivefuture')),
                Field::make('text', 'if_site_cta_label', __('Header CTA Label', 'inclusivefuture')),
                Field::make('text', 'if_site_cta_url', __('Header CTA URL', 'inclusivefuture')),
                Field::make('text', 'if_social_facebook', __('Facebook URL', 'inclusivefuture'))
                    ->set_attribute('type', 'url')
                    ->set_attribute('placeholder', 'https://facebook.com/your-page'),
                Field::make('text', 'if_social_instagram', __('Instagram URL', 'inclusivefuture'))
                    ->set_attribute('type', 'url')
                    ->set_attribute('placeholder', 'https://instagram.com/your-profile'),
                Field::make('text', 'if_social_x', __('X / Twitter URL', 'inclusivefuture'))
                    ->set_attribute('type', 'url')
                    ->set_attribute('placeholder', 'https://x.com/your-profile'),
                Field::make('text', 'if_social_linkedin', __('LinkedIn URL', 'inclusivefuture'))
                    ->set_attribute('type', 'url')
                    ->set_attribute('placeholder', 'https://linkedin.com/company/your-company'),
                Field::make('text', 'if_social_youtube', __('YouTube URL', 'inclusivefuture'))
                    ->set_attribute('type', 'url')
                    ->set_attribute('placeholder', 'https://youtube.com/@your-channel'),
                Field::make('text', 'if_social_tiktok', __('TikTok URL', 'inclusivefuture'))
                    ->set_attribute('type', 'url')
                    ->set_attribute('placeholder', 'https://tiktok.com/@your-profile'),
                Field::make('text', 'if_social_whatsapp', __('WhatsApp URL', 'inclusivefuture'))
                    ->set_attribute('type', 'url')
                    ->set_attribute('placeholder', 'https://wa.me/2340000000000'),
            ]
        );

    if ($inclusivefuture_home_page_id > 0) {
        Container::make('post_meta', __('Home Page Fields', 'inclusivefuture'))
            ->where('post_id', '=', (string) $inclusivefuture_home_page_id)
            ->add_fields(
                [
                    Field::make('image', 'if_home_hero_image', __('Hero Background Image', 'inclusivefuture'))
                        ->set_value_type('url'),
                    Field::make('text', 'if_home_hero_line_one', __('Hero Line One', 'inclusivefuture')),
                    Field::make('text', 'if_home_hero_line_one_emphasis', __('Hero Line One Emphasis', 'inclusivefuture')),
                    Field::make('text', 'if_home_hero_line_two_emphasis', __('Hero Line Two Emphasis', 'inclusivefuture')),
                    Field::make('text', 'if_home_hero_line_two', __('Hero Line Two', 'inclusivefuture')),
                    Field::make('text', 'if_home_hero_line_two_accent', __('Hero Line Two Accent', 'inclusivefuture')),
                    Field::make('textarea', 'if_home_hero_body', __('Hero Description', 'inclusivefuture'))
                        ->set_rows(4),
                    Field::make('text', 'if_home_hero_button_label', __('Hero Button Label', 'inclusivefuture')),
                    Field::make('text', 'if_home_hero_button_url', __('Hero Button URL', 'inclusivefuture'))
                        ->set_attribute('type', 'url'),
                    Field::make('text', 'if_home_insights_heading', __('Featured Insights Heading', 'inclusivefuture')),
                    Field::make('textarea', 'if_home_insights_body', __('Featured Insights Description', 'inclusivefuture'))
                        ->set_rows(3),
                    Field::make('text', 'if_home_approach_eyebrow', __('Approach Eyebrow', 'inclusivefuture')),
                    Field::make('text', 'if_home_approach_heading', __('Approach Heading', 'inclusivefuture')),
                    Field::make('textarea', 'if_home_approach_body', __('Approach Description', 'inclusivefuture'))
                        ->set_rows(3),
                    Field::make('complex', 'if_home_pillars', __('Approach Cards', 'inclusivefuture'))
                        ->set_layout('tabbed-horizontal')
                        ->add_fields(
                            [
                                Field::make('image', 'image', __('Image', 'inclusivefuture'))
                                    ->set_value_type('url'),
                                Field::make('text', 'image_alt', __('Image Alt Text', 'inclusivefuture')),
                                Field::make('text', 'label', __('Label', 'inclusivefuture')),
                                Field::make('text', 'heading', __('Heading', 'inclusivefuture')),
                                Field::make('textarea', 'body', __('Description', 'inclusivefuture'))
                                    ->set_rows(3),
                                Field::make('text', 'link_label', __('Link Label', 'inclusivefuture')),
                                Field::make('text', 'link_url', __('Link URL', 'inclusivefuture'))
                                    ->set_attribute('type', 'url'),
                            ]
                        )
                        ->set_help_text(__('Add cards in the order they should appear on the homepage.', 'inclusivefuture')),
                    Field::make('text', 'if_home_programmes_eyebrow', __('Programmes Eyebrow', 'inclusivefuture')),
                    Field::make('text', 'if_home_programmes_heading', __('Programmes Heading', 'inclusivefuture')),
                    Field::make('textarea', 'if_home_programmes_body', __('Programmes Description', 'inclusivefuture'))
                        ->set_rows(4),
                    Field::make('image', 'if_home_programme_image', __('Flagship Programme Image', 'inclusivefuture'))
                        ->set_value_type('url'),
                    Field::make('text', 'if_home_programme_label', __('Flagship Programme Label', 'inclusivefuture')),
                    Field::make('text', 'if_home_programme_heading', __('Flagship Programme Heading', 'inclusivefuture')),
                    Field::make('textarea', 'if_home_programme_body', __('Flagship Programme Description', 'inclusivefuture'))
                        ->set_rows(4),
                    Field::make('text', 'if_home_programme_link_label', __('Flagship Programme Link Label', 'inclusivefuture')),
                    Field::make('text', 'if_home_programme_link_url', __('Flagship Programme Link URL', 'inclusivefuture'))
                        ->set_attribute('type', 'url'),
                    Field::make('image', 'if_home_cta_image', __('CTA Background Image', 'inclusivefuture'))
                        ->set_value_type('url'),
                    Field::make('text', 'if_home_cta_heading', __('CTA Heading', 'inclusivefuture')),
                    Field::make('textarea', 'if_home_cta_body', __('CTA Description', 'inclusivefuture'))
                        ->set_rows(3),
                    Field::make('text', 'if_home_cta_primary_label', __('Primary CTA Label', 'inclusivefuture')),
                    Field::make('text', 'if_home_cta_primary_url', __('Primary CTA URL', 'inclusivefuture'))
                        ->set_attribute('type', 'url'),
                    Field::make('text', 'if_home_cta_secondary_label', __('Secondary CTA Label', 'inclusivefuture')),
                    Field::make('text', 'if_home_cta_secondary_url', __('Secondary CTA URL', 'inclusivefuture'))
                        ->set_attribute('type', 'url'),
                ]
            );
    }

    if (
        $inclusivefuture_about_page instanceof \WP_Post
        && ! has_blocks((string) $inclusivefuture_about_page->post_content)
    ) {
        Container::make('post_meta', __('About Us Page Fields', 'inclusivefuture'))
            ->where('post_id', '=', (string) $inclusivefuture_about_page->ID)
            ->add_fields(
                [
                    Field::make('text', 'if_about_hero_eyebrow', __('Hero Eyebrow', 'inclusivefuture')),
                    Field::make('text', 'if_about_hero_heading', __('Hero Heading', 'inclusivefuture')),
                    Field::make('image', 'if_about_hero_image', __('Hero Background Image', 'inclusivefuture'))
                        ->set_value_type('url'),
                    Field::make('text', 'if_about_hero_watermark', __('Hero Watermark', 'inclusivefuture')),
                    Field::make('image', 'if_about_who_image', __('Who We Are Image', 'inclusivefuture'))
                        ->set_value_type('url'),
                    Field::make('text', 'if_about_who_image_alt', __('Who We Are Image Alt Text', 'inclusivefuture')),
                    Field::make('text', 'if_about_who_eyebrow', __('Who We Are Eyebrow', 'inclusivefuture')),
                    Field::make('textarea', 'if_about_who_body', __('Who We Are Description', 'inclusivefuture'))
                        ->set_rows(5),
                    Field::make('text', 'if_about_vision_mission_heading', __('Vision and Mission Heading', 'inclusivefuture')),
                    Field::make('text', 'if_about_vision_label', __('Vision Label', 'inclusivefuture')),
                    Field::make('textarea', 'if_about_vision_body', __('Vision Description', 'inclusivefuture'))
                        ->set_rows(4),
                    Field::make('text', 'if_about_mission_label', __('Mission Label', 'inclusivefuture')),
                    Field::make('textarea', 'if_about_mission_body', __('Mission Description', 'inclusivefuture'))
                        ->set_rows(4),
                    Field::make('text', 'if_about_delivery_eyebrow', __('Delivery Eyebrow', 'inclusivefuture')),
                    Field::make('textarea', 'if_about_delivery_body', __('Delivery Description', 'inclusivefuture'))
                        ->set_rows(4),
                    Field::make('text', 'if_about_approach_eyebrow', __('Approach Eyebrow', 'inclusivefuture')),
                    Field::make('text', 'if_about_approach_heading', __('Approach Heading', 'inclusivefuture')),
                    Field::make('textarea', 'if_about_approach_body', __('Approach Description', 'inclusivefuture'))
                        ->set_rows(4),
                    Field::make('complex', 'if_about_pillars', __('Strategic Pillars', 'inclusivefuture'))
                        ->set_layout('tabbed-horizontal')
                        ->add_fields(
                            [
                                Field::make('image', 'image', __('Image', 'inclusivefuture'))
                                    ->set_value_type('url'),
                                Field::make('text', 'image_alt', __('Image Alt Text', 'inclusivefuture')),
                                Field::make('text', 'label', __('Pillar Label', 'inclusivefuture')),
                                Field::make('text', 'heading', __('Pillar Heading', 'inclusivefuture')),
                                Field::make('text', 'subtitle', __('Pillar Subtitle', 'inclusivefuture')),
                                Field::make('textarea', 'body', __('Pillar Description', 'inclusivefuture'))
                                    ->set_rows(4),
                                Field::make('text', 'includes_label', __('Supporting Label', 'inclusivefuture')),
                                Field::make('textarea', 'includes_body', __('Supporting Description', 'inclusivefuture'))
                                    ->set_rows(3),
                            ]
                        )
                        ->set_help_text(__('Add the strategic pillars in the order they should appear on the page.', 'inclusivefuture')),
                    Field::make('textarea', 'if_about_quote', __('Quote Band Text', 'inclusivefuture'))
                        ->set_rows(3),
                    Field::make('image', 'if_about_where_image', __('Where We Work Image', 'inclusivefuture'))
                        ->set_value_type('url'),
                    Field::make('text', 'if_about_where_image_alt', __('Where We Work Image Alt Text', 'inclusivefuture')),
                    Field::make('text', 'if_about_where_tag', __('Where We Work Image Tag', 'inclusivefuture')),
                    Field::make('text', 'if_about_where_eyebrow', __('Where We Work Eyebrow', 'inclusivefuture')),
                    Field::make('text', 'if_about_where_heading', __('Where We Work Heading', 'inclusivefuture')),
                    Field::make('textarea', 'if_about_where_body', __('Where We Work Description', 'inclusivefuture'))
                        ->set_rows(4),
                    Field::make('text', 'if_about_cta_heading', __('CTA Heading', 'inclusivefuture')),
                    Field::make('textarea', 'if_about_cta_body', __('CTA Description', 'inclusivefuture'))
                        ->set_rows(3),
                    Field::make('text', 'if_about_cta_primary_label', __('Primary CTA Label', 'inclusivefuture')),
                    Field::make('text', 'if_about_cta_primary_url', __('Primary CTA URL', 'inclusivefuture'))
                        ->set_attribute('type', 'url'),
                    Field::make('text', 'if_about_cta_secondary_label', __('Secondary CTA Label', 'inclusivefuture')),
                    Field::make('text', 'if_about_cta_secondary_url', __('Secondary CTA URL', 'inclusivefuture'))
                        ->set_attribute('type', 'url'),
                ]
            );
    }

    if ($inclusivefuture_resources_page instanceof \WP_Post) {
        Container::make('post_meta', __('Knowledge Hub Page Fields', 'inclusivefuture'))
            ->where('post_id', '=', (string) $inclusivefuture_resources_page->ID)
            ->add_fields(
                [
                    Field::make('image', 'if_resources_hero_image', __('Hero Background Image', 'inclusivefuture'))
                        ->set_value_type('url'),
                    Field::make('text', 'if_resources_hero_eyebrow', __('Hero Eyebrow', 'inclusivefuture')),
                    Field::make('text', 'if_resources_hero_heading', __('Hero Heading', 'inclusivefuture')),
                    Field::make('text', 'if_resources_hero_kicker', __('Hero Kicker', 'inclusivefuture')),
                    Field::make('textarea', 'if_resources_hero_body', __('Hero Description', 'inclusivefuture'))
                        ->set_rows(4),
                ]
            );
    }

    Container::make('post_meta', __('Contact Form Settings', 'inclusivefuture'))
        ->where('post_type', '=', 'page')
        ->where('post_template', '=', 'page-contact.php')
        ->add_fields(
            [
                Field::make('text', 'if_contact_form_shortcode', __('Contact Form 7 Shortcode', 'inclusivefuture'))
                    ->set_help_text(__('Paste the specific Contact Form 7 shortcode to display on this page. No form will be shown until a shortcode is provided.', 'inclusivefuture')),
                Field::make('textarea', 'if_contact_address', __('Address', 'inclusivefuture'))
                    ->set_attribute('placeholder', "Inclusive Futures Initiative\n123 Example Street\nLagos, Nigeria"),
                Field::make('text', 'if_contact_primary_email', __('Primary Email', 'inclusivefuture'))
                    ->set_attribute('placeholder', 'hello@example.org'),
                Field::make('text', 'if_contact_secondary_email', __('Secondary Email', 'inclusivefuture'))
                    ->set_attribute('placeholder', 'info@example.org'),
                Field::make('text', 'if_contact_phone', __('Phone', 'inclusivefuture'))
                    ->set_attribute('placeholder', '+234 800 000 0000'),
                Field::make('textarea', 'if_contact_map_embed_code', __('Google Maps Embed Code', 'inclusivefuture'))
                    ->set_rows(5)
                    ->set_help_text(__('Optional. In Google Maps, select Share, then Embed a map, and paste the copied iframe code here. When empty, the map is generated from the address above.', 'inclusivefuture')),
            ]
        );

    Container::make('post_meta', __('Resource Settings', 'inclusivefuture'))
        ->where('post_type', '=', 'wocro_resource')
        ->add_fields(
            [
                Field::make('date', 'if_resource_publication_date', __('Publication Date', 'inclusivefuture'))
                    ->set_storage_format('Y-m-d'),
                Field::make('select', 'if_resource_availability', __('Availability', 'inclusivefuture'))
                    ->set_options(
                        [
                            'available'    => __('Available', 'inclusivefuture'),
                            'coming_soon'  => __('Coming Soon', 'inclusivefuture'),
                        ]
                    )
                    ->set_default_value('available'),
                Field::make('text', 'if_resource_external_url', __('External URL', 'inclusivefuture')),
                Field::make('file', 'if_resource_file', __('Primary Download File', 'inclusivefuture'))
                    ->set_value_type('id'),
                Field::make('complex', 'if_resource_downloads', __('Additional Downloads', 'inclusivefuture'))
                    ->set_layout('tabbed-horizontal')
                    ->add_fields(
                        [
                            Field::make('text', 'title', __('Document Title', 'inclusivefuture')),
                            Field::make('textarea', 'description', __('Document Description', 'inclusivefuture'))
                                ->set_rows(2),
                            Field::make('file', 'file', __('File', 'inclusivefuture'))
                                ->set_value_type('id'),
                        ]
                    )
                    ->set_help_text(__('Add supporting reports, datasets, or related documents.', 'inclusivefuture')),
                Field::make('textarea', 'if_resource_embed_code', __('Embed Code', 'inclusivefuture'))
                    ->set_rows(8)
                    ->set_help_text(__('Paste an iframe embed for an interactive resource, dashboard, or visualisation.', 'inclusivefuture')),
                Field::make('text', 'if_resource_embed_heading', __('Interactive Section Title', 'inclusivefuture'))
                    ->set_default_value(__('Explore the data', 'inclusivefuture'))
                    ->set_help_text(__('Optional title displayed above the interactive embed.', 'inclusivefuture')),
                Field::make('textarea', 'if_resource_embed_description', __('Interactive Section Description', 'inclusivefuture'))
                    ->set_rows(3)
                    ->set_help_text(__('Optional supporting text displayed between the title and interactive embed.', 'inclusivefuture')),
                Field::make('text', 'if_resource_theme_image', __('Theme Image Filename', 'inclusivefuture'))
                    ->set_help_text(__('Optional fallback image filename from assets/images/wocro/.', 'inclusivefuture')),
                Field::make('checkbox', 'if_resource_featured_latest', __('Show in "Latest from WoCRO"', 'inclusivefuture')),
                Field::make('checkbox', 'if_resource_featured_insight', __('Show in "Featured Insights"', 'inclusivefuture'))
                    ->set_help_text(__('Featured Insights are selected Resources shown on the homepage and Knowledge Hub.', 'inclusivefuture')),
            ]
        );

    Container::make('term_meta', __('Collection Settings', 'inclusivefuture'))
        ->where('term_taxonomy', '=', 'resource_collection')
        ->add_fields(
            [
                Field::make('text', 'if_collection_sort_order', __('Sort Order', 'inclusivefuture'))
                    ->set_attribute('type', 'number')
                    ->set_default_value('0'),
            ]
        );
}
add_action('carbon_fields_register_fields', 'inclusivefuture_register_carbon_fields');

/**
 * Seed page-specific fields with the existing theme content without replacing
 * values that editors have already saved.
 */
function inclusivefuture_seed_page_fields(): void
{
    if (! function_exists('carbon_set_post_meta') || get_option('inclusivefuture_page_fields_seeded_v2')) {
        return;
    }

    $image = static function (string $filename): string {
        return get_template_directory_uri() . '/assets/images/wocro/' . $filename;
    };
    $home_url = static function (string $path): string {
        return home_url('/' . trim($path, '/') . '/');
    };
    $home_page_id = (int) get_option('page_on_front');
    $pages = [
        $home_page_id => [
            'if_home_hero_image' => $image('img_women_sitting.jpeg'),
            'if_home_hero_line_one' => 'Strengthening the rights of',
            'if_home_hero_line_one_emphasis' => 'women,',
            'if_home_hero_line_two_emphasis' => 'children',
            'if_home_hero_line_two' => 'and',
            'if_home_hero_line_two_accent' => 'young people',
            'if_home_hero_body' => 'Inclusive Futures Initiative (IFI) strengthens the rights of women, children and young people across Africa by generating evidence, shaping narratives and fostering ecosystem collaboration that informs policy, practice and collective action.',
            'if_home_hero_button_label' => 'Explore Our Work',
            'if_home_hero_button_url' => $home_url('programmes'),
            'if_home_insights_heading' => 'Featured Insights',
            'if_home_insights_body' => "Explore research, analysis and interactive resources generated through IFI's programmes.",
            'if_home_approach_eyebrow' => 'Our Approach',
            'if_home_approach_heading' => 'Three pillars, one mission',
            'if_home_approach_body' => 'Our strategic pillars work in sequence - evidence informs narrative, narrative enables collaboration, and collaboration amplifies impact.',
            'if_home_pillars' => [
                ['image' => $image('img_data_woman.jpeg'), 'image_alt' => 'Evidence and data', 'label' => 'Evidence & Insight', 'heading' => 'Creating the foundation for shared understanding', 'body' => 'Generating and translating evidence that enables shared understanding and stronger decision-making.', 'link_label' => 'Read More', 'link_url' => $home_url('about-us') . '#evidence'],
                ['image' => $image('img_speaking.jpeg'), 'image_alt' => 'Narrative and voice', 'label' => 'Narrative Change', 'heading' => 'Translating insight into influence', 'body' => 'Shaping rights-centred narratives that strengthen public understanding and influence policy conversations.', 'link_label' => 'Read More', 'link_url' => $home_url('about-us') . '#narrative'],
                ['image' => $image('img_women_group.jpeg'), 'image_alt' => 'Ecosystem collaboration', 'label' => 'Ecosystem Collaboration', 'heading' => 'Aligning collective action', 'body' => 'Strengthening collaboration across the ecosystem to enable shared learning, coordinated action and greater collective impact.', 'link_label' => 'Read More', 'link_url' => $home_url('about-us') . '#coordination'],
            ],
            'if_home_programmes_eyebrow' => 'Our Programmes',
            'if_home_programmes_heading' => 'How we deliver our mission',
            'if_home_programmes_body' => "Inclusive Futures Initiative delivers its mission through a portfolio of programmes. Each programme applies IFI's shared strategic approach - Evidence & Insight, Narrative Change and Ecosystem Collaboration - to advance rights-informed systems change.",
            'if_home_programme_image' => $image('ufoma-ojo-FYq7zbi7iRE-unsplash.jpg'),
            'if_home_programme_label' => 'Flagship Programme',
            'if_home_programme_heading' => "Women and Children's Rights Observatory (WoCRO)",
            'if_home_programme_body' => "The Women and Children's Rights Observatory (WoCRO) is IFI's flagship observatory programme monitoring the women's, children's and young people's rights ecosystem through research, ecosystem intelligence and collaborative learning.",
            'if_home_programme_link_label' => 'Explore WoCRO',
            'if_home_programme_link_url' => $home_url('programmes'),
            'if_home_cta_image' => $image('AdobeStock_2027292304.jpeg'),
            'if_home_cta_heading' => 'Stay connected',
            'if_home_cta_body' => "Whether you work in research, civil society, policy, media, philanthropy, technology and innovation, or development, there's a place for you in strengthening rights through evidence, narrative and collaboration.",
            'if_home_cta_primary_label' => 'Get in Touch',
            'if_home_cta_primary_url' => $home_url('contact'),
            'if_home_cta_secondary_label' => 'Stay Informed',
            'if_home_cta_secondary_url' => $home_url('contact'),
        ],
    ];

    $about_page = get_page_by_path('about-us');
    if ($about_page instanceof \WP_Post) {
        $pages[(int) $about_page->ID] = [
            'if_about_hero_eyebrow' => 'About Inclusive Futures Africa',
            'if_about_hero_heading' => 'Strengthening systems for the rights of women, children and young people',
            'if_about_hero_image' => $image('img_women_group.jpeg'),
            'if_about_hero_watermark' => 'IFI',
            'if_about_who_image' => $image('img_girl_leaves.jpeg'),
            'if_about_who_image_alt' => 'Girl wearing a gele and smiling',
            'if_about_who_eyebrow' => 'Who We Are',
            'if_about_who_body' => "Inclusive Futures Initiative (IFI) strengthens evidence generation, narrative framing, and ecosystem collaboration across Africa's women, children and young people's rights ecosystem. Through its portfolio of programmes, including the Women and Children's Rights Observatory (WoCRO), we bridge knowledge and action by creating shared understanding, shaping public conversation, and enabling more coherent collective responses.",
            'if_about_vision_mission_heading' => 'Vision & Mission',
            'if_about_vision_label' => 'Vision',
            'if_about_vision_body' => 'An Africa where decisions affecting women, children and young people are shaped by evidence, shared learning and coordinated action grounded in lived realities.',
            'if_about_mission_label' => 'Mission',
            'if_about_mission_body' => 'To strengthen systems that advance the rights of women, children and young people by generating and translating evidence, shaping narratives, and enabling collaboration for long-term accountability.',
            'if_about_delivery_eyebrow' => 'How We Deliver Our Mission',
            'if_about_delivery_body' => 'Inclusive Futures Initiative delivers its mission through a portfolio of programmes. Across every programme, we apply the same strategic approach: Evidence & Insight, Narrative Change and Ecosystem Collaboration, enabled by Technology and Digital Innovation.',
            'if_about_approach_eyebrow' => 'Our Approach',
            'if_about_approach_heading' => 'Strategic Pillars',
            'if_about_approach_body' => 'Across every IFI programme, our strategic pillars work together to deliver our mission, from generating evidence and insight to driving narrative change and strengthening ecosystem collaboration.',
            'if_about_pillars' => [
                ['image' => $image('img_data_woman.jpeg'), 'image_alt' => 'Digital portrait representing evidence and data', 'label' => 'Pillar One', 'heading' => 'Evidence & Insight', 'subtitle' => 'Creating the foundation for shared understanding', 'body' => 'IFI generates and translates evidence that helps actors understand context, identify patterns and make informed decisions. This shared foundation supports stronger narratives, better policy and more effective collaboration.', 'includes_label' => 'This includes', 'includes_body' => 'Baseline studies, ecosystem analysis, policy briefs, and accessible research outputs.'],
                ['image' => $image('img_speaking.jpeg'), 'image_alt' => 'Woman speaking during a public conversation', 'label' => 'Pillar Two', 'heading' => 'Narrative Change', 'subtitle' => 'Translating insight into influence', 'body' => 'Evidence alone does not shift systems. IFI translates evidence into rights-centred narratives that strengthen public understanding and influence policy conversations toward long-term change.', 'includes_label' => '', 'includes_body' => ''],
                ['image' => $image('img_women_sitting.jpeg'), 'image_alt' => 'Women sitting together in discussion', 'label' => 'Pillar Three', 'heading' => 'Ecosystem Collaboration', 'subtitle' => 'Aligning collective action', 'body' => 'IFI brings together researchers, civil society, media, funders, technology and innovation partners, and policymakers to strengthen collaboration, reduce duplication and support more coordinated action across the ecosystem.', 'includes_label' => '', 'includes_body' => ''],
                ['image' => $image('img_data_woman.jpeg'), 'image_alt' => 'Technology and digital innovation', 'label' => 'Strategic Enabler', 'heading' => 'Technology & Digital Innovation', 'subtitle' => 'Making rights intelligence more accessible', 'body' => 'IFI uses responsible technology and digital tools to make evidence more accessible, connect actors and support learning across the rights ecosystem.', 'includes_label' => '', 'includes_body' => ''],
            ],
            'if_about_quote' => 'Evidence. Narrative. Collaboration. These pillars work in sequence and in relationship, creating the conditions for stronger systems and more coordinated action.',
            'if_about_where_image' => $image('img_baby.jpeg'),
            'if_about_where_image_alt' => 'Children in Nigeria',
            'if_about_where_tag' => 'Nigeria - Starting point',
            'if_about_where_eyebrow' => 'Where We Work',
            'if_about_where_heading' => 'Starting in Nigeria',
            'if_about_where_body' => "Nigeria's scale and complexity provide a strong foundation for developing models and learning that can support broader regional collaboration over time.",
            'if_about_cta_heading' => 'Stay connected',
            'if_about_cta_body' => "Whether you work in research, advocacy, policy, media, or funding, there's a place for you in this work.",
            'if_about_cta_primary_label' => 'Get in Touch',
            'if_about_cta_primary_url' => $home_url('contact'),
            'if_about_cta_secondary_label' => 'Stay Informed',
            'if_about_cta_secondary_url' => $home_url('contact'),
        ];
    }

    $resources_page = get_page_by_path('resources');
    if ($resources_page instanceof \WP_Post) {
        $pages[(int) $resources_page->ID] = [
            'if_resources_hero_image' => $image('img_data_woman.jpeg'),
            'if_resources_hero_eyebrow' => 'Knowledge Hub',
            'if_resources_hero_heading' => 'Knowledge Hub',
            'if_resources_hero_kicker' => "IFI's Resources and Research",
            'if_resources_hero_body' => 'Our research, analysis, and ecosystem insights are openly shared to strengthen understanding, support narrative change, and enable coordinated action across the ecosystem supporting women, children and young people.',
        ];
    }

    foreach ($pages as $page_id => $fields) {
        if ($page_id < 1) {
            continue;
        }

        foreach ($fields as $key => $value) {
            if (in_array($key, ['if_home_pillars', 'if_about_pillars'], true) && is_array($value)) {
                $value = array_map(
                    static function (array $entry): array {
                        return ['_type' => '_'] + $entry;
                    },
                    $value
                );
            }

            $existing = carbon_get_post_meta($page_id, $key);
            if ('' === $existing || null === $existing || [] === $existing) {
                carbon_set_post_meta($page_id, $key, $value);
            }
        }
    }

    if ($home_page_id > 0) {
        update_option('inclusivefuture_page_fields_seeded_v2', 1, false);
    }
}
add_action('init', 'inclusivefuture_seed_page_fields', 30);
