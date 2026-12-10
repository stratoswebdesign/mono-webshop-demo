<?php
/**
 * Kapcsolati űrlap (a demó ContactForm-ja) – plugin nélkül.
 *
 * admin-post.php-ra küld, nonce-szal és rejtett csapdamezővel védve, a
 * webhely adminisztrátori e-mail-címére (Beállítások → Általános), vagy a
 * `mono_contact_email` téma-beállításban megadott címre. Nem tárol semmit.
 */

defined('ABSPATH') || exit;

function mono_contact_handle(): void
{
    $back = wp_get_referer() ?: mono_page_url('kapcsolat');
    if (!wp_verify_nonce($_POST['mono_contact_nonce'] ?? '', 'mono_contact')) {
        wp_safe_redirect(add_query_arg('uzenet', 'hiba', $back));
        exit;
    }
    // Csapdamező: ember nem tölti ki.
    if (!empty($_POST['website'])) {
        wp_safe_redirect(add_query_arg('uzenet', 'kesz', $back));
        exit;
    }

    $name = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));

    if (mb_strlen($name) < 2 || !is_email($email) || mb_strlen($message) < 10) {
        wp_safe_redirect(add_query_arg('uzenet', 'hianyos', $back));
        exit;
    }

    $to = get_theme_mod('mono_contact_email') ?: get_option('admin_email');
    $sent = wp_mail(
        $to,
        'Üzenet a bymono.hu-ról: ' . $name,
        "Név: {$name}\nE-mail: {$email}\n\n{$message}",
        ['Reply-To: ' . $name . ' <' . $email . '>']
    );

    wp_safe_redirect(add_query_arg('uzenet', $sent ? 'kesz' : 'hiba', $back) . '#uzenet');
    exit;
}
add_action('admin_post_nopriv_mono_contact', 'mono_contact_handle');
add_action('admin_post_mono_contact', 'mono_contact_handle');

/* ───────────── Testreszabás: elérhetőség és véglegesített szövegek ───────────── */

add_action('customize_register', function (WP_Customize_Manager $wp_customize) {
    $wp_customize->add_section('mono_content', [
        'title' => 'mono tartalmak',
        'description' => 'A véglegesítésre váró szakmai és jogi szövegek. Amíg egy mező üres, az oldalon „Véglegesítésre vár” jelölés látszik. Hatásállítás csak jóváhagyott szöveggel kerülhet ide.',
        'priority' => 30,
    ]);

    $wp_customize->add_setting('mono_contact_email', ['sanitize_callback' => 'sanitize_email']);
    $wp_customize->add_control('mono_contact_email', [
        'section' => 'mono_content',
        'label' => 'A kapcsolati űrlap címzettje',
        'type' => 'email',
    ]);

    foreach (mono_pending_fields() as $key => [$label]) {
        $wp_customize->add_setting('mono_pending_' . $key, ['sanitize_callback' => 'wp_kses_post']);
        $wp_customize->add_control('mono_pending_' . $key, [
            'section' => 'mono_content',
            'label' => $label,
            'type' => 'textarea',
        ]);
    }
});
