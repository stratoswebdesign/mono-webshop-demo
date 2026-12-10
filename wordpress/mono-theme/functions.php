<?php
/**
 * mono – WooCommerce-téma.
 *
 * Felépítés:
 *   inc/content.php      a demó szövegei és képei (termékutazás, rutinok, GYIK, véglegesítésre váró mezők)
 *   inc/helpers.php      sablonsegédek (ár, logó, vaknyomás, csempe, kép)
 *   inc/catalog.php      a három mono termék kikeresése a WooCommerce-ből (_mono_key meta)
 *   inc/assets.php       stílus, szigetek (3D, kosárfiók), window.MONO
 *   inc/woocommerce.php  WooCommerce-beállítások és -igazítások
 *   inc/setup.php        termékek, oldalak, beállítások (Eszközök → mono beállítás)
 *   inc/cli.php          ugyanez WP-CLI-ből: `wp mono setup`
 */

defined('ABSPATH') || exit;

define('MONO_VERSION', '1.0.0');
define('MONO_DIR', get_template_directory());
define('MONO_URI', get_template_directory_uri());

require MONO_DIR . '/inc/content.php';
require MONO_DIR . '/inc/helpers.php';
require MONO_DIR . '/inc/catalog.php';
require MONO_DIR . '/inc/assets.php';
require MONO_DIR . '/inc/woocommerce.php';
require MONO_DIR . '/inc/contact.php';
require MONO_DIR . '/inc/setup.php';

if (defined('WP_CLI') && WP_CLI) {
    require MONO_DIR . '/inc/cli.php';
}

add_action('after_setup_theme', function () {
    load_theme_textdomain('mono', MONO_DIR . '/languages');
    add_theme_support('title-tag');
    add_theme_support('html5', ['search-form', 'comment-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets']);
    add_theme_support('responsive-embeds');
    add_theme_support('woocommerce', [
        'thumbnail_image_width' => 600,
        'single_image_width' => 1500,
        'product_grid' => ['default_columns' => 2, 'max_columns' => 2],
    ]);
});

/** A napszak (day/night) – a demó SiteShell logikája szerint. */
function mono_tone(): string
{
    if (is_front_page()) {
        return 'day';
    }
    if (is_page('este')) {
        return 'night';
    }
    if (function_exists('is_product') && is_product()) {
        $key = get_post_meta(get_the_ID(), '_mono_key', true);
        return $key === 'sleep' ? 'night' : 'day';
    }
    return 'day';
}

add_filter('body_class', function (array $classes) {
    $classes[] = 'bg-bg text-fg';
    return $classes;
});

/** Keresőrobotok: amíg a MONO_NOINDEX igaz (wp-config.php), az oldal rejtve marad. */
add_filter('wp_robots', function (array $robots) {
    if (defined('MONO_NOINDEX') && MONO_NOINDEX) {
        $robots['noindex'] = true;
        $robots['nofollow'] = true;
    }
    return $robots;
});

add_filter('document_title_separator', fn() => '·');
