<?php
/**
 * mono menthol drops / mono sleep termékoldal (a demó app/termekek/[slug]/page.tsx).
 * @var string $args['key'] classic|sleep
 */
defined('ABSPATH') || exit;
$key = $args['key'];
$all = mono_product_content();
$content = $all[$key];
$product = mono_product($key);
$other_key = $key === 'classic' ? 'sleep' : 'classic';
$other = $all[$other_key];
$bundle = mono_product('bundle');
$routine = mono_routines()[$key];
[, $macro_label, $macro_cap] = $content['gallery'];
$wc_description = trim((string) $product['product']->get_description());
?>
<div class="lg:grid lg:grid-cols-[minmax(0,1.45fr)_minmax(0,1fr)]">
    <div data-gallery class="relative h-[78svh] min-h-[30rem] lg:sticky lg:top-0 lg:h-svh">
        <div data-mono-viewer="<?php echo esc_attr($key); ?>" class="absolute inset-0">
            <div class="stage stage-viewer absolute inset-0">
                <?php printf('<img src="%s" alt="%s" class="stage-poster select-none" fetchpriority="high" decoding="async" draggable="false">', esc_url(mono_asset($content['tone'] === 'night' ? '/journey/este-still.webp' : '/journey/reggel-still.webp')), esc_attr($content['name'] . ' üveg')); ?>
            </div>
        </div>
        <img data-gallery-photo hidden alt="" class="absolute inset-0 h-full w-full object-cover" decoding="async">

        <div role="group" aria-label="Nézetek" class="absolute bottom-5 left-5 flex gap-3 md:left-10 lg:bottom-auto lg:left-auto lg:right-6 lg:top-1/2 lg:-translate-y-1/2 lg:flex-col">
            <button type="button" data-gallery-item aria-pressed="true" aria-label="Forgatható 3D nézet" class="gallery-thumb grid place-items-center bg-bg/70 backdrop-blur">
                <span class="label text-[0.5625rem]">3D</span>
            </button>
            <?php foreach ($content['gallery'] as [$src, $alt]) : ?>
                <button type="button" data-gallery-item aria-pressed="false" data-src="<?php echo esc_url(mono_asset($src)); ?>" data-alt="<?php echo esc_attr($alt); ?>" aria-label="<?php echo esc_attr('Kép: ' . $alt); ?>" class="gallery-thumb">
                    <?php echo mono_img([$src, '']); ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="flex flex-col justify-center px-5 py-12 md:px-10 lg:min-h-svh lg:px-14 lg:pb-20 lg:pt-32 xl:px-20">
        <div class="max-w-md">
            <nav aria-label="Morzsamenü" class="label text-muted">
                <a href="<?php echo esc_url(mono_nav_url('shop')); ?>" class="link-line">Termékek</a>
                <span aria-hidden="true"> / </span>
                <span aria-current="page"><?php echo esc_html($content['short']); ?></span>
            </nav>

            <?php woocommerce_output_all_notices(); ?>

            <h1 class="statement-lg mt-8"><?php echo esc_html($product['name']); ?></h1>
            <p class="label mt-4 text-muted">Folyékony étrend-kiegészítő · <span data-variant-size><?php
                $current = array_values(array_filter($product['variations'], fn($v) => $v['id'] === $product['add_id']));
                echo esc_html($current[0]['size'] ?? '30 ml'); ?></span></p>
            <p class="mt-6 text-[1.25rem] tabular-nums" data-variant-price><?php echo esc_html(mono_price($product['price'])); ?></p>

            <div class="copy mt-6 space-y-3 text-muted">
                <?php if ($wc_description !== '') {
                    echo wp_kses_post(wpautop($wc_description));
                } else {
                    foreach ($content['description'] as $p) {
                        echo '<p>' . esc_html($p) . '</p>';
                    }
                } ?>
            </div>

            <div class="mt-9">
                <p class="label text-muted" id="valtozat-cim">Változat</p>
                <ul aria-labelledby="valtozat-cim" class="mt-3 flex gap-8">
                    <?php foreach (['classic', 'sleep'] as $option) :
                        $is = $option === $key;
                        $option_product = mono_product($option); ?>
                        <li>
                            <a href="<?php echo esc_url($option_product['url'] ?? '#'); ?>" <?php echo $is ? 'aria-current="page"' : ''; ?>
                               class="relative block pb-2.5 transition-opacity duration-500 <?php echo $is ? 'after:absolute after:inset-x-0 after:bottom-0 after:h-px after:bg-fg' : 'opacity-50 hover:opacity-100'; ?>">
                                <span class="block"><?php echo esc_html($all[$option]['short']); ?></span>
                                <span class="block text-[0.75rem] text-muted"><?php echo esc_html($all[$option]['routine']['label']); ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="mt-9">
                <?php get_template_part('parts/purchase', null, ['product' => $product]); ?>
                <?php echo mono_shipping_note('mt-4 text-[0.8125rem] text-muted'); ?>
            </div>

            <?php if ($bundle && $bundle['compare_at'] > $bundle['price']) : ?>
                <p class="mt-8 text-[0.8125rem]">
                    <a href="<?php echo esc_url($bundle['url']); ?>" class="link-line">Páros csomagban a <?php echo esc_html($other['name']); ?> üveggel <?php echo esc_html(mono_price($bundle['price'])); ?></a>
                    <span class="text-muted"> – <?php echo esc_html(mono_price($bundle['compare_at'] - $bundle['price'])); ?> megtakarítás</span>
                </p>
            <?php endif; ?>

            <div class="mt-12">
                <details class="border-t border-line" open>
                    <summary class="label flex items-center justify-between gap-6 py-5">Termékjellemzők<span aria-hidden="true" class="details-mark text-base font-light leading-none">+</span></summary>
                    <dl class="mb-6 space-y-2.5">
                        <?php foreach ($content['facts'] as [$label, $value]) : ?>
                            <div class="grid grid-cols-[7rem_1fr] gap-4"><dt class="text-muted"><?php echo esc_html($label); ?></dt><dd><?php echo esc_html($value); ?></dd></div>
                        <?php endforeach; ?>
                    </dl>
                </details>
                <?php foreach ($content['pending'] as $field) : ?>
                    <details class="border-t border-line">
                        <summary class="label flex items-center justify-between gap-6 py-5"><?php echo esc_html(mono_pending_fields()[$field][0]); ?><span aria-hidden="true" class="details-mark text-base font-light leading-none">+</span></summary>
                        <?php echo mono_pending($field, 'mb-6'); ?>
                    </details>
                <?php endforeach; ?>
                <p class="border-t border-line pt-5 text-[0.8125rem] text-muted"><?php echo esc_html(mono_supplement_notice()); ?></p>
            </div>
        </div>
    </div>
</div>

<section aria-label="Részletek közelről" class="mt-px grid gap-px md:grid-cols-2">
    <?php foreach ([[$macro_label, 'A vonal', 'Dombornyomás, nem nyomat.'], [$macro_cap, 'Pipetta', 'Bordázott kupak, gumipipetta, üvegcső.']] as [$image, $label, $text]) : ?>
        <figure class="relative aspect-[3/2] overflow-hidden bg-surface">
            <?php echo mono_img($image); ?>
            <figcaption class="on-image absolute bottom-0 left-0 p-5 md:p-8">
                <p class="label"><?php echo esc_html($label); ?></p>
                <p class="copy mt-1 opacity-80"><?php echo esc_html($text); ?></p>
            </figcaption>
        </figure>
    <?php endforeach; ?>
</section>

<section aria-labelledby="rutin-cim" class="relative mt-px flex min-h-[80svh] items-end overflow-hidden">
    <?php echo mono_img($routine['hero'], 'object-cover', ['style' => 'object-position:' . $routine['focus']]); ?>
    <div class="wrap relative pb-12 pt-40 lg:pb-16">
        <div class="on-image max-w-[21rem]">
            <p class="label"><?php echo esc_html($routine['eyebrow']); ?></p>
            <h2 id="rutin-cim" class="statement-lg mt-3 lowercase"><?php echo esc_html($routine['title']); ?></h2>
            <p class="copy mt-4 opacity-85"><?php echo esc_html($routine['intro']); ?></p>
            <a href="<?php echo esc_url(mono_page_url($content['routine']['page'])); ?>" class="btn btn-outline mt-7"><?php echo esc_html($content['routine']['label']); ?></a>
        </div>
    </div>
</section>

<?php echo mono_tile($other_key, 'mt-px aspect-[4/5] md:aspect-auto md:h-[80svh] md:min-h-[32rem]');
