<?php
/** /este – a demó app/este/page.tsx. */
defined('ABSPATH') || exit;
get_header();
get_template_part('parts/routine', null, ['variant' => 'sleep']);
get_footer();
