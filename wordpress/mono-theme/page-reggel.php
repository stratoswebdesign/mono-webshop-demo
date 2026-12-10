<?php
/** /reggel – a demó app/reggel/page.tsx. */
defined('ABSPATH') || exit;
get_header();
get_template_part('parts/routine', null, ['variant' => 'classic']);
get_footer();
