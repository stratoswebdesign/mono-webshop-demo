<?php
/** Páros csomag (a demó app/paros-csomag/page.tsx). */
defined('ABSPATH') || exit;
$all = mono_product_content();
$content = $all['bundle'];
$product = mono_product('bundle');
$list = $product['compare_at'];
$saving = $list ? max(0, $list - $product['price']) : 0;
?>
<section class="relative flex min-h-svh items-end overflow-hidden">
    <?php echo mono_img($content['hero'], 'object-cover', ['loading' => 'eager', 'fetchpriority' => 'high']); ?>
    <div class="wrap relative flex flex-wrap items-end justify-between gap-x-10 gap-y-8 pb-10 pt-40 lg:pb-14">
        <div class="on-image max-w-[22rem]">
            <p class="label rise">Páros csomag · 2 × 30 ml</p>
            <h1 class="statement-lg rise mt-3 lowercase" <?php echo mono_i(1); ?>>reggelre és estére.</h1>
            <p class="copy rise mt-4 opacity-85" <?php echo mono_i(2); ?>><?php echo esc_html($content['summary']); ?></p>
        </div>
        <div class="rise w-full max-w-[19rem]" <?php echo mono_i(3); ?>>
            <?php woocommerce_output_all_notices(); ?>
            <p class="on-image text-[1.25rem] tabular-nums">
                <?php echo esc_html(mono_price($product['price'])); ?>
                <?php if ($saving > 0) : ?><s class="ml-3 text-[0.8125rem] opacity-60"><span class="sr-only">Külön vásárolva: </span><?php echo esc_html(mono_price($list)); ?></s><?php endif; ?>
            </p>
            <div class="mt-4"><?php get_template_part('parts/purchase', null, ['product' => $product]); ?></div>
        </div>
    </div>
</section>

<section class="wrap grid gap-x-20 gap-y-14 py-24 lg:grid-cols-2 lg:py-40">
    <div class="max-w-md">
        <h2 class="statement lowercase">a két üveg, együtt.</h2>
        <div class="copy mt-6 space-y-3 text-muted">
            <?php foreach ($content['description'] as $p) {
                echo '<p>' . esc_html($p) . '</p>';
            } ?>
        </div>
        <?php echo mono_shipping_note('mt-6 text-[0.8125rem] text-muted'); ?>
    </div>

    <div class="max-w-md lg:justify-self-end">
        <h2 class="label text-muted">A csomag tartalma</h2>
        <ul class="mt-4 border-t border-line">
            <?php foreach ($content['contains'] as $key) :
                $item = mono_product($key);
                $c = $all[$key]; ?>
                <li class="flex items-baseline justify-between gap-6 border-b border-line py-4">
                    <div>
                        <a href="<?php echo esc_url($item['url'] ?? '#'); ?>" class="link-line"><?php echo esc_html($c['name']); ?></a>
                        <p class="text-[0.8125rem] text-muted"><?php echo esc_html($c['routine']['label']); ?> · 30 ml</p>
                    </div>
                    <?php if ($item) : ?><span class="shrink-0 tabular-nums text-muted"><?php echo esc_html(mono_price($item['price'])); ?></span><?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <dl class="mt-5 space-y-2">
            <?php if ($saving > 0) : ?>
                <div class="flex justify-between gap-6"><dt class="text-muted">Külön vásárolva</dt><dd class="tabular-nums"><?php echo esc_html(mono_price($list)); ?></dd></div>
                <div class="flex justify-between gap-6"><dt class="text-muted">Megtakarítás</dt><dd class="tabular-nums"><?php echo esc_html(mono_price(-$saving)); ?></dd></div>
            <?php endif; ?>
            <div class="flex items-baseline justify-between gap-6 border-t border-line pt-4 text-[1.125rem]"><dt>Páros csomag</dt><dd class="tabular-nums"><?php echo esc_html(mono_price($product['price'])); ?></dd></div>
        </dl>
    </div>
</section>

<section aria-labelledby="csomagolas-cim" class="relative flex min-h-[70svh] items-end overflow-hidden">
    <?php echo mono_img($content['box']); ?>
    <div class="wrap relative pb-10 pt-40 lg:pb-14">
        <div class="on-image max-w-[21rem]">
            <p class="label">A csomagolás</p>
            <h2 id="csomagolas-cim" class="statement mt-3 lowercase">a vonal a dobozon folytatódik.</h2>
        </div>
    </div>
</section>

<section aria-label="A két termék" class="mt-px grid gap-px md:grid-cols-2">
    <?php foreach ($content['contains'] as $key) {
        echo mono_tile($key, 'aspect-[4/5] md:aspect-auto md:h-[80svh] md:min-h-[32rem]');
    } ?>
</section>
<p class="wrap pt-10 text-[0.8125rem] text-muted"><?php echo esc_html(mono_supplement_notice()); ?></p>
