<?php
/**
 * A reggeli és az esti landing (a demó RoutineLanding-je).
 * @var string $args['variant'] classic|sleep
 */
defined('ABSPATH') || exit;
$variant = $args['variant'];
$content = mono_product_content()[$variant];
$routine = mono_routines()[$variant];
$product = mono_product($variant);
$other_tone = $routine['other'][4];
?>
<section class="relative flex min-h-svh items-end overflow-hidden">
    <?php echo mono_img([$routine['scene'], $content['name'] . ' üveg – ' . mb_strtolower($routine['eyebrow'])], 'object-cover', ['loading' => 'eager', 'fetchpriority' => 'high']); ?>
    <div class="wrap relative flex flex-wrap items-end justify-between gap-x-10 gap-y-8 pb-10 pt-40 lg:pb-14">
        <div class="on-image max-w-[22rem]">
            <p class="label rise"><?php echo esc_html($routine['eyebrow']); ?></p>
            <h1 class="statement-lg rise mt-3 lowercase" <?php echo mono_i(1); ?>><?php echo esc_html($routine['title']); ?></h1>
            <p class="copy rise mt-4 opacity-85" <?php echo mono_i(2); ?>><?php echo esc_html($routine['intro']); ?></p>
        </div>
        <?php if ($product) : ?>
            <div class="rise flex items-center gap-5" <?php echo mono_i(3); ?>>
                <p class="on-image text-right">
                    <span class="block"><?php echo esc_html($content['name']); ?></span>
                    <span class="block tabular-nums opacity-70"><?php echo esc_html(mono_price($product['price'])); ?></span>
                </p>
                <?php echo mono_add_button($product); ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="wrap py-24 lg:py-40" aria-label="<?php echo esc_attr($routine['eyebrow']); ?>">
    <div class="grid gap-x-16 gap-y-12 md:grid-cols-3">
        <?php foreach ($routine['moments'] as [$title, $text]) : ?>
            <div class="max-w-xs">
                <h2 class="statement lowercase"><?php echo esc_html($title); ?></h2>
                <p class="copy mt-4 text-muted"><?php echo esc_html($text); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
    <p class="mt-14 max-w-md text-[0.8125rem] text-muted">Az adagolásra a termék címkéjén szereplő útmutatás az irányadó; a részletes leírás a termékoldalra kerül.</p>
</section>

<section aria-label="Képek" class="grid gap-px md:grid-cols-2">
    <div class="relative aspect-[4/5] overflow-hidden bg-surface"><?php echo mono_img($content['card']); ?></div>
    <div class="relative aspect-[4/5] overflow-hidden bg-surface"><?php echo mono_img($routine['hero'], 'object-cover', ['style' => 'object-position:' . $routine['focus']]); ?></div>
</section>

<?php if ($product) : ?>
<section class="wrap py-24 lg:py-40" aria-labelledby="landing-termek">
    <div class="mx-auto flex max-w-md flex-col items-center text-center">
        <p class="label text-muted"><?php echo esc_html($content['name']); ?> · 15 / 30 ml</p>
        <h2 id="landing-termek" class="statement-lg mt-4 lowercase"><?php echo esc_html($routine['closing'][0]); ?></h2>
        <p class="copy mt-5 text-muted"><?php echo esc_html($routine['closing'][1]); ?></p>
        <p class="mt-7 text-[1.25rem] tabular-nums"><?php echo esc_html(mono_price($product['price'])); ?> <span class="text-[0.8125rem] text-muted">/ 30 ml</span></p>
        <?php echo mono_add_button($product, 'Kosárba', 'mt-5 w-full max-w-64'); ?>
        <a href="<?php echo esc_url($product['url']); ?>" class="label link-line mt-6">Kiszerelések és 3D nézet</a>
    </div>
</section>
<?php endif; ?>

<section aria-label="További ajánlatok" class="grid gap-px md:grid-cols-2">
    <a href="<?php echo esc_url(mono_page_url($routine['other'][2])); ?>" data-tone="<?php echo esc_attr($other_tone); ?>"
       class="group relative flex aspect-[4/5] items-end overflow-hidden bg-bg text-fg md:aspect-auto md:h-[70svh]">
        <?php echo mono_img([$routine['other'][3], ''], 'object-cover transition-transform duration-[2400ms] ease-[var(--ease-quiet)] group-hover:scale-[1.025]'); ?>
        <div class="on-image relative p-5 md:p-8">
            <p class="label"><?php echo esc_html($routine['other'][0]); ?></p>
            <p class="title mt-2"><?php echo esc_html($routine['other'][1]); ?></p>
        </div>
    </a>
    <?php echo mono_tile('bundle', 'aspect-[4/5] md:aspect-auto md:h-[70svh]'); ?>
</section>
