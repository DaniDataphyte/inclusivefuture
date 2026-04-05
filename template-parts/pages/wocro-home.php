<?php
/**
 * WOCRO home page content.
 *
 * @package InclusiveFuture
 */

$inclusivefuture_about_url     = inclusivefuture_get_page_url(['about-us', 'about']);
$inclusivefuture_resources_url = inclusivefuture_get_page_url('resources');
$inclusivefuture_contact_url   = inclusivefuture_get_page_url('contact');
?>
<main class="wocro-page">
    <div id="page-home" class="page page-home active">
        <section class="hero" style="--page-home-hero-image: url('<?php echo esc_url(inclusivefuture_wocro_image_uri('img_women_sitting.jpeg')); ?>');">
            <div class="hero-bg"></div>
            <div class="hero-pattern"></div>
            <div class="hero-overlay"></div>
            <div class="hero-arc"></div>
            <div class="hero-arc2"></div>
            <div class="hero-slash"></div>
            <div class="wocro-container hero-inner" data-aos="fade-up">
                <h1>
                    <?php esc_html_e('Turning evidence', 'inclusivefuture'); ?><br>
                    <?php esc_html_e('into', 'inclusivefuture'); ?><br>
                    <em><?php esc_html_e('collective action', 'inclusivefuture'); ?></em>
                    <?php esc_html_e(' for', 'inclusivefuture'); ?><br>
                    <span class="c"><?php esc_html_e('women and', 'inclusivefuture'); ?></span><br>
                    <span class="c"><?php esc_html_e('children\'s', 'inclusivefuture'); ?></span>
                    <?php esc_html_e(' rights', 'inclusivefuture'); ?>
                </h1>
                <p class="hero-sub">
                    <?php esc_html_e('Inclusive Futures Initiative (IFI) works to strengthen action across Africa\'s women\'s and children\'s rights ecosystem by aligning evidence, narrative, and collaboration.', 'inclusivefuture'); ?>
                </p>
                <p class="hero-sub hero-sub--secondary">
                    <?php esc_html_e('Through its flagship programme, the Women and Children\'s Rights Observatory (WoCRO), IFI produces research, translates evidence into insight, and enables collaboration across the ecosystem.', 'inclusivefuture'); ?>
                </p>
                <div class="hero-btns">
                    <a class="btn btn-gold" href="<?php echo esc_url($inclusivefuture_about_url); ?>">
                        <?php esc_html_e('Explore Our Work', 'inclusivefuture'); ?>
                        <span class="material-icons wocro-icon-inline" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a class="btn btn-ghost" href="<?php echo esc_url($inclusivefuture_resources_url); ?>">
                        <?php esc_html_e('View Research', 'inclusivefuture'); ?>
                    </a>
                </div>
            </div>
        </section>

        <div class="pb">
            <div class="wocro-container pb-inner">
                <div class="pb-num">3</div>
                <div class="pb-div"></div>
                <div class="pb-text">
                    <h4><?php esc_html_e('Strategic Pillars', 'inclusivefuture'); ?></h4>
                    <p>
                        <?php esc_html_e('Evidence', 'inclusivefuture'); ?> &middot;
                        <?php esc_html_e('Narrative', 'inclusivefuture'); ?> &middot;
                        <?php esc_html_e('Collaboration', 'inclusivefuture'); ?> &mdash;
                        <?php esc_html_e('driving rights-informed action', 'inclusivefuture'); ?>
                    </p>
                </div>
            </div>
        </div>

        <section class="approach">
            <div class="wocro-container">
                <span class="eyebrow"><?php esc_html_e('Our Approach', 'inclusivefuture'); ?></span>
                <h2><?php esc_html_e('Three pillars, one mission', 'inclusivefuture'); ?></h2>
                <p class="sub">
                    <?php esc_html_e('Our strategic pillars work in sequence - evidence informs narrative, narrative enables collaboration, and collaboration amplifies impact.', 'inclusivefuture'); ?>
                </p>
                <div class="pillars-row">
                    <a class="pc" href="<?php echo esc_url($inclusivefuture_about_url . '#evidence'); ?>" data-aos="fade-up" data-aos-delay="50">
                        <div class="pc-img">
                            <img src="<?php echo esc_url(inclusivefuture_wocro_image_uri('img_data_woman.jpeg')); ?>" alt="<?php esc_attr_e('Evidence and data', 'inclusivefuture'); ?>" loading="lazy">
                            <div class="pc-img-ov"></div>
                        </div>
                        <div class="pc-body">
                            <div class="pc-num">01</div>
                            <div class="pc-name"><?php esc_html_e('Evidence & Insight', 'inclusivefuture'); ?></div>
                            <h3><?php esc_html_e('Creating the foundation for shared understanding', 'inclusivefuture'); ?></h3>
                            <p><?php esc_html_e('Creating and curating evidence that enables shared understanding and stronger decisions across the ecosystem.', 'inclusivefuture'); ?></p>
                            <span class="pc-link">
                                <?php esc_html_e('Read More', 'inclusivefuture'); ?>
                                <span class="material-icons wocro-icon-inline" aria-hidden="true">arrow_forward</span>
                            </span>
                        </div>
                    </a>

                    <div class="pc-sep" aria-hidden="true"></div>

                    <a class="pc" href="<?php echo esc_url($inclusivefuture_about_url . '#narrative'); ?>" data-aos="fade-up" data-aos-delay="100">
                        <div class="pc-img">
                            <img src="<?php echo esc_url(inclusivefuture_wocro_image_uri('img_speaking.jpeg')); ?>" alt="<?php esc_attr_e('Narrative and voice', 'inclusivefuture'); ?>" loading="lazy">
                            <div class="pc-img-ov"></div>
                        </div>
                        <div class="pc-body">
                            <div class="pc-num">02</div>
                            <div class="pc-name"><?php esc_html_e('Narrative Change', 'inclusivefuture'); ?></div>
                            <h3><?php esc_html_e('Translating insight into influence', 'inclusivefuture'); ?></h3>
                            <p><?php esc_html_e('Translating evidence into narratives that shape public understanding and influence policy conversations.', 'inclusivefuture'); ?></p>
                            <span class="pc-link">
                                <?php esc_html_e('Read More', 'inclusivefuture'); ?>
                                <span class="material-icons wocro-icon-inline" aria-hidden="true">arrow_forward</span>
                            </span>
                        </div>
                    </a>

                    <div class="pc-sep" aria-hidden="true"></div>

                    <a class="pc" href="<?php echo esc_url($inclusivefuture_about_url . '#collaboration'); ?>" data-aos="fade-up" data-aos-delay="150">
                        <div class="pc-img">
                            <img src="<?php echo esc_url(inclusivefuture_wocro_image_uri('img_women_group.jpeg')); ?>" alt="<?php esc_attr_e('Ecosystem collaboration', 'inclusivefuture'); ?>" loading="lazy">
                            <div class="pc-img-ov"></div>
                        </div>
                        <div class="pc-body">
                            <div class="pc-num">03</div>
                            <div class="pc-name"><?php esc_html_e('Ecosystem Collaboration', 'inclusivefuture'); ?></div>
                            <h3><?php esc_html_e('Aligning collective action', 'inclusivefuture'); ?></h3>
                            <p><?php esc_html_e('Aligning actors, learning, and action across the ecosystem for greater collective impact.', 'inclusivefuture'); ?></p>
                            <span class="pc-link">
                                <?php esc_html_e('Read More', 'inclusivefuture'); ?>
                                <span class="material-icons wocro-icon-inline" aria-hidden="true">arrow_forward</span>
                            </span>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <section class="values-s">
            <div class="wocro-container">
                <span class="eyebrow"><?php esc_html_e('Our Values', 'inclusivefuture'); ?></span>
                <h2><?php esc_html_e('What guides everything we do', 'inclusivefuture'); ?></h2>
                <div class="values-panel">
                    <div class="values-row">
                        <div class="val" data-aos="fade-up" data-aos-delay="50">
                            <span class="val-icon">
                                <span class="material-icons" aria-hidden="true">query_stats</span>
                            </span>
                            <h4><?php esc_html_e('Evidence-driven', 'inclusivefuture'); ?></h4>
                            <p><?php esc_html_e('Every decision and action is grounded in rigorous, contextual evidence.', 'inclusivefuture'); ?></p>
                        </div>
                        <div class="val" data-aos="fade-up" data-aos-delay="100">
                            <span class="val-icon">
                                <span class="material-icons" aria-hidden="true">groups</span>
                            </span>
                            <h4><?php esc_html_e('People-centered', 'inclusivefuture'); ?></h4>
                            <p><?php esc_html_e('The lived realities of women and children shape everything we do.', 'inclusivefuture'); ?></p>
                        </div>
                        <div class="val" data-aos="fade-up" data-aos-delay="150">
                            <span class="val-icon">
                                <span class="material-icons" aria-hidden="true">balance</span>
                            </span>
                            <h4><?php esc_html_e('Rights-focused', 'inclusivefuture'); ?></h4>
                            <p><?php esc_html_e('We frame our work through a rights lens, not charity or aid narratives.', 'inclusivefuture'); ?></p>
                        </div>
                        <div class="val" data-aos="fade-up" data-aos-delay="200">
                            <span class="val-icon">
                                <span class="material-icons" aria-hidden="true">sync_alt</span>
                            </span>
                            <h4><?php esc_html_e('Shared learning', 'inclusivefuture'); ?></h4>
                            <p><?php esc_html_e('We build openly, share findings freely, and learn collectively.', 'inclusivefuture'); ?></p>
                        </div>
                    </div>
                </div>

                <div class="ms" data-aos="fade-up">
                    <div class="ms-img" data-aos="fade-right">
                        <img src="<?php echo esc_url(inclusivefuture_wocro_image_uri('img_baby.jpeg')); ?>" alt="<?php esc_attr_e('Mother and baby', 'inclusivefuture'); ?>" loading="lazy">
                    </div>
                    <div class="ms-text" data-aos="fade-left">
                        <h2>
                            <?php esc_html_e('Bridging knowledge and', 'inclusivefuture'); ?>
                            <em><?php esc_html_e('collective action', 'inclusivefuture'); ?></em>
                        </h2>
                        <p><?php esc_html_e('WoCRO exists because evidence alone does not shift systems. We connect research, narrative, and ecosystem-wide collaboration so that insight reaches the people and institutions who can act on it.', 'inclusivefuture'); ?></p>
                        <a class="btn btn-coral ms-cta" href="<?php echo esc_url($inclusivefuture_about_url); ?>">
                            <?php esc_html_e('Learn About Our Approach', 'inclusivefuture'); ?>
                            <span class="material-icons wocro-icon-inline" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="gcta" id="cta">
            <div class="wocro-container">
                <h2><?php esc_html_e('Stay connected', 'inclusivefuture'); ?></h2>
                <p><?php esc_html_e('Whether you work in research, advocacy, policy, media, or funding - there\'s a place for you in this work.', 'inclusivefuture'); ?></p>
                <div class="gcta-btns">
                    <a class="btn btn-white" href="<?php echo esc_url($inclusivefuture_contact_url); ?>">
                        <span class="material-icons wocro-icon-inline" aria-hidden="true">mail</span>
                        <?php esc_html_e('Get in Touch', 'inclusivefuture'); ?>
                    </a>
                    <a class="btn btn-ghost-white" href="<?php echo esc_url($inclusivefuture_contact_url); ?>">
                        <span class="material-icons wocro-icon-inline" aria-hidden="true">notifications</span>
                        <?php esc_html_e('Stay Informed', 'inclusivefuture'); ?>
                    </a>
                </div>
            </div>
        </section>
    </div>
</main>
