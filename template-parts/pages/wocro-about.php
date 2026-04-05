<?php
/**
 * WOCRO about page content.
 *
 * @package InclusiveFuture
 */

$inclusivefuture_contact_url = inclusivefuture_get_page_url('contact');
?>
<main id="page-about" class="wocro-page page-about page">
    <section class="ah" style="--page-about-hero: url('<?php echo esc_url(inclusivefuture_wocro_image_uri('img_women_sitting.jpeg')); ?>');">
        <div class="ah-bg"></div>
        <div class="ah-grad"></div>
        <div class="ah-pattern"></div>
        <div class="ah-accent"></div>
        <div class="ah-wm" aria-hidden="true">IFI</div>
        <div class="wocro-container ah-inner">
            <span class="eyebrow"><?php esc_html_e('About Inclusive Futures Africa', 'inclusivefuture'); ?></span>
            <h1>
                <?php esc_html_e('Building stronger systems for', 'inclusivefuture'); ?><br>
                <?php esc_html_e('women and children\'s rights', 'inclusivefuture'); ?>
            </h1>
        </div>
    </section>

    <section class="who">
        <div class="who-img">
            <img src="<?php echo esc_url(inclusivefuture_wocro_image_uri('img_girl_leaves.jpeg')); ?>" alt="<?php esc_attr_e('Girl wearing a gele and smiling', 'inclusivefuture'); ?>" style="object-position: center 15%;">
        </div>
        <div class="who-text">
            <span class="eyebrow"><?php esc_html_e('About the Organisation', 'inclusivefuture'); ?></span>
            <p><?php esc_html_e('The Inclusive Futures Initiative (IFI) is the parent organisation behind the Women and Children\'s Rights Observatory (WoCRO). WoCRO is its flagship programme focused on strengthening women\'s and children\'s rights systems across Africa.', 'inclusivefuture'); ?></p>
            <div class="who-label">
                <span class="who-label__bar" aria-hidden="true"></span>
                <p><?php esc_html_e('How We Work', 'inclusivefuture'); ?></p>
            </div>
            <p><?php esc_html_e('WoCRO strengthens how evidence, narratives, and collaboration function across Africa\'s women\'s and children\'s rights ecosystem. We bridge knowledge and action by creating shared understanding, shaping public conversation, and enabling more coherent collective responses.', 'inclusivefuture'); ?></p>
        </div>
    </section>

    <section class="ifi-strip">
        <div class="wocro-container ifi-strip__inner">
            <div class="ifi-strip__copy">
                <p class="ifi-strip__eyebrow"><?php esc_html_e('How we\'re structured', 'inclusivefuture'); ?></p>
                <p class="ifi-strip__text"><?php esc_html_e('Inclusive Futures Initiative implements its work through the Women and Children\'s Rights Observatory (WoCRO).', 'inclusivefuture'); ?></p>
            </div>
            <div class="ifi-strip__graphic" aria-hidden="true">
                <svg width="290" height="120" viewBox="0 0 290 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="60" cy="60" r="44" fill="rgba(255,255,255,.18)" stroke="rgba(255,255,255,.5)" stroke-width="1.5"/>
                    <circle cx="60" cy="60" r="32" fill="rgba(255,255,255,.12)" stroke="rgba(255,255,255,.3)" stroke-width="1"/>
                    <text x="60" y="65" text-anchor="middle" font-family="Figtree,sans-serif" font-weight="900" font-size="16" fill="white">IFI</text>
                    <path d="M104 60 C140 60 140 60 158 60" stroke="rgba(255,255,255,.6)" stroke-width="2" fill="none"/>
                    <circle cx="104" cy="60" r="4" fill="white" opacity=".5"/>
                    <rect x="155" y="30" width="124" height="60" rx="30" fill="rgba(255,255,255,.25)" stroke="rgba(255,255,255,.7)" stroke-width="1.5"/>
                    <text x="217" y="55" text-anchor="middle" font-family="Figtree,sans-serif" font-weight="900" font-size="13" fill="white">WoCRO</text>
                    <text x="217" y="72" text-anchor="middle" font-family="Figtree,sans-serif" font-weight="600" font-size="7.5" fill="rgba(255,255,255,.7)" letter-spacing="1.5">FLAGSHIP PROGRAMME</text>
                </svg>
            </div>
        </div>
    </section>

    <section class="vm-s">
        <div class="wocro-container">
            <h2><?php esc_html_e('Vision & Mission', 'inclusivefuture'); ?></h2>
            <div class="vm-grid">
                <article class="vm-b vm-v">
                    <span class="eyebrow"><?php esc_html_e('Vision', 'inclusivefuture'); ?></span>
                    <p><?php esc_html_e('A stronger ecosystem for women\'s and children\'s rights in Africa, where evidence, public understanding, and collaboration move together to create durable outcomes.', 'inclusivefuture'); ?></p>
                </article>
                <article class="vm-b vm-m">
                    <span class="eyebrow"><?php esc_html_e('Mission', 'inclusivefuture'); ?></span>
                    <p><?php esc_html_e('To strengthen the systems that turn evidence into action by generating research, shaping narrative, and convening actors around shared priorities.', 'inclusivefuture'); ?></p>
                </article>
            </div>
        </div>
    </section>

    <section class="pr-s">
        <div class="wocro-container">
            <div class="pr-head">
                <span class="eyebrow"><?php esc_html_e('How We Work', 'inclusivefuture'); ?></span>
                <h2><?php esc_html_e('Strategic Pillars', 'inclusivefuture'); ?></h2>
            </div>

            <div class="pr">
                <article class="pr-item pr-item--right">
                    <div class="pr-media">
                        <img src="<?php echo esc_url(inclusivefuture_wocro_image_uri('img_data_woman.jpeg')); ?>" alt="<?php esc_attr_e('Digital portrait representing evidence and data', 'inclusivefuture'); ?>">
                    </div>
                    <div class="pr-card pr-card--navy">
                        <span class="pr-num">01</span>
                        <h3><?php esc_html_e('Evidence & Insight', 'inclusivefuture'); ?></h3>
                        <p><?php esc_html_e('We produce and curate research that strengthens shared understanding across the rights ecosystem. This includes baseline studies, synthesis work, and practical insight products that help actors make better decisions.', 'inclusivefuture'); ?></p>
                    </div>
                </article>

                <article class="pr-item pr-item--left">
                    <div class="pr-card pr-card--ivory">
                        <span class="pr-num">02</span>
                        <h3><?php esc_html_e('Narrative Change', 'inclusivefuture'); ?></h3>
                        <p><?php esc_html_e('We translate evidence into narratives that influence how issues are understood in public, policy, and movement spaces, helping insight travel and resonate where decisions are made.', 'inclusivefuture'); ?></p>
                    </div>
                    <div class="pr-media">
                        <img src="<?php echo esc_url(inclusivefuture_wocro_image_uri('img_speaking.jpeg')); ?>" alt="<?php esc_attr_e('Woman speaking during a public conversation', 'inclusivefuture'); ?>">
                    </div>
                </article>

                <article class="pr-item pr-item--right">
                    <div class="pr-media">
                        <img src="<?php echo esc_url(inclusivefuture_wocro_image_uri('img_women_sitting.jpeg')); ?>" alt="<?php esc_attr_e('Women sitting together in discussion', 'inclusivefuture'); ?>">
                    </div>
                    <div class="pr-card pr-card--coral">
                        <span class="pr-num">03</span>
                        <h3><?php esc_html_e('Ecosystem Collaboration', 'inclusivefuture'); ?></h3>
                        <p><?php esc_html_e('We create space for actors to learn, connect, and align, making collaboration easier and helping the ecosystem respond more coherently to women\'s and children\'s rights challenges.', 'inclusivefuture'); ?></p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="quote-band">
        <div class="wocro-container">
            <p><?php esc_html_e('Evidence. Narrative. Collaboration. These pillars work in sequence and in relationship, creating the conditions for stronger systems and more coordinated action.', 'inclusivefuture'); ?></p>
        </div>
    </section>

    <section class="where">
        <div class="where-media">
            <img src="<?php echo esc_url(inclusivefuture_wocro_image_uri('img_baby.jpeg')); ?>" alt="<?php esc_attr_e('Children in Nigeria', 'inclusivefuture'); ?>" style="object-position: center 40%;">
            <div class="where-media__overlay"></div>
            <div class="where-media__tag">
                <span class="where-media__dot" aria-hidden="true"></span>
                <span><?php esc_html_e('Nigeria - Starting point', 'inclusivefuture'); ?></span>
            </div>
        </div>
        <div class="where-text">
            <span class="eyebrow"><?php esc_html_e('Where We Work', 'inclusivefuture'); ?></span>
            <h2><?php esc_html_e('Starting in Nigeria', 'inclusivefuture'); ?></h2>
            <p><?php esc_html_e('Nigeria\'s scale and complexity provide a strong foundation for developing models and learning that can support broader regional collaboration over time.', 'inclusivefuture'); ?></p>
        </div>
    </section>

    <section class="gcta">
        <div class="wocro-container">
            <h2><?php esc_html_e('Stay connected', 'inclusivefuture'); ?></h2>
            <p><?php esc_html_e('Whether you work in research, advocacy, policy, media, or funding, there\'s a place for you in this work.', 'inclusivefuture'); ?></p>
            <div class="gcta-btns">
                <a class="wocro-button wocro-button--light" href="<?php echo esc_url($inclusivefuture_contact_url); ?>">
                    <?php esc_html_e('Get in Touch', 'inclusivefuture'); ?>
                </a>
                <a class="wocro-button wocro-button--outline-light" href="<?php echo esc_url($inclusivefuture_contact_url); ?>">
                    <?php esc_html_e('Stay Informed', 'inclusivefuture'); ?>
                </a>
            </div>
        </div>
    </section>
</main>
