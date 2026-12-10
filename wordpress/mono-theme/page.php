<?php
/**
 * Általános oldal: jogi oldalak, kosár, pénztár, fiók.
 * A WooCommerce-oldalak (kosár, pénztár, fiók) szélesebb keretet kapnak.
 */
defined('ABSPATH') || exit;
get_header();
$is_shop_page = function_exists('is_cart') && (is_cart() || is_checkout() || is_account_page());
while (have_posts()) :
    the_post(); ?>
    <div class="wrap pt-32 lg:pt-40">
        <?php if (!(function_exists('is_order_received_page') && is_order_received_page())) : ?>
            <h1 class="statement lowercase"><?php the_title(); ?></h1>
        <?php endif; ?>
        <div class="<?php echo $is_shop_page ? 'mono-wc mt-10 lg:mt-14' : 'prose-mono mt-10 max-w-2xl'; ?>">
            <?php the_content(); ?>
        </div>
    </div>
<?php endwhile;
get_footer();
