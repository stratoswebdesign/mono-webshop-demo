<?php
/**
 * Sablonsegédek – a demó kis komponenseinek (Logo, EmbossLine, PendingNote,
 * ProductTile, formatPrice) PHP-megfelelői.
 */

defined('ABSPATH') || exit;

/** Forintösszeg: 10990 → „10 990 Ft” (nem törő szóközzel, mint a demóban). */
function mono_price(float|int $amount): string
{
    $rounded = (int) round($amount);
    $digits = number_format(abs($rounded), 0, '', "\u{00A0}");
    return ($rounded < 0 ? '−' : '') . $digits . "\u{00A0}Ft";
}

/** A demó `public` mappájának fájljai: assets/… a témában. */
function mono_asset(string $path): string
{
    return MONO_URI . '/assets' . $path;
}

/** Oldal URL-je slug alapján (ha még nincs ilyen oldal, a főoldal + slug). */
function mono_page_url(string $slug): string
{
    $page = get_page_by_path($slug);
    return $page ? get_permalink($page) : home_url('/' . $slug . '/');
}

/** Navigációs cél feloldása (lásd mono_nav()). */
function mono_nav_url(string $target): string
{
    if ($target === 'shop') {
        return function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/termekek/');
    }
    if ($target === 'privacy') {
        return get_privacy_policy_url() ?: mono_page_url('adatkezeles');
    }
    [$type, $value] = explode(':', $target, 2);
    if ($type === 'product') {
        $product = mono_product($value);
        return $product ? $product['url'] : home_url('/');
    }
    return mono_page_url($value);
}

/** Igaz, ha a navigációs cél az aktuális oldal. */
function mono_nav_active(string $target): bool
{
    if ($target === 'shop') {
        return function_exists('is_shop') && (is_shop() || (is_product() && !in_array(get_post_meta(get_the_ID(), '_mono_key', true), ['bundle'], true)));
    }
    [$type, $value] = array_pad(explode(':', $target, 2), 2, '');
    if ($type === 'product') {
        return function_exists('is_product') && is_product() && get_post_meta(get_the_ID(), '_mono_key', true) === $value;
    }
    if ($type === 'page') {
        return is_page($value);
    }
    return false;
}

/** A mono szóvédjegy: a záró „o” bevágásával. */
function mono_logo(string $class = ''): string
{
    return '<span class="logo ' . esc_attr($class) . '">mon<span class="logo-o">o</span></span>';
}

/** A dombornyomott vonal vaknyomásként (EmbossLine). */
function mono_emboss(string $class = '', bool $wide = false): string
{
    static $motif = null;
    if ($motif === null) {
        $json = @file_get_contents(MONO_DIR . '/inc/motif.json');
        $motif = $json ? json_decode($json, true) : null;
    }
    if (!$motif) {
        return '';
    }
    $base = sprintf(
        '<svg viewBox="0 0 %d %d" class="emboss %s" aria-hidden="true" focusable="false"><path d="%s"/></svg>',
        $motif['width'],
        $motif['height'],
        esc_attr($wide ? 'block w-full md:hidden' : $class),
        esc_attr($motif['path'])
    );
    if (!$wide) {
        return $base;
    }
    return sprintf(
        '<div class="%s">%s<svg viewBox="0 0 %d %d" class="emboss hidden w-full md:block" aria-hidden="true" focusable="false"><path d="%s"/></svg></div>',
        esc_attr($class),
        $base,
        $motif['wideWidth'],
        $motif['height'],
        esc_attr($motif['widePath'])
    );
}

/** A véglegesített szöveg, vagy null. */
function mono_pending_text(string $key): ?string
{
    $text = trim((string) get_theme_mod('mono_pending_' . $key, ''));
    return $text === '' ? null : $text;
}

/** Véglegesítésre váró tartalom helye (PendingNote). */
function mono_pending(string $key, string $class = ''): string
{
    $fields = mono_pending_fields();
    if (!isset($fields[$key])) {
        return '';
    }
    $text = mono_pending_text($key);
    if ($text !== null) {
        return '<div class="copy ' . esc_attr($class) . '">' . wpautop(wp_kses_post($text)) . '</div>';
    }
    return sprintf(
        '<div class="border-l border-notice pl-4 %s"><p class="label text-[0.625rem] text-notice">Véglegesítésre vár</p><p class="copy mt-1 text-muted">%s</p></div>',
        esc_attr($class),
        esc_html($fields[$key][1])
    );
}

/** <img> a téma képeiből, kitöltő elrendezéssel (a next/image `fill` megfelelője). */
function mono_img(array $image, string $class = 'object-cover', array $attrs = []): string
{
    [$src, $alt] = $image;
    $attrs = array_merge(['loading' => 'lazy', 'decoding' => 'async'], $attrs);
    $extra = '';
    foreach ($attrs as $name => $value) {
        $extra .= sprintf(' %s="%s"', esc_attr($name), esc_attr((string) $value));
    }
    return sprintf(
        '<img src="%s" alt="%s" class="absolute inset-0 h-full w-full %s"%s>',
        esc_url(mono_asset($src)),
        esc_attr($alt),
        esc_attr($class),
        $extra
    );
}

/** Kosárba gomb: JS-sel a kosárfiókba tesz, JS nélkül a WooCommerce saját linkje. */
function mono_add_button(?array $product, string $label = 'Kosárba', string $class = ''): string
{
    if (!$product || !$product['purchasable']) {
        return '<span class="btn btn-outline ' . esc_attr($class) . '" aria-disabled="true">Hamarosan</span>';
    }
    return sprintf(
        '<a href="%s" data-mono-add="%d" rel="nofollow" class="btn btn-primary %s">%s</a>',
        esc_url(add_query_arg('add-to-cart', $product['add_id'], wc_get_cart_url())),
        $product['add_id'],
        esc_attr($class),
        esc_html($label)
    );
}

/** Termékcsempe (ProductTile): nagy kép, rajta apró felirat, ár, kosárba gomb. */
function mono_tile(string $key, string $class, array $opts = []): string
{
    $content = mono_product_content()[$key] ?? null;
    $product = mono_product($key);
    if (!$content || !$product) {
        return '';
    }
    $image = $opts['image'] ?? $content['card'];
    $tone = $content['kind'] === 'single' ? $content['tone'] : 'day';
    $eyebrow = $content['kind'] === 'bundle' ? '2 × 30 ml' : $content['routine']['label'] . ' · 30 ml';
    $compare = $product['compare_at'];
    $priority = !empty($opts['priority']);

    ob_start(); ?>
    <article data-tone="<?php echo esc_attr($tone); ?>" class="group relative overflow-hidden bg-bg text-fg <?php echo esc_attr($class); ?>">
        <a href="<?php echo esc_url($product['url']); ?>" aria-label="<?php echo esc_attr($content['name']); ?>" class="absolute inset-0">
            <?php echo mono_img($image, 'object-cover transition-transform duration-[2400ms] ease-[var(--ease-quiet)] group-hover:scale-[1.025]', $priority ? ['loading' => 'eager', 'fetchpriority' => 'high'] : []); ?>
        </a>
        <div class="on-image pointer-events-none absolute inset-x-0 bottom-0 flex items-end justify-between gap-6 p-5 md:p-8">
            <div>
                <p class="label"><?php echo esc_html($eyebrow); ?></p>
                <h2 class="title mt-2"><?php echo esc_html($content['name']); ?></h2>
            </div>
            <div class="pointer-events-auto flex shrink-0 flex-col items-end gap-3">
                <p class="tabular-nums">
                    <?php if ($compare && $compare > $product['price']) : ?>
                        <s class="mr-2 text-[0.8125rem] opacity-60"><span class="sr-only">Külön vásárolva: </span><?php echo esc_html(mono_price($compare)); ?></s>
                    <?php endif; ?>
                    <?php echo esc_html(mono_price($product['price'])); ?>
                </p>
                <?php echo mono_add_button($product, 'Kosárba', 'min-h-10 px-5'); ?>
            </div>
        </div>
    </article>
    <?php
    return (string) ob_get_clean();
}

/** Szállítási megjegyzés (ShippingNote) – a WooCommerce ingyenes küszöbéből. */
function mono_shipping_note(string $class = ''): string
{
    $threshold = mono_free_shipping_threshold();
    $text = 'MPL és GLS, házhoz vagy csomagpontra';
    if ($threshold) {
        $text .= ', ' . mono_price($threshold) . ' felett ingyenes';
    }
    return '<p class="' . esc_attr($class) . '">' . esc_html($text) . '.</p>';
}

/** Rövid stílus: --i változó a belépő animáció késleltetéséhez. */
function mono_i(int $i): string
{
    return 'style="--i:' . $i . '"';
}
