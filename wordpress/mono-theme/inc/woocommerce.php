<?php
/**
 * WooCommerce-igazítások.
 *
 * A kosár, a pénztár és a fiók a WooCommerce saját (klasszikus, shortcode-os)
 * felülete marad – így a SimplePay, a Számlázz.hu, az MPL/GLS csomagpont-
 * pluginok és a magyar mezősorrend (HuCommerce) változtatás nélkül működik –,
 * a megjelenést a téma CSS-e adja (assets/css/app.css, „woocommerce” réteg).
 */

defined('ABSPATH') || exit;

/* ───────────── Stílusok: a WooCommerce sajátjai helyett a témáé ───────────── */

add_filter('woocommerce_enqueue_styles', '__return_empty_array');

add_action('wp_enqueue_scripts', function () {
    // A blokkos kosár/pénztár stílusai nem kellenek: klasszikus felületet használunk.
    wp_dequeue_style('wc-blocks-style');
    wp_dequeue_style('wc-blocks-vendors-style');
}, 100);

/* ───────────── Sablonkeretek ───────────── */

// Oldalsáv, morzsamenü és a WooCommerce saját keretei kikerülnek: a sablonok saját elrendezést adnak.
remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);

/** Egy kosársorban legfeljebb 10 db (a demó shopConfig.maxQuantityPerLine). */
add_filter('woocommerce_quantity_input_max', fn($max) => $max > 0 ? min($max, 10) : 10);
add_filter('woocommerce_store_api_product_quantity_maximum', fn($max) => min((int) $max, 10));

/* ───────────── Ingyenes szállítás küszöbe ───────────── */

/**
 * Az ingyenes szállítás küszöbe a WooCommerce szállítási beállításaiból
 * (az első aktív „Ingyenes szállítás” mód minimális rendelési összege).
 * Felülírható: add_filter('mono_free_shipping_threshold', fn() => 20000);
 */
function mono_free_shipping_threshold(): ?float
{
    static $value = false;
    if ($value !== false) {
        return $value;
    }
    $value = null;
    if (class_exists('WC_Shipping_Zones')) {
        $zones = WC_Shipping_Zones::get_zones();
        $zones[] = ['shipping_methods' => (new WC_Shipping_Zone(0))->get_shipping_methods()];
        foreach ($zones as $zone) {
            foreach ($zone['shipping_methods'] as $method) {
                if ($method->id === 'free_shipping' && $method->is_enabled() && in_array($method->get_option('requires'), ['min_amount', 'either'], true)) {
                    $min = (float) $method->get_option('min_amount');
                    if ($min > 0) {
                        $value = $value === null ? $min : min($value, $min);
                    }
                }
            }
        }
    }
    $value = apply_filters('mono_free_shipping_threshold', $value);
    return $value;
}

/* ───────────── Pénztár ───────────── */

/** A pénztár tetején: vissza a kosárhoz + kötelező jelölés. */
add_action('woocommerce_before_checkout_form', function () {
    echo '<p class="mb-10 text-[0.8125rem] text-muted">' . esc_html(mono_supplement_notice()) . '</p>';
}, 5);

/** Gombfeliratok a demó hangján. */
add_filter('woocommerce_order_button_text', fn() => 'Megrendelés és fizetés');
add_filter('woocommerce_product_single_add_to_cart_text', fn() => 'Kosárba');
add_filter('woocommerce_product_add_to_cart_text', fn() => 'Kosárba');

/** A kosár üres állapota: a demó mondata. */
remove_action('woocommerce_cart_is_empty', 'wc_empty_cart_message', 10);
add_action('woocommerce_cart_is_empty', function () {
    echo '<p class="title lowercase">a kosarad még üres.</p>';
});
add_filter('woocommerce_return_to_shop_text', fn() => 'Termékek megtekintése');

/** A kosároldal „keresztértékesítés” blokkja helyett a páros csomag ajánlata (lásd lent). */
remove_action('woocommerce_cart_collaterals', 'woocommerce_cross_sell_display');

/**
 * Páros-ajánlat a kosárban (a demó BundleHint-je): ha a két 30 ml-es üveg
 * külön van a kosárban, felajánlja a csomagot.
 */
add_action('woocommerce_before_cart_table', function () {
    $classic = mono_product('classic');
    $sleep = mono_product('sleep');
    $bundle = mono_product('bundle');
    if (!$classic || !$sleep || !$bundle || !WC()->cart) {
        return;
    }
    $qty = [$classic['add_id'] => 0, $sleep['add_id'] => 0];
    foreach (WC()->cart->get_cart() as $item) {
        $id = $item['variation_id'] ?: $item['product_id'];
        if (isset($qty[$id])) {
            $qty[$id] += $item['quantity'];
        }
    }
    $pairs = min($qty);
    $saving = ($bundle['compare_at'] ?? 0) - $bundle['price'];
    if ($pairs < 1 || $saving <= 0) {
        return;
    }
    $url = wp_nonce_url(add_query_arg('mono-bundle-swap', $pairs, wc_get_cart_url()), 'mono-bundle-swap');
    printf(
        '<div class="mb-8 flex flex-wrap items-center justify-between gap-x-6 gap-y-3 bg-surface p-4"><p class="text-[0.9375rem]">Páros csomagként <strong class="font-normal">%s</strong> kedvezőbb.</p><a href="%s" class="link-line text-[0.9375rem] font-normal">Váltás páros csomagra</a></div>',
        esc_html(mono_price($saving * $pairs)),
        esc_url($url)
    );
});

add_action('wp_loaded', function () {
    if (empty($_GET['mono-bundle-swap']) || !function_exists('WC') || !WC()->cart) {
        return;
    }
    if (!wp_verify_nonce($_GET['_wpnonce'] ?? '', 'mono-bundle-swap')) {
        return;
    }
    $classic = mono_product('classic');
    $sleep = mono_product('sleep');
    $bundle = mono_product('bundle');
    if (!$classic || !$sleep || !$bundle) {
        return;
    }
    $pairs = max(0, (int) $_GET['mono-bundle-swap']);
    foreach ([$classic['add_id'], $sleep['add_id']] as $id) {
        $left = $pairs;
        foreach (WC()->cart->get_cart() as $key => $item) {
            if ($left < 1) {
                break;
            }
            if (($item['variation_id'] ?: $item['product_id']) === $id) {
                $take = min($left, $item['quantity']);
                WC()->cart->set_quantity($key, $item['quantity'] - $take);
                $left -= $take;
            }
        }
    }
    WC()->cart->add_to_cart($bundle['id'], $pairs);
    wc_add_notice('A két üveget páros csomagra cseréltük.');
    wp_safe_redirect(wc_get_cart_url());
    exit;
});

/* ───────────── Termékoldal ───────────── */

/** A termékoldal SEO-címe és leírása a mono szövegeiből, ha a termékben nincs rövid leírás. */
add_filter('woocommerce_short_description', function ($excerpt) {
    if ($excerpt || !is_product()) {
        return $excerpt;
    }
    $key = get_post_meta(get_the_ID(), '_mono_key', true);
    return mono_product_content()[$key]['summary'] ?? $excerpt;
});

/** A WooCommerce strukturált adatai maradnak (Product schema), a márka hozzáadásával. */
add_filter('woocommerce_structured_data_product', function ($markup) {
    $markup['brand'] = ['@type' => 'Brand', 'name' => 'mono'];
    return $markup;
});
