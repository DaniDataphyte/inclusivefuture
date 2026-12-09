<?php
/**
 * Single resource template.
 *
 * @package InclusiveFuture
 */

get_header();

while (have_posts()) :
    the_post();

    $inclusivefuture_resource_id       = get_the_ID();
    $inclusivefuture_presentation      = inclusivefuture_get_resource_category_presentation($inclusivefuture_resource_id);
    $inclusivefuture_publication       = inclusivefuture_get_resource_publication_label($inclusivefuture_resource_id);
    $inclusivefuture_image_url         = inclusivefuture_get_resource_image_url($inclusivefuture_resource_id);
    $inclusivefuture_downloads         = inclusivefuture_get_resource_downloads($inclusivefuture_resource_id);
    $inclusivefuture_embed_code        = inclusivefuture_carbon_get_post_meta('if_resource_embed_code', $inclusivefuture_resource_id, '');
    $inclusivefuture_embed_heading     = trim((string) inclusivefuture_carbon_get_post_meta('if_resource_embed_heading', $inclusivefuture_resource_id, ''));
    $inclusivefuture_embed_description = trim((string) inclusivefuture_carbon_get_post_meta('if_resource_embed_description', $inclusivefuture_resource_id, ''));
    $inclusivefuture_external_url      = inclusivefuture_carbon_get_post_meta('if_resource_external_url', $inclusivefuture_resource_id, '');
    $inclusivefuture_collection_terms  = get_the_terms($inclusivefuture_resource_id, 'resource_collection');
    $inclusivefuture_resources_url     = inclusivefuture_get_page_url(['resources', 'resource']);
    $inclusivefuture_embed_allowed_html = wp_kses_allowed_html('post');
    $inclusivefuture_has_embed         = is_string($inclusivefuture_embed_code) && '' !== trim($inclusivefuture_embed_code);
    $inclusivefuture_has_access        = ! empty($inclusivefuture_downloads) || $inclusivefuture_has_embed || (is_string($inclusivefuture_external_url) && '' !== $inclusivefuture_external_url);

    $inclusivefuture_embed_allowed_html['iframe'] = [
        'allow' => true, 'allowfullscreen' => true, 'class' => true, 'frameborder' => true,
        'height' => true, 'loading' => true, 'referrerpolicy' => true, 'sandbox' => true,
        'src' => true, 'style' => true, 'title' => true, 'width' => true,
    ];
    ?>
    <main class="resource-single">
        <section class="resource-single__hero">
            <div class="wocro-container resource-single__hero-inner">
                <div class="resource-single__hero-copy">
                    <a class="resource-single__back" href="<?php echo esc_url($inclusivefuture_resources_url); ?>">&larr; <?php esc_html_e('Back to Knowledge Hub', 'inclusivefuture'); ?></a>
                    <span class="resource-single__type"><?php echo esc_html($inclusivefuture_presentation['badge_label']); ?></span>
                    <h1><?php the_title(); ?></h1>
                    <?php if ('' !== $inclusivefuture_publication) : ?><p class="resource-single__date"><?php echo esc_html($inclusivefuture_publication); ?></p><?php endif; ?>
                    <?php if (has_excerpt()) : ?><p class="resource-single__summary"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
                </div>

                <div class="resource-single__side">
                    <?php if ('' !== $inclusivefuture_image_url) : ?>
                        <figure class="resource-single__hero-art">
                            <img src="<?php echo esc_url($inclusivefuture_image_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                        </figure>
                    <?php endif; ?>
                    <?php if ($inclusivefuture_has_access) : ?>
                    <aside class="resource-single__access">
                        <p class="resource-single__panel-label"><?php esc_html_e('Resource access', 'inclusivefuture'); ?></p>
                    <?php if (! empty($inclusivefuture_downloads)) : ?>
                        <h2><?php esc_html_e('Documents available', 'inclusivefuture'); ?></h2>
                        <p><?php esc_html_e('Read the resource online and download the accompanying materials below.', 'inclusivefuture'); ?></p>
                        <a class="resource-single__primary-action" href="#resource-downloads"><?php esc_html_e('View downloads', 'inclusivefuture'); ?> &darr;</a>
                    <?php elseif (is_string($inclusivefuture_external_url) && '' !== $inclusivefuture_external_url) : ?>
                        <h2><?php esc_html_e('Open the resource', 'inclusivefuture'); ?></h2>
                        <p><?php esc_html_e('This resource is hosted on an external platform.', 'inclusivefuture'); ?></p>
                        <a class="resource-single__primary-action" href="<?php echo esc_url($inclusivefuture_external_url); ?>" target="_blank" rel="noopener"><?php esc_html_e('Open resource', 'inclusivefuture'); ?> &rarr;</a>
                    <?php else : ?>
                        <h2><?php esc_html_e('Interactive resource', 'inclusivefuture'); ?></h2>
                        <p><?php esc_html_e('Explore the interactive data and story below.', 'inclusivefuture'); ?></p>
                        <a class="resource-single__primary-action" href="#resource-embed"><?php esc_html_e('Explore the data', 'inclusivefuture'); ?> &darr;</a>
                    <?php endif; ?>
                    </aside>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="resource-single__content-wrap">
            <div class="wocro-container resource-single__layout">
                <article class="resource-single__content">
                    <div class="resource-single__editor"><?php the_content(); ?></div>

                    <?php if ($inclusivefuture_has_embed) : ?>
                    <section id="resource-embed" class="resource-single__embed" aria-labelledby="resource-embed-title">
                        <div class="resource-single__section-heading">
                            <p><?php esc_html_e('Interactive resource', 'inclusivefuture'); ?></p>
                            <h2 id="resource-embed-title"><?php echo esc_html($inclusivefuture_embed_heading ?: __('Explore the data', 'inclusivefuture')); ?></h2>
                            <?php if ('' !== $inclusivefuture_embed_description) : ?>
                                <div class="resource-single__embed-description"><?php echo wp_kses_post(wpautop($inclusivefuture_embed_description)); ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="resource-single__embed-frame"><?php echo wp_kses($inclusivefuture_embed_code, $inclusivefuture_embed_allowed_html); ?></div>
                    </section>
                    <?php endif; ?>

                    <?php if (! empty($inclusivefuture_downloads)) : ?>
                    <section id="resource-downloads" class="resource-single__downloads" aria-labelledby="resource-downloads-title">
                        <div class="resource-single__section-heading"><p><?php esc_html_e('Downloads', 'inclusivefuture'); ?></p><h2 id="resource-downloads-title"><?php esc_html_e('Resource documents', 'inclusivefuture'); ?></h2></div>
                        <div class="resource-single__download-list">
                            <?php foreach ($inclusivefuture_downloads as $inclusivefuture_download) : ?>
                                <a class="resource-single__download" href="<?php echo esc_url($inclusivefuture_download['url']); ?>" target="_blank" rel="noopener">
                                    <span><strong><?php echo esc_html($inclusivefuture_download['title']); ?></strong><?php if ('' !== $inclusivefuture_download['description']) : ?><small><?php echo esc_html($inclusivefuture_download['description']); ?></small><?php endif; ?></span>
                                    <b><?php esc_html_e('Download', 'inclusivefuture'); ?> &darr;</b>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                    <?php endif; ?>
                </article>

                <aside class="resource-single__meta">
                    <p><?php esc_html_e('Resource details', 'inclusivefuture'); ?></p>
                    <dl>
                        <div><dt><?php esc_html_e('Type', 'inclusivefuture'); ?></dt><dd><?php echo esc_html($inclusivefuture_presentation['tab_label']); ?></dd></div>
                        <?php if ('' !== $inclusivefuture_publication) : ?><div><dt><?php esc_html_e('Published', 'inclusivefuture'); ?></dt><dd><?php echo esc_html($inclusivefuture_publication); ?></dd></div><?php endif; ?>
                        <?php if (is_array($inclusivefuture_collection_terms) && ! empty($inclusivefuture_collection_terms)) : ?><div><dt><?php esc_html_e('Collections', 'inclusivefuture'); ?></dt><dd><?php echo esc_html(implode(', ', wp_list_pluck($inclusivefuture_collection_terms, 'name'))); ?></dd></div><?php endif; ?>
                    </dl>
                </aside>
            </div>
        </section>
    </main>
    <?php
endwhile;

get_footer();
