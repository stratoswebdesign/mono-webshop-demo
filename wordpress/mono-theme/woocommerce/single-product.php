<?php
/**
 * Termékoldal. A mono termékek saját elrendezést kapnak (_mono_key):
 *   classic, sleep → parts/product-single.php (a demó app/termekek/[slug])
 *   bundle         → parts/product-bundle.php (a demó app/paros-csomag)
 * Bármely más termék a WooCommerce alapsablonjával jelenik meg.
 */
defined('ABSPATH') || exit;
get_header();
while (have_posts()) :
    the_post();
    $key = get_post_meta(get_the_ID(), '_mono_key', true);
    if (in_array($key, ['classic', 'sleep'], true) && mono_product($key)) {
        get_template_part('parts/product-single', null, ['key' => $key]);
    } elseif ($key === 'bundle' && mono_product('bundle')) {
        get_template_part('parts/product-bundle');
    } else {
        echo '<div class="wrap mono-wc pt-32 lg:pt-40">';
        wc_get_template_part('content', 'single-product');
        echo '</div>';
    }
endwhile;
get_footer();
