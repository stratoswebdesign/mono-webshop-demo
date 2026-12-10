<?php
/** /gyik – a demó app/gyik/page.tsx. */
defined('ABSPATH') || exit;
get_header();
$faq = mono_faq();
?>
<div class="wrap pt-32 lg:pt-40">
    <div class="grid gap-x-14 gap-y-10 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <div class="lg:sticky lg:top-24">
                <h1 class="statement lowercase">gyakori kérdések</h1>
                <p class="lede mt-6 text-muted">Nem találod, amit keresel?</p>
                <a href="<?php echo esc_url(mono_page_url('kapcsolat')); ?>" class="btn btn-outline mt-6">Írj nekünk</a>
            </div>
        </div>
        <div class="space-y-14 lg:col-span-7 lg:col-start-6">
            <?php foreach ($faq as $g => $group) : ?>
                <section aria-labelledby="gyik-<?php echo (int) $g; ?>">
                    <h2 id="gyik-<?php echo (int) $g; ?>" class="label"><?php echo esc_html($group['title']); ?></h2>
                    <div class="mt-4 border-t border-line">
                        <?php foreach ($group['items'] as $item) : ?>
                            <details class="border-b border-line">
                                <summary class="flex items-start justify-between gap-6 py-5 text-[1.0625rem] font-normal">
                                    <?php echo esc_html($item['q']); ?>
                                    <span aria-hidden="true" class="details-mark text-xl font-light leading-none">+</span>
                                </summary>
                                <div class="mb-6 max-w-2xl">
                                    <?php if (!empty($item['a'])) : ?><p class="copy text-muted"><?php echo esc_html($item['a']); ?></p><?php endif; ?>
                                    <?php if (!empty($item['pending'])) {
                                        echo mono_pending($item['pending']);
                                    } ?>
                                </div>
                            </details>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php
// FAQPage strukturált adat – csak a véglegesített válaszokkal.
$entities = [];
foreach ($faq as $group) {
    foreach ($group['items'] as $item) {
        $answer = $item['a'] ?? (isset($item['pending']) ? mono_pending_text($item['pending']) : null);
        if ($answer) {
            $entities[] = ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => wp_strip_all_tags($answer)]];
        }
    }
}
wp_print_inline_script_tag(wp_json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $entities], JSON_UNESCAPED_UNICODE), ['type' => 'application/ld+json']);
get_footer();
