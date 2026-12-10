<?php
/** /tortenet – a demó app/tortenet/page.tsx. */
defined('ABSPATH') || exit;
get_header();
$bundle = mono_product_content()['bundle'];
?>
<section class="wrap pb-20 pt-36 lg:pb-32 lg:pt-52">
    <p class="label rise text-muted">A mono-ról</p>
    <h1 class="statement-lg rise mt-4 lowercase" <?php echo mono_i(1); ?>>egy dolog, a helyén.</h1>
    <p class="lede rise mt-8 max-w-md text-muted" <?php echo mono_i(2); ?>>Egy üveg, egy napszak. A mono két terméke ugyanarra az egyszerű gondolatra épül: reggel az egyik, este a másik – és egyiket sem kell elrakni, mert jó ránézni.</p>
</section>

<section aria-labelledby="vonal-cim" class="relative flex min-h-[86svh] items-end overflow-hidden">
    <?php echo mono_img(['/images/reggel-macro-label.webp', 'A papírcímke dombornyomott vonala közelről']); ?>
    <div class="wrap relative pb-10 pt-40 lg:pb-14">
        <div class="on-image max-w-[21rem]">
            <p class="label">A vonal</p>
            <h2 id="vonal-cim" class="statement-lg mt-3 whitespace-pre-line lowercase"><?php echo esc_html("nem nyomat.\ndombornyomás."); ?></h2>
            <p class="copy mt-4 opacity-85">A címkén és a dobozon ugyanaz a szabálytalan vonal fut végig. Színe nincs, a papírból emelkedik ki – ezért a fény rajzolja meg, és az ujjad is megtalálja.</p>
        </div>
    </div>
</section>

<section class="wrap grid gap-x-20 gap-y-10 py-24 lg:grid-cols-2 lg:py-40" aria-labelledby="anyag-cim">
    <h2 id="anyag-cim" class="statement lowercase">kevés elem.</h2>
    <div class="max-w-md">
        <div class="copy space-y-4 text-muted">
            <p>Borostyánbarna cseppentős üveg, fekete pipettás kupak, texturált papírcímke és -doboz. A címkén a név, a termék, a megnevezés és a kiszerelés áll – más nem.</p>
            <p>A két terméket a címke színe különbözteti meg: a menthol drops törtfehér, a sleep mély erdőzöld.</p>
        </div>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="<?php echo esc_url(mono_page_url('reggel')); ?>" class="btn btn-outline">A reggel</a>
            <a href="<?php echo esc_url(mono_page_url('este')); ?>" class="btn btn-outline">Az este</a>
        </div>
    </div>
</section>

<section aria-label="A két üveg" class="relative min-h-[80svh] overflow-hidden">
    <?php echo mono_img($bundle['hero']); ?>
</section>

<section class="wrap grid gap-x-20 gap-y-8 pt-24 lg:grid-cols-2 lg:pt-40" aria-labelledby="hatter-cim">
    <h2 id="hatter-cim" class="statement lowercase">kik állnak a mono mögött</h2>
    <div class="max-w-md space-y-6">
        <?php echo mono_pending('brandStory'); ?>
        <?php echo mono_pending('company'); ?>
    </div>
</section>
<?php
get_footer();
