<?php
/**
 * Vásárlópanel (a demó PurchasePanel-je): kiszerelés + mennyiség + kosárba.
 * JS-sel a kosárfiókba tesz (Store API), JS nélkül a WooCommerce hagyományos űrlapküldése fut.
 * @var array $args['product'] mono_product()
 */
defined('ABSPATH') || exit;
$product = $args['product'];
$name = $product['name'];
?>
<form data-purchase="<?php echo (int) $product['add_id']; ?>" method="post" action="<?php echo esc_url($product['url']); ?>" enctype="multipart/form-data">
    <?php if ($product['variations']) : ?>
        <fieldset class="mb-9">
            <legend class="label text-muted">Kiszerelés</legend>
            <div class="mt-3 flex gap-3">
                <?php foreach ($product['variations'] as $v) : ?>
                    <label class="size-option">
                        <input type="radio" name="add-to-cart" value="<?php echo (int) $v['id']; ?>" class="sr-only"
                               data-price="<?php echo esc_attr((string) $v['price']); ?>" data-size="<?php echo esc_attr($v['size']); ?>"
                               <?php checked($v['id'], $product['add_id']); ?> <?php disabled(!$v['in_stock']); ?>>
                        <span class="block"><?php echo esc_html($v['size']); ?></span>
                        <span class="block text-[0.75rem] tabular-nums text-muted"><?php echo esc_html($v['in_stock'] ? mono_price($v['price']) : 'Elfogyott'); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>
    <?php else : ?>
        <input type="hidden" name="add-to-cart" value="<?php echo (int) $product['add_id']; ?>">
    <?php endif; ?>

    <div class="flex items-stretch gap-3">
        <div role="group" aria-label="<?php echo esc_attr($name); ?> mennyisége" class="inline-flex items-stretch border border-[color-mix(in_srgb,var(--fg)_45%,transparent)]">
            <button type="button" data-step="-1" disabled aria-label="Mennyiség csökkentése" class="grid min-h-[2.875rem] w-10 place-items-center transition-opacity disabled:opacity-25">−</button>
            <span aria-live="polite" data-qty-value class="grid w-7 place-items-center text-[0.8125rem] tabular-nums">1</span>
            <input type="hidden" name="quantity" value="1" max="10" data-qty-input>
            <button type="button" data-step="1" aria-label="Mennyiség növelése" class="grid min-h-[2.875rem] w-10 place-items-center transition-opacity disabled:opacity-25">+</button>
        </div>
        <button type="submit" class="btn btn-primary flex-1" <?php disabled(!$product['purchasable']); ?>><?php echo $product['purchasable'] ? 'Kosárba' : 'Hamarosan'; ?></button>
    </div>
</form>
