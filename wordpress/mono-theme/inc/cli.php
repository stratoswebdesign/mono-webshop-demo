<?php
/** WP-CLI: `wp mono setup` – lásd inc/setup.php. */
defined('ABSPATH') || exit;

WP_CLI::add_command('mono setup', function () {
    foreach (mono_run_setup() as $line) {
        WP_CLI::log($line);
    }
    WP_CLI::success('A mono beállítás lefutott.');
});
