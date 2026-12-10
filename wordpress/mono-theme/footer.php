<?php
/** Lábléc (a demó Footer) + a kosárfiók váza (a tartalmát a site.js tölti). */
defined('ABSPATH') || exit;
$nav = mono_nav();
$links = array_merge($nav['main'], $nav['secondary']);
?>
    </main>

    <footer class="mt-24 lg:mt-40">
        <div class="wrap">
            <?php echo mono_emboss('opacity-90', true); ?>
            <div class="grid gap-12 pb-12 pt-12 lg:grid-cols-[1fr_auto] lg:items-end lg:pt-16">
                <div>
                    <?php echo mono_logo('text-[2.25rem]'); ?>
                    <p class="copy mt-4 max-w-xs text-muted">Folyékony étrend-kiegészítők borostyánüvegben. Egy üveg reggelre, egy estére.</p>
                </div>
                <nav aria-label="Lábléc">
                    <ul class="flex flex-wrap gap-x-8 gap-y-3">
                        <?php foreach ($links as [$target, $label]) : ?>
                            <li><a href="<?php echo esc_url(mono_nav_url($target)); ?>" class="label opacity-70 transition-opacity duration-500 hover:opacity-100"><?php echo esc_html($label); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            </div>
            <div class="flex flex-col gap-4 border-t border-line py-6 text-[0.75rem] text-muted lg:flex-row lg:items-baseline lg:justify-between">
                <p class="max-w-2xl"><?php echo esc_html(mono_supplement_notice()); ?></p>
                <ul class="flex shrink-0 flex-wrap gap-x-5 gap-y-2">
                    <?php foreach ($nav['legal'] as [$target, $label]) : ?>
                        <li><a href="<?php echo esc_url(mono_nav_url($target)); ?>" class="link-line"><?php echo esc_html($label); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <p class="pb-8 text-[0.75rem] text-muted">© <?php echo esc_html(wp_date('Y')); ?> mono · Forgalmazó: <?php echo esc_html(get_theme_mod('mono_seller_name', 'Reverb Content Kft.')); ?></p>
        </div>
    </footer>

    <?php if (function_exists('WC') && !is_cart() && !is_checkout()) : ?>
        <dialog class="drawer" aria-labelledby="kosarfiok-cim" data-lenis-prevent>
            <div class="flex h-full flex-col">
                <div class="flex h-16 shrink-0 items-center justify-between border-b border-line px-5">
                    <h2 id="kosarfiok-cim" class="text-[1.0625rem] font-normal">Kosár<span class="text-muted" data-drawer-count></span></h2>
                    <button type="button" data-drawer-close class="-mr-2 h-11 px-2 text-[0.9375rem] font-normal">Bezárás</button>
                </div>
                <div data-drawer-body class="flex min-h-0 flex-1 flex-col">
                    <p class="px-5 py-8 text-muted">Betöltés…</p>
                </div>
            </div>
        </dialog>
    <?php endif; ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
