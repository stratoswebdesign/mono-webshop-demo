<?php
/**
 * Stílus és szigetek.
 *
 *   assets/css/app.css        Tailwind-build (a demó globals.css-e + a WooCommerce-felületek)
 *   assets/islands/site.js    sima görgetés, fejléc, kosárfiók (Store API) – minden oldalon
 *   assets/islands/journey.js főoldali 3D termékutazás
 *   assets/islands/viewer.js  termékoldali forgatható 3D
 *
 * A szigetek ES-modulok (WP Script Modules API); a 3D kód csak ott töltődik, ahol kell.
 */

defined('ABSPATH') || exit;

function mono_asset_version(string $relative): string
{
    $file = MONO_DIR . '/assets/' . $relative;
    return file_exists($file) ? (string) filemtime($file) : MONO_VERSION;
}

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('mono', MONO_URI . '/assets/css/app.css', [], mono_asset_version('css/app.css'));

    wp_enqueue_script_module('mono-site', MONO_URI . '/assets/islands/site.js', [], mono_asset_version('islands/site.js'));

    if (is_front_page()) {
        wp_enqueue_script_module('mono-journey', MONO_URI . '/assets/islands/journey.js', [], mono_asset_version('islands/journey.js'));
    }
    if (function_exists('is_product') && is_product()) {
        $key = get_post_meta(get_queried_object_id(), '_mono_key', true);
        if (in_array($key, ['classic', 'sleep'], true)) {
            wp_enqueue_script_module('mono-viewer', MONO_URI . '/assets/islands/viewer.js', [], mono_asset_version('islands/viewer.js'));
        }
    }

    // A blokkszerkesztő stílusai a front-enden nem kellenek (a tartalmi oldalak egyszerű szövegek).
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
}, 20);

/** Betűk előtöltése: a nyitó kijelentés és a felület betűje. */
add_action('wp_head', function () {
    foreach (['outfit-latin-300-normal', 'cormorant-garamond-latin-300-normal'] as $font) {
        printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url(MONO_URI . "/assets/fonts/{$font}.woff2"));
    }
}, 2);

/** window.MONO – a szigetek adatai (ár, termék-azonosítók, Store API nonce). */
add_action('wp_head', function () {
    if (!function_exists('wc_get_cart_url')) {
        return;
    }
    $data = [
        'assetBase' => MONO_URI . '/assets',
        'home' => home_url('/'),
        'storeApi' => esc_url_raw(rest_url('wc/store/v1/')),
        'nonce' => wp_create_nonce('wc_store_api'),
        'urls' => [
            'cart' => wc_get_cart_url(),
            'checkout' => wc_get_checkout_url(),
            'shop' => wc_get_page_permalink('shop'),
        ],
        'freeShippingThreshold' => mono_free_shipping_threshold(),
        'products' => mono_products_for_js(),
    ];
    wp_print_inline_script_tag('window.MONO=' . wp_json_encode($data) . ';');
}, 1);

add_action('wp_head', function () {
    echo '<meta name="theme-color" media="(prefers-color-scheme: light)" content="#ece7dd">' . "\n";
    echo '<meta name="theme-color" media="(prefers-color-scheme: dark)" content="#0e0d0b">' . "\n";
    printf('<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url(MONO_URI . '/assets/icon.svg'));
}, 3);
