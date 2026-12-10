<?php
/**
 * A három mono termék a WooCommerce-ből.
 *
 * A termékeket a `_mono_key` meta azonosítja (classic | sleep | bundle) –
 * ezt a `wp mono setup` állítja be, és a termék szerkesztőjében, az
 * „Egyedi mezők” dobozban látszik. Így a slug vagy a név szabadon módosítható.
 */

defined('ABSPATH') || exit;

/**
 * @return array{id:int,key:string,product:WC_Product,name:string,url:string,price:float,
 *               compare_at:?float,add_id:int,purchasable:bool,
 *               variations:array<int,array{id:int,size:string,price:float,in_stock:bool}>}|null
 */
function mono_product(string $key): ?array
{
    static $cache = [];
    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }
    if (!function_exists('wc_get_products')) {
        return $cache[$key] = null;
    }

    $found = wc_get_products([
        'limit' => 1,
        'status' => 'publish',
        'meta_key' => '_mono_key',
        'meta_value' => $key,
    ]);
    $product = $found[0] ?? null;
    if (!$product instanceof WC_Product) {
        return $cache[$key] = null;
    }

    $variations = [];
    $add_id = $product->get_id();
    $price = (float) wc_get_price_to_display($product);

    if ($product->is_type('variable')) {
        foreach ($product->get_children() as $child_id) {
            $variation = wc_get_product($child_id);
            if (!$variation || !$variation->is_purchasable() || $variation->get_status() !== 'publish') {
                continue;
            }
            $size = implode(' · ', array_map('wc_clean', array_values($variation->get_variation_attributes(false))));
            $size = $size !== '' ? $size : $variation->get_name();
            foreach ($variation->get_attributes() as $taxonomy => $slug) {
                $term = taxonomy_exists($taxonomy) ? get_term_by('slug', $slug, $taxonomy) : null;
                if ($term) {
                    $size = $term->name;
                }
            }
            $variations[] = [
                'id' => $variation->get_id(),
                'size' => $size,
                'price' => (float) wc_get_price_to_display($variation),
                'in_stock' => $variation->is_in_stock(),
            ];
        }
        // Növekvő kiszerelés szerint (15 ml, 30 ml).
        usort($variations, fn($a, $b) => (int) $a['size'] <=> (int) $b['size']);
        // Egy kattintással a nagyobb (30 ml-es) kiszerelés kerül a kosárba – a 3D és a csempék is azt mutatják.
        $default = null;
        foreach ($variations as $v) {
            if ($v['in_stock']) {
                $default = $v;
            }
        }
        $default = $default ?? end($variations) ?: null;
        if ($default) {
            $add_id = $default['id'];
            $price = $default['price'];
        }
    }

    $data = [
        'id' => $product->get_id(),
        'key' => $key,
        'product' => $product,
        'name' => $product->get_name(),
        'url' => get_permalink($product->get_id()),
        'price' => $price,
        'compare_at' => null,
        'add_id' => $add_id,
        'purchasable' => $product->is_purchasable() && $product->is_in_stock(),
        'variations' => $variations,
    ];
    $cache[$key] = $data;

    // A páros csomag „külön vásárolva” ára: a két 30 ml-es üveg összege.
    if ($key === 'bundle') {
        $classic = mono_product('classic');
        $sleep = mono_product('sleep');
        if ($classic && $sleep) {
            $cache[$key]['compare_at'] = $classic['price'] + $sleep['price'];
        }
    }

    return $cache[$key];
}

/** A window.MONO.products adatai a JS-szigeteknek. */
function mono_products_for_js(): array
{
    $out = [];
    foreach (['classic', 'sleep', 'bundle'] as $key) {
        $p = mono_product($key);
        if (!$p) {
            continue;
        }
        $out[$key] = [
            'id' => $p['id'],
            'addId' => $p['add_id'],
            'price' => $p['price'],
            'url' => $p['url'],
            'name' => $p['name'],
            'variations' => array_map(fn($v) => [
                'id' => $v['id'],
                'size' => $v['size'],
                'price' => $v['price'],
                'inStock' => $v['in_stock'],
            ], $p['variations']),
        ];
    }
    return $out;
}

