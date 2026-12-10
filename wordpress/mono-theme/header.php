<?php
/** Fejléc (a demó SiteShell + Header). */
defined('ABSPATH') || exit;
$tone = mono_tone();
$overlay = is_front_page();
$count = function_exists('WC') && WC() && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
$nav = mono_nav();
?><!doctype html>
<html <?php language_attributes(); ?> data-tone="<?php echo esc_attr($tone); ?>">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div data-tone="<?php echo esc_attr($tone); ?>" class="tone-root flex min-h-dvh flex-col bg-bg text-fg">
    <a href="#tartalom" class="btn btn-primary sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50">Ugrás a tartalomra</a>

    <header data-header data-overlay="<?php echo $overlay ? 'true' : 'false'; ?>" class="site-header fixed inset-x-0 top-0 z-40 transition-[transform,background-color] duration-700 ease-[var(--ease-quiet)]">
        <div class="wrap flex h-[4.5rem] items-center justify-between gap-6">
            <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="mono – főoldal" class="-my-3 flex items-baseline gap-3 py-3">
                <?php echo mono_logo('text-[1.625rem]'); ?>
            </a>

            <nav aria-label="Fő navigáció" class="hidden lg:block">
                <ul class="flex items-center gap-10">
                    <?php foreach ($nav['main'] as [$target, $label]) :
                        $active = mono_nav_active($target); ?>
                        <li>
                            <a href="<?php echo esc_url(mono_nav_url($target)); ?>" <?php echo $active ? 'aria-current="page"' : ''; ?>
                               class="label relative py-3 transition-opacity duration-500 hover:opacity-100 <?php echo $active ? 'after:absolute after:inset-x-0 after:bottom-1.5 after:h-px after:bg-fg' : 'opacity-60'; ?>"><?php echo esc_html($label); ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div class="flex items-center gap-2">
                <a href="<?php echo esc_url(function_exists('wc_get_cart_url') ? wc_get_cart_url() : '#'); ?>" data-cart-open
                   aria-label="<?php echo esc_attr("Kosár megnyitása, {$count} termék"); ?>" class="label flex h-11 items-center gap-2 px-2">
                    Kosár <span aria-hidden="true" class="tabular-nums opacity-60">(<span data-cart-count><?php echo (int) $count; ?></span>)</span>
                </a>
                <button type="button" data-menu-toggle aria-expanded="false" aria-controls="mobil-menu" class="label -mr-2 flex h-11 items-center px-2 lg:hidden">Menü</button>
            </div>
        </div>

        <nav id="mobil-menu" hidden aria-label="Mobil navigáció" data-lenis-prevent class="absolute inset-x-0 top-full h-[calc(100dvh-4.5rem)] overflow-y-auto bg-bg lg:hidden">
            <ul class="wrap flex flex-col pb-10 pt-8">
                <?php foreach ($nav['main'] as $i => [$target, $label]) : ?>
                    <li class="rise" <?php echo mono_i($i); ?>><a href="<?php echo esc_url(mono_nav_url($target)); ?>" class="statement block py-2.5 lowercase"><?php echo esc_html($label); ?></a></li>
                <?php endforeach; ?>
                <?php foreach ($nav['secondary'] as $i => [$target, $label]) : ?>
                    <li class="<?php echo $i === 0 ? 'mt-8' : ''; ?>"><a href="<?php echo esc_url(mono_nav_url($target)); ?>" class="label block py-3 text-muted"><?php echo esc_html($label); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </header>

    <main id="tartalom" class="flex-1">
