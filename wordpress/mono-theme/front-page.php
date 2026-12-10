<?php
/**
 * Főoldal (a demó app/page.tsx).
 *
 * A #mono-journey elembe a journey.js tölti a görgetéssel vezérelt 3D
 * termékutazást. Addig – és JS nélkül, a keresőknek – ugyanaz a történet
 * álló, renderelt képekkel látszik (a demó JourneyStatic-je).
 */
defined('ABSPATH') || exit;
get_header();
?>
<div id="mono-journey">
    <section aria-label="mono – termékutazás">
        <?php foreach (mono_journey() as $index => $chapter) :
            $product = mono_product($chapter['product']);
            $tag = $index === 0 ? 'h1' : 'h2'; ?>
            <div data-tone="<?php echo esc_attr($chapter['tone']); ?>" class="relative flex min-h-svh items-end bg-bg text-fg">
                <?php echo mono_img([$chapter['image'], $chapter['alt']], 'object-cover', $index === 0 ? ['loading' => 'eager', 'fetchpriority' => 'high'] : []); ?>
                <div class="wrap relative pb-16 pt-40">
                    <div class="on-image max-w-[21rem]">
                        <p class="label"><?php echo esc_html($chapter['label']); ?></p>
                        <<?php echo $tag; ?> class="statement-lg mt-3 whitespace-pre-line lowercase"><?php echo esc_html($chapter['statement']); ?></<?php echo $tag; ?>>
                        <p class="copy mt-4 opacity-80"><?php echo esc_html($chapter['text']); ?></p>
                        <?php if ($product && ($index === 0 || $index >= 4)) : ?>
                            <div class="mt-6 flex items-center gap-5">
                                <?php echo mono_add_button($product); ?>
                                <span class="tabular-nums"><?php echo esc_html(mono_price($product['price'])); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
</div>

<section aria-labelledby="valasztas-cim" data-tone="day" class="bg-bg text-fg">
    <div class="wrap pb-10 pt-24 lg:pb-14 lg:pt-36">
        <p class="label text-muted">Válassz</p>
        <h2 id="valasztas-cim" class="statement-lg mt-3 lowercase">melyikkel kezded?</h2>
    </div>
    <div class="grid gap-px md:grid-cols-2">
        <?php foreach (['classic', 'sleep'] as $key) {
            echo mono_tile($key, 'aspect-[4/5] md:aspect-auto md:h-[88svh] md:min-h-[34rem]');
        } ?>
    </div>
    <?php $bundle = mono_product_content()['bundle'];
    echo mono_tile('bundle', 'mt-px aspect-[4/5] md:aspect-auto md:h-[80svh] md:min-h-[32rem]', ['image' => $bundle['hero']]); ?>
</section>
<?php
get_footer();
