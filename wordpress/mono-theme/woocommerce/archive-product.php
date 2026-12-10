<?php
/** Termékek (/termekek) – a demó app/termekek/page.tsx. */
defined('ABSPATH') || exit;
get_header();
$bundle = mono_product_content()['bundle'];
?>
<div class="wrap flex flex-wrap items-end justify-between gap-x-10 gap-y-4 pb-8 pt-32 lg:pb-10 lg:pt-40">
    <div>
        <p class="label text-muted">Termékek</p>
        <h1 class="statement-lg mt-3 lowercase">két üveg és egy páros.</h1>
    </div>
    <?php echo mono_shipping_note('copy max-w-xs text-muted'); ?>
</div>
<?php woocommerce_output_all_notices(); ?>
<div class="grid gap-px md:grid-cols-2">
    <?php foreach (['classic', 'sleep'] as $key) {
        echo mono_tile($key, 'aspect-[4/5] md:aspect-auto md:h-[88svh] md:min-h-[34rem]', ['priority' => true]);
    } ?>
</div>
<?php echo mono_tile('bundle', 'mt-px aspect-[4/5] md:aspect-auto md:h-[80svh] md:min-h-[32rem]', ['image' => $bundle['hero']]);
get_footer();
