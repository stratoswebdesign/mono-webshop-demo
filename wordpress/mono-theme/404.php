<?php
defined('ABSPATH') || exit;
get_header(); ?>
<div class="wrap pt-36 lg:pt-48">
    <p class="label">404</p>
    <h1 class="statement-lg mt-4 lowercase">ez az oldal nincs a helyén.</h1>
    <?php echo mono_emboss('mt-10 h-24 w-full max-w-md'); ?>
    <div class="mt-10 flex flex-wrap gap-3">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">Főoldal</a>
        <a href="<?php echo esc_url(mono_nav_url('shop')); ?>" class="btn btn-outline">Termékek</a>
    </div>
</div>
<?php get_footer();
