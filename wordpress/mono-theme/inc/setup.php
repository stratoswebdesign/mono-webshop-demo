<?php
/**
 * Egyszeri beállítás: termékek, oldalak, WooCommerce-alapbeállítások.
 *
 * Futtatható a Eszközök → mono beállítás oldalon (gomb), vagy SSH-n:
 *   wp mono setup
 * Többször is lefuttatható: a meglévő termékeket (_mono_key) és oldalakat
 * (slug) megtalálja és frissíti, nem duplikál. Árat csak akkor ír felül,
 * ha a termék most jön létre – a webshopban később átírt ár megmarad.
 */

defined('ABSPATH') || exit;

/** A kiinduló árak (Artúr, 2026-12-10). A páros csomag ára 22 990 Ft (megerősítve). */
function mono_setup_prices(): array
{
    return [
        '15 ml' => 9990,
        '30 ml' => 12990,
        'bundle' => 22990,
    ];
}

function mono_run_setup(): array
{
    $log = [];
    if (!class_exists('WooCommerce')) {
        return ['HIBA: a WooCommerce nincs telepítve vagy nincs bekapcsolva.'];
    }

    /* 1. Bolti alapbeállítások: Magyarország, forint, bruttó árak, 27% áfa */
    $options = [
        'woocommerce_default_country' => 'HU',
        'woocommerce_allowed_countries' => 'specific',
        'woocommerce_specific_allowed_countries' => ['HU'],
        'woocommerce_ship_to_countries' => 'specific',
        'woocommerce_specific_ship_to_countries' => ['HU'],
        'woocommerce_currency' => 'HUF',
        'woocommerce_currency_pos' => 'right_space',
        'woocommerce_price_thousand_sep' => ' ',
        'woocommerce_price_decimal_sep' => ',',
        'woocommerce_price_num_decimals' => 0,
        'woocommerce_calc_taxes' => 'yes',
        'woocommerce_prices_include_tax' => 'yes',
        'woocommerce_tax_display_shop' => 'incl',
        'woocommerce_tax_display_cart' => 'incl',
        'woocommerce_tax_based_on' => 'base',
        'woocommerce_weight_unit' => 'g',
        'woocommerce_dimension_unit' => 'mm',
        'woocommerce_enable_guest_checkout' => 'yes',
        'woocommerce_enable_checkout_login_reminder' => 'yes',
        'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
        'woocommerce_registration_generate_password' => 'yes',
        'woocommerce_enable_reviews' => 'no',
        'woocommerce_manage_stock' => 'yes',
        'woocommerce_hold_stock_minutes' => 60,
    ];
    foreach ($options as $name => $value) {
        update_option($name, $value);
    }
    $log[] = 'Bolti beállítások: Magyarország, HUF, bruttó árak, vendégvásárlás.';

    // 27%-os áfakulcs (étrend-kiegészítő) – ha még nincs magyar kulcs.
    global $wpdb;
    $has_rate = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}woocommerce_tax_rates WHERE tax_rate_country = 'HU'");
    if (!$has_rate) {
        WC_Tax::_insert_tax_rate([
            'tax_rate_country' => 'HU',
            'tax_rate_state' => '',
            'tax_rate' => '27.0000',
            'tax_rate_name' => 'ÁFA',
            'tax_rate_priority' => 1,
            'tax_rate_compound' => 0,
            'tax_rate_shipping' => 1,
            'tax_rate_order' => 0,
            'tax_rate_class' => '',
        ]);
        $log[] = 'Áfakulcs: HU 27% (szállításra is).';
    }

    /* 2. Permalinkek: /termekek/<termék>/ */
    update_option('permalink_structure', '/%postname%/');
    $permalinks = (array) get_option('woocommerce_permalinks', []);
    $permalinks['product_base'] = '/termekek';
    update_option('woocommerce_permalinks', $permalinks);

    /* 3. Kiszerelés tulajdonság */
    $attribute_id = wc_attribute_taxonomy_id_by_name('kiszereles');
    if (!$attribute_id) {
        $attribute_id = wc_create_attribute(['name' => 'Kiszerelés', 'slug' => 'kiszereles', 'type' => 'select', 'order_by' => 'menu_order', 'has_archives' => false]);
        $log[] = 'Tulajdonság létrehozva: Kiszerelés.';
    }
    $taxonomy = 'pa_kiszereles';
    if (!taxonomy_exists($taxonomy)) {
        register_taxonomy($taxonomy, ['product'], ['hierarchical' => false, 'show_ui' => false, 'query_var' => true, 'rewrite' => false]);
    }
    foreach (['15 ml' => '15-ml', '30 ml' => '30-ml'] as $name => $slug) {
        if (!term_exists($slug, $taxonomy)) {
            wp_insert_term($name, $taxonomy, ['slug' => $slug]);
        }
    }

    /* 4. Termékek */
    $content = mono_product_content();
    $prices = mono_setup_prices();
    $skus = ['classic' => 'MONO-MD', 'sleep' => 'MONO-SL'];

    foreach (['classic', 'sleep'] as $key) {
        $c = $content[$key];
        $existing = mono_setup_find_product($key);
        $product = $existing ?: new WC_Product_Variable();
        $product->set_name($c['name']);
        $product->set_slug($c['slug']);
        $product->set_status('publish');
        $product->set_short_description($c['summary']);
        if (!$existing) {
            $product->set_description(implode("\n\n", $c['description']));
        }
        $attribute = new WC_Product_Attribute();
        $attribute->set_id($attribute_id);
        $attribute->set_name($taxonomy);
        $attribute->set_options(array_map(fn($s) => get_term_by('slug', $s, $taxonomy)->term_id, ['15-ml', '30-ml']));
        $attribute->set_visible(true);
        $attribute->set_variation(true);
        $product->set_attributes([$attribute]);
        $product->set_default_attributes([$taxonomy => '30-ml']);
        mono_setup_images($product, $c['gallery']);
        $id = $product->save();
        update_post_meta($id, '_mono_key', $key);

        foreach (['15 ml' => '15-ml', '30 ml' => '30-ml'] as $size => $slug) {
            $variation = mono_setup_find_variation($product, $slug) ?: new WC_Product_Variation();
            $is_new = !$variation->get_id();
            $variation->set_parent_id($id);
            $variation->set_attributes([$taxonomy => $slug]);
            $variation->set_status('publish');
            if ($is_new) {
                $variation->set_regular_price((string) $prices[$size]);
                $variation->set_sku($skus[$key] . '-' . (int) $size);
                $variation->set_manage_stock(false);
                $variation->set_stock_status('instock');
            }
            $variation->set_weight((string) ((int) $size === 15 ? 70 : 110));
            $variation->save();
            $log[] = sprintf('%s %s: %s%s', $c['name'], $size, mono_price((float) $variation->get_regular_price()), $is_new ? ' (új)' : '');
        }
        WC_Product_Variable::sync($id);
        wc_delete_product_transients($id);
    }

    $c = $content['bundle'];
    $existing = mono_setup_find_product('bundle');
    $bundle = $existing ?: new WC_Product_Simple();
    $bundle->set_name($c['name']);
    $bundle->set_slug($c['slug']);
    $bundle->set_status('publish');
    $bundle->set_short_description($c['summary']);
    if (!$existing) {
        $bundle->set_description(implode("\n\n", $c['description']));
        $bundle->set_regular_price((string) $prices['bundle']);
        $bundle->set_sku('MONO-PAROS-30');
    }
    $bundle->set_weight('240');
    mono_setup_images($bundle, $c['gallery']);
    $bundle_id = $bundle->save();
    update_post_meta($bundle_id, '_mono_key', 'bundle');
    $log[] = 'mono páros csomag: ' . mono_price((float) $bundle->get_regular_price()) . ($existing ? '' : ' (új)');

    /* 5. Oldalak */
    $pages = [
        'fooldal' => ['Főoldal', ''],
        'termekek' => ['Termékek', ''],
        'kosar' => ['Kosár', '<!-- wp:shortcode -->[woocommerce_cart]<!-- /wp:shortcode -->'],
        'penztar' => ['Pénztár', '<!-- wp:shortcode -->[woocommerce_checkout]<!-- /wp:shortcode -->'],
        'fiokom' => ['Fiókom', '<!-- wp:shortcode -->[woocommerce_my_account]<!-- /wp:shortcode -->'],
        'reggel' => ['Reggel', ''],
        'este' => ['Este', ''],
        'tortenet' => ['Történet', ''],
        'gyik' => ['Gyakori kérdések', ''],
        'kapcsolat' => ['Kapcsolat', ''],
        'aszf' => ['Általános szerződési feltételek', mono_setup_legal_placeholder('Az általános szerződési feltételek')],
        'adatkezeles' => ['Adatkezelési tájékoztató', mono_setup_legal_placeholder('Az adatkezelési tájékoztató')],
        'szallitas-es-fizetes' => ['Szállítás és fizetés', mono_setup_shipping_page()],
        'impresszum' => ['Impresszum', mono_setup_impressum()],
    ];
    $ids = [];
    foreach ($pages as $slug => [$title, $body]) {
        $page = get_page_by_path($slug);
        if (!$page) {
            $ids[$slug] = wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_content' => $body]);
            $log[] = "Oldal létrehozva: /{$slug}/";
        } else {
            $ids[$slug] = $page->ID;
            /* A WooCommerce blokkos kosarat/pénztárat hoz létre; a magyar pluginok (SimplePay,
               Számlázz.hu, csomagpontok, HuCommerce) a klasszikus shortcode-os változattal működnek. */
            if (in_array($slug, ['kosar', 'penztar', 'fiokom'], true) && !has_shortcode($page->post_content, 'woocommerce_' . ['kosar' => 'cart', 'penztar' => 'checkout', 'fiokom' => 'my_account'][$slug])) {
                wp_update_post(['ID' => $page->ID, 'post_content' => $body]);
                $log[] = "Oldal átállítva klasszikus WooCommerce shortcode-ra: /{$slug}/";
            }
        }
    }
    update_option('show_on_front', 'page');
    update_option('page_on_front', $ids['fooldal']);
    update_option('woocommerce_shop_page_id', $ids['termekek']);
    update_option('woocommerce_cart_page_id', $ids['kosar']);
    update_option('woocommerce_checkout_page_id', $ids['penztar']);
    update_option('woocommerce_myaccount_page_id', $ids['fiokom']);
    update_option('woocommerce_terms_page_id', $ids['aszf']);
    update_option('wp_page_for_privacy_policy', $ids['adatkezeles']);

    /* 6. Szállítási zóna: Magyarország (a módokat az MPL/GLS plugin adja; ingyenes küszöb) */
    $zone_id = null;
    foreach (WC_Shipping_Zones::get_zones() as $zone) {
        if ($zone['zone_name'] === 'Magyarország') {
            $zone_id = $zone['id'];
        }
    }
    if (!$zone_id) {
        $zone = new WC_Shipping_Zone();
        $zone->set_zone_name('Magyarország');
        $zone->add_location('HU', 'country');
        $zone->save();
        $instance = $zone->add_shipping_method('free_shipping');
        update_option("woocommerce_free_shipping_{$instance}_settings", ['title' => 'Ingyenes szállítás', 'requires' => 'min_amount', 'min_amount' => '20000', 'ignore_discounts' => 'no']);
        $log[] = 'Szállítási zóna: Magyarország, ingyenes szállítás 20 000 Ft felett (az MPL/GLS módokat a plugin telepítése után kell hozzáadni).';
    }

    flush_rewrite_rules();
    update_option('mono_setup_version', MONO_VERSION);
    $log[] = 'Kész.';
    return $log;
}

function mono_setup_find_product(string $key): ?WC_Product
{
    $found = wc_get_products(['limit' => 1, 'status' => ['publish', 'draft', 'private'], 'meta_key' => '_mono_key', 'meta_value' => $key]);
    return $found[0] ?? null;
}

function mono_setup_find_variation(WC_Product $product, string $slug): ?WC_Product_Variation
{
    foreach ($product->get_children() as $child) {
        $v = wc_get_product($child);
        if ($v instanceof WC_Product_Variation && ($v->get_attributes()['pa_kiszereles'] ?? '') === $slug) {
            return $v;
        }
    }
    return null;
}

/** A téma képeit a médiatárba importálja (kosár, e-mailek, Google-feed miatt kell), ha még nincs termékkép. */
function mono_setup_images(WC_Product $product, array $gallery): void
{
    if ($product->get_image_id()) {
        return;
    }
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $ids = [];
    foreach ($gallery as [$src, $alt]) {
        $file = MONO_DIR . '/assets' . $src;
        if (!file_exists($file)) {
            continue;
        }
        $tmp = wp_tempnam(basename($file));
        copy($file, $tmp);
        $id = media_handle_sideload(['name' => basename($file), 'tmp_name' => $tmp], 0, $alt);
        if (!is_wp_error($id)) {
            update_post_meta($id, '_wp_attachment_image_alt', $alt);
            $ids[] = $id;
        }
    }
    if ($ids) {
        $product->set_image_id(array_shift($ids));
        $product->set_gallery_image_ids($ids);
    }
}

function mono_setup_legal_placeholder(string $what): string
{
    return "<!-- wp:paragraph --><p><strong>Véglegesítésre vár.</strong> {$what} szövege jogi ellenőrzés után kerül ide. Forgalmazó: Reverb Content Kft., 1012 Budapest, Vérmező út 8. 2. em. 2. ajtó.</p><!-- /wp:paragraph -->";
}

function mono_setup_shipping_page(): string
{
    return '<!-- wp:heading --><h2>szállítás</h2><!-- /wp:heading -->'
        . '<!-- wp:paragraph --><p>A csomagot MPL-lel vagy GLS-sel küldjük, házhoz vagy csomagpontra – a pénztárban választod ki. A szállítási díjat a pénztár a választott mód szerint mutatja; 20 000 Ft feletti rendelésnél a szállítás ingyenes.</p><!-- /wp:paragraph -->'
        . '<!-- wp:paragraph --><p><strong>Véglegesítésre vár:</strong> a várható szállítási idő és a díjak.</p><!-- /wp:paragraph -->'
        . '<!-- wp:heading --><h2>fizetés</h2><!-- /wp:heading -->'
        . '<!-- wp:paragraph --><p>Bankkártyával fizethetsz a SimplePay biztonságos fizetőoldalán (Apple Pay és Google Pay is). A kártyaadatokat a SimplePay kezeli, a webshophoz nem jutnak el. A számlát elektronikusan, e-mailben küldjük.</p><!-- /wp:paragraph -->';
}

function mono_setup_impressum(): string
{
    return '<!-- wp:paragraph --><p><strong>Üzemeltető és forgalmazó:</strong> Reverb Content Kft.<br>Székhely: 1012 Budapest, Vérmező út 8. 2. em. 2. ajtó<br>Cégjegyzékszám: 01-09-470745 (Fővárosi Törvényszék Cégbírósága)<br>Adószám: 33132235-2-41<br>E-mail: hello@bymono.hu</p><!-- /wp:paragraph -->'
        . '<!-- wp:paragraph --><p><strong>Tárhelyszolgáltató:</strong> Kinsta Inc. (kinsta.com) – székhelycím: véglegesítésre vár; a szerver Németországban működik.</p><!-- /wp:paragraph -->'
        . '<!-- wp:paragraph --><p><strong>Webdesign és fejlesztés:</strong> Stratos Webdesign – stratosweb.hu</p><!-- /wp:paragraph -->';
}

/* ───────────── Admin oldal: Eszközök → mono beállítás ───────────── */

add_action('admin_menu', function () {
    add_management_page('mono beállítás', 'mono beállítás', 'manage_woocommerce', 'mono-setup', 'mono_setup_admin_page');
});

function mono_setup_admin_page(): void
{
    $log = null;
    if (isset($_POST['mono_setup']) && check_admin_referer('mono_setup')) {
        $log = mono_run_setup();
    }
    echo '<div class="wrap"><h1>mono beállítás</h1>';
    echo '<p>Létrehozza vagy frissíti a három terméket (15/30 ml változatokkal), az oldalakat, és beállítja a WooCommerce magyar alapértékeit. Többször is futtatható; a már beállított árakat nem írja felül.</p>';
    if ($log) {
        echo '<div class="notice notice-success"><ul style="list-style:disc;padding-left:1.5em">';
        foreach ($log as $line) {
            echo '<li>' . esc_html($line) . '</li>';
        }
        echo '</ul></div>';
    }
    $done = get_option('mono_setup_version');
    echo '<form method="post">';
    wp_nonce_field('mono_setup');
    submit_button($done ? 'Beállítás újrafuttatása' : 'Beállítás futtatása', 'primary', 'mono_setup');
    echo '</form></div>';
}
