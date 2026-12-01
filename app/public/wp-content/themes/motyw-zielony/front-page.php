<?php get_header(); ?>

<section class="pelak-hero">
    <div class="pelak-hero-dots" aria-hidden="true"></div>
    <div class="pelak-hero-inner">
        <span class="pelak-badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
            </svg>
            Lubin · Polkowice
        </span>
        <h1>Gabinety Medyczne <span>Pelak</span></h1>
        <p>Profesjonalna opieka medyczna, diagnostyka i konsultacje specjalistyczne.</p>
    </div>
</section>

<section class="pelak-doctors" id="lekarze">
    <?php
    $doctors = get_posts([
        'post_type'      => 'lekarz',
        'posts_per_page' => -1,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ]);
    foreach ($doctors as $doc) :
        $area  = get_post_meta($doc->ID, '_pelak_area', true);
        $spec  = get_post_meta($doc->ID, '_pelak_specialty', true);
        $intro = get_post_meta($doc->ID, '_pelak_bio_intro', true);
        $subs  = array_filter(array_map('trim', explode("\n", (string) get_post_meta($doc->ID, '_pelak_subspecialties', true))));
        $photo = pelak_doctor_photo_url($doc->ID, $doc->post_name);
    ?>
        <a href="<?php echo esc_url(get_permalink($doc->ID)); ?>" class="pelak-card">
            <div>
                <?php if ($area) : ?><span class="pelak-card-area"><?php echo esc_html($area); ?></span><?php endif; ?>
                <h2><?php echo esc_html($doc->post_title); ?></h2>
                <?php if ($spec) : ?><span class="pelak-card-spec"><?php echo esc_html($spec); ?></span><?php endif; ?>

                <?php if ($photo) : ?>
                    <div class="pelak-card-media">
                        <img src="<?php echo esc_url($photo); ?>" alt="<?php echo esc_attr($doc->post_title); ?>">
                    </div>
                <?php endif; ?>

                <?php if ($intro) : ?><p class="pelak-card-bio"><?php echo esc_html($intro); ?></p><?php endif; ?>

                <?php if ($subs) : ?>
                    <ul class="pelak-card-list">
                        <?php foreach ($subs as $sub) : ?>
                            <li><?php echo esc_html($sub); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <div class="pelak-card-foot">
                <span>Wybierz, aby poznać ofertę</span>
                <span class="pelak-card-arrow">→</span>
            </div>
        </a>
    <?php endforeach; ?>
</section>

<section class="pelak-locations">
    <div class="pelak-locations-inner">
        <h2>Gdzie przyjmujemy</h2>
        <div class="pelak-locations-grid">
            <a href="<?php echo esc_url(home_url('/lekarze/tomasz-pelak/#kontakt')); ?>" class="pelak-loc-card">
                <span>Lubin</span>
                <h3>CDT Medicus – dr Tomasz Pelak</h3>
                <p>ul. Leśna 8, gab. C1, Lubin</p>
                <small>Tel. 608 340 162</small>
            </a>
            <a href="<?php echo esc_url(home_url('/lekarze/joanna-pelak/#kontakt')); ?>" class="pelak-loc-card">
                <span>Lubin</span>
                <h3>NZOZ „Duodent” – dr Joanna Pelak</h3>
                <p>ul. Kresowa 14b/1, Lubin</p>
                <small>Czwartek: 15:30 – 19:30</small>
            </a>
            <a href="<?php echo esc_url(home_url('/lekarze/joanna-pelak/#kontakt')); ?>" class="pelak-loc-card">
                <span>Polkowice</span>
                <h3>NZOZ „MEDPOL” – dr Joanna Pelak</h3>
                <p>ul. Chełmońskiego 5, Polkowice</p>
                <small>Jeden poniedziałek w miesiącu: 15:30 – 18:00</small>
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>