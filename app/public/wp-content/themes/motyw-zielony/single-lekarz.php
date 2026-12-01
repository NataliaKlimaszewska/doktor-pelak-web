<?php
get_header();
the_post();

$id          = get_the_ID();
$slug        = get_post_field('post_name', $id);
$area        = get_post_meta($id, '_pelak_area', true);
$spec        = get_post_meta($id, '_pelak_specialty', true);
$intro       = get_post_meta($id, '_pelak_bio_intro', true);
$phone       = get_post_meta($id, '_pelak_phone', true);
$phone_href  = preg_replace('/\D+/', '', (string) $phone);
$reg_note    = get_post_meta($id, '_pelak_reg_note', true);
$hours       = array_filter(array_map('trim', explode("\n", (string) get_post_meta($id, '_pelak_hours', true))));
$partner_lbl = get_post_meta($id, '_pelak_partner_label', true);
$partner_slg = get_post_meta($id, '_pelak_partner_slug', true);

$about_html  = get_post_meta($id, '_pelak_tab_about', true);
$offer_html  = get_post_meta($id, '_pelak_tab_offer', true);
$exp_html    = get_post_meta($id, '_pelak_tab_exp', true);

$show_price  = get_post_meta($id, '_pelak_show_pricing', true) === '1';
$price_raw   = array_filter(array_map('trim', explode("\n", (string) get_post_meta($id, '_pelak_pricing_rows', true))));
$price_note  = get_post_meta($id, '_pelak_pricing_note', true);

$show_certs  = get_post_meta($id, '_pelak_show_certs', true) === '1';
$show_quiz   = get_post_meta($id, '_pelak_show_quiz', true) === '1';

$art_cat     = get_post_meta($id, '_pelak_article_cat', true);
$articles    = $art_cat ? get_posts(['category_name' => $art_cat, 'posts_per_page' => -1]) : [];

$loc_raw     = array_filter(array_map('trim', explode("\n", (string) get_post_meta($id, '_pelak_locations', true))));
$map_note    = get_post_meta($id, '_pelak_map_note', true);
$photo       = pelak_doctor_photo_url($id, $slug);

$scan_images = function ($subpath) {
    $dir = get_template_directory() . $subpath;
    $uri = get_template_directory_uri() . $subpath;
    $out = [];
    if (is_dir($dir)) {
        $files = glob($dir . '*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
        natsort($files);
        foreach ($files as $f) $out[] = $uri . basename($f);
    }
    return $out;
};

$certs = [];
if ($show_certs) {
    $extra_ids = array_filter(array_map('absint', explode(',', (string) get_post_meta($id, '_pelak_extra_certs', true))));
    foreach ($extra_ids as $cid) {
        $u = wp_get_attachment_image_url($cid, 'large');
        if ($u) $certs[] = $u;
    }
    $folder_certs = $scan_images('/assets/certs/' . $slug . '/') ?: $scan_images('/assets/certs/');
    $certs = array_merge($certs, $folder_certs);
}
$evlt_photos = $scan_images('/assets/evlt/' . $slug . '/');
?>

    <div class="pelak-portal">
        <div class="pelak-back-row">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="pelak-back-btn">← Wróć do wyboru lekarzy</a>
            <?php if ($partner_lbl && $partner_slg) : ?>
                <div class="pelak-partner-box">
                    <span>Przejdź do drugiego lekarza</span>
                    <a href="<?php echo esc_url(home_url('/lekarze/' . $partner_slg . '/')); ?>"><?php echo esc_html($partner_lbl); ?> →</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="pelak-profile-head">
            <?php if ($photo) : ?>
                <div class="pelak-avatar">
                    <img src="<?php echo esc_url($photo); ?>" alt="<?php the_title_attribute(); ?>">
                </div>
            <?php endif; ?>
            <div class="pelak-profile-info">
                <?php if ($spec) : ?><span class="pelak-spec-pill"><?php echo esc_html($spec); ?></span><?php endif; ?>
                <h1><?php the_title(); ?></h1>
                <?php if ($intro) : ?><p><?php echo esc_html($intro); ?></p><?php endif; ?>
            </div>
        </div>

        <div class="pelak-portal-grid">
            <aside class="pelak-sidebar">
                <div class="pelak-side-card">
                    <h3>Rejestracja i Godziny</h3>
                    <div class="pelak-side-label">Informacja i Rejestracja</div>
                    <?php if ($phone) : ?>
                        <a href="tel:<?php echo esc_attr($phone_href); ?>" class="pelak-phone-box"><?php echo esc_html($phone); ?></a>
                    <?php endif; ?>
                    <div class="pelak-tip-box">
                        <strong>Wskazówka:</strong>
                        <p><?php echo esc_html($reg_note ?: 'Rejestracja telefoniczna w godzinach pracy gabinetu.'); ?></p>
                    </div>
                    <button type="button" class="pelak-side-cta" onclick="pelakOpenTab('kontakt')">Zobacz Godziny i Mapy</button>
                </div>

                <div class="pelak-address-card">
                    <h3>Adresy i Godziny</h3>
                    <?php foreach ($hours as $h) : ?>
                        <div class="pelak-address-row"><span><?php echo esc_html($h); ?></span></div>
                    <?php endforeach; ?>
                </div>
            </aside>

            <section>
                <nav class="pelak-tabs" aria-label="Zakładki profilu">
                    <button type="button" class="pelak-tab is-active" data-pelak-tab="o-mnie">O mnie</button>
                    <button type="button" class="pelak-tab" data-pelak-tab="oferta">Oferta</button>
                    <?php if ($show_price) : ?><button type="button" class="pelak-tab" data-pelak-tab="cennik">Cennik</button><?php endif; ?>
                    <button type="button" class="pelak-tab" data-pelak-tab="doswiadczenie">Doświadczenie</button>
                    <?php if ($show_certs && $certs) : ?><button type="button" class="pelak-tab" data-pelak-tab="certyfikaty">Certyfikaty (<?php echo count($certs); ?>)</button><?php endif; ?>
                    <?php if ($articles) : ?><button type="button" class="pelak-tab" data-pelak-tab="artykuly">Artykuły</button><?php endif; ?>
                    <?php if ($show_quiz) : ?><button type="button" class="pelak-tab" data-pelak-tab="quiz">Quiz Zdrowotny</button><?php endif; ?>
                    <button type="button" class="pelak-tab" data-pelak-tab="kontakt">Kontakt</button>
                </nav>

                <div class="pelak-panel">
                    <div class="pelak-tab-view is-active" id="pelak-view-o-mnie">
                        <div class="pelak-panel-head"><h2>O mnie</h2><p><?php echo esc_html($area); ?></p></div>
                        <div class="pelak-prose"><?php echo wpautop(wp_kses_post($about_html)); ?></div>
                    </div>

                    <div class="pelak-tab-view" id="pelak-view-oferta">
                        <div class="pelak-panel-head"><h2>Oferta, Diagnostyka i Zabiegi</h2><p>Zakres konsultacji oraz zabiegów</p></div>
                        <div class="pelak-prose"><?php echo wpautop(wp_kses_post($offer_html)); ?></div>

                        <?php if ($evlt_photos) : ?>
                            <div class="pelak-prose" style="margin-top:28px;">
                                <h3>Galeria efektów zabiegów EVLT</h3>
                                <p>Na kolejnych zdjęciach stan odpowiednio przed oraz 3–6 miesięcy po zabiegu EVLT. Zdjęcia ukazują efekt zabiegu u konkretnego pacjenta.</p>
                            </div>
                            <div class="pelak-certs-grid">
                                <?php foreach ($evlt_photos as $i => $e_url) : ?>
                                    <a href="<?php echo esc_url($e_url); ?>" class="pelak-lb-trigger" data-gallery="evlt">
                                        <img src="<?php echo esc_url($e_url); ?>" alt="Efekt EVLT <?php echo $i + 1; ?>" loading="lazy">
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($show_price) : ?>
                        <div class="pelak-tab-view" id="pelak-view-cennik">
                            <div class="pelak-panel-head"><h2>Cennik</h2><p>Aktualne ceny usług i zabiegów</p></div>
                            <?php if ($price_raw) : ?>
                                <div class="pelak-table-wrap">
                                    <div class="price-table">
                                        <div class="table-head"><span>Usługa / zabieg</span><span>Cena</span></div>
                                        <?php foreach ($price_raw as $line) :
                                            $parts = array_map('trim', explode('|', $line));
                                            ?>
                                            <div class="price-row">
                                                <span><?php echo esc_html($parts[0] ?? ''); ?><?php if (!empty($parts[1])) : ?><em><?php echo esc_html($parts[1]); ?></em><?php endif; ?></span>
                                                <b><?php echo esc_html($parts[2] ?? ''); ?></b>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if ($price_note) : ?>
                                <div class="pelak-package-box"><p><?php echo esc_html($price_note); ?></p></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="pelak-tab-view" id="pelak-view-doswiadczenie">
                        <div class="pelak-panel-head"><h2>Doświadczenie, Kwalifikacje i Nauka</h2><p>Ścieżka naukowa oraz przebieg pracy</p></div>
                        <div class="pelak-prose"><?php echo wpautop(wp_kses_post($exp_html)); ?></div>
                    </div>

                    <?php if ($show_certs && $certs) : ?>
                        <div class="pelak-tab-view" id="pelak-view-certyfikaty">
                            <div class="pelak-panel-head"><h2>Certyfikaty (<?php echo count($certs); ?>)</h2><p>Potwierdzone kwalifikacje</p></div>
                            <div class="pelak-certs-grid" id="pelak-certs-grid">
                                <?php foreach ($certs as $i => $c_url) : ?>
                                    <a href="<?php echo esc_url($c_url); ?>" class="pelak-lb-trigger <?php echo $i >= 12 ? 'pelak-cert-hidden' : ''; ?>" data-gallery="certs">
                                        <img src="<?php echo esc_url($c_url); ?>" alt="Certyfikat <?php echo $i + 1; ?>" loading="lazy">
                                    </a>
                                <?php endforeach; ?>
                            </div>
                            <?php if (count($certs) > 12) : ?>
                                <p><button type="button" class="pelak-inline-btn" onclick="document.querySelectorAll('#pelak-certs-grid .pelak-cert-hidden').forEach(e=>e.classList.remove('pelak-cert-hidden')); this.remove();">Pokaż wszystkie certyfikaty (<?php echo count($certs); ?>)</button></p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($articles) : ?>
                        <div class="pelak-tab-view" id="pelak-view-artykuly">
                            <div class="pelak-panel-head"><h2>Artykuły i Wiedza Medyczna</h2><p>Materiały edukacyjne dla pacjentów</p></div>
                            <div class="pelak-offer-stack">
                                <?php foreach ($articles as $art) : ?>
                                    <a href="<?php echo esc_url(get_permalink($art->ID)); ?>" class="pelak-offer-card pelak-article-link">
                                        <h3><?php echo esc_html($art->post_title); ?></h3>
                                        <span class="pelak-article-more">Czytaj artykuł →</span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($show_quiz) : ?>
                        <div class="pelak-tab-view" id="pelak-view-quiz">
                            <div class="pelak-quiz-header">
                                <div><h2>Kwestionariusz – Czy mam zdrowe żyły?</h2><p class="pelak-quiz-sub">Odpowiedz na pytania. Wynik ma charakter informacyjny.</p></div>
                                <span class="pelak-quiz-pill"><span class="pelak-pulse-dot"></span> Interaktywny moduł</span>
                            </div>
                            <div class="pelak-quiz-box" id="pelak-quiz-app">
                                <div class="pelak-quiz-progress-labels">
                                    <span id="pelak-q-counter">Pytanie 1 z 16</span>
                                    <span id="pelak-q-percent">6%</span>
                                </div>
                                <div class="pelak-quiz-bar"><div id="pelak-q-bar" style="width:6%"></div></div>
                                <h3 id="pelak-q-title"></h3>
                                <div class="pelak-quiz-options">
                                    <button type="button" class="pelak-quiz-opt" onclick="pelakAnswer(1)"><span>Tak</span><span class="pelak-radio"><i></i></span></button>
                                    <button type="button" class="pelak-quiz-opt" onclick="pelakAnswer(0)"><span>Nie</span><span class="pelak-radio"><i></i></span></button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="pelak-tab-view" id="pelak-view-kontakt">
                        <div class="pelak-panel-head"><h2>Kontakt i Lokalizacje</h2><p><?php echo esc_html($map_note); ?></p></div>
                        <div class="pelak-contact-grid">
                            <?php foreach ($loc_raw as $line) :
                                $p = array_map('trim', explode('|', $line));
                                $lname = $p[0] ?? ''; $laddr = $p[1] ?? ''; $lcity = $p[2] ?? ''; $lhrs = $p[3] ?? '';
                                $q = rawurlencode($laddr . ', ' . $lcity);
                                ?>
                                <div class="pelak-contact-card">
                                    <h3><?php echo esc_html($lcity); ?></h3>
                                    <p class="pelak-loc-title"><?php echo esc_html($lname); ?></p>
                                    <p class="pelak-loc-addr"><?php echo esc_html($laddr . ', ' . $lcity); ?></p>
                                    <?php if ($lhrs) : ?><p class="pelak-loc-hrs"><?php echo esc_html($lhrs); ?></p><?php endif; ?>
                                    <div class="pelak-map-wrap">
                                        <iframe title="<?php echo esc_attr($lname); ?>" src="https://maps.google.com/maps?q=<?php echo $q; ?>&amp;output=embed" loading="lazy"></iframe>
                                    </div>
                                    <a href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo $q; ?>" target="_blank" rel="noopener" class="pelak-map-link">Otwórz w Google Maps →</a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <script>
        function pelakOpenTab(id) {
            document.querySelectorAll('[data-pelak-tab]').forEach(b => b.classList.toggle('is-active', b.dataset.pelakTab === id));
            document.querySelectorAll('.pelak-tab-view').forEach(v => v.classList.toggle('is-active', v.id === 'pelak-view-' + id));
        }
        document.querySelectorAll('[data-pelak-tab]').forEach(b => b.addEventListener('click', () => pelakOpenTab(b.dataset.pelakTab)));
        if (location.hash === '#kontakt') pelakOpenTab('kontakt');

        <?php if ($show_quiz) : ?>
        const pelakQuestions = [
            'W mojej rodzinie jest osoba z problemami żylnymi', 'Często długo stoję lub siedzę',
            'Zażywam lekarstwa', 'Byłam w ciąży kilka razy',
            'Wieczorami mam uczucie „ciężkich nóg”', 'Wieczorami mam opuchnięte nogi',
            'Wieczorami mam zmęczone nogi', 'Mam bolące nogi',
            'Mam pajączki na nogach', 'Mam żylaki',
            'Mam opuchnięte nogi, a moje łydki są wrażliwe na ucisk', 'Gdy kaszlę, bolą mnie nogi',
            'Przy chodzeniu bolą mnie nogi', 'Mam owrzodzenia na nogach',
            'Mam stan zapalny z zaczerwienieniem w postaci pasków', 'Mam bolesne i zaczerwienione guzki na nogach'
        ];
        let pelakIdx = 0, pelakScore = 0;
        function pelakRenderQ() {
            const t = document.getElementById('pelak-q-title');
            if (!t) return;
            t.textContent = pelakQuestions[pelakIdx];
            const pct = Math.round(((pelakIdx + 1) / pelakQuestions.length) * 100);
            document.getElementById('pelak-q-counter').textContent = 'Pytanie ' + (pelakIdx + 1) + ' z ' + pelakQuestions.length;
            document.getElementById('pelak-q-percent').textContent = pct + '%';
            document.getElementById('pelak-q-bar').style.width = pct + '%';
        }
        function pelakAnswer(pts) {
            pelakScore += pts; pelakIdx++;
            if (pelakIdx < pelakQuestions.length) return pelakRenderQ();
            let cls = 'is-low', title = 'Niskie ryzyko', desc = 'Zgłoszone objawy nie wskazują na istotne problemy z żyłami.', recom = 'Dbaj o ruch i unikaj długiego stania.';
            if (pelakScore >= 9) { cls = 'is-high'; title = 'Podwyższone ryzyko'; desc = 'Liczba objawów jest wskazaniem do konsultacji specjalistycznej.'; recom = 'Zadzwoń pod numer 608 340 162 i umów konsultację.'; }
            else if (pelakScore >= 4) { cls = 'is-mid'; title = 'Umiarkowane ryzyko'; desc = 'Pojawiają się objawy mogące świadczyć o początkach niewydolności żylnej.'; recom = 'Warto rozważyć konsultację flebologiczną z badaniem USG Doppler.'; }
            document.getElementById('pelak-quiz-app').innerHTML =
                '<div class="pelak-quiz-result"><span class="pelak-result-badge ' + cls + '">Wynik analizy (' + pelakScore + ' / 16)</span><h4>' + title + '</h4><p>' + desc + '</p><div class="pelak-recom-box"><h5>Rekomendacja kliniczna</h5><p>' + recom + '</p></div><div class="pelak-quiz-actions"><button type="button" class="pelak-side-cta" onclick="pelakOpenTab(\'kontakt\')">Sprawdź lokalizacje</button><button type="button" class="pelak-restart-btn" onclick="location.reload()">Powtórz test</button></div></div>';
        }
        pelakRenderQ();
        <?php endif; ?>
    </script>
    <div id="pelak-lightbox" style="display:none;position:fixed;inset:0;z-index:2000;background:rgba(20,22,20,.88);align-items:center;justify-content:center;padding:24px;">
        <button type="button" id="pelak-lb-close" aria-label="Zamknij" style="position:absolute;top:16px;right:20px;width:44px;height:44px;border-radius:50%;border:1px solid rgba(255,255,255,.3);background:rgba(0,0,0,.45);color:#fff;font-size:26px;cursor:pointer;line-height:1;">×</button>
        <button type="button" id="pelak-lb-prev" aria-label="Poprzedni" style="position:absolute;left:16px;top:50%;transform:translateY(-50%);width:44px;height:44px;border-radius:50%;border:1px solid rgba(255,255,255,.3);background:rgba(0,0,0,.45);color:#fff;font-size:22px;cursor:pointer;">‹</button>
        <img id="pelak-lb-img" src="" alt="" style="max-width:90vw;max-height:86vh;border-radius:12px;box-shadow:0 20px 50px rgba(0,0,0,.5);background:#fff;">
        <button type="button" id="pelak-lb-next" aria-label="Następny" style="position:absolute;right:16px;top:50%;transform:translateY(-50%);width:44px;height:44px;border-radius:50%;border:1px solid rgba(255,255,255,.3);background:rgba(0,0,0,.45);color:#fff;font-size:22px;cursor:pointer;">›</button>
        <div id="pelak-lb-count" style="position:absolute;bottom:16px;left:50%;transform:translateX(-50%);color:#fff;font-family:'JetBrains Mono',monospace;font-size:13px;"></div>
    </div>

    <script>
        (function(){
            const box = document.getElementById('pelak-lightbox');
            const img = document.getElementById('pelak-lb-img');
            const cnt = document.getElementById('pelak-lb-count');
            let list = [], idx = 0;

            function show(i) {
                idx = (i + list.length) % list.length;
                img.src = list[idx].href;
                cnt.textContent = (idx + 1) + ' / ' + list.length;
                box.style.display = 'flex';
            }

            document.addEventListener('click', function(e) {
                const a = e.target.closest('.pelak-lb-trigger');
                if (!a) return;
                e.preventDefault();
                list = Array.from(document.querySelectorAll('.pelak-lb-trigger[data-gallery="' + a.dataset.gallery + '"]'));
                show(list.indexOf(a));
            });

            document.getElementById('pelak-lb-close').onclick = () => { box.style.display = 'none'; };
            document.getElementById('pelak-lb-prev').onclick = () => show(idx - 1);
            document.getElementById('pelak-lb-next').onclick = () => show(idx + 1);
            box.addEventListener('click', (e) => { if (e.target === box) box.style.display = 'none'; });
            document.addEventListener('keydown', (e) => {
                if (box.style.display !== 'flex') return;
                if (e.key === 'Escape') box.style.display = 'none';
                if (e.key === 'ArrowLeft') show(idx - 1);
                if (e.key === 'ArrowRight') show(idx + 1);
            });
        })();
    </script>
<?php get_footer(); ?>