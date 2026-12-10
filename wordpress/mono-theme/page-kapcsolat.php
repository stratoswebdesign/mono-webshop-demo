<?php
/** /kapcsolat – a demó app/kapcsolat/page.tsx, valódi küldéssel (inc/contact.php). */
defined('ABSPATH') || exit;
get_header();
$status = sanitize_key($_GET['uzenet'] ?? '');
?>
<div class="wrap pt-32 lg:pt-40">
    <div class="grid gap-x-14 gap-y-12 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <h1 class="statement lowercase">kapcsolat</h1>
            <p class="lede mt-6 max-w-md text-muted">Kérdésed van a termékekről vagy a rendelésről? Előbb érdemes megnézni a <a href="<?php echo esc_url(mono_page_url('gyik')); ?>" class="link-line text-fg">gyakori kérdéseket</a>.</p>
            <div class="mt-10 space-y-6">
                <?php echo mono_pending('contact'); ?>
                <?php echo mono_pending('company'); ?>
            </div>
        </div>

        <div class="lg:col-span-6 lg:col-start-7" id="uzenet">
            <?php if ($status === 'kesz') : ?>
                <div role="status" class="bg-surface p-8">
                    <p class="label">Elküldve</p>
                    <p class="title mt-3 lowercase">köszönjük, megkaptuk.</p>
                    <p class="copy mt-4 text-muted">Hamarosan válaszolunk a megadott e-mail-címre.</p>
                    <a href="<?php echo esc_url(mono_page_url('kapcsolat')); ?>" class="btn btn-outline mt-6">Új üzenet írása</a>
                </div>
            <?php else : ?>
                <?php if ($status === 'hianyos' || $status === 'hiba') : ?>
                    <p role="alert" class="field-error mb-6"><?php echo $status === 'hianyos' ? 'Add meg a neved, egy érvényes e-mail-címet, és írd le pár szóban, miben segíthetünk.' : 'Az üzenet most nem ment el. Próbáld újra, vagy írj nekünk e-mailt.'; ?></p>
                <?php endif; ?>
                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="space-y-8">
                    <input type="hidden" name="action" value="mono_contact">
                    <?php wp_nonce_field('mono_contact', 'mono_contact_nonce'); ?>
                    <div aria-hidden="true" class="hidden"><label>Weboldal <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                    <div>
                        <label for="kapcsolat-nev" class="label text-muted">Név</label>
                        <input id="kapcsolat-nev" name="name" type="text" required minlength="2" autocomplete="name" class="field-input">
                    </div>
                    <div>
                        <label for="kapcsolat-email" class="label text-muted">E-mail</label>
                        <input id="kapcsolat-email" name="email" type="email" required autocomplete="email" class="field-input">
                    </div>
                    <div>
                        <label for="kapcsolat-uzenet" class="label text-muted">Üzenet</label>
                        <textarea id="kapcsolat-uzenet" name="message" required minlength="10" rows="5" class="field-input resize-y"></textarea>
                    </div>
                    <p class="text-[0.8125rem] text-muted">Az üzenetet csak a válaszadáshoz használjuk. Részletek: <a href="<?php echo esc_url(mono_nav_url('privacy')); ?>" class="link-line">adatkezelési tájékoztató</a>.</p>
                    <button type="submit" class="btn btn-primary">Üzenet küldése</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php
get_footer();
