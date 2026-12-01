<?php
if (!defined('ABSPATH')) exit;

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
            'pelak-fonts',
            'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap',
            [],
            null
    );
    wp_enqueue_style('pelak-style', get_stylesheet_uri(), ['pelak-fonts'], wp_get_theme()->get('Version'));
});

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
});

add_action('init', function () {
    register_post_type('lekarz', [
            'labels' => [
                    'name'          => 'Lekarze',
                    'singular_name' => 'Lekarz',
                    'add_new'       => 'Dodaj lekarza',
                    'add_new_item'  => 'Dodaj profil lekarza',
                    'edit_item'     => 'Edytuj profil lekarza',
                    'menu_name'     => 'Lekarze',
            ],
            'public'        => true,
            'has_archive'   => false,
            'menu_icon'     => 'dashicons-businessperson',
            'menu_position' => 5,
            'rewrite'       => ['slug' => 'lekarze', 'with_front' => false],
            'supports'      => ['title', 'thumbnail', 'page-attributes'],
    ]);

    if (!get_option('pelak_seeded_v2')) {
        pelak_import_from_page_controller();
        flush_rewrite_rules();
        update_option('pelak_seeded_v2', '1');
    }
});

add_action('after_switch_theme', function () {
    flush_rewrite_rules();
});

add_action('admin_enqueue_scripts', function ($hook) {
    global $post_type;
    if (($hook === 'post.php' || $hook === 'post-new.php') && $post_type === 'lekarz') {
        wp_enqueue_media();
    }
});

add_action('add_meta_boxes', function () {
    add_meta_box('pelak_basic', '1. Dane podstawowe i pasek boczny', 'pelak_render_basic_box', 'lekarz', 'normal', 'high');
    add_meta_box('pelak_about', '2. Zakładka: O mnie', 'pelak_render_about_box', 'lekarz', 'normal', 'default');
    add_meta_box('pelak_offer', '3. Zakładka: Oferta, Diagnostyka i Terapia', 'pelak_render_offer_box', 'lekarz', 'normal', 'default');
    add_meta_box('pelak_pricing', '4. Zakładka: Cennik', 'pelak_render_pricing_box', 'lekarz', 'normal', 'default');
    add_meta_box('pelak_experience', '5. Zakładka: Doświadczenie, Kwalifikacje i Nauka', 'pelak_render_exp_box', 'lekarz', 'normal', 'default');
    add_meta_box('pelak_contact', '6. Zakładka: Kontakt, godziny i mapy', 'pelak_render_contact_box', 'lekarz', 'normal', 'default');
    add_meta_box('pelak_certs', '7. Zakładka: Dodatkowe certyfikaty (wgrywane z panelu)', 'pelak_render_certs_box', 'lekarz', 'normal', 'default');
});

function pelak_render_basic_box($post) {
    wp_nonce_field('pelak_save_doctor', 'pelak_doctor_nonce');
    $get = fn($k, $d = '') => get_post_meta($post->ID, $k, true) ?: $d;
    $show_certs = get_post_meta($post->ID, '_pelak_show_certs', true);
    $show_quiz  = get_post_meta($post->ID, '_pelak_show_quiz', true);
    $show_price = get_post_meta($post->ID, '_pelak_show_pricing', true);
    ?>
    <table class="form-table">
        <tr><th>Obszar / nagłówek</th><td><input type="text" name="_pelak_area" value="<?= esc_attr($get('_pelak_area')) ?>" class="regular-text"></td></tr>
        <tr><th>Specjalizacja (pigułka)</th><td><input type="text" name="_pelak_specialty" value="<?= esc_attr($get('_pelak_specialty')) ?>" class="large-text"></td></tr>
        <tr><th>Krótki opis (strona główna + nagłówek)</th><td><textarea name="_pelak_bio_intro" rows="3" class="large-text"><?= esc_textarea($get('_pelak_bio_intro')) ?></textarea></td></tr>
        <tr><th>Lista na karcie głównej (po 1 w linii)</th><td><textarea name="_pelak_subspecialties" rows="4" class="large-text"><?= esc_textarea($get('_pelak_subspecialties')) ?></textarea></td></tr>
        <tr><th>Telefon do rejestracji</th><td><input type="text" name="_pelak_phone" value="<?= esc_attr($get('_pelak_phone')) ?>" class="regular-text"></td></tr>
        <tr><th>Wskazówka rejestracji</th><td><input type="text" name="_pelak_reg_note" value="<?= esc_attr($get('_pelak_reg_note')) ?>" class="large-text"></td></tr>
        <tr><th>Godziny przyjęć (pasek boczny, 1 w linii)</th><td><textarea name="_pelak_hours" rows="3" class="large-text"><?= esc_textarea($get('_pelak_hours')) ?></textarea></td></tr>
        <tr><th>Kategoria wpisów (slug dla Artykułów)</th><td><input type="text" name="_pelak_article_cat" value="<?= esc_attr($get('_pelak_article_cat')) ?>" class="regular-text"></td></tr>
        <tr><th>Drugi lekarz (etykieta i slug)</th><td>
                <input type="text" name="_pelak_partner_label" value="<?= esc_attr($get('_pelak_partner_label')) ?>" class="regular-text">
                <input type="text" name="_pelak_partner_slug" value="<?= esc_attr($get('_pelak_partner_slug')) ?>" class="regular-text">
            </td></tr>
        <tr><th>Widoczne zakładki</th><td>
                <label><input type="checkbox" name="_pelak_show_pricing" value="1" <?= checked($show_price, '1', false) ?>> Zakładka Cennik</label><br>
                <label><input type="checkbox" name="_pelak_show_certs" value="1" <?= checked($show_certs, '1', false) ?>> Zakładka Certyfikaty (folder /assets/certs/slug/)</label><br>
                <label><input type="checkbox" name="_pelak_show_quiz" value="1" <?= checked($show_quiz, '1', false) ?>> Zakładka Quiz Zdrowotny (żyły)</label>
            </td></tr>
    </table>
    <?php
}

function pelak_render_about_box($post) {
    wp_editor(get_post_meta($post->ID, '_pelak_tab_about', true), 'pelak_tab_about', ['textarea_name' => '_pelak_tab_about', 'textarea_rows' => 10]);
}

function pelak_render_offer_box($post) {
    wp_editor(get_post_meta($post->ID, '_pelak_tab_offer', true), 'pelak_tab_offer', ['textarea_name' => '_pelak_tab_offer', 'textarea_rows' => 12]);
}

function pelak_render_pricing_box($post) {
    $rows = get_post_meta($post->ID, '_pelak_pricing_rows', true);
    $note = get_post_meta($post->ID, '_pelak_pricing_note', true);
    ?>
    <p><strong>Wpisuj po 1 usłudze w linii w formacie:</strong> <code>Nazwa usługi | Podtytuł (opcjonalnie) | Cena</code></p>
    <textarea name="_pelak_pricing_rows" rows="15" class="large-text code"><?= esc_textarea($rows) ?></textarea>
    <p style="margin-top:12px;"><strong>Dodatkowa informacja pod cennikiem:</strong></p>
    <textarea name="_pelak_pricing_note" rows="3" class="large-text"><?= esc_textarea($note) ?></textarea>
    <?php
}

function pelak_render_exp_box($post) {
    wp_editor(get_post_meta($post->ID, '_pelak_tab_exp', true), 'pelak_tab_exp', ['textarea_name' => '_pelak_tab_exp', 'textarea_rows' => 16]);
}

function pelak_render_contact_box($post) {
    $locs = get_post_meta($post->ID, '_pelak_locations', true);
    $note = get_post_meta($post->ID, '_pelak_map_note', true);
    ?>
    <p><strong>Placówki (1 w linii):</strong> <code>Nazwa gabinetu | Ulica | Miasto | Godziny/telefon</code></p>
    <textarea name="_pelak_locations" rows="5" class="large-text code"><?= esc_textarea($locs) ?></textarea>
    <p style="margin-top:12px;"><strong>Notatka kontaktowa:</strong></p>
    <input type="text" name="_pelak_map_note" value="<?= esc_attr($note) ?>" class="large-text">
    <?php
}

function pelak_render_certs_box($post) {
    $ids_raw = (string) get_post_meta($post->ID, '_pelak_extra_certs', true);
    $ids     = array_filter(array_map('absint', explode(',', $ids_raw)));
    ?>
    <p>Dodane tutaj skany pojawią się na początku zakładki <strong>Certyfikaty</strong> (obok dotychczasowych z serwera).</p>
    <input type="hidden" id="pelak_extra_certs" name="_pelak_extra_certs" value="<?= esc_attr(implode(',', $ids)) ?>">
    <div id="pelak-certs-preview" style="display:flex;flex-wrap:wrap;gap:10px;margin:12px 0;">
        <?php foreach ($ids as $cid) :
            $url = wp_get_attachment_image_url($cid, 'thumbnail');
            if (!$url) continue;
            ?>
            <div class="pelak-adm-cert" data-id="<?= $cid ?>" style="position:relative;border:1px solid #ddd;padding:4px;background:#fff;">
                <img src="<?= esc_url($url) ?>" style="width:80px;height:100px;object-fit:cover;display:block;">
                <button type="button" class="pelak-rm-cert" style="position:absolute;top:2px;right:2px;background:#c00;color:#fff;border:0;cursor:pointer;padding:0 5px;">×</button>
            </div>
        <?php endforeach; ?>
    </div>
    <button type="button" class="button button-primary" id="pelak-add-certs-btn">Dodaj certyfikaty z dysku / biblioteki</button>
    <script>
        jQuery(function($){
            function syncIds() {
                var ids = [];
                $('#pelak-certs-preview .pelak-adm-cert').each(function(){ ids.push($(this).data('id')); });
                $('#pelak_extra_certs').val(ids.join(','));
            }
            $('#pelak-certs-preview').on('click', '.pelak-rm-cert', function(){
                $(this).closest('.pelak-adm-cert').remove();
                syncIds();
            });
            $('#pelak-add-certs-btn').on('click', function(e){
                e.preventDefault();
                var frame = wp.media({ title: 'Wybierz certyfikaty', multiple: true, library: { type: 'image' } });
                frame.on('select', function(){
                    frame.state().get('selection').each(function(att){
                        var d = att.toJSON();
                        var thumb = (d.sizes && d.sizes.thumbnail) ? d.sizes.thumbnail.url : d.url;
                        $('#pelak-certs-preview').append(
                            '<div class="pelak-adm-cert" data-id="' + d.id + '" style="position:relative;border:1px solid #ddd;padding:4px;background:#fff;">' +
                            '<img src="' + thumb + '" style="width:80px;height:100px;object-fit:cover;display:block;">' +
                            '<button type="button" class="pelak-rm-cert" style="position:absolute;top:2px;right:2px;background:#c00;color:#fff;border:0;cursor:pointer;padding:0 5px;">×</button></div>'
                        );
                    });
                    syncIds();
                });
                frame.open();
            });
        });
    </script>
    <?php
}

add_action('save_post_lekarz', function ($post_id) {
    if (!isset($_POST['pelak_doctor_nonce']) || !wp_verify_nonce($_POST['pelak_doctor_nonce'], 'pelak_save_doctor')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $text_fields = [
            '_pelak_area', '_pelak_specialty', '_pelak_bio_intro', '_pelak_subspecialties',
            '_pelak_phone', '_pelak_reg_note', '_pelak_hours', '_pelak_article_cat',
            '_pelak_partner_label', '_pelak_partner_slug', '_pelak_pricing_rows',
            '_pelak_pricing_note', '_pelak_locations', '_pelak_map_note', '_pelak_extra_certs'
    ];
    foreach ($text_fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_textarea_field($_POST[$field]));
        }
    }

    foreach (['_pelak_tab_about', '_pelak_tab_offer', '_pelak_tab_exp'] as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, wp_kses_post($_POST[$field]));
        }
    }

    foreach (['_pelak_show_pricing', '_pelak_show_certs', '_pelak_show_quiz'] as $chk) {
        update_post_meta($post_id, $chk, isset($_POST[$chk]) ? '1' : '0');
    }
});

function pelak_doctor_photo_url($post_id, $slug) {
    if (has_post_thumbnail($post_id)) {
        return get_the_post_thumbnail_url($post_id, 'large');
    }
    $local = get_template_directory() . '/assets/doctors/' . $slug . '.jpg';
    if (file_exists($local)) {
        return get_template_directory_uri() . '/assets/doctors/' . $slug . '.jpg';
    }
    return '';
}

function pelak_import_from_page_controller() {
    $cat_t = term_exists('tomasz-pelak', 'category') ?: wp_insert_term('dr Tomasz Pelak', 'category', ['slug' => 'tomasz-pelak']);
    $cat_j = term_exists('joanna-pelak', 'category') ?: wp_insert_term('dr Joanna Pelak', 'category', ['slug' => 'joanna-pelak']);
    $cat_t_id = is_array($cat_t) ? (int) $cat_t['term_id'] : (int) $cat_t;
    $cat_j_id = is_array($cat_j) ? (int) $cat_j['term_id'] : (int) $cat_j;

    $upsert_doctor = function ($slug, $title, $order, $meta) {
        $existing = get_page_by_path($slug, OBJECT, 'lekarz');
        $post_id  = $existing ? $existing->ID : wp_insert_post([
                'post_type'   => 'lekarz',
                'post_title'  => $title,
                'post_name'   => $slug,
                'post_status' => 'publish',
                'menu_order'  => $order,
        ]);
        if ($post_id && !is_wp_error($post_id)) {
            wp_update_post(['ID' => $post_id, 'post_title' => $title, 'menu_order' => $order]);
            foreach ($meta as $k => $v) {
                update_post_meta($post_id, $k, $v);
            }
        }
    };

    $tomasz_about = '<p>Urodziłem się w 1972 r. w Lubinie, tutaj też w 1991 r. ukończyłem I Liceum Ogólnokształcące w klasie o profilu biologiczno-chemicznym. Od 1991 r. studiowałem na Wydziale Lekarskim Akademii Medycznej w Poznaniu, gdzie byłem współzałożycielem Studenckiego Koła Naukowego przy Klinice Ortopedii i Rehabilitacji Instytutu Ortopedii i Rehabilitacji Akademii Medycznej w Poznaniu. Po ukończeniu studiów i uzyskaniu dyplomu lekarza medycyny w 1997 r. powróciłem do rodzinnego Lubina. Po odbyciu stażu podyplomowego pracowałem na Oddziale Ortopedii i Traumatologii, a następnie na Oddziale Alergologii i Chorób Wewnętrznych Szpitala ZOZ w Lubinie.</p>'
            . '<p>Od kilku lat prowadzę poradnię chorób naczyń pracując jako angiolog i flebolog (flebologia, to dział angiologii zajmujący się chorobami żył). Obecnie pracuję w Szpitalu CDT Medicus, gdzie od 2011 r. istnieje Oddział Flebologii Małoinwazyjnej, w którym żylaki kończyn dolnych leczone są nieoperacyjnie metodą wewnątrzżylnej ablacji laserowej (EVLT z użyciem lasera o długości fali 1470 nm i jednorazowych światłowodów radialnych – wykonaliśmy już ponad 1700 takich zabiegów). Usuwam także pajączki i żylaki kończyn dolnych metodą skleroterapii. Jestem żonaty, moja żona Joanna jest również lekarzem (specjalistą gastroenterologiem), mamy dwie córki i psa.</p>'
            . '<h3>Dla pacjenta</h3>'
            . '<p>Specjalizuję się w diagnostyce i leczeniu chorób naczyń krwionośnych ze szczególnym naciskiem na naczynia żylne – ten dział medycyny to flebologia, a lekarz zajmujący się schorzeniami układu żylnego to flebolog:</p>'
            . '<ul><li><strong>Leczenie małoinwazyjne (nieoperacyjne) żylaków kończyn dolnych:</strong> wewnątrzżylna ablacja laserowa – EVLT (laser 1470 nm i światłowody radialne), skleroterapia i echoskleroterapia piankowa.</li>'
            . '<li>Leczenie „pajączków” naczyniowych (teleangiektazji) kończyn dolnych – skleroterapia.</li></ul>';

    $tomasz_offer = '<h3>Terapia</h3><ul>'
            . '<li><strong>Leczenie małoinwazyjne (nieoperacyjne) żylaków kończyn dolnych:</strong> wewnątrzżylne leczenie laserowe (EVLT) z zastosowaniem lasera 1470 nm i światłowodów radialnych; skleroterapia i echoskleroterapia piankowa (w tym z użyciem systemu do przygotowania standaryzowanej piany VARIXIO).</li>'
            . '<li><strong>Leczenie „pajączków” naczyniowych (teleangiektazji)</strong> – skleroterapia.</li>'
            . '<li><strong>Leczenie zachowawcze chorób układu żylnego, tętniczego i limfatycznego</strong> – kompresjoterapia.</li>'
            . '</ul><h3>Diagnostyka USG Doppler</h3><ul>'
            . '<li>układu żylnego kończyn dolnych, w tym mapowanie żylaków i dróg refluksu żylnego,</li>'
            . '<li>układu żylnego kończyn górnych oraz miednicy małej,</li>'
            . '<li>tętnic dogłowowych (szyjnych i kręgowych),</li>'
            . '<li>układu tętniczego kończyn dolnych i górnych,</li>'
            . '<li>aorty brzusznej i tętnic biodrowych,</li>'
            . '<li>naczyń trzewnych, w tym tt. nerkowych.</li>'
            . '</ul><p>Kwalifikacja do zabiegów w zakresie układu żylnego i tętniczego.</p>'
            . '<h3>Dobór medycznych pończoch uciskowych</h3>'
            . '<p>Bezpłatny dobór podkolanówek, pończoch i rajstop o stopniowanym ucisku: p. Małgorzata Postępska, tel. 662 293 019.</p>';

    $tomasz_exp = '<h3>Doświadczenie zawodowe</h3><ul>'
            . '<li><strong>obecnie:</strong> Gabinet Flebologii i Chorób Naczyń w Lubinie (CDT Medicus – certyfikowany gabinet flebologiczny, certyfikat PTF).</li>'
            . '<li><strong>od 2011:</strong> Szpital CDT Medicus, Oddział Flebologii Małoinwazyjnej – wewnątrzżylne leczenie laserowe EVLT (ponad 2000 zabiegów).</li>'
            . '<li><strong>od 2008:</strong> Skleroterapia i echoskleroterapia piankowa (Certyfikat ukończenia cyklu szkoleń w 2009 r.).</li>'
            . '<li><strong>od 2007:</strong> Poradnie Chorób Naczyń – początkowo Legnica, następnie Lubin i Polkowice.</li>'
            . '<li><strong>2005–2009:</strong> Specjalista Chorób Wewnętrznych (2005), specjalizacja z Angiologii w Klinice Chorób Wewnętrznych, Nadciśnienia Tętniczego i Angiologii UM w Warszawie (2006–2008, dyplom 2009).</li>'
            . '<li><strong>od 1999:</strong> Diagnostyka ultrasonograficzna naczyń krwionośnych (USG Doppler).</li>'
            . '<li><strong>1998–2011:</strong> Szpital ZOZ w Lubinie – staż na Oddziale Ortopedii i Traumatologii (1998–1999), następnie asystent i starszy asystent Oddziału Alergologii i Chorób Wewnętrznych.</li>'
            . '</ul>'
            . '<h3>Kwalifikacje i członkostwo</h3><ul>'
            . '<li><strong>Flebolog</strong> – certyfikat Polskiego Towarzystwa Flebologicznego (2013).</li>'
            . '<li><strong>Specjalista angiolog (chorób naczyń)</strong> i <strong>Specjalista chorób wewnętrznych</strong>.</li>'
            . '<li><strong>EVLT (od 2011 r.)</strong> – certyfikat kursu podstawowego (2010) i zaawansowanego (2011).</li>'
            . '<li><strong>USG Doppler (od 1999 r.)</strong> – kursy: Zwierzyniec (1999), Puszczykowo (2003), Warszawa (2004), Parma (2007), Szczecin Masterclass (2017).</li>'
            . '<li><strong>Członkostwo:</strong> Polskie Towarzystwo Flebologiczne, Polskie Towarzystwo Angiologiczne, Włoskie Towarzystwo Flebologiczne (AFI).</li>'
            . '</ul>'
            . '<h3>Działalność dydaktyczna (ESVS Academy &amp; konferencje)</h3><ul>'
            . '<li><strong>2025, 2024:</strong> ESVS WAVES – Warsaw Academy of Venous Endolaser and Sclerotherapy (współprowadzenie kursu).</li>'
            . '<li><strong>2024 Kraków, 2023 Belfast, 2022 Rzym, 2020 On-line, 2019 Hamburg, 2018 Valencia:</strong> prowadzenie i współprowadzenie warsztatów ESVS Academy.</li>'
            . '<li><strong>2021:</strong> Transmisja LIVE zabiegu EVLT we współpracy z Centrum Medycznym „doktorA” (Warszawa).</li>'
            . '<li>Wykłady na konferencjach: Flebologia Estetyczna (2016–2025), Flebologia na Kalatówkach (2014–2021), webinary „Flebologia praktyczna” (2021–2023).</li>'
            . '</ul>'
            . '<h3>Sekretarz Komitetu Organizacyjnego ogólnopolskich konferencji</h3><ul>'
            . '<li><strong>2008:</strong> III Ogólnopolska Konferencja „Zakrzepy-zatory, problem interdyscyplinarny”, Lubin.</li>'
            . '<li><strong>2005:</strong> III Ogólnopolska Konferencja „Zaburzenia Oddychania w Czasie Snu...”, Lubin.</li>'
            . '<li><strong>2004:</strong> II Ogólnopolska Konferencja „Trombofilia – Żylna choroba zakrzepowo-zatorowa – PNŻ”, Lubin.</li>'
            . '<li><strong>2002:</strong> I Konferencja „Trombofilia...”, II Konferencja „Zaburzenia Oddychania w Czasie Snu” oraz I Polsko-Niemiecka Konferencja „Postępy w Pneumonologii”, Legnica.</li>'
            . '<li><strong>1999:</strong> I Ogólnopolska Konferencja „Zespół Obturacyjnego Bezdechu Śródsennego”, Lubin.</li>'
            . '</ul>';

    $tomasz_prices = "Konsultacja angiologiczna/flebologiczna pierwszorazowa | | 300,00 zł\n"
            . "Konsultacja angiologiczna/flebologiczna kolejna | | 200,00 zł\n"
            . "Konsultacja angiologiczna/flebologiczna z badaniem USG Doppler | | 500,00 zł\n"
            . "USG doppler układu żylnego kończyn dolnych | | 300,00 zł\n"
            . "USG doppler układu żylnego kończyn górnych | | 300,00 zł\n"
            . "USG doppler układu tętniczego kończyn dolnych | | 350,00 zł\n"
            . "USG doppler układu tętniczego kończyn górnych | | 300,00 zł\n"
            . "USG doppler tętnic dogłowowych (szyjnych i kręgowych) | | 300,00 zł\n"
            . "USG doppler aorty brzusznej i tętnic biodrowych | | 350,00 zł\n"
            . "USG doppler żyły głównej dolnej i żył biodrowych | | 300,00 zł\n"
            . "Obliteracja (skleroterapia) żylaków: skleroterapia/echoskleroterapia piankowa (w tym z użyciem systemu VARIXIO) | | 1000,00 – 2000,00 zł / sesję\n"
            . "Obliteracja (skleroterapia) żylaków: skleroterapia płynem | podanie jednej ampułki leku | 350,00 zł\n"
            . "Obliteracja (skleroterapia) żylaków: skleroterapia płynem | podanie każdej kolejnej ampułki leku | 300,00 zł\n"
            . "Wewnątrzżylne laserowe leczenie żylaków (EVLT) | laser diodowy 1470 nm + światłowód pierścieniowy Radial 2Ring (w ramach Szpitala CDT Medicus) | od 4 950,00 zł";

    $upsert_doctor('tomasz-pelak', 'lek. med. Tomasz Pelak', 1, [
            '_pelak_area' => 'Flebologia i angiologia',
            '_pelak_specialty' => 'Specjalista chorób naczyń, Specjalista chorób wewnętrznych',
            '_pelak_bio_intro' => 'Specjalista zajmujący się diagnostyką i leczeniem chorób naczyń. CDT Medicus – certyfikowany gabinet flebologiczny (certyfikat PTF).',
            '_pelak_subspecialties' => "Flebologia\nUSG Doppler naczyń krwionośnych\nWewnątrzżylna ablacja laserowa (EVLT)\nSkleroterapia i echoskleroterapia piankowa",
            '_pelak_phone' => '608 340 162',
            '_pelak_reg_note' => 'Rejestracja telefoniczna: 608 340 162 (CDT Medicus).',
            '_pelak_hours' => 'Terminy: rejestracja telefoniczna, 608 340 162',
            '_pelak_article_cat' => 'tomasz-pelak',
            '_pelak_partner_label' => 'lek. med. Joanna Pelak (Gastroenterolog)',
            '_pelak_partner_slug' => 'joanna-pelak',
            '_pelak_show_pricing' => '1',
            '_pelak_show_certs' => '1',
            '_pelak_show_quiz' => '1',
            '_pelak_tab_about' => $tomasz_about,
            '_pelak_tab_offer' => $tomasz_offer,
            '_pelak_pricing_rows' => $tomasz_prices,
            '_pelak_pricing_note' => 'Bezpłatny dobór medycznych pończoch uciskowych: p. Małgorzata Postępska, tel. 662 293 019.',
            '_pelak_tab_exp' => $tomasz_exp,
            '_pelak_locations' => 'Gabinet Flebologii i Chorób Naczyń, CDT Medicus | ul. Leśna 8 gab. C 1 | Lubin | Rejestracja telefoniczna: 608 340 162',
            '_pelak_map_note' => 'Rejestracja telefoniczna: 608 340 162.',
    ]);

    $joanna_about = '<p>Urodziłam się w 1972 r. w Poznaniu, tam też w 1991 r. ukończyłam VIII Liceum Ogólnokształcące im. Adama Mickiewicza w klasie o profilu biologiczno-chemicznym. Od 1991 r. studiowałam na Wydziale Lekarskim Akademii Medycznej w Poznaniu, gdzie byłam współzałożycielką Studenckiego Koła Naukowego przy Klinice Ortopedii i Rehabilitacji Instytutu Ortopedii i Rehabilitacji Akademii Medycznej w Poznaniu. Po ukończeniu studiów i uzyskaniu dyplomu lekarza medycyny w 1997 r. odbyłam staż podyplomowy, po którym pracowałam na Oddziale Ortopedii Kliniki Ortopedii w Poznaniu.</p>'
            . '<p>W 1999 roku przyjechałam do Lubina, z którym jestem związana do dziś. Pracę zaczynałam w Oddziale Chorób Wewnętrznych i Zawodowych Szpitala MCZ w Lubinie. Następnie współtworzyłam od podstaw Oddział Gastroenterologii Szpitala MCZ w Lubinie, w którym pracuję do teraz. Jestem zamężna, mój mąż Tomasz jest również lekarzem (specjalistą angiologiem), mamy dwie córki i psa. :-)</p>';

    $joanna_offer = '<h3>Oferta</h3><ul>'
            . '<li>Konsultacja gastroenterologiczna w Poradni Gastrologicznej</li>'
            . '<li>Diagnostyka i leczenie chorób przewodu pokarmowego</li>'
            . '<li>Kwalifikacja do badań endoskopowych</li>'
            . '<li>Omówienie wyników badań</li>'
            . '</ul><h3>Diagnostyka</h3><ul>'
            . '<li>Gastroskopia (badanie górnego odcinka przewodu pokarmowego)</li>'
            . '<li>Kolonoskopia</li>'
            . '<li>Polipektomia i mukozektomia</li>'
            . '<li>Zakładanie PEG</li>'
            . '</ul><p>Badania endoskopowe wykonuję w Pracowniach Endoskopowych MCZ S.A. w Lubinie, Legnicy i Głogowie.</p>';

    $joanna_exp = '<h3>Kwalifikacje i członkostwo</h3><ul>'
            . '<li>Specjalista chorób wewnętrznych (2006)</li>'
            . '<li>Specjalista gastroenterolog (2011) oraz certyfikaty umiejętności wykonywania kolonoskopii i gastroskopii</li>'
            . '<li><strong>Członkostwo:</strong> Polskie Towarzystwo Gastroenterologii</li>'
            . '</ul><h3>Działalność zawodowa</h3><ul>'
            . '<li><strong>od 2013:</strong> Poradnia Gastrologiczna (praktyka prywatna) w Polkowicach, a od 2021 r. również w Lubinie.</li>'
            . '<li><strong>2008–2011:</strong> Szkolenie specjalizacyjne z gastroenterologii w Klinice Gastroenterologii i Hepatologii Uniwersytetu Medycznego we Wrocławiu.</li>'
            . '<li><strong>od 2005:</strong> Współtworzenie od podstaw Oddziału Gastroenterologii MCZ S.A. w Lubinie – starszy asystent oraz endoskopista w Pracowniach Endoskopowych MCZ S.A. w Lubinie, Legnicy i Głogowie.</li>'
            . '<li><strong>od 2000:</strong> Endoskopia – gastroskopie, od 2006 r. kolonoskopie, polipektomie, mukozektomie, zakładanie PEG.</li>'
            . '<li><strong>1999–2005:</strong> Asystent na Oddziale Chorób Wewnętrznych i Zawodowych MCZ S.A. w Lubinie.</li>'
            . '<li><strong>1998–1999:</strong> Wolontariat w Klinice Ortopedii i Rehabilitacji AM w Poznaniu.</li>'
            . '</ul><h3>Działalność naukowa</h3><ul>'
            . '<li><strong>Machine-learning-based Analysis Identifies miRNA Expression Profile for Diagnosis and Prediction of Colorectal Cancer: A Preliminary Study</strong><br>Dorota Pawelka, Izabela Laczmanska, Pawel Karpinski, Stanislaw Supplitt, Wojciech Witkiewicz, Barłomiej Knychalski, Joanna Pelak, Paulina Zebrowska, Lukasz Laczmanski<br>Cancer Genomics &amp; Proteomics, lipiec 2022, 19 (4), 503–511 · <a href="https://doi.org/10.21873/cgp.20336" target="_blank" rel="noopener">DOI: 10.21873/cgp.20336</a></li>'
            . '</ul>';

    $upsert_doctor('joanna-pelak', 'lek. med. Joanna Pelak', 2, [
            '_pelak_area' => 'Gastroenterologia',
            '_pelak_specialty' => 'Specjalista Gastroenterolog i Chorób Wewnętrznych',
            '_pelak_bio_intro' => 'Specjalista zajmujący się diagnostyką i leczeniem chorób wewnętrznych oraz schorzeń układu pokarmowego. Poradnia Gastrologiczna, Lubin i Polkowice.',
            '_pelak_subspecialties' => "Gastroskopia\nKolonoskopia\nPolipektomia i mukozektomia\nZakładanie PEG",
            '_pelak_phone' => '696 161 191',
            '_pelak_reg_note' => 'Rejestracja telefoniczna (najlepiej SMS-owa): 696 161 191.',
            '_pelak_hours' => "Lubin (czwartek): 15:30 – 19:30\nPolkowice (jeden poniedziałek w miesiącu): 15:30 – 18:00",
            '_pelak_article_cat' => 'joanna-pelak',
            '_pelak_partner_label' => 'lek. med. Tomasz Pelak (Angiolog, flebolog)',
            '_pelak_partner_slug' => 'tomasz-pelak',
            '_pelak_show_pricing' => '1',
            '_pelak_show_certs' => '1',
            '_pelak_show_quiz' => '0',
            '_pelak_tab_about' => $joanna_about,
            '_pelak_tab_offer' => $joanna_offer,
            '_pelak_pricing_rows' => '',
            '_pelak_pricing_note' => 'Informacje o cenach uzyskasz telefonicznie (najlepiej SMS): 696 161 191.',
            '_pelak_tab_exp' => $joanna_exp,
            '_pelak_locations' => "NZOZ „Duodent” | ul. Kresowa 14b/1 | Lubin | Czwartek: od 15.30 do 19.30\nNZOZ „MEDPOL” | ul. Chełmońskiego 5 | Polkowice | Jeden poniedziałek w miesiącu: od 15.30 do 18.00",
            '_pelak_map_note' => 'Rejestracja telefoniczna (najlepiej SMS-owa): 696 161 191.',
    ]);

    $articles = [
            'czy-leczyc-zylaki-konczyn-dolnych' => [
                    'title'   => 'Czy leczyć żylaki kończyn dolnych?',
                    'excerpt' => 'Przewlekłe zaburzenia żylne to dość powszechnie występująca choroba, będące jednym z jej objawów żylaki kończyn dolnych w Polsce występują u 36% kobiet i 28% mężczyzn...',
                    'content' => '<p>Przewlekłe zaburzenia żylne to dość powszechnie występująca choroba, będące jednym z jej objawów żylaki kończyn dolnych w Polsce występują u 36% kobiet i 28% mężczyzn. Wobec początkowo niewielkich objawów długo bywają lekceważone i utożsamiane jedynie z defektem kosmetycznym – to dlatego przez wiele lat rozwijają się bez przeszkód, a pacjent często trafia do specjalisty dopiero w zaawansowanym stadium, gdy pojawiają się powikłania. Trzeba zdawać sobie sprawę z faktu, że żylaki to problem, który nie zniknie sam, ale będzie stopniowo narastał, a im bardziej zaawansowane stadium osiągnie tym trudniejszy będzie do rozwiązania (chociaż nigdy nie jest za późno, żeby podjąć leczenie). Wraz z czasem trwania choroby i z wiekiem pacjenta oprócz problemu estetycznego wzrasta zagrożenie powikłaniami, do których należą zagrażająca zatorem płucnym zakrzepica żył głębokich, bolesne i uciążliwe zakrzepowe zapalenie żylakowato zmienionych żył powierzchownych, czy uporczywe zmiany skórne w postaci przebarwień, wyprysku żylnego, stwardnienia skóry i niegojących się owrzodzeń. Skąd aż tak duże konsekwencje tej choroby? Otóż żylaki tworzą się na naczyniach, które trwale utraciły swoją właściwą funkcję polegającą na odprowadzaniu krwi z nóg w stronę serca – krew płynie nimi w odwrotnym kierunku, spływając z powrotem w stronę stopy. To powoduje powstanie zastoju i nadciśnienia żylnego w kończynie, które nasilają się zwłaszcza w czasie stania i siedzenia powodując obrzęki, bóle, uczucie ciężkości nóg, skurcze mięśni.</p>'
                            . '<p>Współczesne podejście do leczenia żylaków ma na celu wyprzedzenie pojawienia się powikłań, przy czym nacisk kładzie się zarówno na uzyskanie optymalnego efektu hemodynamicznego jak i estetycznego. Leczenia nie należy się bać, zwłaszcza że obecnie oprócz klasycznych metod operacyjnych dostępne są też nowoczesne metody małoinwazyjne, takie jak na przykład wewnątrzżylna ablacja laserowa (EVLT) czy skleroterapia piankowa, nie wiążące się z narażeniem na istotny ból i nie wymagające wyłączenia z codziennej aktywności. Decyzje terapeutyczne powinny być poprzedzone szczegółowym badaniem ultrasonograficznym z mapowaniem żylaków – jest to tak zwane USG Doppler żył. Najlepiej aby było ono wykonane przez lekarza na co dzień zajmującego się flebologią (działem angiologii dotyczącym chorób układu żylnego) – tylko wówczas jego wynik pozwoli na ustalenie możliwych do zastosowania w danym przypadku metod i jednocześnie nakreślenie planu leczenia.</p>'
                            . '<p>Naturalnie niezmiernie ważna jest też profilaktyka (zwłaszcza u osób z rodzinnym występowaniem żylaków) – odpowiednia ilość ruchu, unikanie długotrwałego stania i siedzenia oraz narażenia na wysokie temperatury, stosowanie medycznych produktów o stopniowanym ucisku (pończoch lub podkolanówek), dbanie o właściwą masę ciała. Dzięki temu może okazać się, że żylaków nie trzeba leczyć… bo ich nie ma.</p>'
                            . '<p><em>Lek. med. Tomasz Pelak</em></p>',
            ],
            'gdzie-uzyskac-porade-z-zakresu-schorzen-ukladu-krazenia' => [
                    'title'   => 'Gdzie uzyskać poradę z zakresu schorzeń układu krążenia',
                    'excerpt' => 'W Poradni Angiologicznej CDT MEDICUS przy ul. Leśnej pacjenci ze schorzeniami żył i tętnic mogą uzyskać poradę specjalisty...',
                    'content' => '<p><strong>W Poradni Angiologicznej CDT MEDICUS przy ul. Leśnej pacjenci ze schorzeniami żył i tętnic mogą uzyskać poradę specjalisty oraz mieć wykonane badanie USG-Doppler, a także kwalifikację do dalszego leczenia chirurgicznego.</strong></p>'
                            . '<h2>Krążenie pod lupą</h2><p>Plan wielkiego miasta z siecią dróg i centralnie usytuowanym ratuszem przypomina nasz system krążenia. Drogi to tętnice i żyły, a ratusz jest sercem. Od kondycji dróg zależy odżywienie i dotlenienie narządów, a więc także ich prawidłowe funkcjonowanie.</p><p>Tętnice w dobrej kondycji mają duży przekrój i gładkie, elastyczne ściany, dzięki temu swobodnie się kurczą i rozkurczają, a krew pompowana przez serce przepływa do narządów bez żadnych przeszkód. Podobnie przez nieco delikatniejsze, zdrowe żyły o gładkich ściankach i sprawnych zastawkach krew bez przeszkód powraca w stronę serca…</p><p>Niestety, ten sielankowy obrazek naszej fizjologii zakłócają alarmujące statystyki, które mówią, że pierwszą przyczyną inwalidztwa i umieralności w krajach rozwiniętych, są choroby układu krążenia, określane mianem „współczesnej epidemii”.</p>'
                            . '<h2>Ostrzegawcze sygnały</h2><p>Choroba żył zaczyna się bardzo dyskretnie. Nie zawsze zdajemy sobie sprawę, że z żyłami dzieje się coś złego, choć np. od pewnego czasu mamy wrażenie że nogi coraz częściej robią się ciężkie i częściej puchną w kostkach. Naszą uwagę powinny zwrócić „pajączki” (teleangiektazje) pojawiające się na udach, pod kolanami i w okolicy kostek, które są sygnałem niesprawności najdrobniejszych żył usytuowanych tuż pod skórą. Oczywistym objawem choroby są widoczne żylaki w obrębie kończyny, a kolejnymi są zmiany skórne takie jak przebarwienia, wyprysk żylny, stwardnienia oraz owrzodzenia, które pojawiają się w zaawansowanym stadium niewydolności, najczęściej w okolicy kostek – informuje lek. med. Tomasz Pelak, specjalista chorób wewnętrznych i angiologii z Poradni Angiologicznej CDT MEDICUS.</p>'
                            . '<h2>Z dopplerowskim nadzorem</h2><p>Żylaki uwidaczniają się w postaci charakterystycznych, pojedynczych bądź tworzących sieć, niebieskawych, krętych, bardzo widocznych żył lub żyłek o różnej średnicy. Podstawowym badaniem w diagnostyce zaburzeń układu żylnego jest USG Doppler. Badanie to umożliwia ocenę przepływu krwi w żyłach, pozwala określić wydolność zastawek żylnych, ustalić miejsca i zakres ich uszkodzenia, zlokalizować rozszerzone fragmenty żył, a także rozpoznać obecność zakrzepicy.</p>'
                            . '<h2>Farmakoterapia i profilaktyka</h2><p>Podstawową metodą jest stałe leczenie zachowawcze, na które obok leków flebotropowych składa się odpowiednia higiena układu żylnego (ruch, likwidacja nadwagi, unikanie długotrwałej pozycji stojącej i siedzącej, unikanie narażenia na wysokie temperatury) oraz stosowanie medycznych produktów o stopniowanym ucisku.</p>'
                            . '<h2>Gdy chorują tętnice</h2><p>Miażdżyca jest najbardziej znaną i powszechną chorobą tętnic. Polega na odkładaniu się w ścianach tętnic złogów cholesterolu, doprowadzając do ich zwężenia, a następnie zamknięcia. Najistotniejszym czynnikiem ryzyka jest palenie papierosów.</p>'
                            . '<h2>Leczenie w parze z profilaktyką</h2><p>Diagnostyka choroby miażdżycowej rozpoczyna się od wywiadu, badania fizykalnego, badań laboratoryjnych oraz USG Doppler. Sprzyja temu zdrowy styl życia – bez papierosów, z ograniczeniem soli i tłuszczów zwierzęcych w diecie bogatej w warzywa oraz regularna aktywność ruchowa.</p>',
            ],
            'najbezpieczniejsza-metoda-leczenia-zylakow' => [
                    'title'   => 'Najbezpieczniejsza metoda leczenia żylaków tylko w Szpitalu CDT Medicus',
                    'excerpt' => 'Pierwszy w regionie zabieg wewnątrzżylnego zamknięcia niewydolnej żyły odpiszczelowej z użyciem najnowocześniejszego lasera...',
                    'content' => '<p><strong>Pierwszy w regionie zabieg wewnątrzżylnego zamknięcia niewydolnej żyły odpiszczelowej z użyciem najnowocześniejszego lasera ze światłowodem radialnym wykonany został 27 października 2011 r. w Szpitalu CDT Medicus. Jest to najmniej inwazyjna i najbezpieczniejsza metoda leczenia żylaków.</strong></p>'
                            . '<h2>Doskonały efekt z jednego ukłucia</h2><p>Przewlekła niewydolność żylna jest dziś problemem powszechnym. Jej objawy stwierdza się u 55% kobiet i 45% mężczyzn.</p>'
                            . '<h2>Najmniej inwazji</h2><p>Najnowocześniejszą z metod jest wewnątrzżylna obliteracja przy użyciu lasera ze światłowodem radialnym. Takim właśnie urządzeniem dr Tomasz Pelak wykonał pierwszy tego typu zabieg w regionie dolnośląskim (poza Wrocławiem).</p>'
                            . '<h2>Wysoka skuteczność leczenia przy minimum bólu</h2><p>Leczenie żylaków odbyło się z jednego wkłucia dożylnego. Emisja radialna (laser 1470 nm) równomiernie rozkłada energię na obwodzie żyły, zmniejszając ryzyko perforacji, krwiaków i bólu po zabiegu. Sterylność bloku operacyjnego, miejscowe znieczulenie nasiękowe i ciągła kontrola USG gwarantują najwyższe bezpieczeństwo.</p>'
                            . '<h2>Zaraz po zabiegu powrót do domu</h2><p>Po zabiegu pacjent wychodzi do domu i wraca do normalnej aktywności bez konieczności zwolnienia lekarskiego.</p>',
            ],
            'oddzial-flebologii-maloinwazyjnej' => [
                    'title'   => 'Oddział Flebologii Małoinwazyjnej w CDT Medicus',
                    'excerpt' => 'W 2011 r. w strukturach Szpitala Specjalistycznego CDT MEDICUS w Lubinie wydzielona została nowa jednostka – Oddział Flebologii Małoinwazyjnej...',
                    'content' => '<p>W 2011 r. w strukturach Szpitala Specjalistycznego CDT MEDICUS w Lubinie wydzielona została nowa jednostka – Oddział Flebologii Małoinwazyjnej, wyposażona w laser diodowy CERALAS E PAINLESS (1470 nm) i światłowód radialny ELVeS® RADIAL.</p>'
                            . '<p>EVLT (ELVeS) całkowicie zastępuje tradycyjny stripping. Zabieg trwa ok. 60 min i każdy jego etap przebiega pod kontrolą USG.</p>'
                            . '<h2>Zalety Endo-żylnej Laserowej terapii naczyń ELVeS™</h2><ul>'
                            . '<li>minimalny dyskomfort pacjenta i szybka rekonwalescencja (powrót do domu tego samego dnia),</li>'
                            . '<li>miejscowe znieczulenie nasiękowe – bez narkozy i znieczulenia w kręgosłup,</li>'
                            . '<li>bardzo dobre efekty estetyczne – minimalna blizna po nakłuciu,</li>'
                            . '<li>wysoka skuteczność – 95–98% i minimalne ryzyko komplikacji.</li>'
                            . '</ul><h2>Przebieg zabiegu</h2><ul>'
                            . '<li>lokalizacja żyły za pomocą USG i wprowadzenie światłowodu przez koszulkę naczyniową,</li>'
                            . '<li>podanie znieczulenia miejscowego wokół żyły i naświetlanie naczynia na całej długości,</li>'
                            . '<li>założenie opatrunku i pończochy o stopniowanym ucisku.</li>'
                            . '</ul><p>Czas zabiegu: ok. 60 min.</p>',
            ],
            'co-nalezy-wiedziec-przed-zabiegiem-evlt' => [
                    'title'   => 'Co należy wiedzieć przed zabiegiem EVLT?',
                    'excerpt' => 'Informacje ogólne, przygotowanie przed zabiegiem, dzień zabiegu oraz zalecenia pozabiegowe...',
                    'content' => '<h2>I. Informacje ogólne</h2><p>Wewnątrzżylne Leczenie Laserowe (EVLT) ma na celu ablację termiczną, czyli zamknięcie niewydolnego pnia żylnego pod kontrolą USG w znieczuleniu miejscowym nasiękowym.</p>'
                            . '<h2>II. Przygotowanie przed zabiegiem</h2><p>Do zabiegu EVLT nie trzeba się przygotowywać w żaden szczególny sposób.</p>'
                            . '<h2>III. W dniu zabiegu</h2><p>Nie musisz być na czczo. Zażyj stosowane na stałe leki. Rano wykąp się, nie używaj balsamów ani makijażu, zdejmij biżuterię i zegarek. Zabierz wyniki badań przedzabiegowych, dokumentację medyczną, szlafrok i kapcie.</p><p><strong>UWAGA! Nie golić samodzielnie okolicy operowanej w dniu zabiegu.</strong></p>'
                            . '<h2>IV. Po zabiegu</h2><p>Zakładana jest pończocha o stopniowanym ucisku (pierwsze zdjęcie następnego dnia wieczorem). Zalecany jest 30-minutowy spacer przed powrotem do domu. Planowa wizyta kontrolna odbywa się ok. 7 dni po zabiegu (bezpłatna).</p>',
            ],
    ];

    foreach ($articles as $slug => $art) {
        if (!get_page_by_path($slug, OBJECT, 'post')) {
            wp_insert_post([
                    'post_type'     => 'post',
                    'post_title'    => $art['title'],
                    'post_name'     => $slug,
                    'post_excerpt'  => $art['excerpt'],
                    'post_content'  => $art['content'],
                    'post_status'   => 'publish',
                    'post_category' => [$cat_t_id],
            ]);
        }
    }
}